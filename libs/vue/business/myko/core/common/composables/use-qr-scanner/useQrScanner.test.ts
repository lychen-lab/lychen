import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { effectScope } from 'vue';

import { CAMERA_PROBLEM } from '@lychen/typescript-myko/scan/cameraProblem';

import { QR_SCANNER_STATE, useQrScanner } from './useQrScanner';

const FRAME_MS = 250;
const REPEAT_MS = 3000;

function fakeVideo(readyState = 4) {
  return {
    srcObject: null as unknown,
    readyState,
    muted: false,
    playsInline: false,
    play: vi.fn(async () => {}),
  };
}

/** The browser's `BarcodeDetector`, reading these contents one frame after the other. */
function stubDetector(...contents: (string | undefined | Error)[]) {
  const queue = [...contents];
  const detect = vi.fn(async () => {
    const next = queue.length > 1 ? queue.shift() : queue[0];
    if (next instanceof Error) {
      throw next;
    }
    return next === undefined ? [] : [{ rawValue: next }];
  });
  vi.stubGlobal(
    'BarcodeDetector',
    class {
      static getSupportedFormats = async () => ['qr_code'];
      detect = detect;
    },
  );

  return detect;
}

/** A camera that opens (or refuses with `error`), and the page it is asked from. */
function stubCamera({ error, secure = true }: { error?: string; secure?: boolean } = {}) {
  const track = { stop: vi.fn() };
  const stream = { getTracks: () => [track] } as unknown as MediaStream;
  const getUserMedia = vi.fn(async () => {
    if (error) {
      throw Object.assign(new Error('refused'), { name: error });
    }
    return stream;
  });
  vi.stubGlobal('navigator', { mediaDevices: { getUserMedia } });
  vi.stubGlobal('isSecureContext', secure);

  return { track, getUserMedia };
}

function setup(video = fakeVideo()) {
  const onScan = vi.fn();
  const scope = effectScope();
  const scanner = scope.run(() =>
    useQrScanner({ video: () => video as unknown as HTMLVideoElement, onScan }),
  )!;

  return { scanner, scope, video, onScan };
}

