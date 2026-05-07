/* CAROUSEL */
console.log('main.js cargado');
document.addEventListener('DOMContentLoaded', function () {
  const track = document.querySelector('.reviews-carousel__track');
  const slides = document.querySelectorAll('.reviews-carousel__slide');
  const prevButton = document.querySelector('.reviews-carousel__button--prev');
  const nextButton = document.querySelector('.reviews-carousel__button--next');

  let currentSlide = 0;

  function updateCarousel() {
    track.style.transform = `translateX(-${currentSlide * 100}%)`;
  }

  nextButton.addEventListener('click', function () {
    currentSlide++;

    if (currentSlide >= slides.length) {
      currentSlide = 0;
    }

    updateCarousel();
  });

  prevButton.addEventListener('click', function () {
    currentSlide--;

    if (currentSlide < 0) {
      currentSlide = slides.length - 1;
    }

    updateCarousel();
  });
});
