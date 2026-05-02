const form = document.getElementById('ollama_form');
const input = form.querySelector('.ollama_input');
const responseEl = document.querySelector('.ollama_response');

form.addEventListener('submit', function(e) {
  e.preventDefault();

  const question = input.value.trim();
  if (!question) {
    responseEl.textContent = "Digite algo antes de enviar!";
    return;
  }

  responseEl.textContent = "Ollama está pensando...";

  fetch('tde.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ question })
  })
  .then(res => res.json())
  .then(data => {
    responseEl.textContent = data.response;
  })
  .catch(err => {
    console.error(err);
    responseEl.textContent = "Erro ao se comunicar com o servidor.";
  });

  input.value = ''; // limpa o input
});