document.addEventListener("DOMContentLoaded", () => {
    filterSelection("all");
    const navToggle = document.querySelector('.nav-toggle');
    const navLinks = document.querySelector('.nav-links');
    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            navLinks.classList.toggle('nav-open');
            navToggle.setAttribute('aria-expanded', String(!expanded));
        });
    }
});

function filterSelection(category) {
    const items = document.querySelectorAll(".filter-item");
    if (!items.length) return;
    items.forEach(item => {
        const itemCategory = item.dataset.category || '';
        const matches = category === "all" || itemCategory === category || item.classList.contains(category);
        item.classList.toggle("hide", !matches);
    });

    document.querySelectorAll(".category-card").forEach(card => {
        card.classList.toggle("active", card.dataset.cat === category);
    });
}

function toggleSubArea(title) {
    const area = document.getElementById('subArea');
    if (!area) return;
    area.classList.remove('d-none');
    const target = document.getElementById('subAreaTitle');
    if (target) target.innerText = title;
    window.scrollTo({
        top: area.offsetTop - 100,
        behavior: 'smooth'
    });
}

if (typeof gsap !== "undefined") {
    gsap.registerPlugin(ScrollTrigger);
    const hero = document.querySelector(".hero-image");
    if (hero) {
        gsap.to(hero, {
            rotation: 360,
            scale: 1.05,
            duration: 2,
            repeat: -1,
            ease: "none",
            scrollTrigger: {
                trigger: hero,
                start: "top bottom",
                end: "bottom top",
                scrub: true,
            }
        });
    }
}
