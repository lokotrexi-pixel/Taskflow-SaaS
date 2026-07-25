import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

import './robot';

import Lenis from 'lenis';

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

// Register GSAP Plugin
gsap.registerPlugin(ScrollTrigger);

// Global
window.Chart = Chart;
window.gsap = gsap;

// Alpine
window.Alpine = Alpine;
Alpine.start();

/*
|--------------------------------------------------------------------------
| Smooth Scroll (Lenis)
|--------------------------------------------------------------------------
*/

const lenis = new Lenis({
    duration: 1.2,
    smoothWheel: true,
    wheelMultiplier: 1,
    touchMultiplier: 1.5,
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}

requestAnimationFrame(raf);

window.lenis = lenis;

/*
|--------------------------------------------------------------------------
| Anchor Links
|--------------------------------------------------------------------------
*/

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const target = document.querySelector(targetId);
        if (target) {
            e.preventDefault();
            lenis.scrollTo(target, {
                offset: -80,
                duration: 1.2
            });
        }
    });
});

/*
|--------------------------------------------------------------------------
| Global Animation
|--------------------------------------------------------------------------
*/

window.addEventListener("load", () => {

    // Hero Animation
    gsap.from(".hero-title", {
        y: 60,
        opacity: 0,
        duration: 1,
        ease: "power3.out"
    });

    gsap.from(".hero-text", {
        y: 40,
        opacity: 0,
        duration: 1,
        delay: 0.2,
        ease: "power3.out"
    });

    gsap.from(".hero-image", {
        x: 80,
        opacity: 0,
        duration: 1,
        delay: 0.3,
        ease: "power3.out"
    });

    // Scroll Reveal
    gsap.utils.toArray(".reveal").forEach((item) => {

        gsap.fromTo(
            item,
            {
                opacity: 0,
                y: 40
            },
            {
                opacity: 1,
                y: 0,
                duration: 0.8,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: item,
                    start: "top 85%",
                    toggleActions: "play none none none"
                }
            }
        );

    });

});
/*
|--------------------------------------------------------------------------
| Hero 3D Mouse Effect
|--------------------------------------------------------------------------
*/

const hero = document.querySelector(".hero-image");

if(hero){

    window.addEventListener("mousemove",(e)=>{

        const x = (window.innerWidth / 2 - e.clientX) / 35;

        const y = (window.innerHeight / 2 - e.clientY) / 35;

        gsap.to(hero,{

            rotateY:-x,

            rotateX:y,

            duration:.5,

            ease:"power2.out"

        });

    });

}

