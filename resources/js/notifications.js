// Sistema de Notificações
class NotificationSystem {
    constructor() {
        this.container = document.getElementById('notification-container');
        this.template = document.getElementById('notification-template');
        this.notifications = new Map();
        this.init();
    }

    init() {
        this.handleFlashMessages();
    }

    handleFlashMessages() {
        // Success message
        const successMessage = document.querySelector('meta[name="flash-success"]');
        if (successMessage) {
            this.show('success', 'Sucesso!', successMessage.content);
        }

        // Error message
        const errorMessage = document.querySelector('meta[name="flash-error"]');
        if (errorMessage) {
            this.show('error', 'Erro!', errorMessage.content);
        }

        // Warning message
        const warningMessage = document.querySelector('meta[name="flash-warning"]');
        if (warningMessage) {
            this.show('warning', 'Atenção!', warningMessage.content);
        }

        // Info message
        const infoMessage = document.querySelector('meta[name="flash-info"]');
        if (infoMessage) {
            this.show('info', 'Informação', infoMessage.content);
        }
    }

    show(type, title, message, duration = 5000) {
        const id = Date.now() + Math.random();
        const notification = this.createNotification(id, type, title, message, duration);
        
        this.container.appendChild(notification);
        this.notifications.set(id, notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
            notification.style.opacity = '1';
        }, 10);

        // Auto remove
        if (duration > 0) {
            setTimeout(() => {
                this.remove(id);
            }, duration);
        }

        return id;
    }

    createNotification(id, type, title, message, duration) {
        const clone = this.template.content.cloneNode(true);
        const notification = clone.querySelector('.notification-item');
        
        notification.setAttribute('data-notification-id', id);
        this.applyTypeStyling(notification, type);
        
        notification.querySelector('.notification-title').textContent = title;
        notification.querySelector('.notification-message').textContent = message;
        this.setIcon(notification.querySelector('.notification-icon'), type);
        
        notification.style.transform = 'translateX(100%)';
        notification.style.opacity = '0';
        notification.style.transition = 'all 0.3s ease-out';
        
        notification.querySelector('.notification-close').addEventListener('click', () => {
            this.remove(id);
        });
        
        if (duration > 0) {
            const progressBar = notification.querySelector('.notification-progress-bar');
            progressBar.style.width = '100%';
            progressBar.style.animation = `progress ${duration}ms linear forwards`;
        }
        
        return notification;
    }

    applyTypeStyling(notification, type) {
        const iconContainer = notification.querySelector('.notification-icon');
        
        switch (type) {
            case 'success':
                notification.classList.add('bg-zinc-800', 'border-l-4', 'border-green-500');
                iconContainer.classList.add('text-green-400');
                break;
            case 'error':
                notification.classList.add('bg-zinc-800', 'border-l-4', 'border-red-500');
                iconContainer.classList.add('text-red-400');
                break;
            case 'warning':
                notification.classList.add('bg-zinc-800', 'border-l-4', 'border-yellow-500');
                iconContainer.classList.add('text-yellow-400');
                break;
            case 'info':
                notification.classList.add('bg-zinc-800', 'border-l-4', 'border-indigo-500');
                iconContainer.classList.add('text-indigo-400');
                break;
        }
    }

    setIcon(iconContainer, type) {
        let iconSvg = '';
        
        switch (type) {
            case 'success':
                iconSvg = `
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                `;
                break;
            case 'error':
                iconSvg = `
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                `;
                break;
            case 'warning':
                iconSvg = `
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                `;
                break;
            case 'info':
                iconSvg = `
                    <svg fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                    </svg>
                `;
                break;
        }
        
        iconContainer.innerHTML = iconSvg;
    }

    remove(id) {
        const notification = this.notifications.get(id);
        if (notification) {
            notification.style.transform = 'translateX(100%)';
            notification.style.opacity = '0';
            
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
                this.notifications.delete(id);
            }, 300);
        }
    }

    clear() {
        this.notifications.forEach((_, id) => {
            this.remove(id);
        });
    }
}

// CSS Animation for progress bar
const style = document.createElement('style');
style.textContent = `
    @keyframes progress {
        from { width: 100%; }
        to { width: 0%; }
    }
    
    #notification-container {
        max-width: 24rem;
        min-width: 20rem;
    }
    
    @media (max-width: 640px) {
        #notification-container {
            max-width: 20rem;
            min-width: 18rem;
            right: 1rem;
            left: 1rem;
        }
    }
    
    .notification-item {
        width: 100% !important;
        max-width: none !important;
        min-width: 0 !important;
    }
`;
document.head.appendChild(style);

// Initialize notification system
document.addEventListener('DOMContentLoaded', function() {
    window.notificationSystem = new NotificationSystem();
});

// Global helper functions
window.showNotification = function(type, title, message, duration) {
    if (window.notificationSystem) {
        return window.notificationSystem.show(type, title, message, duration);
    }
};

window.showSuccess = function(message, title = 'Sucesso!') {
    return window.showNotification('success', title, message);
};

window.showError = function(message, title = 'Erro!') {
    return window.showNotification('error', title, message);
};

window.showWarning = function(message, title = 'Atenção!') {
    return window.showNotification('warning', title, message);
};

window.showInfo = function(message, title = 'Informação') {
    return window.showNotification('info', title, message);
};

