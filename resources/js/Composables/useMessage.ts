import { ref } from 'vue';

// State OUTSIDE the function = one shared copy for the whole app
const showMessages = ref(false);
const messageTitle = ref('');
const messageText = ref('');

export function useMessage() {
    const showMessage = (title = '', message = '') => {
        messageTitle.value = title;
        messageText.value = message;
        showMessages.value = true;
    };

    const closeMessage = () => {
        showMessages.value = false;
    };

    return { showMessages, messageTitle, messageText, showMessage, closeMessage };
}
