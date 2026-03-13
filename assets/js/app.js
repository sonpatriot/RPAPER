document.addEventListener('alpine:init', () => {
    Alpine.data('rollingPaper', () => ({
        messages: [],
        loading: true,
        modalOpen: false,
        formOpen: false,
        selectedMessage: null,
        currentTheme: localStorage.getItem('rp_theme') || 'theme-default',
        currentView: localStorage.getItem('rp_view') || 'collective',
        splashOpen: false,
        
        // Form Data
        newSender: '',
        newContent: '',
        newColor: 'bg-paper-white',
        newFont: 'font-sans',

        emojis: ['💌', '✨', '💖', '🎂', '🥳', '🎁', '🌸', '🌈', '🍀', '🌟', '🌙', '🧸', '🐣', '🍕', '🎉', '🔥', '🎈', '💙', '✅', '🧡'],

        colors: [
            { id: 'bg-paper-white', label: 'White' },
            { id: 'bg-paper-yellow', label: 'Yellow' },
            { id: 'bg-paper-blue', label: 'Blue' },
            { id: 'bg-paper-pink', label: 'Pink' },
            { id: 'bg-paper-green', label: 'Green' }
        ],

        async init() {
            await this.fetchMessages();
        },

        async fetchMessages() {
            this.loading = true;
            try {
                const response = await fetch('api/get_messages.php');
                const result = await response.json();
                if (result.success) {
                    this.messages = result.data.map(m => ({
                        ...m,
                        rotation: (Math.random() * 6 - 3).toFixed(2) + 'deg' // Random rotation for aesthetic
                    }));
                }
            } catch (error) {
                console.error('Error fetching messages:', error);
            } finally {
                this.loading = false;
            }
        },

        async submitMessage() {
            if (!this.newContent) return;

            const formData = new FormData();
            formData.append('sender', this.newSender || 'Anonymous');
            formData.append('content', this.newContent);
            formData.append('color_scheme', this.newColor);
            formData.append('font_style', this.newFont);

            try {
                const response = await fetch('api/save_message.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    this.formOpen = false;
                    this.newSender = '';
                    this.newContent = '';
                    await this.fetchMessages();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Error saving message:', error);
            }
        },

        openMessage(message) {
            this.selectedMessage = message;
            this.modalOpen = true;
        },

        closeModal() {
            this.modalOpen = false;
            setTimeout(() => { this.selectedMessage = null; }, 400);
        },

        setTheme(theme) {
            this.currentTheme = theme;
            localStorage.setItem('rp_theme', theme);
        },

        setView(view) {
            this.currentView = view;
            localStorage.setItem('rp_view', view);
        },

        closeSplash() {
            this.splashOpen = false;
        },

        openSplash() {
            this.splashOpen = true;
        }
    }));
});
