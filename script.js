const slidesContainer = document.getElementById("slides");
const dotsContainer = document.getElementById("slideDots");
const nextButton = document.getElementById("nextSlide");
const prevButton = document.getElementById("prevSlide");

if (slidesContainer && dotsContainer && nextButton && prevButton) {
  const slides = Array.from(slidesContainer.querySelectorAll(".slide"));
  let currentIndex = 0;
  let intervalId;

  const renderDots = () => {
    dotsContainer.innerHTML = "";
    slides.forEach((_, index) => {
      const dot = document.createElement("button");
      dot.type = "button";
      dot.setAttribute("aria-label", `Ir para o slide ${index + 1}`);
      if (index === currentIndex) dot.classList.add("is-active");
      dot.addEventListener("click", () => {
        goToSlide(index);
        restartAutoplay();
      });
      dotsContainer.appendChild(dot);
    });
  };

  const goToSlide = (index) => {
    slides[currentIndex].classList.remove("is-active");
    currentIndex = (index + slides.length) % slides.length;
    slides[currentIndex].classList.add("is-active");
    renderDots();
  };

  const nextSlide = () => goToSlide(currentIndex + 1);
  const prevSlide = () => goToSlide(currentIndex - 1);

  const startAutoplay = () => {
    if (slides.length < 2) return;
    intervalId = window.setInterval(nextSlide, 4500);
  };

  const restartAutoplay = () => {
    window.clearInterval(intervalId);
    startAutoplay();
  };

  nextButton.addEventListener("click", () => {
    nextSlide();
    restartAutoplay();
  });

  prevButton.addEventListener("click", () => {
    prevSlide();
    restartAutoplay();
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "ArrowRight") {
      nextSlide();
      restartAutoplay();
    } else if (event.key === "ArrowLeft") {
      prevSlide();
      restartAutoplay();
    }
  });

  // Futuros slides: adicione mais <figure class="slide"><img ...></figure> em #slides.
  renderDots();
  startAutoplay();
}
