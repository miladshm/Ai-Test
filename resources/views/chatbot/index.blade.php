@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white p-6">
                <h1 class="text-2xl font-bold">Product Assistant Chatbot</h1>
                <p class="text-blue-100 mt-2">Ask me anything about our products!</p>
            </div>
            
            <div class="p-6">
                <!-- Language Selector -->
                <div class="mb-4">
                    <label for="language" class="block text-sm font-medium text-gray-700 mb-2">
                        Language:
                    </label>
                    <select id="language" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="en">English</option>
                        <option value="es">Español</option>
                        <option value="fr">Français</option>
                        <option value="de">Deutsch</option>
                        <option value="fa">فارسی</option>
                    </select>
                </div>

                <!-- Chat Container -->
                <div id="chatContainer" class="bg-gray-50 rounded-lg p-4 h-96 overflow-y-auto mb-4 border">
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="flex-shrink-0 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"></path>
                                    <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <div class="bg-white rounded-lg p-3 shadow">
                                    <p class="text-sm text-gray-800">Hello! I'm your product assistant. You can ask me questions like:</p>
                                    <ul class="text-sm text-gray-600 mt-2 space-y-1">
                                        <li>• "What products do you have under $50?"</li>
                                        <li>• "Show me electronics products"</li>
                                        <li>• "What's the most expensive item?"</li>
                                        <li>• "Do you have any products with warranty?"</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Input Form -->
                <form id="chatForm" class="space-y-4">
                    <div class="flex space-x-4">
                        <input 
                            type="text" 
                            id="messageInput"
                            name="message"
                            placeholder="Type your question here..."
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required
                        >
                        <button 
                            type="submit"
                            id="sendButton"
                            class="px-6 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                        >
                            <span id="buttonText">Send</span>
                            <span id="loadingText" class="hidden">Thinking...</span>
                        </button>
                    </div>
                </form>

                <!-- Quick Actions -->
                <div class="mt-6">
                    <p class="text-sm text-gray-600 mb-3">Quick questions:</p>
                    <div class="flex flex-wrap gap-2">
                        <button class="quick-question px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-sm hover:bg-gray-300 transition-colors" data-question="What are your most popular products?">
                            Popular products
                        </button>
                        <button class="quick-question px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-sm hover:bg-gray-300 transition-colors" data-question="What products are under $100?">
                            Under $100
                        </button>
                        <button class="quick-question px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-sm hover:bg-gray-300 transition-colors" data-question="Show me electronics">
                            Electronics
                        </button>
                        <button class="quick-question px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-sm hover:bg-gray-300 transition-colors" data-question="What's your price range?">
                            Price range
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.chat-message {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.typing-indicator {
    display: inline-flex;
    align-items: center;
    padding: 8px 12px;
    background: #e5e7eb;
    border-radius: 8px;
}

.typing-indicator span {
    height: 8px;
    width: 8px;
    background: #6b7280;
    border-radius: 50%;
    display: inline-block;
    margin: 0 2px;
    animation: typing 1.4s infinite;
}

.typing-indicator span:nth-child(2) {
    animation-delay: 0.2s;
}

.typing-indicator span:nth-child(3) {
    animation-delay: 0.4s;
}

@keyframes typing {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-10px); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const chatForm = document.getElementById('chatForm');
    const messageInput = document.getElementById('messageInput');
    const chatContainer = document.getElementById('chatContainer').querySelector('.space-y-4');
    const sendButton = document.getElementById('sendButton');
    const buttonText = document.getElementById('buttonText');
    const loadingText = document.getElementById('loadingText');
    const languageSelect = document.getElementById('language');
    
    // Quick question buttons
    document.querySelectorAll('.quick-question').forEach(button => {
        button.addEventListener('click', function() {
            messageInput.value = this.dataset.question;
            chatForm.dispatchEvent(new Event('submit'));
        });
    });

    chatForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const message = messageInput.value.trim();
        if (!message) return;

        // Add user message
        addMessage(message, 'user');
        
        // Clear input and show loading
        messageInput.value = '';
        setLoading(true);
        
        try {
            const response = await fetch('/chatbot/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    message: message,
                    language: languageSelect.value
                })
            });

            if (!response.ok) {
                throw new Error('Network response was not ok');
            }

            const data = await response.json();
            addMessage(data.response, 'bot');
        } catch (error) {
            console.error('Error:', error);
            addMessage('Sorry, I encountered an error. Please try again.', 'bot');
        } finally {
            setLoading(false);
        }
    });

    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'flex items-start space-x-3 chat-message';
        
        if (sender === 'user') {
            messageDiv.innerHTML = `
                <div class="flex-shrink-0 w-8 h-8 bg-gray-400 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <div class="bg-blue-500 text-white rounded-lg p-3 shadow">
                        <p class="text-sm">${escapeHtml(text)}</p>
                    </div>
                </div>
            `;
            messageDiv.classList.add('flex-row-reverse', 'space-x-reverse');
        } else {
            messageDiv.innerHTML = `
                <div class="flex-shrink-0 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"></path>
                        <path d="M15 7v2a4 4 0 01-4 4H9.828l-1.766 1.767c.28.149.599.233.938.233h2l3 3v-3h2a2 2 0 002-2V9a2 2 0 00-2-2h-1z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <div class="bg-white rounded-lg p-3 shadow">
                        <p class="text-sm text-gray-800">${text}</p>
                    </div>
                </div>
            `;
        }
        
        chatContainer.appendChild(messageDiv);
        chatContainer.scrollTop = chatContainer.scrollHeight;
    }

    function setLoading(isLoading) {
        sendButton.disabled = isLoading;
        if (isLoading) {
            buttonText.classList.add('hidden');
            loadingText.classList.remove('hidden');
        } else {
            buttonText.classList.remove('hidden');
            loadingText.classList.add('hidden');
        }
    }

    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
});
</script>
@endsection
