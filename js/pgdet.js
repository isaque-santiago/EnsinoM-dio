const modal = document.getElementById("modalContato");
const contatoBtn = document.getElementById("contatoBtn");

contatoBtn?.addEventListener("click", function(e) {
  e.preventDefault();
  modal.style.display = "flex";
  requestAnimationFrame(() => modal.classList.add("is-open"));
});

function fecharModal() {
  modal.classList.remove("is-open");
  setTimeout(() => { modal.style.display = "none"; }, 250);
}

window.onclick = function(event) {
  if (event.target === modal) {
    modal.style.display = "none";
  }
};

window.addEventListener("keydown", function(event) {
  if (event.key === "Escape") fecharModal();
});

const revealItems = document.querySelectorAll(".reveal");
const revealObserver = new IntersectionObserver((entries, observer) => {
  entries.forEach((entry) => {
    if (!entry.isIntersecting) return;
    entry.target.classList.add("is-visible");
    observer.unobserve(entry.target);
  });
}, { threshold: 0.16 });

revealItems.forEach((item) => revealObserver.observe(item));
