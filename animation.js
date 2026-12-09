// Переключение слайдов с отзывами

document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll(".review-slide");
    const prevButton = document.getElementById("prevReview");
    const nextButton = document.getElementById("nextReview");
    let currentSlide = 0;

    function showSlide(number) {
        slides[currentSlide].classList.remove("active");
        currentSlide = (number + slides.length) % slides.length;
        slides[currentSlide].classList.add("active");
    }

    if (slides.length > 0 && prevButton && nextButton) {
        prevButton.addEventListener("click", function () {
            showSlide(currentSlide - 1);
        });
        nextButton.addEventListener("click", function () {
            showSlide(currentSlide + 1);
        });
    }
});
