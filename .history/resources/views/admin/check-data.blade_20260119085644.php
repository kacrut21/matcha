<div class="flex flex-col h-[80vh] bg-gray-50 rounded-3xl overflow-hidden border">
    <div id="chat-container" class="flex-1 p-4 overflow-y-auto space-y-4">
        <div class="flex justify-start">
            <div class="bg-white p-3 rounded-2xl shadow-sm text-sm border">
                Halo Adit! Ada yang bisa saya bantu cek dari data MatchaBoy hari ini?
            </div>
        </div>
    </div>

    <div class="p-4 bg-white border-t">
        <div class="flex gap-2">
            <input type="text" id="user-input" class="flex-1 bg-gray-100 rounded-2xl px-4 py-3 outline-none" placeholder="Tanya stok atau penjualan...">
            <button onclick="sendMessage()" class="bg-gray-900 text-white px-6 rounded-2xl font-bold">Kirim</button>
        </div>
    </div>
</div>

<script>
function sendMessage() {
    let msg = document.getElementById('user-input').value;
    if(!msg) return;

    // Tambah chat user ke layar
    appendChat('user', msg);
    document.getElementById('user-input').value = '';

    // Kirim ke Backend
    fetch('/admin/chatbot/ask', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ message: msg })
    })
    .then(res => res.json())
    .then(data => appendChat('bot', data.reply));
}

function appendChat(role, msg) {
    let container = document.getElementById('chat-container');
    let align = role === 'user' ? 'justify-end' : 'justify-start';
    let color = role === 'user' ? 'bg-green-600 text-white' : 'bg-white border';

    container.innerHTML += `
        <div class="flex ${align}">
            <div class="${color} p-3 rounded-2xl shadow-sm text-sm max-w-[80%]">
                ${msg}
            </div>
        </div>
    `;
    container.scrollTop = container.scrollHeight;
}
</script>
