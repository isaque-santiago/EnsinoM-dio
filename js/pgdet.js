// Abrir o modal ao clicar no link "Contato"
const modal = document.getElementById("modalContato");
const contatoBtn = document.getElementById("contatoBtn");

contatoBtn.addEventListener("click", function(e) {
  e.preventDefault();
  modal.style.display = "flex";
});

// Fechar o modal ao clicar no botão de fechar
function fecharModal() {
  modal.style.display = "none";
}

// Fechar o modal ao clicar fora dele
window.onclick = function(event) {
  if (event.target === modal) {
    modal.style.display = "none";
  }
};
