module.exports = {
    mode: 'jit',
    content: [
        "./themes/**/*.htm",
        "./themes/**/*.{svelte,vue,js,ts,jsx,tsx}",
        "./plugins/quivi/cookiebanner/**/*.htm",
        "./plugins/quivi/**/**/*.htm",
        "./plugins/quivi/**/**/*.js",
    ],
    safelist: [
        'top-[35px]',
        'oc-box--single-image',
        'oc-box--slider-images',
        'page-join'
    ],
    darkMode: 'class',
    theme: {
        extend: {

            colors: {
                'c-green' : 'var(--c-green)',
                'c-lightGray' : 'var(--c-lightGray)',
                'c-darkGray' : 'var(--c-darkGray)'
            },
            
            fontSize: {
                '13': ['0.8125rem', {lineHeight: '14px'}],
                '18': ['1.125rem', {lineHeight: '18px', letterSpacing:'-0.02em'}],
                '20': ['1.25rem', {lineHeight: '21px', letterSpacing:'-0.02em'}],
                '26': ['1.625rem', {lineHeight: '24px', letterSpacing:'-0.02em'}],
                '34': ['2.125rem', {lineHeight: '32px', letterSpacing:'-0.02em'}],
                '38': ['2.375rem', {lineHeight: '34px', letterSpacing:'-0.02em'}],
                '55': ['3.4375rem', {lineHeight: '48px', letterSpacing:'-0.02em'}],
                '80': ['5rem', {lineHeight: '4rem', letterSpacing:'-0.02em'}],
            },


        }
    },
    plugins: [],
}

