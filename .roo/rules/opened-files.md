# Opened Files
## File Name
resources\css\app.css
## File Content
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');

@tailwind base;
@tailwind components;
@tailwind utilities;

/* ===================================================
   TASKFLOW DESIGN SYSTEM
=================================================== */

:root{

    --bg:#09090B;
    --bg2:#111827;

    --glass:rgba(255,255,255,.05);

    --border:rgba(255,255,255,.08);

    --text:#F8FAFC;

    --muted:#94A3B8;

    --primary:#4F46E5;

    --primary2:#6366F1;

    --glow:#60A5FA;

}

/* ===================================================
   GLOBAL
=================================================== */

*{

    margin:0;

    padding:0;

    box-sizing:border-box;

}

html{

    scroll-behavior:smooth;

}

body{

    font-family:'Plus Jakarta Sans',sans-serif;

    background:var(--bg);

    color:var(--text);

    overflow-x:hidden;

    position:relative;

}

/* ===================================================
   BACKGROUND
=================================================== */

body::before{

    content:"";

    position:fixed;

    inset:0;

    background:

    radial-gradient(circle at 20% 20%,rgba(59,130,246,.12),transparent 30%),

    radial-gradient(circle at 80% 10%,rgba(99,102,241,.10),transparent 30%),

    radial-gradient(circle at 50% 90%,rgba(168,85,247,.08),transparent 40%);

    z-index:-2;

}

body::after{

    content:"";

    position:fixed;

    inset:0;

    background-image:

    linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),

    linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);

    background-size:60px 60px;

    z-index:-1;

}

/* ===================================================
   NAVBAR
=================================================== */

.navbar-glass{

    background:rgba(9,9,11,.55);

    -webkit-backdrop-filter:blur(22px);
    backdrop-filter:blur(22px);

    border-bottom:1px solid rgba(255,255,255,.05);

}

/* ===================================================
   GLASS
=================================================== */

.glass{

    background:rgba(255,255,255,.05);

    -webkit-backdrop-filter:blur(24px);
    backdrop-filter:blur(24px);

    border:1px solid rgba(255,255,255,.08);

}

.glass-card{

    background:rgba(255,255,255,.05);

    -webkit-backdrop-filter:blur(22px);
    backdrop-filter:blur(22px);

    border:1px solid rgba(255,255,255,.08);

    border-radius:28px;

    transition:.4s;

}

.glass-card:hover{

    transform:translateY(-8px);

    border-color:rgba(99,102,241,.35);

    box-shadow:

    0 0 80px rgba(99,102,241,.18);

}

/* ===================================================
   BUTTON
=================================================== */

.btn-primary{

    background:linear-gradient(135deg,#4F46E5,#3B82F6);

    color:white;

    padding:16px 34px;

    border-radius:16px;

    transition:.35s;

    display:inline-flex;

    align-items:center;

    justify-content:center;

}

.btn-primary:hover{

    transform:translateY(-3px);

    box-shadow:

    0 15px 40px rgba(59,130,246,.35);

}

.btn-secondary{

    background:rgba(255,255,255,.05);

    border:1px solid rgba(255,255,255,.08);

    color:white;

    padding:16px 34px;

    border-radius:16px;

    transition:.35s;

}

.btn-secondary:hover{

    background:rgba(255,255,255,.08);

}

.btn-light{

    background:white;

    color:#111827;

    padding:16px 34px;

    border-radius:16px;

    display:inline-flex;

    align-items:center;

    justify-content:center;

    font-weight:700;

    transition:.35s;

}

.btn-light:hover{

    transform:translateY(-3px);

    background:#F8FAFC;

    box-shadow:

    0 15px 40px rgba(255,255,255,.15);

}
/* ===================================================
   TEXT
=================================================== */

.gradient-text{

    background:linear-gradient(
        90deg,
        #60A5FA,
        #818CF8,
        #A78BFA
    );

    background-clip:text;
    -webkit-background-clip:text;

    color:transparent;

}

.section-title{

    font-size:3rem;

    font-weight:800;

}

.section-subtitle{

    color:var(--muted);

    line-height:1.8;

}

/* ===================================================
   GLOW
=================================================== */

.glow{

    box-shadow:

    0 0 80px rgba(99,102,241,.25);

}

.glow{

    animation:glowPulse 3s ease infinite;

}

.blur-circle{

    position:absolute;

    width:500px;

    height:500px;

    border-radius:9999px;

    filter:blur(120px);

    opacity:.25;

    pointer-events:none;

}

/* ===================================================
   HERO
=================================================== */

.hero-title{

    opacity:1;

}

.hero-text{

    opacity:1;

}

.hero-image{

    opacity:1;

}
.hero-dashboard{
    width:100%;
    height:650px;

    display:flex;
    justify-content:center;
    align-items:center;

    overflow:hidden;
}

#robot3d{
    width:100%;
    height:100%;
}

