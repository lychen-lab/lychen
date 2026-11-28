import {
  getCurrentScope,
  onScopeDispose,
  ref,
  shallowReadonly,
  toValue,
  type MaybeRefOrGetter,
} from 'vue';

import {
  CAMERA_PROBLEM,
  type CameraProblem,
  cameraProblemBeforeAsking,
  classifyCameraError,
} from '@lychen/typescript-myko/scan/cameraProblem';
import { createQrDetector } from '@lychen/typescript-myko/scan/createQrDetector';
import type { QrDetector } from '@lychen/typescript-myko/scan/qrDetector';

/** What the scanner is doing, for the screen: nothing, asking for the camera, reading, or stuck. */
export const QR_SCANNER_STATE = {
  Idle: 'idle',
  Starting: 'starting',
  Scanning: 'scanning',
  /** Look at `problem`: the screen explains it and offers the manual search by label. */
  Problem: 'problem',
} as const;

export type QrScannerState = (typeof QR_SCANNER_STATE)[keyof typeof QR_SCANNER_STATE];

/** How often a frame is read: a QR code held still in front of the camera is found in a blink. */
const INTERVAL_MS = 250;

/** How long the same content is not reported again: the code is still in front of the camera. */
const REPEAT_DELAY_MS = 3000;

/** `HTMLVideoElement.HAVE_CURRENT_DATA`: there is a frame to read. */
const HAVE_CURRENT_DATA = 2;

export interface UseQrScannerOptions {
  /** The `<video>` the camera is shown in: a template ref. Read when `start()` is called. */
  video: MaybeRefOrGetter<HTMLVideoElement | null | undefined>;
  /** Called with the content of a QR code the camera read (`resolveScannedContent` says what it is). */
  onScan: (content: string) => void;
}

/**
 * The camera of the scanner: asks for the rear camera, shows it in the `<video>`, reads a frame
 * every 250 ms and reports each QR code to `onScan`, once per 3 s for the same content. Frames are
 * read by `createQrDetector`: the browser's own `BarcodeDetector`, or jsQR where there is none
 * (Safari on iOS, Firefox). A camera that cannot be used is a `problem` (`CameraProblem`), never an
 * exception.
 *
 * `start()` must follow a tap or the screen's opening, and `stop()` releases the camera (its light
 * goes off); both are safe to call twice and in any order, and the scope's end stops it. The
 * detector is made before the camera is asked for, so that a browser that cannot read QR codes does
 * not light the camera for nothing.
 */
export function useQrScanner(options: UseQrScannerOptions) {
  const state = ref<QrScannerState>(QR_SCANNER_STATE.Idle);
  const problem = ref<CameraProblem>();

  /** Changes at each start and stop: what an older, slower start finds changed gives up. */
  let session = 0;
  let stream: MediaStream | undefined;
  let video: HTMLVideoElement | undefined;
  let timer: ReturnType<typeof setTimeout> | undefined;

  function releaseCamera(): void {
    clearTimeout(timer);
    timer = undefined;
    stream?.getTracks().forEach((track) => track.stop());
    stream = undefined;
    if (video) {
      video.srcObject = null;
      video = undefined;
    }
  }

  function fail(reason: CameraProblem): void {
    releaseCamera();
    problem.value = reason;
    state.value = QR_SCANNER_STATE.Problem;
  }

  async function start(): Promise<void> {
    if (state.value === QR_SCANNER_STATE.Starting || state.value === QR_SCANNER_STATE.Scanning) {
      return;
    }

    const mine = ++session;
    const element = toValue(options.video);
    const mediaDevices = globalThis.navigator?.mediaDevices;

    problem.value = undefined;

    const knownProblem = cameraProblemBeforeAsking({
      isSecureContext: globalThis.isSecureContext,
      hasGetUserMedia: typeof mediaDevices?.getUserMedia === 'function',
    });
    if (knownProblem !== undefined || !element || !mediaDevices) {
      fail(knownProblem ?? CAMERA_PROBLEM.Unknown);
      return;
    }

    state.value = QR_SCANNER_STATE.Starting;

    let detector: QrDetector | undefined;
    try {
      detector = await createQrDetector();
    } catch {
      // A detector that cannot even be made is no better than none.
      detector = undefined;
    }
    if (mine !== session) {
      return;
    }
    if (!detector) {
      fail(CAMERA_PROBLEM.Unsupported);
      return;
    }

    let opened: MediaStream;
    try {
      opened = await mediaDevices.getUserMedia({
        video: { facingMode: { ideal: 'environment' } },
        audio: false,
      });
    } catch (error) {
      if (mine === session) {
        fail(classifyCameraError(error));
      }
      return;
    }

    if (mine !== session) {
      // Stopped while the camera was being asked for: let it go at once.
      opened.getTracks().forEach((track) => track.stop());
      return;
    }

    stream = opened;
    video = element;
    element.muted = true;
    element.playsInline = true;
    element.srcObject = opened;
    try {
      await element.play();
    } catch {
      // Not the camera's fault (a blocked autoplay, an interrupted load): no better name for it.
      if (mine === session) {
        fail(CAMERA_PROBLEM.Unknown);
      }
      return;
    }
    if (mine !== session) {
      return;
    }

    state.value = QR_SCANNER_STATE.Scanning;
    scheduleNextRead(mine, element, detector);
  }

  let lastContent: string | undefined;
  let lastReportedAt = Number.NEGATIVE_INFINITY;

  function scheduleNextRead(mine: number, element: HTMLVideoElement, detector: QrDetector): void {
    timer = setTimeout(async () => {
      if (mine !== session) {
        return;
      }

      let content: string | undefined;
      if (element.readyState >= HAVE_CURRENT_DATA) {
        try {
          content = await detector.detect(element);
        } catch {
          // A frame the detector could not read is not the end of the scan: the next one will do.
        }
      }

      if (mine !== session) {
        return;
      }
      scheduleNextRead(mine, element, detector);

      // Outside the detector's `try`: an error of `onScan` is the screen's, not an unreadable frame.
      const now = Date.now();
      if (
        content !== undefined &&
        (content !== lastContent || now - lastReportedAt >= REPEAT_DELAY_MS)
      ) {
        lastContent = content;
        lastReportedAt = now;
        options.onScan(content);
      }
    }, INTERVAL_MS);
  }

  function stop(): void {
    session += 1;
    releaseCamera();
    lastContent = undefined;
    lastReportedAt = Number.NEGATIVE_INFINITY;
    state.value = QR_SCANNER_STATE.Idle;
  }

  if (getCurrentScope()) {
    onScopeDispose(stop);
  }

  return { state: shallowReadonly(state), problem: shallowReadonly(problem), start, stop };
}
