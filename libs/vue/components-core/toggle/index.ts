import { cva, type VariantProps } from 'class-variance-authority';

export { default as Toggle } from './Toggle.vue';

export const toggleVariants = cva(
  'ring-offset-background focus-visible:text-on-surface-container inline-flex cursor-pointer items-center justify-center gap-2 rounded-xl text-sm font-medium transition-colors focus-visible:border-on-surface/70 focus-visible:bg-surface-container focus-visible:outline-none disabled:pointer-events-none disabled:opacity-50 data-[state=on]:bg-on-surface data-[state=on]:text-surface [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0',
  {
    variants: {
      variant: {
        default: 'text-on-surface-container bg-surface-container',
        outline:
          'hover:text-on-surface-container border border-on-surface/40 bg-surface hover:border-on-surface/70 hover:bg-surface-container',
      },
      size: {
        default: 'h-10 min-w-10 px-3',
        sm: 'h-9 min-w-9 px-2.5',
        lg: 'h-11 min-w-11 px-5',
      },
    },
    defaultVariants: {
      variant: 'default',
      size: 'default',
    },
  },
);

export type ToggleVariants = VariantProps<typeof toggleVariants>;
