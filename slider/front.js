document.addEventListener("DOMContentLoaded", () => {
    const sliders = document.querySelectorAll(".slider");

    sliders.forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll(".slider__image"));
        const prevBtn = slider.querySelector(".slider__arrow--prev");
        const nextBtn = slider.querySelector(".slider__arrow--next");

        if (!slides.length || !prevBtn || !nextBtn) return;

        let current = slides.findIndex(slide =>
            slide.classList.contains("slider__image--active")
        );

        if (current === -1) current = 0;

        function showSlide(index) {
            slides[current].classList.remove("slider__image--active");
            current = (index + slides.length) % slides.length;
            slides[current].classList.add("slider__image--active");
        }

        prevBtn.addEventListener("click", () => showSlide(current - 1));
        nextBtn.addEventListener("click", () => showSlide(current + 1));
    });
});
