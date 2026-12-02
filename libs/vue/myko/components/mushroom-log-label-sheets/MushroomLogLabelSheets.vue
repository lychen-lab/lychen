<template>
  <div class="mushroom-log-label-sheets">
    <section
      v-for="page in pages"
      :key="page.pageNumber"
      class="label-sheet"
      :style="{ width: `${LABEL_SHEET_PAGE.widthMm}mm`, height: `${LABEL_SHEET_PAGE.heightMm}mm` }"
      :aria-label="sheetTitle(page.pageNumber, pages.length)"
    >
      <div
        v-for="{ item, cell } in page.labels"
        :key="item.uuid"
        class="label"
        :style="{
          left: `${cell.xMm}mm`,
          top: `${cell.yMm}mm`,
          width: `${layout.label.widthMm}mm`,
          height: `${layout.label.heightMm}mm`,
        }"
      >
        <MushroomLogQrCode
          class="label-qr"
          :style="{
            left: `${layout.qr.xMm}mm`,
            top: `${layout.qr.yMm}mm`,
            width: `${layout.qr.sideMm}mm`,
            height: `${layout.qr.sideMm}mm`,
          }"
          :app-origin="appOrigin"
          :log-uuid="item.uuid"
          :title="qrTitle(item.label)"
        />
        <span
          class="label-text"
          :style="{
            left: `${layout.text.xMm}mm`,
            top: `${layout.text.yMm}mm`,
            width: `${layout.text.widthMm}mm`,
            height: `${layout.text.heightMm}mm`,
            fontSize: `${labelTextFontSizeMm(item.label, layout.text)}mm`,
          }"
        >
          {{ item.label }}
        </span>
      </div>
    </section>
  </div>
</template>

<script lang="ts" setup>
import { computed } from 'vue';

import {
  LABEL_SHEET_PAGE,
  type LabelSheetSize,
  labelSheetLayout,
  labelTextFontSizeMm,
  paginateLabels,
} from '@lychen/typescript-myko/labels/labelSheetLayout';

import MushroomLogQrCode from '../mushroom-log-qr-code/MushroomLogQrCode.vue';

/**
 * The sheets of QR code labels to print, A4 one after the other: the logs, in order, laid out by
 * `labelSheetLayout` and cut into sheets by `paginateLabels`. Everything is placed in millimetres
 * from what those functions say; this component computes no geometry. In v0 the labels are printed
 * on plain white A4 paper and cut out by hand: on screen as on paper, each label has its cut lines.
 * The sheets print on pages of their own (the named `@page` `mushroom-log-labels`, given to the
 * document while they are on it) without a margin of the browser's, as the sheet's margin is part
 * of its layout.
 *
 * The page around it (title, size choice, print button, the app's navigation) is the labels
 * screen's: it hides what must not print. `qrTitle` and `sheetTitle` are what a screen reader says,
 * translated by the screen ("QR code of the log B-012", "Sheet 2 of 3").
 */
const props = defineProps<{
  logs: readonly { uuid: string; label: string }[];
  size: LabelSheetSize;
  /** The origin the printed labels must open: `getMushroomLogQrOrigin()` in the app. */
  appOrigin: string;
  qrTitle: (label: string) => string;
  sheetTitle: (pageNumber: number, pageCount: number) => string;
}>();

const layout = computed(() => labelSheetLayout(props.size));
const pages = computed(() => paginateLabels(props.logs, layout.value));
</script>

<style scoped>
.mushroom-log-label-sheets {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8mm;
}

/* Paper is white and ink is black, whatever the app's theme. */
.label-sheet {
  position: relative;
  box-sizing: border-box;
  flex: none;
  overflow: hidden;
  background: #fff;
  color: #000;
  box-shadow: 0 0 0 0.2mm #d4d4d8;
}

.label {
  position: absolute;
  box-sizing: border-box;
  /* The cut lines, printed too: the labels are cut out of plain paper along them. */
  outline: 0.15mm dashed #a1a1aa;
}

.label-qr {
  position: absolute;
  display: block;
  background: #fff;
}

.label-text {
  position: absolute;
  display: flex;
  align-items: center;
  box-sizing: border-box;
  overflow: hidden;
  font-family: ui-monospace, 'SF Mono', 'Cascadia Mono', Menlo, Consolas, monospace;
  font-weight: 700;
  line-height: 1;
  /* A label too long for one line wraps instead of being cut. */
  overflow-wrap: anywhere;
}

@media print {
  .mushroom-log-label-sheets {
    display: block;
  }

  .label-sheet {
    box-shadow: none;
    break-after: page;
    page-break-after: always;
  }

  .label-sheet:last-child {
    break-after: auto;
    page-break-after: auto;
  }
}
</style>

<style>
/*
 * The pages of the label sheets only: A4 with no margin of the browser's own, as the margin of the
 * sheet is part of its layout. The rest of the app prints with the browser's usual margins.
 *
 * The page is named on the document, not on the sheets: a sheet on a page of its own kind inside a
 * document of another forces a page break before and after it, and prints a blank page each time.
 */
@media print {
  @page mushroom-log-labels {
    size: A4 portrait;
    margin: 0;
  }

  body:has(.mushroom-log-label-sheets) {
    page: mushroom-log-labels;
  }
}
</style>