/* ===================================================
   CARD
=================================================== */

.card-hover{

    transition:.35s;

}

.card-hover:hover{

    transform:translateY(-8px);

}

/* ===================================================
   REVEAL
=================================================== */

.reveal{

    opacity:0;

    transform:translateY(60px);

}

.reveal-left{

    opacity:0;

    transform:translateX(-60px);

}

.reveal-right{

    opacity:0;

    transform:translateX(60px);

}

/* ===================================================
   FLOATING
=================================================== */

@keyframes floating{

    0%{

        transform:translateY(0px);

    }

    50%{

        transform:translateY(-15px);

    }

    100%{

        transform:translateY(0px);

    }

}

.floating{

    animation:floating 5s ease-in-out infinite;

}

/* ===================================================
   SCROLLBAR
=================================================== */

::-webkit-scrollbar{

    width:10px;

}

::-webkit-scrollbar-thumb{

    background:#3B82F6;

    border-radius:999px;

}

::-webkit-scrollbar-track{

    background:#09090B;

}

.hero-image{

    transform-style:preserve-3d;

    perspective:1200px;

}

.hero-image:hover{

    transform:
        rotateX(6deg)
        rotateY(-6deg)
        scale(1.03);

}
@keyframes glowPulse{

    0%{

        box-shadow:
        0 0 30px rgba(99,102,241,.20);

    }

    50%{

        box-shadow:
        0 0 90px rgba(99,102,241,.45);

    }

    100%{

        box-shadow:
        0 0 30px rgba(99,102,241,.20);

    }

}

#robot3d{
    position:relative;
    isolation:isolate;
}

#robot3d::before{

    content:"";

    position:absolute;

    inset:18%;

    pointer-events:none;

    border-radius:50%;

    background:
        radial-gradient(circle,
            rgba(79,124,255,.12) 0%,
            rgba(99,102,241,.07) 35%,
            rgba(168,85,247,.03) 60%,
            transparent 80%
        );

    filter:blur(90px);

    animation:robotGlow 6s ease-in-out infinite;

    z-index:-1;
}


@keyframes robotGlow{

    0%{
        opacity:.45;
        transform:scale(1);
    }

    50%{
        opacity:.7;
        transform:scale(1.06);
    }

    100%{
        opacity:.45;
        transform:scale(1);
    }

}

/* SaaS Page Transition */

::view-transition-old(root),
::view-transition-new(root) {
    animation-duration: 220ms;
}


::view-transition-old(root) {
    animation: fade-out 220ms ease forwards;
}


::view-transition-new(root) {
    animation: fade-in 220ms ease forwards;
}


@keyframes fade-out {

    from {
        opacity: 1;
    }

    to {
        opacity: 0;
    }

}


