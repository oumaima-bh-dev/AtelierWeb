(function(){
    const selectors = [
        ".hero-content",
        ".hero-image",
        ".section-title",
        ".atelier-card",
        ".stats .stat-box",
        "footer .footer-title",
        "footer .footer-text",
        ".reservation-container",
        ".left-side",
        ".right-side",
        ".login-box",
        ".glass-box",
        ".category",
        ".description",
        ".info-box",
        ".page-title",
        ".subtitle",
        ".stat-card",
        ".table-box"
    ];

    const effectForElement = function(element){
        if(element.matches(".hero-image, .left-side")){
            return "fade-right";
        }

        if(element.matches(".hero-content, .right-side")){
            return "fade-left";
        }

        if(element.matches(".atelier-card, .stat-card, .info-box, .login-box, .glass-box, .reservation-container")){
            return "zoom";
        }

        return "fade-up";
    };

    const setupScrollAnimations = function(){
        const elements = Array.from(document.querySelectorAll(selectors.join(",")));

        elements.forEach(function(element, index){
            if(element.classList.contains("scroll-animate")){
                return;
            }

            element.classList.add("scroll-animate");
            element.dataset.scrollEffect = element.dataset.scrollEffect || effectForElement(element);
            element.style.setProperty("--scroll-delay", Math.min(index % 6, 5) * 70 + "ms");
        });

        if(window.matchMedia("(prefers-reduced-motion: reduce)").matches || !("IntersectionObserver" in window)){
            elements.forEach(function(element){
                element.classList.add("scroll-in-view");
            });
            return;
        }

        const observer = new IntersectionObserver(function(entries){
            entries.forEach(function(entry){
                if(entry.isIntersecting){
                    entry.target.classList.add("scroll-in-view");
                    observer.unobserve(entry.target);
                }
            });
        }, {
            root: null,
            rootMargin: "0px 0px -12% 0px",
            threshold: 0.12
        });

        elements.forEach(function(element){
            observer.observe(element);
        });
    };

    if(document.readyState === "loading"){
        document.addEventListener("DOMContentLoaded", setupScrollAnimations);
    }else{
        setupScrollAnimations();
    }
})();
