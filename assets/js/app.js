async function sendMessage() {
    const input = document.getElementById("message");
    const msg = input.value.trim();
    if (!msg) return;

    // Affiche le message utilisateur
    const chatBox = document.getElementById("chat");
    chatBox.innerHTML += `<div class="message user"><b>Toi:</b> ${msg}</div>`;
    input.value = "";
    chatBox.scrollTop = chatBox.scrollHeight;

    // Envoi au PHP
    const response = await fetch("chatbot.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "message=" + encodeURIComponent(msg)
    });

    const data = await response.json();

    // Affiche la réponse du bot
    chatBox.innerHTML += `<div class="message bot"><b>Bot:</b> ${data.reply}</div>`;
    chatBox.scrollTop = chatBox.scrollHeight;
}
