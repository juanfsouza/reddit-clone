// Sistema de Tema com Animações
class ThemeToggle {
    constructor() {
        this.theme = localStorage.getItem('theme') || 'dark';
        this.variant = 'circle'; // 'circle', 'circle-blur', 'polygon'
        this.start = 'center'; // 'center', 'top-left', 'top-right', 'bottom-left', 'bottom-right'
        this.init();
    }

    init() {
        // Aplicar tema inicial
        this.applyTheme(this.theme, false);
        
        // Adicionar event listener ao botão
        document.addEventListener('DOMContentLoaded', () => {
            const themeButton = document.getElementById('theme-toggle');
            if (themeButton) {
                themeButton.addEventListener('click', () => this.toggle());
            }
        });
    }

    toggle() {
        const newTheme = this.theme === 'dark' ? 'light' : 'dark';
        
        // Usar View Transitions API se disponível
        if (document.startViewTransition) {
            this.injectAnimationStyles(newTheme);
            document.startViewTransition(() => {
                this.applyTheme(newTheme);
            });
        } else {
            this.applyTheme(newTheme);
        }
    }

    applyTheme(theme, save = true) {
        this.theme = theme;
        
        if (theme === 'light') {
            document.documentElement.classList.remove('dark');
            document.documentElement.classList.add('light');
        } else {
            document.documentElement.classList.remove('light');
            document.documentElement.classList.add('dark');
        }
        
        if (save) {
            localStorage.setItem('theme', theme);
        }
        
        // Atualizar ícone
        this.updateIcon();
    }

    updateIcon() {
        const themeButton = document.getElementById('theme-toggle');
        if (!themeButton) return;

        const iconContainer = themeButton.querySelector('.theme-icon');
        if (!iconContainer) return;

        if (this.theme === 'light') {
            // Ícone de Sol
            iconContainer.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            `;
        } else {
            // Ícone de Lua
            iconContainer.innerHTML = `
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            `;
        }
    }

    injectAnimationStyles(newTheme) {
        const styleId = `theme-transition-${Date.now()}`;
        const style = document.createElement('style');
        style.id = styleId;

        const positions = {
            center: 'center',
            'top-left': 'top left',
            'top-right': 'top right',
            'bottom-left': 'bottom left',
            'bottom-right': 'bottom right',
        };

        let css = '';

        if (this.variant === 'circle') {
            const cx = this.start === 'center' ? '50' : this.start.includes('left') ? '0' : '100';
            const cy = this.start === 'center' ? '50' : this.start.includes('top') ? '0' : '100';
            
            css = `
                @supports (view-transition-name: root) {
                    ::view-transition-old(root) { 
                        animation: none;
                    }
                    ::view-transition-new(root) {
                        animation: circle-expand 0.4s ease-out;
                        transform-origin: ${positions[this.start]};
                    }
                    @keyframes circle-expand {
                        from {
                            clip-path: circle(0% at ${cx}% ${cy}%);
                        }
                        to {
                            clip-path: circle(150% at ${cx}% ${cy}%);
                        }
                    }
                }
            `;
        } else if (this.variant === 'circle-blur') {
            const cx = this.start === 'center' ? '50' : this.start.includes('left') ? '0' : '100';
            const cy = this.start === 'center' ? '50' : this.start.includes('top') ? '0' : '100';
            
            css = `
                @supports (view-transition-name: root) {
                    ::view-transition-old(root) { 
                        animation: none;
                    }
                    ::view-transition-new(root) {
                        animation: circle-blur-expand 0.5s ease-out;
                        transform-origin: ${positions[this.start]};
                        filter: blur(0);
                    }
                    @keyframes circle-blur-expand {
                        from {
                            clip-path: circle(0% at ${cx}% ${cy}%);
                            filter: blur(4px);
                        }
                        to {
                            clip-path: circle(150% at ${cx}% ${cy}%);
                            filter: blur(0);
                        }
                    }
                }
            `;
        } else if (this.variant === 'polygon') {
            css = `
                @supports (view-transition-name: root) {
                    ::view-transition-old(root) {
                        animation: none;
                    }
                    ::view-transition-new(root) {
                        animation: ${newTheme === 'dark' ? 'wipe-in-dark' : 'wipe-in-light'} 0.4s ease-out;
                    }
                    @keyframes wipe-in-dark {
                        from {
                            clip-path: polygon(0 0, 0 0, 0 100%, 0 100%);
                        }
                        to {
                            clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
                        }
                    }
                    @keyframes wipe-in-light {
                        from {
                            clip-path: polygon(100% 0, 100% 0, 100% 100%, 100% 100%);
                        }
                        to {
                            clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%);
                        }
                    }
                }
            `;
        }

        if (css) {
            style.textContent = css;
            document.head.appendChild(style);

            // Limpar estilos após a transição
            setTimeout(() => {
                const styleEl = document.getElementById(styleId);
                if (styleEl) {
                    styleEl.remove();
                }
            }, 3000);
        }
    }

    // Método para mudar a variante da animação
    setVariant(variant) {
        this.variant = variant;
    }

    // Método para mudar a posição de início
    setStart(start) {
        this.start = start;
    }
}

// Adicionar suporte para View Transitions API
const style = document.createElement('style');
style.textContent = `
    ::view-transition-old(root),
    ::view-transition-new(root) {
        animation-duration: 0.4s;
    }
`;
document.head.appendChild(style);

// Inicializar sistema de tema
window.themeToggle = new ThemeToggle();

// Exportar função global para uso em outros lugares
window.toggleTheme = () => {
    if (window.themeToggle) {
        window.themeToggle.toggle();
    }
};

