function preguntar() {
  event.preventDefault();

  let input = document.getElementById("chat-input");
  let preguntaTexto = input.value;

  let chat = document.getElementById("chat-log");
  chat.innerText = preguntaTexto + "\n";

  fetch("enviar.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "pregunta=" + encodeURIComponent(preguntaTexto)
  })
  .then(res => res.text())
  .then(dato => {
    chat.innerText = dato + "\n";
    input.value = "";
  });
}
