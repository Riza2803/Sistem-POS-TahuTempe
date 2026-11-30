tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['Nunito Sans', '-apple-system', 'system-ui', 'Roboto', 'Helvetica Neue', 'sans-serif'],
            },
            colors: {
                rausch: '#ff385c',
                'rausch-dark': '#e00b41',
                'near-black': '#222222',
                'secondary-gray': '#6a6a6a',
                'surface-light': '#f2f2f2',
                'border-gray': '#c1c1c1',
                'border-soft': '#ebebeb',
                'error-red': '#c13515',
            },
            boxShadow: {
                'airbnb-card': 'rgba(0,0,0,0.02) 0px 0px 0px 1px, rgba(0,0,0,0.04) 0px 2px 6px, rgba(0,0,0,0.1) 0px 4px 8px',
                'airbnb-hover': 'rgba(0,0,0,0.08) 0px 4px 12px',
            },
        },
    },
};
