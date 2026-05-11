@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto h-[85vh] flex flex-col bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
    <div class="bg-gray-900 p-5 flex items-center gap-4 text-white">
        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center shadow-lg">
            <i class="fas fa-robot text-lg"></i>
        </div>
        <div>
            <h3 class="font-bold text-sm">MatchaBoy Assistant</h3>
            <p class="text-[10px] text-green-400 flex items-center gap-1">
                <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span> Online
            </p>
        </div>
    </div>

    <div id="chat-container" class="flex-1 p-6 overflow-y-auto bg-gray-50/50 space-y-4 flex flex-col">
        <div class="flex justify-start">
            <div class="bg-white p-4 rounded-2xl rounded-tl-none shadow-sm text-sm border border-gray-100 max-w-[85%] text-gray-700 leading-relaxed">
                Halo Adit! Ada yang bisa saya bantu cek dari data MatchaBoy hari ini?
                <div class="mt-2 flex flex-wrap gap-2">
                    <button onclick="quickChat('Stok Matcha')" class="text-[10px] bg-gray-100 hover:bg-green-100 px-2 py-1 rounded-md transition-colors border">Cek Stok Matcha</button>
                    <button onclick="quickChat('Penjualan hari ini')" class="text-[10px] bg-gray-100 hover:bg-green-100 px-2 py-1 rounded-md transition-colors border">Penjualan Hari Ini</button>
                </div>
            </div>
        </div>
    </div>

    <div class="p-4 bg-white border-t border-gray-100">
        <div class="flex gap-3 bg-gray-100 p-2 rounded-2xl">
            <input type="text" id="user-input"
                class="flex-1 bg-transparent border-none focus:ring-0 text-sm px-3 py-2 outline-none"
                placeholder="Tanya stok atau penjualan..."
                onkeypress="if(event.key === 'Enter') sendMessage()">
            <button onclick="sendMessage()" class="bg-gray-900 text-white w-10 h-10 rounded-xl flex items-center justify-center hover:bg-gray-800 transition-all active:scale-95 shadow-md">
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
    if(!msg) return;

    // Tambah chat user ke layar
    appendChat('user', msg);
    input.value = '';

    // Kirim ke Backend via AJAX
    fetch('/admin/chatbot/ask', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message: msg })
    })
    .then(res => res.json())
    .then(data => {
        // Tambahkan delay sedikit biar berasa bot lagi "mengetik"
        setTimeout(() => {
            appendChat('bot', data.reply);
        }, 500);
    });
}

function appendChat(role, msg) {
    const container = document.getElementById('chat-container');
    const align = role === 'user' ? 'justify-end' : 'justify-start';
    const bubbleStyle = role === 'user'
        ? 'bg-gray-900 text-white rounded-tr-none'
        : 'bg-white text-gray-700 border border-gray-100 rounded-tl-none';

    const chatHtml = `
        <div class="flex ${align} animate-fade-in">
            <div class="${bubbleStyle} p-4 rounded-2xl shadow-sm text-sm max-w-[85%] leading-relaxed">
                ${msg}
            </div>
        </div>
    `;

    container.insertAdjacentHTML('beforeend', chatHtml);
    container.scrollTop = container.scrollHeight;
}
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeIn 0.3s ease-out forwards;
    }
</style>
@endsection
