(function () {
  const html = `
    <div id="petbotBtn" title="Chatear con PetBot">
      <i class="bi bi-robot"></i>
    </div>
    <div id="petbotPanel" class="d-none">
      <div class="petbot-header">
        <div><i class="bi bi-robot"></i> PetBot — Asistente IA</div>
        <button id="petbotClose" class="btn btn-sm text-white"><i class="bi bi-x-lg"></i></button>
      </div>
      <div id="petbotMsgs" class="petbot-msgs">
        <div class="petbot-msg bot">
          ¡Hola! 🐾 Soy PetBot, el asistente de PetCare Connect. ¿En qué puedo ayudarte hoy?
        </div>
      </div>
      <form id="petbotForm" class="petbot-form">
        <input id="petbotInput" type="text" class="form-control" placeholder="Escribe tu pregunta..." autocomplete="off" maxlength="800">
        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i></button>
      </form>
    </div>
  `;
  document.body.insertAdjacentHTML('beforeend', html);

  const btn = document.getElementById('petbotBtn');
  const panel = document.getElementById('petbotPanel');
  const close = document.getElementById('petbotClose');
  const msgs = document.getElementById('petbotMsgs');
  const form = document.getElementById('petbotForm');
  const input = document.getElementById('petbotInput');

  btn.addEventListener('click', () => {
    panel.classList.toggle('d-none');
    if (!panel.classList.contains('d-none')) input.focus();
  });
  close.addEventListener('click', () => panel.classList.add('d-none'));

  function push(text, cls) {
    const div = document.createElement('div');
    div.className = 'petbot-msg ' + cls;
    div.textContent = text;
    msgs.appendChild(div);
    msgs.scrollTop = msgs.scrollHeight;
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    push(text, 'user');
    input.value = '';
    push('...', 'bot typing');
    const typing = msgs.querySelector('.typing');

    try {
      const res = await fetch('chatbot.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ message: text })
      });
      const data = await res.json();
      typing.remove();
      push(data.reply || 'Sin respuesta', 'bot');
    } catch (err) {
      typing.remove();
      push('Error de conexión. Intenta de nuevo.', 'bot');
    }
  });
})();