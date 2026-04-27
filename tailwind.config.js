/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './inc/**/*.php',
    './assets/js/**/*.js',
  ],
  safelist: [
    // ── Custom colors (ink variants used via inline PHP) ──
    'text-ink', 'text-ink/30', 'text-ink/40', 'text-ink/50', 'text-ink/60', 'text-ink/70', 'text-ink/80', 'text-ink/90',
    'bg-ink', 'bg-ink/5', 'bg-ink/10', 'bg-ink/20',
    'bg-ink/[0.02]', 'bg-ink/[0.03]', 'bg-ink/[0.04]',
    'hover:bg-ink', 'hover:bg-ink/80', 'hover:bg-ink/90',
    'hover:bg-ink/[0.02]', 'hover:bg-ink/[0.04]',
    'hover:text-ink', 'hover:text-ink/50', 'hover:text-ink/70',
    'hover:text-white',
    'border-ink', 'border-ink/5', 'border-ink/30',
    'border-ink/[0.03]', 'border-ink/[0.06]',
    'shadow-ink/20',
    'selection:bg-ink/10', 'selection:text-ink',

    // ── Font sizes (arbitrary values used in templates) ──
    'text-[10px]', 'text-[11px]', 'text-[12px]', 'text-[13px]', 'text-[15px]',

    // ── Tracking (arbitrary values) ──
    'tracking-[0.12em]', 'tracking-[0.2em]', 'tracking-[0.35em]',

    // ── Sizing (arbitrary values) ──
    'w-[18px]', 'w-[420px]', 'h-[18px]',
    'max-w-[800px]', 'max-w-[900px]', 'max-w-[1000px]', 'max-w-[1200px]', 'max-w-[1400px]',
    'min-h-[45vh]', 'min-h-[55vh]', 'min-h-[70vh]', 'min-h-[71vh]',
    'rounded-[40px]',

    // ── Aspect ratios ──
    'aspect-square', 'aspect-video',
    'aspect-[3/4]', 'aspect-[3/5]', 'aspect-[4/3]', 'aspect-[4/5]',

    // ── Colors used in JS (AJAX forms) ──
    'border-emerald-200', 'bg-emerald-50', 'text-emerald-700',
    'border-red-200', 'bg-red-50', 'text-red-700',

    // ── Group hover variants ──
    'group-hover:scale-110', 'group-hover:bg-ink/10', 'group-hover:opacity-100',

    // ── Focus states ──
    'focus:outline-none', 'focus:ring-2', 'focus:ring-gray-300', 'focus:border-gray-400',
    'focus:ring-blue-500', 'focus:border-blue-500',

    // ── Placeholder ──
    'placeholder:text-gray-400',

    // ── Prose (typography) ──
    'prose', 'prose-lg',

    // ── Backdrop blur ──
    'backdrop-blur-lg',

    // ── Gradients ──
    'bg-gradient-to-r', 'bg-gradient-to-br',
    'from-blue-100', 'from-blue-400/10', 'from-blue-500',
    'from-green-100', 'from-green-400/10',
    'from-purple-100',
    'via-purple-500',
    'to-blue-50', 'to-green-50', 'to-pink-500',
    'to-purple-400/10', 'to-purple-50', 'to-teal-400/10',

    // ── Custom font family (Plus Jakarta Sans) ──
    'font-sans',

    // ── Responsive lg:col-span variants ──
    'lg:col-span-2', 'lg:col-span-3',
    'lg:grid-cols-5',
    'lg:p-14', 'lg:py-14', 'lg:pt-12', 'lg:w-80',
    'md:p-16', 'md:text-4xl',

    // ── Misc utilities from templates ──
    'accent-ink',
    'self-start',
    'min-w-0',
    'flex-grow',
    'top-full',
    'top-28',
    'bottom-10',
    'left-10', 'left-12',
    'w-64', 'h-64',
    'xl:w-96',
    'gap-2.5', 'py-2.5',
    'border-white/10', 'border-white/50',
    'bg-white/70',
    'border-gray-200',
    'text-blue-600', 'text-green-500', 'text-green-600', 'text-purple-600', 'text-yellow-400',
    'bg-gray-50',
    'mt-0.5', 'ml-1', 'ml-0.5',
    'pt-8', 'pb-3', 'pb-12', 'py-12',
    'sm:w-auto',
    'lg:px-16', 'xl:px-20',
    'space-y-1',
    'rounded-t-2xl',
    'blur-3xl',
    'duration-200', 'duration-300', 'duration-500', 'duration-700',
    'hover:opacity-100', 'hover:shadow-md', 'hover:shadow-xl',
    'text-[11px]', 'text-[12px]',
    'bg-emerald-400', 'bg-emerald-400/20',
    'text-emerald-500',
    'hover:bg-ink/80',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
      },
      colors: {
        'glass-white': '#ffffff',
        'glass-light': '#f8f9fc',
        'glass-border': '#e2e8f0',
        'ink': {
          DEFAULT: '#1a1f2e',
          soft: '#4a5568',
        },
      },
    },
  },
  plugins: [],
}
