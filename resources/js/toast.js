export default function toastHandler() {
    return {
        show: false,
        message: '',
        title: '',
        type: '',
        init() {
            if (window.toastData) {
                this.message = window.toastData.message;
                this.type = window.toastData.type;
                this.title = this.getTitle(this.type);
                this.show = true;
                setTimeout(() => {
                    this.show = false;
                }, 5000);
            }
        },

        getTitle(type) {
            switch (type) {
                case 'success':
                    return 'Success!';
                case 'error':
                    return 'Error!';
                case 'info':
                    return 'Info';
                case 'warning':
                    return 'Warning!';
                default:
                    return 'Notice';
            }
        }
    }
};
