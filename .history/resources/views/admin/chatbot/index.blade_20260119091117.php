<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="MB-Assistant">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#111827">

    <title>MatchaBoy Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
            /* Mencegah scroll mental di iOS */
            position: fixed;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .chat-container::-webkit-scrollbar {
            width: 4px;
        }

        .chat-container::-webkit-scrollbar-thumb {
            background: #e5e7eb;
            border-radius: 10px;
        }
    </style>
</head>

<body class="antialiased">

    <div class="flex flex-col h-screen max-w-md mx-auto bg-white shadow-2xl relative">
        <div class="bg-gray-900 px-5 py-4 flex items-center gap-4 shadow-lg sticky top-0 z-10 pt-10">
            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center border-2 border-gray-800">
                <i class="fas fa-robot text-white"></i>
            </div>
            <div>
                <h3 class="font-bold text-sm text-white">MatchaBoy Assistant</h3>
                <p class="text-[10px] text-green-400 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span> Online
                </p>
            </div>
        </div>

        <div id="chat-container" class="flex-1 p-5 overflow-y-auto space-y-4 chat-container bg-[#f0f2f5]">
            <div class="flex justify-start">
                <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow-sm text-sm max-w-[85%] text-gray-700">
                    Halo Adit! Mau cek stok apa hari ini?
                    <div class="mt-3 flex flex-wrap gap-2">
                        <button onclick="quickChat('stok matcha')" class="text-[10px] bg-gray-50 border px-2 py-1 rounded-lg hover:bg-green-50">Stok Matcha</button>
                        <button onclick="quickChat('stok cup')" class="text-[10px] bg-gray-50 border px-2 py-1 rounded-lg hover:bg-green-50">Stok Cup</button>
                        <button onclick="quickChat('jualan hari ini')" class="text-[10px] bg-gray-50 border px-2 py-1 rounded-lg hover:bg-green-50">Jualan Hari Ini</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-4 bg-white border-t border-gray-100 pb-8">
            <div class="flex gap-2 items-center bg-gray-100 p-1 rounded-full pl-4">
                <input type="text" id="user-input"
                    class="flex-1 bg-transparent border-none focus:ring-0 text-sm py-2 outline-none"
                    placeholder="Tanya stok atau penjualan..."
                    onkeypress="if(event.key === 'Enter') sendMessage()">
                <button onclick="sendMessage()" class="bg-gray-900 text-white w-10 h-10 rounded-full flex items-center justify-center shadow-md active:scale-90 transition">
                    <i class="fas fa-paper-plane text-xs"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        function quickChat(text) {
            document.getElementById('user-input').value = text;
            sendMessage();
        }

        function sendMessage() {
            const input = document.getElementById('user-input');
            const msg = input.value.trim();
            if (!msg) return;

            appendChat('user', msg);
            input.value = '';

            fetch('/admin/chatbot/ask', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message: msg
                    })
                })
                .then(res => res.json())
                .then(data => {
                    setTimeout(() => appendChat('bot', data.reply), 400);
                });
        }

        function appendChat(role, msg) {
            const container = document.getElementById('chat-container');
            const isUser = role === 'user';

            const html = `
                <div class="flex ${isUser ? 'justify-end' : 'justify-start'} animate-scale-in">
                    <div class="${isUser ? 'bg-gray-900 text-white rounded-tr-none' : 'bg-white text-gray-700 rounded-tl-none'} p-4 rounded-2xl shadow-sm text-sm max-w-[85%] whitespace-pre-line">
                        ${msg}
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            container.scrollTop = container.scrollHeight;
        }
    </script>

    <style>
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-scale-in { animation: scaleIn 0.2s ease-out forwards; }
    </style>
</body>
</html>