@keyframes fade-in {

    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }

}
@keyframes fade-in-up {
    from {
        opacity: 0;
        transform: translateY(24px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fade-in-down {
    from {
        opacity: 0;
        transform: translateY(-16px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes scale-in {
    from {
        opacity: 0;
        transform: scale(0.96);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

@keyframes slide-in-right {
    from {
        opacity: 0;
        transform: translateX(24px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.animate-fade-in-up {
    animation: fade-in-up 0.5s ease-out forwards;
}

.animate-fade-in-down {
    animation: fade-in-down 0.4s ease-out forwards;
}

.animate-scale-in {
    animation: scale-in 0.4s ease-out forwards;
}

.animate-slide-in-right {
    animation: slide-in-right 0.4s ease-out forwards;
}

.stagger-1 { animation-delay: 0.05s; }
.stagger-2 { animation-delay: 0.1s; }
.stagger-3 { animation-delay: 0.15s; }
.stagger-4 { animation-delay: 0.2s; }
.stagger-5 { animation-delay: 0.25s; }
.stagger-6 { animation-delay: 0.3s; }
.stagger-7 { animation-delay: 0.35s; }
.stagger-8 { animation-delay: 0.4s; }

.page-enter {
    opacity: 0;
    transform: translateY(18px);
}

.page-enter-active {
    transition: opacity 0.35s ease-out, transform 0.35s ease-out;
}

.card-enter {
    opacity: 0;
    transform: translateY(16px);
}

.btn-press {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.btn-press:active {
    transform: scale(0.97);
}

# Opened Files
## File Name
resources\js\robot.js
## File Content
import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';

console.log("Robot JS Loaded");

const container = document.getElementById("robot3d");

if (!container) {

    console.log("Robot container tidak ditemukan");

} else {

    /*
    |--------------------------------------------------------------------------
    | Scene
    |--------------------------------------------------------------------------
    */

    const scene = new THREE.Scene();

    /*
    |--------------------------------------------------------------------------
    | Camera
    |--------------------------------------------------------------------------
    */

    const camera = new THREE.PerspectiveCamera(
        45,
        container.clientWidth / container.clientHeight,
        0.1,
        100
    );

    camera.position.set(0, 0.8, 5);

    /*
    |--------------------------------------------------------------------------
    | Renderer
    |--------------------------------------------------------------------------
    */

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: true
    });

    renderer.setPixelRatio(window.devicePixelRatio);

    renderer.setSize(
        container.clientWidth,
        container.clientHeight
    );

    renderer.outputColorSpace = THREE.SRGBColorSpace;

    renderer.setClearAlpha(0);

    renderer.shadowMap.enabled = true;

    container.appendChild(renderer.domElement);

    /*
    |--------------------------------------------------------------------------
    | Lighting
    |--------------------------------------------------------------------------
    */

    const ambient = new THREE.AmbientLight(0xffffff, 3);
    scene.add(ambient);

    const directional = new THREE.DirectionalLight(0xffffff, 5);
    directional.position.set(5, 8, 5);
    scene.add(directional);

    const fill = new THREE.DirectionalLight(0x60A5FA, 2);
    fill.position.set(-5, 2, 5);
    scene.add(fill);

/*
|--------------------------------------------------------------------------
| Back Lights
|--------------------------------------------------------------------------
*/

const backBlue = new THREE.PointLight(0x4F7CFF, 20, 15);
backBlue.position.set(0, 2.5, -4);
scene.add(backBlue);

const backPurple = new THREE.PointLight(0x7C3AED, 12, 18);
backPurple.position.set(0, 3.5, -6);
scene.add(backPurple);

const spot = new THREE.SpotLight(0x4F7CFF, 30);

spot.position.set(0,5,-6);

spot.target.position.set(0,2,0);

spot.angle = 0.8;

spot.penumbra = 1;

spot.decay = 1.5;

scene.add(spot);

scene.add(spot.target);
    
    /*
    |--------------------------------------------------------------------------
    | Load Robot
    |--------------------------------------------------------------------------
    */

    const loader = new GLTFLoader();

    let robot;

    loader.load(

        "/models/robot.glb",

        (gltf) => {

            robot = gltf.scene;

            robot.scale.set(3.3, 3.3, 3.5);

            robot.position.set(0.2, 10, -1);

            robot.traverse((child) => {

                console.log(child.name, child.type);

                if (!child.isMesh) return;

                /*
                |--------------------------------------------------------------------------
                | Hide unwanted mesh
                |--------------------------------------------------------------------------
                */

                const name = child.name.toLowerCase();

                if (
                    name.includes("plane") ||
                    name.includes("screen") ||
                    name.includes("dashboard") ||
                    name.includes("background") ||
                    name.includes("backdrop") ||
                    name.includes("shadow")
                ) {

                    console.log("Hidden:", child.name);

                    child.visible = false;

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | Force material
                |--------------------------------------------------------------------------
                */

                const material = child.material;

                material.transparent = false;
                material.opacity = 1;
                material.depthWrite = true;
                material.depthTest = true;
                material.side = THREE.DoubleSide;
                material.needsUpdate = true;

                child.castShadow = true;
                child.receiveShadow = true;

            });

            scene.add(robot);

            console.log("Robot Loaded");

        },

        undefined,

        (error) => {

            console.error(error);

        }

    );

    /*
    |--------------------------------------------------------------------------
    | Mouse Rotation
    |--------------------------------------------------------------------------
    */

    let mouseX = 0;

    window.addEventListener("mousemove", (e) => {

        mouseX = (e.clientX / window.innerWidth - 0.5) * 0.8;

    });

    /*
    |--------------------------------------------------------------------------
    | Animation
    |--------------------------------------------------------------------------
    */

    const clock = new THREE.Clock();

    function animate() {

        requestAnimationFrame(animate);

        if (robot) {

            const t = clock.getElapsedTime();

            robot.rotation.y += 0.003;

            robot.rotation.y += (mouseX - robot.rotation.y) * 0.04;

            robot.position.y = 1 + Math.sin(t * 2) * 0.08;

        }

        renderer.render(scene, camera);

    }

    animate();

    /*
    |--------------------------------------------------------------------------
    | Resize
    |--------------------------------------------------------------------------
    */

    window.addEventListener("resize", () => {

        camera.aspect =
            container.clientWidth / container.clientHeight;

        camera.updateProjectionMatrix();

        renderer.setSize(
            container.clientWidth,
            container.clientHeight
        );

    });

}
