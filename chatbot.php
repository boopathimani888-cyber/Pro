<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userName = $_SESSION['name'];
$initial = strtoupper($userName[0]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Healthcare Chatbot</title>
</head>
<body style="margin:0; font-family:Segoe UI; height:100vh; background:#f3f4f6;">

<div style="display:flex; height:100vh;">

    <!-- SIDEBAR -->
    <div style="width:260px; background:#1f2937; color:white; display:flex; flex-direction:column; padding:20px;">
        <h2 style="margin:0 0 20px 0;">🩺 HealthBot</h2>

        <button onclick="newChat()" style="
            padding:12px;
            margin-bottom:10px;
            background:#4f46e5;
            border:none;
            border-radius:10px;
            color:white;
            cursor:pointer;
        ">➕ New Chat</button>

        <button onclick="showHistory()" style="
            padding:12px;
            margin-bottom:10px;
            background:#374151;
            border:none;
            border-radius:10px;
            color:white;
            cursor:pointer;
        ">🕒 History</button>

        <div style="flex:1;"></div>

        <!-- USER PROFILE -->
        <div style="
            display:flex;
            align-items:center;
            padding:12px;
            background:#111827;
            border-radius:12px;
            margin-bottom:10px;
        ">
            <div style="
                width:40px;
                height:40px;
                border-radius:50%;
                background:#4f46e5;
                display:flex;
                align-items:center;
                justify-content:center;
                font-weight:bold;
                margin-right:10px;
            "><?php echo $initial; ?></div>

            <div>
                <div style="font-size:14px;"><?php echo htmlspecialchars($userName); ?></div>
                <small style="color:#9ca3af;">Online</small>
            </div>
        </div>

        <a href="logout.php" style="
            padding:12px;
            background:#ef4444;
            border-radius:10px;
            color:white;
            text-align:center;
            text-decoration:none;
        ">🚪 Logout</a>
    </div>

    <!-- CHAT AREA -->
    <div style="flex:1; display:flex; flex-direction:column; background:white;">
        
        <!-- HEADER -->
        <div style="padding:15px; border-bottom:1px solid #ddd;">
            <strong>Healthcare Chatbot</strong><br>
            <small>Ask health-related questions</small>
        </div>

        <!-- CHAT BOX -->
        <div id="chatBox" style="flex:1; padding:20px; overflow-y:auto; background:#f3f4f6;">
            <div style="
                background:#e0e7ff;
                padding:12px;
                border-radius:12px;
                max-width:70%;
                white-space:pre-wrap;
                word-wrap:break-word;
            ">
                👋 Hello <?php echo htmlspecialchars($userName); ?>, how can I help you?
            </div>
        </div>

        <!-- INPUT -->
        <form onsubmit="sendMessage(event)" style="display:flex; padding:15px; border-top:1px solid #ddd;">
            <input type="text" id="userInput" placeholder="Type your message..." required
                style="flex:1; padding:12px; border-radius:20px; border:1px solid #ccc;">
            <button type="submit" style="
                margin-left:10px;
                padding:12px 20px;
                border:none;
                border-radius:50%;
                background:#4f46e5;
                color:white;
                cursor:pointer;
            ">➤</button>
        </form>

    </div>
</div>

<script>
function sendMessage(e) {
    e.preventDefault();
    const input = document.getElementById("userInput");
    const chatBox = document.getElementById("chatBox");
    const msg = input.value;

    // Add user message
    chatBox.innerHTML += `<div style="text-align:right; margin-bottom:10px;">
        <span style="
            background:#4f46e5;
            color:white;
            padding:10px 14px;
            border-radius:15px 15px 0 15px;
            white-space:pre-wrap;
            word-wrap:break-word;
            max-width:70%;
            display:inline-block;
        ">${msg}</span>
    </div>`;
    input.value = "";

    // Send message to backend
    fetch("chat_backend.php", {
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"message="+encodeURIComponent(msg)
    })
    .then(res => res.json())
    .then(data => {
        chatBox.innerHTML += `<div style="margin-bottom:10px;">
            <span style="
                background:#e5e7eb;
                padding:10px 14px;
                border-radius:15px;
                white-space:pre-wrap;
                word-wrap:break-word;
                max-width:70%;
                display:inline-block;
            ">${data.reply}</span>
        </div>`;
        chatBox.scrollTop = chatBox.scrollHeight;
    });
}

function newChat() {
    document.getElementById("chatBox").innerHTML = `<div style="
        background:#e0e7ff;
        padding:12px;
        border-radius:12px;
        max-width:70%;
        white-space:pre-wrap;
        word-wrap:break-word;
    ">🆕 New chat started</div>`;
}

function showHistory() {
    const chatBox = document.getElementById("chatBox");
    chatBox.innerHTML = "<p>Loading history...</p>";

    fetch("get_history.php")
    .then(res => res.json())
    .then(data => {
        chatBox.innerHTML = "";
        if (data.length === 0) {
            chatBox.innerHTML = "<p>No previous chats found.</p>";
            return;
        }

        let currentDate = '';
        data.forEach(chat => {
            const chatDate = chat.created_at.split(' ')[0];
            if (chatDate !== currentDate) {
                currentDate = chatDate;
                chatBox.innerHTML += `<h4 style="color:#6b7280;">Date: ${currentDate}</h4>`;
            }

            if (chat.sender === 'user') {
                chatBox.innerHTML += `<div style="text-align:right; margin-bottom:10px;">
                    <span style="
                        background:#4f46e5;
                        color:white;
                        padding:10px 14px;
                        border-radius:15px 15px 0 15px;
                        white-space:pre-wrap;
                        word-wrap:break-word;
                        max-width:70%;
                        display:inline-block;
                    ">${chat.message}</span>
                </div>`;
            } else {
                chatBox.innerHTML += `<div style="margin-bottom:10px;">
                    <span style="
                        background:#e5e7eb;
                        padding:10px 14px;
                        border-radius:15px;
                        white-space:pre-wrap;
                        word-wrap:break-word;
                        max-width:70%;
                        display:inline-block;
                    ">${chat.message}</span>
                </div>`;
            }
        });

        chatBox.scrollTop = chatBox.scrollHeight;
    });
}
</script>

</body>
</html>
