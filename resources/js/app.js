import Chart from 'chart.js/auto';

window.Chart = Chart;

// Global Alpine Theme Store
document.addEventListener('alpine:init', () => {
    Alpine.store('theme', {
        current: localStorage.getItem('cuancerdas-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),

        init() {
            this.apply();
        },

        toggle() {
            this.current = this.current === 'light' ? 'dark' : 'light';
            localStorage.setItem('cuancerdas-theme', this.current);
            this.apply();
        },

        apply() {
            if (this.current === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        }
    });
});

// Sync dark mode class on Livewire SPA navigation
document.addEventListener('livewire:navigated', () => {
    const theme = localStorage.getItem('cuancerdas-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    if (theme === 'dark') {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
});
