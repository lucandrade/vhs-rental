import './bootstrap';

document.addEventListener('DOMContentLoaded', function () {
    const toggleBtn = document.getElementById('chat-toggle');
    const closeBtn = document.getElementById('chat-close');
    const chatWindow = document.getElementById('chat-window');
    const chatHistory = document.getElementById('chat-history');
    const chatInput = document.getElementById('chat-input');
    const sendBtn = document.getElementById('chat-send');
    const loadingIndicator = document.getElementById('chat-loading');
    const chatbotModal = new bootstrap.Modal(document.getElementById('chatbotModal'));
    const chatbotModalBody = document.getElementById('chatbotModalBody');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    toggleBtn.addEventListener('click', () => {
        const closed = chatWindow.classList.contains('d-none');
        chatWindow.classList.toggle('d-none');
        closed && chatInput.focus();
    });
    closeBtn.addEventListener('click', () => chatWindow.classList.add('d-none'));

    function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;

        appendMessage(message, 'user');
        chatInput.value = '';
        loadingIndicator.classList.remove('d-none');
        chatHistory.scrollTop = chatHistory.scrollHeight;

        fetch('/chatbot', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ prompt: message })
        })
        .then(response => response.json())
        .then(data => {
            loadingIndicator.classList.add('d-none');
            appendMessage(data.text, 'bot', data.actions);
        })
        .catch(error => {
            console.error('Error:', error);
            loadingIndicator.classList.add('d-none');
            appendMessage('Oops, something went wrong connecting to the server.', 'bot');
        });
    }

    function appendMessage(text, sender, actions = []) {
        const msgDiv = document.createElement('div');
        msgDiv.className = `chat-message ${sender}-message mb-3`;
        
        const isUser = sender === 'user';
        const innerClass = isUser 
            ? 'p-2 rounded bg-primary text-white d-inline-block float-end' 
            : 'p-2 rounded bg-light text-dark d-inline-block float-start';
        
        const hasModalAction = actions.find(a => a.type === 'ShowContent');
        const redirectActions = actions.filter(a => a.type === 'RedirectUser');
        const bubbleDiv = document.createElement('div');

        if (!hasModalAction) {
            bubbleDiv.className = innerClass;
            bubbleDiv.textContent = text;
        }

        if (actions && actions.length > 0) {
            const actionsContainer = document.createElement('div');
            actionsContainer.className = 'mt-2 d-flex flex-wrap gap-2';
            
            actions.forEach(action => {
                if (action.type === 'ShowContent') {
                    openModal(action);
                    return;
                } else if (action.type === 'RedirectUser' && action.data.length && redirectActions.length === 1) {
                    window.location.href = action.data;
                    return;
                }

                const btn = document.createElement('button');
                btn.className = 'btn btn-sm btn-outline-primary';
                btn.textContent = action.label;
                
                btn.onclick = () => handleAction(action, btn);
                actionsContainer.appendChild(btn);
            });
            
            bubbleDiv.appendChild(actionsContainer);
        }

        msgDiv.appendChild(bubbleDiv);
        
        const clearfix = document.createElement('div');
        clearfix.className = 'clearfix';
        msgDiv.appendChild(clearfix);
        
        chatHistory.appendChild(msgDiv);
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    function openModal(action) {
        chatbotModalBody.innerHTML = action.data;
        chatbotModal.show();
    }

    function handleAction(action, clickedButton) {
        if (action.type === 'RedirectUser' && action.data.length) {
            window.location.href = action.data;
            return;
        }

        if (action.type !== 'CallFunction') {
            return;
        }

        clickedButton.disabled = true;
        clickedButton.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>`;
        loadingIndicator.classList.remove('d-none');

        fetch('/chatbot/call-function', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(action.data)
        })
        .then(response => response.json())
        .then(data => {
            loadingIndicator.classList.add('d-none');
            clickedButton.disabled = false;
            clickedButton.textContent = action.label;
            
            if (data.text) {
                appendMessage(data.text, 'bot', data.actions);
            }
        })
        .catch(error => {
            console.error('Action Error:', error);
            loadingIndicator.classList.add('d-none');
            clickedButton.disabled = false;
            clickedButton.textContent = action.label;
        });
    }

    sendBtn.addEventListener('click', sendMessage);
    chatInput.addEventListener('keypress', function (e) {
        if (e.key === 'Enter') sendMessage();
    });
});
