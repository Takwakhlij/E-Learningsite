

const questions = document.querySelectorAll(".faq-question");

questions.forEach((btn) => {
  btn.addEventListener("click", () => {
    const answer = btn.nextElementSibling;
    const icon = btn.querySelector(".icon");

    const isVisible = answer.style.display === "block";

    // Fermer toutes les réponses
    document.querySelectorAll(".faq-answer").forEach((a) => a.style.display = "none");
    document.querySelectorAll(".icon").forEach((i) => i.textContent = "+");

    // Si ce n'était pas déjà ouvert, on l'ouvre
    if (!isVisible) {
      answer.style.display = "block";
      icon.textContent = "−";
    }
  });
});

const track = document.querySelector('.sections');
const sections = document.querySelectorAll('.section');
let index = 0;

function moveCarousel() {
  index++;
  if (index > sections.length - 3) {
    index = 0; // Retour au début
  }
  const moveAmount = -(index * (100 / 3));
  track.style.transform = `translateX(${moveAmount}%)`;
}

// Lance l'animation toutes les 3 secondes
setInterval(moveCarousel, 3000);
/*--------------------------------------------------------------------js cours--------------------------------------------------*/






