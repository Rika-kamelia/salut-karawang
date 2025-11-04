<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>Tanya SALUT - Chatbot UT Karawang</title>

  <!-- Font bubble -->
  <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      font-family: 'Baloo 2', cursive;
      height: 100vh;
      background-color: #e8f1ff;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
    }

    .main-section {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0;
      width: 100%;
      height: 100%;
      position: relative;
    }

    .chat-container {
      background: #ffffff;
      border-radius: 25px;
      border: 3px solid #0055A4;
      width: 100%;
      max-width: 480px;
      height: 80vh;
      display: flex;
      flex-direction: column;
      box-shadow: 0 0 40px rgba(0, 85, 164, 0.25);
      z-index: 2;
    }

    .chat-header {
      background: #0055A4;
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 1.5rem;
      font-weight: 700;
      border-top-left-radius: 22px;
      border-top-right-radius: 22px;
    }

    .chat-messages {
      flex: 1;
      padding: 15px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 10px;
      background: #f8fbff;
    }

    .message {
      max-width: 75%;
      padding: 12px 18px;
      border-radius: 20px;
      line-height: 1.4;
      font-size: 1.05rem;
      animation: fadeIn 0.3s ease;
    }
    

    .user {
      align-self: flex-end;
      background: #FFD200;
      color: #333;
      font-weight: 600;
    }

    .bot {
      align-self: flex-start;
      background: #0055A4;
      color: #fff;
    }

    .chat-input {
      display: flex;
      border-top: 2px solid #0055A4;
    }

    .chat-input input {
      flex: 1;
      padding: 15px;
      border: none;
      outline: none;
      font-size: 1rem;
      font-family: 'Baloo 2', cursive;
    }

    .chat-input button {
      background: #0055A4;
      color: white;
      border: none;
      padding: 15px 25px;
      cursor: pointer;
      font-weight: 700;
      font-family: 'Baloo 2', cursive;
      transition: 0.3s ease;
    }

    .chat-input button:hover {
      background: #FFD200;
      color: #0055A4;
    }

    /* Foto kiri & kanan */
    .chat-left, .chat-right {
      position: absolute;
      bottom: 0;
      height: 85%;
      z-index: 1;
      pointer-events: none;
      user-select: none;
    }

    .chat-left {
      left: 10%;
    }

    .chat-right {
      right: 10%;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(5px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Responsif */
    @media (max-width: 768px) {
      .chat-left, .chat-right {
        display: none;
      }

      .chat-container {
        width: 90%;
        height: 85vh;
      }
    }
  </style>
</head>

<body>
  <div class="main-section">
    <img src="{{ asset('image/6.png') }}" alt="Mahasiswa bertanya" class="chat-left">

    <div class="chat-container">
      <div class="chat-header">🤖 Tanya SALUT Karawang</div>
      <div class="chat-messages" id="chat-messages">
        <div class="message bot">Halo! 👋 Saya bot ceria dari SALUT Karawang. Ada yang bisa saya bantu hari ini?</div>
      </div>
      <div class="chat-input">
        <input type="text" id="user-input" placeholder="Ketik pesan Anda di sini..." />
        <button onclick="sendMessage()">Kirim</button>
      </div>
    </div>

    <img src="{{ asset('image/7.png') }}" alt="Mahasiswa menjawab" class="chat-right">
  </div>

  <script>
  const chatBox = document.querySelector("#chat-messages");
  const input = document.querySelector("#user-input");
  const sendBtn = document.querySelector("button");

  sendBtn.addEventListener("click", sendMessage);
  input.addEventListener("keypress", function (e) {
    if (e.key === "Enter") sendMessage();
  });

  async function sendMessage() {
    const msg = input.value.trim();
    if (!msg) return;

    const userMsg = document.createElement("div");
    userMsg.classList.add("message", "user");
    userMsg.textContent = msg;
    chatBox.appendChild(userMsg);
    chatBox.scrollTop = chatBox.scrollHeight;
    input.value = "";

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    try {
      const response = await fetch("{{ route('chatbot.reply') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": token,
        },
        body: JSON.stringify({ message: msg }),
      });

      if (!response.ok) {
        throw new Error(`Server returned ${response.status}`);
      }

      const data = await response.json();

      const botMsg = document.createElement("div");
      botMsg.classList.add("message", "bot");
      let replyHTML = data.reply
        .replace(/&lt;/g, "<")
        .replace(/&gt;/g, ">")
        .replace(/\\n/g, "<br>"); // kalau ada \n dari database
      botMsg.innerHTML = replyHTML || "⚠️ Tidak ada balasan dari server.";
      chatBox.appendChild(botMsg);
      chatBox.scrollTop = chatBox.scrollHeight;
    } catch (error) {
      console.error("Chatbot error:", error);
      const botMsg = document.createElement("div");
      botMsg.classList.add("message", "bot");
      botMsg.textContent = "⚠️ Maaf, ada kesalahan koneksi ke server.";
      chatBox.appendChild(botMsg);
    }
  }
</script>

</body>
</html>
