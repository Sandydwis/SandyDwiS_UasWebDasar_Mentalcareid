const reveals = document.querySelectorAll(".reveal");

const scrollReveal = () => {
  reveals.forEach(el => {
    const top = el.getBoundingClientRect().top;
    const windowHeight = window.innerHeight;
    if (top < windowHeight - 50) {
      el.classList.add("active");
    }
  });
};

window.addEventListener("scroll", scrollReveal);
// Jalankan sekali saat load pertama
window.addEventListener("load", scrollReveal);