describe('useQrScanner', () => {
  beforeEach(() => {
    vi.useFakeTimers();
  });

  afterEach(() => {
    vi.useRealTimers();
    vi.unstubAllGlobals();
  });

  it('shows the rear camera in the video and reports the code of a frame', async () => {
    const detect = stubDetector('B');
    const { getUserMedia } = stubCamera();
    const { scanner, video, onScan } = setup();
    expect(scanner.state.value).toBe(QR_SCANNER_STATE.Idle);

    await scanner.start();
    await vi.advanceTimersByTimeAsync(FRAME_MS);

    expect(getUserMedia).toHaveBeenCalledWith({
      video: { facingMode: { ideal: 'environment' } },
      audio: false,
    });
    expect(video.srcObject).not.toBeNull();
    expect(video.play).toHaveBeenCalledOnce();
    expect(scanner.state.value).toBe(QR_SCANNER_STATE.Scanning);
    expect(detect).toHaveBeenCalledWith(video);
    expect(onScan).toHaveBeenCalledExactlyOnceWith('B');
  });

  it('reports a code again only after a while, and a different code at once', async () => {
    stubDetector('A', 'A', 'B');
    stubCamera();
    const { scanner, onScan } = setup();

    await scanner.start();
    await vi.advanceTimersByTimeAsync(FRAME_MS * 3);
    expect(onScan.mock.calls).toEqual([['A'], ['B']]);

    await vi.advanceTimersByTimeAsync(REPEAT_MS);
    expect(onScan).toHaveBeenCalledTimes(3);
  });

  it('keeps scanning after a frame that cannot be read', async () => {
    stubDetector(new Error('bad frame'), 'B');
    stubCamera();
    const { scanner, onScan } = setup();

    await scanner.start();
    await vi.advanceTimersByTimeAsync(FRAME_MS * 2);

    expect(onScan).toHaveBeenCalledExactlyOnceWith('B');
    expect(scanner.state.value).toBe(QR_SCANNER_STATE.Scanning);
  });

  it('waits for the video to have a frame before reading', async () => {
    const detect = stubDetector('B');
    stubCamera();
    const { scanner, video, onScan } = setup(fakeVideo(0));

    await scanner.start();
    await vi.advanceTimersByTimeAsync(FRAME_MS * 2);
    expect(detect).not.toHaveBeenCalled();

    video.readyState = 4;
    await vi.advanceTimersByTimeAsync(FRAME_MS);
    expect(onScan).toHaveBeenCalledExactlyOnceWith('B');
  });

  describe('when the camera cannot be used', () => {
    it.each([
      ['NotAllowedError', CAMERA_PROBLEM.Denied],
      ['NotFoundError', CAMERA_PROBLEM.NoCamera],
      ['NotReadableError', CAMERA_PROBLEM.Busy],
      ['SomethingElse', CAMERA_PROBLEM.Unknown],
    ])('says %s is the problem %s', async (error, expected) => {
      stubDetector('B');
      stubCamera({ error });
      const { scanner } = setup();

      await scanner.start();

      expect(scanner.state.value).toBe(QR_SCANNER_STATE.Problem);
      expect(scanner.problem.value).toBe(expected);
    });

    it('does not ask for the camera of an insecure page', async () => {
      stubDetector('B');
      const { getUserMedia } = stubCamera({ secure: false });
      const { scanner } = setup();

      await scanner.start();

      expect(scanner.problem.value).toBe(CAMERA_PROBLEM.Insecure);
      expect(getUserMedia).not.toHaveBeenCalled();
    });

    it('says a browser without the camera API does not support it', async () => {
      stubDetector('B');
      vi.stubGlobal('navigator', {});
      vi.stubGlobal('isSecureContext', true);
      const { scanner } = setup();

      await scanner.start();

      expect(scanner.problem.value).toBe(CAMERA_PROBLEM.Unsupported);
    });

    it('does not light the camera when nothing can read the QR codes', async () => {
      // No `BarcodeDetector`, and no page to draw the frames for jsQR: nothing reads them.
      vi.stubGlobal('BarcodeDetector', undefined);
      vi.stubGlobal('document', undefined);
      const { getUserMedia } = stubCamera();
      const { scanner } = setup();

      await scanner.start();

      expect(scanner.problem.value).toBe(CAMERA_PROBLEM.Unsupported);
      expect(getUserMedia).not.toHaveBeenCalled();
    });

    it('says the camera is not supported when the detector cannot be made', async () => {
      // No `BarcodeDetector`, and a page whose canvas throws: jsQR's detector fails to be made.
      vi.stubGlobal('BarcodeDetector', undefined);
      vi.stubGlobal('document', {
        createElement: () => {
          throw new Error('no canvas');
        },
      });
      const { getUserMedia } = stubCamera();
      const { scanner } = setup();

      await scanner.start();

      expect(scanner.state.value).toBe(QR_SCANNER_STATE.Problem);
      expect(scanner.problem.value).toBe(CAMERA_PROBLEM.Unsupported);
      expect(getUserMedia).not.toHaveBeenCalled();
    });

    it('lets the camera go when the video cannot play', async () => {
      stubDetector('B');
      const { track } = stubCamera();
      const video = fakeVideo();
      video.play.mockRejectedValue(new Error('interrupted'));
      const { scanner } = setup(video);

      await scanner.start();

      expect(scanner.problem.value).toBe(CAMERA_PROBLEM.Unknown);
      expect(track.stop).toHaveBeenCalledOnce();
      expect(video.srcObject).toBeNull();
    });

    it('forgets the problem when started again', async () => {
      stubDetector('B');
      stubCamera({ error: 'NotAllowedError' });
      const { scanner } = setup();
      await scanner.start();
      expect(scanner.problem.value).toBe(CAMERA_PROBLEM.Denied);

      stubCamera();
      await scanner.start();

      expect(scanner.problem.value).toBeUndefined();
      expect(scanner.state.value).toBe(QR_SCANNER_STATE.Scanning);
    });
  });

  describe('stop', () => {
    it('reads no more once stopped by the screen it reports to', async () => {
      const detect = stubDetector('B');
      const { track } = stubCamera();
      const { scanner, onScan } = setup();
      onScan.mockImplementation(() => scanner.stop());

      await scanner.start();
      await vi.advanceTimersByTimeAsync(FRAME_MS * 4);

      expect(onScan).toHaveBeenCalledExactlyOnceWith('B');
      expect(detect).toHaveBeenCalledOnce();
      expect(track.stop).toHaveBeenCalledOnce();
      expect(scanner.state.value).toBe(QR_SCANNER_STATE.Idle);
    });

    it('lets the camera go and reads no more', async () => {
      const detect = stubDetector('B');
      const { track } = stubCamera();
      const { scanner, video } = setup();

      await scanner.start();
      scanner.stop();
      scanner.stop();
      await vi.advanceTimersByTimeAsync(FRAME_MS * 5);

      expect(track.stop).toHaveBeenCalledOnce();
      expect(video.srcObject).toBeNull();
      expect(scanner.state.value).toBe(QR_SCANNER_STATE.Idle);
      expect(detect).not.toHaveBeenCalled();
    });

    it('can start again after a stop, and reports a code again', async () => {
      stubDetector('B');
      const { getUserMedia } = stubCamera();
      const { scanner, onScan } = setup();

      await scanner.start();
      await vi.advanceTimersByTimeAsync(FRAME_MS);
      scanner.stop();
      await scanner.start();
      await vi.advanceTimersByTimeAsync(FRAME_MS);

      expect(getUserMedia).toHaveBeenCalledTimes(2);
      expect(onScan).toHaveBeenCalledTimes(2);
    });

    it('lets the camera go when it answers after the stop', async () => {
      stubDetector('B');
      const track = { stop: vi.fn() };
      const camera = Promise.withResolvers<MediaStream>();
      vi.stubGlobal('navigator', { mediaDevices: { getUserMedia: () => camera.promise } });
      vi.stubGlobal('isSecureContext', true);
      const { scanner, video } = setup();

      const starting = scanner.start();
      await vi.advanceTimersByTimeAsync(0);
      scanner.stop();
      camera.resolve({ getTracks: () => [track] } as unknown as MediaStream);
      await starting;

      expect(track.stop).toHaveBeenCalledOnce();
      expect(video.srcObject).toBeNull();
      expect(scanner.state.value).toBe(QR_SCANNER_STATE.Idle);
    });

    it('is done when the scope that made the scanner ends', async () => {
      stubDetector('B');
      const { track } = stubCamera();
      const { scanner, scope } = setup();

      await scanner.start();
      scope.stop();

      expect(track.stop).toHaveBeenCalledOnce();
      expect(scanner.state.value).toBe(QR_SCANNER_STATE.Idle);
    });
  });

  it('does not start twice', async () => {
    stubDetector('B');
    const { getUserMedia } = stubCamera();
    const { scanner } = setup();

    await Promise.all([scanner.start(), scanner.start()]);
    await scanner.start();

    expect(getUserMedia).toHaveBeenCalledOnce();
  });
});
