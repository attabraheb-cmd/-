import { gsap } from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

// 2. تسجيل ScrollTrigger ليتمكن GSAP من استخدامه
gsap.registerPlugin(ScrollTrigger);

// 3. كود الحركة الخاص بتقليب الصورة مع التمرير (مثالنا السابق)

gsap.to(".hero-image", {
    // تقليب ودوران الصورة
    rotation: 360,
    scale: 1.2,
    
    scrollTrigger: {
        trigger: ".hero-section", // العنصر الحاوي (القسم)
        start: "top top",
        end: "bottom top",
        scrub: true,
    }
});

gsap.to(".hero-text", {
    // حركة النص (التحرك للأعلى والاختفاء)
    y: -200,
    opacity: 0,
    
    scrollTrigger: {
        trigger: ".hero-section",
        start: "top top",
        end: "center top", 
        scrub: true,
    }
});
function filterSelection(c) {
  var x, i;
  x = document.getElementsByClassName("filter-item");
  if (c == "all") c = "";
  for (i = 0; i < x.length; i++) {
    x[i].style.display = "none"; // إخفاء الكل
    if (x[i].className.indexOf(c) > -1) {
      x[i].style.display = "block"; // إظهار المختار فقط
    }
  }
}