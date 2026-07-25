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
    width:100%;
    height:100%;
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
