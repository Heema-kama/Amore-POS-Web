tailwind.config = {
    theme: {
        extend: {
            colors: {
                leaf: {
                    50: '#F0FCEF', 100: '#DDF8DB', 200: '#BDF1BA', 300: '#8FE88C',
                    400: '#62DC5F', 500: '#3AD138', 600: '#25A83A', 700: '#1A7F2D',
                    800: '#166027', 900: '#0E3A1B',
                },
                sun: { 50: '#FFF9E0', 100: '#FFF1B8', 300: '#FFD84D', 400: '#FEC401', 500: '#E3AB00', 600: '#B88700' },
                ink: '#0E3A1B',
            },
            fontFamily: {
                display: ['"Baloo 2"', 'system-ui', 'sans-serif'],
                sans: ['"Nunito Sans"', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                card: '0 1px 2px rgba(14,58,27,.06), 0 10px 24px -10px rgba(14,58,27,.18)',
                pop: '0 14px 34px -8px rgba(14,58,27,.45)',
                btn: '0 3px 0 #D9A300',
            },
            keyframes: {
                float: { '0%,100%': { transform: 'translateY(0) rotate(-2deg)' }, '50%': { transform: 'translateY(-10px) rotate(2deg)' } },
                bump: { '0%,100%': { transform: 'scale(1)' }, '40%': { transform: 'scale(1.4)' } },
                steam: { '0%': { opacity: 0, transform: 'translateY(8px)' }, '50%': { opacity: .95 }, '100%': { opacity: 0, transform: 'translateY(-18px)' } },
                rise: { '0%': { opacity: 0, transform: 'translateY(14px)' }, '100%': { opacity: 1, transform: 'none' } },
                pop: { '0%': { transform: 'scale(.4)', opacity: 0 }, '70%': { transform: 'scale(1.12)' }, '100%': { transform: 'scale(1)', opacity: 1 } },
            },
            animation: {
                float: 'float 5s ease-in-out infinite',
                bump: 'bump .32s ease-out',
                steam: 'steam 2.4s ease-in-out infinite',
                rise: 'rise .5s ease-out both',
                pop: 'pop .5s cubic-bezier(.2,.9,.3,1.3) both',
            },
        },
    },
};