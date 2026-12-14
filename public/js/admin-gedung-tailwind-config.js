/*
 * Konfigurasi tema Tailwind CSS untuk halaman Admin Gedung.
 * Nilai tema diambil dari konfigurasi Google Stitch.
 *
 * File ini harus dimuat SEBELUM CDN Tailwind pada index.blade.php.
 */
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                'primary': '#172D4D',
                'on-primary': '#FFFFFF',
                'primary-container': '#D6E3FF',
                'on-primary-container': '#021B3B',
                'accent': '#2563EB',
                'on-accent': '#FFFFFF',
                'accent-container': '#DBE1FF',
                'on-accent-container': '#00174B',
                'campus-gold': '#D4A537',
                'background': '#F5F7FA',
                'on-background': '#0B1C30',
                'surface': '#FFFFFF',
                'surface-subtle': '#EFF0F9',
                'on-surface': '#0B1C30',
                'on-surface-muted': '#64748B',
                'border': '#E2E8F0',
                'border-strong': '#CBD5E1',
                'success': '#16A34A',
                'on-success': '#272727',
                'success-container': '#C5FFC8',
                'on-success-container': '#002109',
                'warning': '#D97706',
                'on-warning': '#2A2A2A',
                'warning-container': '#FFEDE3',
                'on-warning-container': '#2F1500',
                'error': '#DC2626',
                'on-error': '#FFFFFF',
                'error-container': '#FFEDEA',
                'on-error-container': '#410002',
            },
            borderRadius: {
                'sm': '8px',
                'DEFAULT': '12px',
                'md': '12px',
                'lg': '16px',
                'xl': '20px',
                'full': '9999px',
            },
            spacing: {
                'gutter-xs': '4px',
                'gutter-sm': '8px',
                'gutter-md': '12px',
                'gutter-lg': '16px',
                'gutter-xl': '24px',
                'section': '32px',
                'page-margin': '16px',
            },
            fontFamily: {
                'display': ['"Inter"', 'sans-serif'],
                'headline': ['"Inter"', 'sans-serif'],
                'title': ['"Inter"', 'sans-serif'],
                'body': ['"Inter"', 'sans-serif'],
                'label': ['"Inter"', 'sans-serif'],
            },
            fontSize: {
                'display-lg': ['36px', { lineHeight: '42px', letterSpacing: '-0.75px', fontWeight: '700' }],
                'display-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.5px', fontWeight: '700' }],
                'headline-lg': ['24px', { lineHeight: '30px', letterSpacing: '-0.4px', fontWeight: '700' }],
                'headline-md': ['20px', { lineHeight: '26px', letterSpacing: '-0.25px', fontWeight: '600' }],
                'title-lg': ['18px', { lineHeight: '24px', letterSpacing: '-0.2px', fontWeight: '600' }],
                'title-md': ['16px', { lineHeight: '22px', letterSpacing: '-0.1px', fontWeight: '600' }],
                'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '400' }],
                'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
                'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '500' }],
                'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.2px', fontWeight: '500' }],
            },
            transitionDuration: {
                'state-change': '120ms',
                'surface-enter': '240ms',
                'surface-exit': '160ms',
                'sidebar-toggle': '220ms',
            },
            transitionDelay: {
                'state-change': '0ms',
                'surface-enter': '0ms',
                'surface-exit': '0ms',
                'sidebar-toggle': '0ms',
            },
            transitionTimingFunction: {
                'state-change': 'ease-out',
                'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
                'surface-exit': 'cubic-bezier(0.3, 0, 1, 1)',
                'sidebar-toggle': 'cubic-bezier(0.2, 0, 0, 1)',
            },
        },
    },
};

if (typeof module !== 'undefined') {
    module.exports = globalThis.tailwind.config;
}
