document.addEventListener("DOMContentLoaded", function () {

  document.querySelectorAll(".testimonial-slider").forEach(slider => {

    const track = slider.querySelector(".testimonial-track");
    const slides = slider.querySelectorAll(".testimonial-card");
    const prevBtn = slider.querySelector(".prev");
    const nextBtn = slider.querySelector(".next");

    const margin = 20;
    const slideCount = slides.length;
    let index = 1;
    let isAnimating = false;
    let autoplayTimer;

    let slideWidth = slider.offsetWidth;

    /* ===== CLONE SLIDES ===== */
    const firstClone = slides[0].cloneNode(true);
    const lastClone = slides[slideCount - 1].cloneNode(true);

    track.appendChild(firstClone);
    track.insertBefore(lastClone, slides[0]);

    const allSlides = track.children;

    function setPosition(transition = true) {
      if (transition) {
        track.style.transition = "transform 0.6s ease";
      } else {
        track.style.transition = "none";
      }

      track.style.transform =
        `translateX(-${index * (slideWidth + margin)}px)`;
    }

    setPosition(false);

    /* ===== TRANSITION END (LOOP FIX) ===== */
    track.addEventListener("transitionend", () => {
      isAnimating = false;

      if (index >= slideCount + 1) {
        index = 1;
        setPosition(false);
      }

      if (index <= 0) {
        index = slideCount;
        setPosition(false);
      }
    });

    /* ===== NAV BUTTONS (SAFE) ===== */
    nextBtn.addEventListener("click", () => {
      if (isAnimating) return;
      isAnimating = true;
      index++;
      setPosition();
    });

    prevBtn.addEventListener("click", () => {
      if (isAnimating) return;
      isAnimating = true;
      index--;
      setPosition();
    });

    /* ===== AUTOPLAY ===== */
    function startAutoplay() {
      autoplayTimer = setInterval(() => {
        if (isAnimating) return;
        isAnimating = true;
        index++;
        setPosition();
      }, 5000);
    }

    function stopAutoplay() {
      clearInterval(autoplayTimer);
    }

    startAutoplay();

    slider.addEventListener("mouseenter", stopAutoplay);
    slider.addEventListener("mouseleave", startAutoplay);

    /* ===== RESPONSIVE FIX ===== */
    window.addEventListener("resize", () => {
      slideWidth = slider.offsetWidth;
      setPosition(false);
    });

  });

});
