<style>
#chat-bot {
  position: fixed;
  bottom: 20px;
  right: 20px;
  width: 280px;
  background: white;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  padding: 15px;
  z-index: 9999;
  font-family: sans-serif;
}

#chat-bot h4 {
  margin-top: 0;
  margin-bottom: 10px;
  font-size: 16px;
  color: #333;
}

#userQuestion {
  width: 100%;
  height: 60px;
  padding: 8px;
  resize: none;
  border-radius: 6px;
  border: 1px solid #ccc;
}

#askBtn {
  background-color: #007bff;
  color: white;
  border: none;
  margin-top: 10px;
  padding: 6px 12px;
  border-radius: 5px;
  cursor: pointer;
  float: right;
}

#botResponse {
  margin-top: 10px;
  font-size: 14px;
  color: #444;
}
</style>

<div id="chat-bot">
  <h4>🤖 Need Help?</h4>
  <textarea id="userQuestion" placeholder="Ask something like 'How to report lost item?'"></textarea>
  <button id="askBtn" onclick="askBot()">Ask</button>
  <div id="botResponse"></div>
</div>

<script>
function askBot() {
    const question = document.getElementById('userQuestion').value;
    fetch('help_bot.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'question=' + encodeURIComponent(question)
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('botResponse').innerText = data.response;
    })
    .catch(err => {
        document.getElementById('botResponse').innerText = "Sorry, I couldn't respond.";
    });
}
</script>
