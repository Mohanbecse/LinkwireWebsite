// Live Chat Widget Functionality
document.addEventListener('DOMContentLoaded', function() {
    // Handle contact page chat widget
    const chatWidget = document.getElementById('chatWidget');
    const liveChatBtn = document.getElementById('liveChatBtn');
    const closeChat = document.getElementById('closeChat');
    const chatInput = document.getElementById('chatInput');
    const sendMessage = document.getElementById('sendMessage');
    const chatMessages = document.getElementById('chatMessages');

    // Handle navbar chat button
    const navbarChatBtn = document.getElementById('navbarChatBtn');

    // Show contact page chat widget
    if (liveChatBtn && chatWidget) {
        liveChatBtn.addEventListener('click', function() {
            chatWidget.style.display = 'flex';
            liveChatBtn.style.display = 'none';
        });
    }

    // Close contact page chat widget
    if (closeChat && chatWidget) {
        closeChat.addEventListener('click', function() {
            chatWidget.style.display = 'none';
            if (liveChatBtn) liveChatBtn.style.display = 'block';
        });
    }

    // Send message function for contact page - now connects to WhatsApp
    function sendChatMessage() {
        if (!chatInput || !chatMessages) return;

        const message = chatInput.value.trim();
        if (message) {
            // Add user message
            addMessage(message, 'user-message', chatMessages);
            chatInput.value = '';

            // Open WhatsApp with the message
            const whatsappNumber = '+8801780567803'; // Replace with your actual WhatsApp number
            const whatsappMessage = encodeURIComponent(`Hello! I contacted you through the website chat: ${message}`);
            const whatsappURL = `https://wa.me/${whatsappNumber}?text=${whatsappMessage}`;

            // Add bot message informing about WhatsApp redirect
            setTimeout(() => {
                addMessage("Thank you for your message! Redirecting you to WhatsApp for live support...", 'bot-message', chatMessages);
                // Redirect to WhatsApp after a short delay
                setTimeout(() => {
                    window.open(whatsappURL, '_blank');
                }, 1000);
            }, 500);
        }
    }

    // Add message to chat
    function addMessage(text, className, container) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${className}`;
        messageDiv.innerHTML = `<div class="message-content">${text}</div>`;
        container.appendChild(messageDiv);
        container.scrollTop = container.scrollHeight;
    }

    // Send message on button click (contact page)
    if (sendMessage) {
        sendMessage.addEventListener('click', sendChatMessage);
    }

    // Send message on Enter key (contact page)
    if (chatInput) {
        chatInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendChatMessage();
            }
        });
    }

    // Floating chat button for navbar (all pages)
    if (navbarChatBtn) {
        const floatingChatBtn = document.createElement('button');
        floatingChatBtn.id = 'floatingChatBtn';
        floatingChatBtn.className = 'btn btn-primary rounded-circle position-fixed';
        floatingChatBtn.style.cssText = 'bottom: 20px; right: 20px; width: 60px; height: 60px; z-index: 1050; box-shadow: 0 4px 8px rgba(0,0,0,0.2);';
        floatingChatBtn.innerHTML = '<i class="fas fa-comments fa-lg"></i>';
        floatingChatBtn.title = 'Live Chat Support';

        // Create floating chat widget
        const floatingChatWidget = document.createElement('div');
        floatingChatWidget.id = 'floatingChatWidget';
        floatingChatWidget.className = 'chat-widget position-fixed';
        floatingChatWidget.style.cssText = 'bottom: 90px; right: 20px; width: 350px; height: 500px; z-index: 1050; display: none;';

        floatingChatWidget.innerHTML = `
            <div class="chat-header">
                <span><i class="fab fa-whatsapp me-1"></i>WhatsApp Chat Support</span>
                <button id="closeFloatingChat" class="btn-close btn-close-white"></button>
            </div>
            <div class="chat-messages" id="floatingChatMessages">
                <div class="message bot-message">
                    <div class="message-content">Hello! How can we help you today? Send a message and we'll connect you via WhatsApp.</div>
                </div>
            </div>
            <div class="chat-input">
                <input type="text" id="floatingChatInput" placeholder="Type your message..." class="form-control">
                <button id="sendFloatingMessage" class="btn btn-success"><i class="fab fa-whatsapp me-1"></i>Send</button>
            </div>
        `;

        document.body.appendChild(floatingChatBtn);
        document.body.appendChild(floatingChatWidget);

        // Floating chat functionality
        floatingChatBtn.addEventListener('click', function() {
            floatingChatWidget.style.display = 'flex';
            floatingChatBtn.style.display = 'none';
        });

        document.getElementById('closeFloatingChat').addEventListener('click', function() {
            floatingChatWidget.style.display = 'none';
            floatingChatBtn.style.display = 'block';
        });

        // Floating chat send functionality - now connects to WhatsApp
        function sendFloatingMessage() {
            const input = document.getElementById('floatingChatInput');
            const messages = document.getElementById('floatingChatMessages');
            const message = input.value.trim();
            if (message) {
                addFloatingMessage(message, 'user-message', messages);
                input.value = '';

                // Open WhatsApp with the message
                const whatsappNumber = '+8801780567803'; // Replace with your actual WhatsApp number
                const whatsappMessage = encodeURIComponent(`Hello! I contacted you through the website chat: ${message}`);
                const whatsappURL = `https://wa.me/${whatsappNumber}?text=${whatsappMessage}`;

                // Add bot message informing about WhatsApp redirect
                setTimeout(() => {
                    addFloatingMessage("Thank you for your message! Opening WhatsApp for live support...", 'bot-message', messages);
                    // Open WhatsApp after a short delay
                    setTimeout(() => {
                        window.open(whatsappURL, '_blank');
                    }, 1000);
                }, 500);
            }
        }

        document.getElementById('sendFloatingMessage').addEventListener('click', sendFloatingMessage);
        document.getElementById('floatingChatInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                sendFloatingMessage();
            }
        });
    }

    function addFloatingMessage(text, className, container) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${className}`;
        messageDiv.innerHTML = `<div class="message-content">${text}</div>`;
        container.appendChild(messageDiv);
        container.scrollTop = container.scrollHeight;
    }
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});

// Form validation enhancement
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            } else {
                // Here you would typically send the form data to your server
                alert('Thank you for your message! We will get back to you soon.');
                form.reset();
                e.preventDefault(); // Prevent actual form submission for demo
            }
            form.classList.add('was-validated');
        });
    });
});
