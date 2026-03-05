// assets/js/main.js
document.addEventListener('DOMContentLoaded', () => {
    const messageInput = document.getElementById('messageInput');
    const sendBtn = document.getElementById('sendBtn');
    const chatMessages = document.getElementById('chatMessages');

    if (sendBtn && messageInput) {
        sendBtn.addEventListener('click', () => {
            const msg = messageInput.value.trim();
            if (msg) {
                // In a real app, this would be an AJAX/Fetch call to api/messages.php
                const msgElement = document.createElement('div');
                msgElement.textContent = msg;
                msgElement.style.background = '#dcf8c6';
                msgElement.style.padding = '8px 12px';
                msgElement.style.borderRadius = '8px';
                msgElement.style.marginBottom = '10px';
                msgElement.style.alignSelf = 'flex-end';
                msgElement.style.maxWidth = '60%';
                
                chatMessages.appendChild(msgElement);
                messageInput.value = '';
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        });

        messageInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') {
                sendBtn.click();
            }
        });
    }
});
