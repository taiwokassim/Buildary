<?php
// Skool Platform Index.php
// Industry Standard UI System
// Warm Cozy SaaS + Futuristic Architecture
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buildary • Learn & Earn</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>

/* =========================
   DESIGN TOKENS (SYSTEM)
========================= */
:root{
  /* Base */
  --bg:#070708;
  --surface:#0e0f12;
  --surface-soft:#12131a;
  --glass:rgba(255,255,255,0.05);

  /* Brand */
  --accent-warm:#ff4d4d;
  --accent-soft:#ff7a7a;
  --accent-future:#7c7cff;
  --accent-aqua:#3fffd9;

  /* Text */
  --text-primary:#0f172a;     /* Slate-900 (headings) */
  --text-secondary:#334155;   /* Slate-700 (body) */
  --text-muted:#64748b;       /* Slate-500 (labels) */


  /* Cozy depth */
  --shadow-soft:0 10px 40px rgba(0,0,0,0.5);
  --shadow-deep:0 30px 90px rgba(0,0,0,0.7);

  /* Glow */
  --glow-warm:0 0 40px rgba(255,77,77,.25);
  --glow-future:0 0 60px rgba(124,124,255,.25);
  --glow-aqua:0 0 60px rgba(63,255,217,.25);

  /* Radius */
  --radius-lg:24px;
  --radius-xl:32px;

  /* Motion */
  --ease-smooth:cubic-bezier(.19,1,.22,1);
}

/* =========================
   GLOBAL RESET
========================= */
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Inter',system-ui,sans-serif;
}

body{
  background:
    radial-gradient(circle at top, #f7f9ff 0%, #eef2ff 35%, #ffffff 70%);
  color:#0b0d17;
  overflow-x:hidden;
}


/* =========================
   NAVBAR SYSTEM
========================= */
.nav{
  position:fixed;
  top:0;
  width:100%;
  padding:18px 70px;
  display:flex;
  justify-content:space-between;
  align-items:center;
  background:black;
  backdrop-filter:blur(20px);
  z-index:1000;
  border-bottom:1px solid rgba(255,255,255,.05);
  box-shadow:0 10px 40px rgba(0,0,0,.6);
}

.nav .logo{
  font-size:1.6rem;
  font-weight:900;
  letter-spacing:1px;
}

.nav a{
  color:var(--text-secondary);
  text-decoration:none;
  margin-left:28px;
  font-weight:600;
  transition:.3s ease;
}

.nav a:hover{
  color:var(--text-primary);
}

/* =========================
   VIDEO HERO
========================= */
.hero-video{
  position:relative;
  width:100%;
  height:75vh;
  overflow:hidden;
  box-shadow:var(--shadow-deep);
}

.hero-video video{
  width:100%;
  height:100%;
  object-fit:cover;
  filter:contrast(1.05) saturate(1.15);
}

.hero-video::after{
  content:"";
  position:absolute;
  inset:0;
  
}

/* =========================
   BANNER SYSTEM
========================= */
.banner{
  width:100%;
  padding:22px 0;
  display:flex;
  justify-content:space-around;
  align-items:center;
  flex-wrap:wrap;
  background:linear-gradient(90deg,#ff4d4d,#ff7a7a,#7c7cff);
  color:#fff;
  font-weight:600;
}

/* =========================
   HERO SECTION
========================= */
.hero{
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  position:relative;
}

.hero h1{
  font-size:4.2rem;
  font-weight:900;
  background:linear-gradient(90deg,#ff7a7a,#7c7cff,#3fffd9);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

.hero p{
  margin-top:14px;
  font-size:1.2rem;
  color:var(--text-secondary);
}

/* CTA */
.hero-cta{
  margin-top:32px;
  display:inline-block;
  padding:18px 54px;
  border-radius:60px;
  background:linear-gradient(135deg,#ff7a7a,#7c7cff);
  color:#fff;
  text-decoration:none;
  font-weight:800;
  letter-spacing:.5px;
  box-shadow:
    var(--glow-warm),
    var(--glow-future);
  transition:.5s var(--ease-smooth);
}

.hero-cta:hover{
  transform:translateY(-4px);
  box-shadow:
    0 25px 80px rgba(255,77,77,.35),
    0 25px 80px rgba(124,124,255,.35);
}

/* =========================
   SECTIONS
========================= */
.section{
  padding:140px 8%;
}

.section-title{
  text-align:center;
  font-size:2.8rem;
  font-weight:900;
  margin-bottom:60px;
  background:linear-gradient(90deg,#ff7a7a,#7c7cff);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

/* =========================
   GRID SYSTEM
========================= */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
  gap:36px;
}

/* =========================
   CARD SYSTEM
========================= */
.card{
  background:rgba(255,255,255,0.04);
  backdrop-filter:blur(18px);
  border-radius:var(--radius-lg);
  border:1px solid rgba(255,255,255,.06);
  box-shadow:var(--shadow-soft);
  transition:.6s var(--ease-smooth);
}

.card:hover{
  transform:translateY(-12px);
  box-shadow:
    0 40px 120px rgba(0,0,0,.7),
    var(--glow-future);
}

/* =========================
   COURSE SYSTEM
========================= */
.course-card{overflow:hidden}

.course-img{
  height:200px;
  overflow:hidden;
}

.course-img img{
  width:100%;
  height:100%;
  object-fit:cover;
  transition:1s var(--ease-smooth);
}

.course-card:hover .course-img img{
  transform:scale(1.15);
}

.course-body{
  padding:26px;
}

.course-body h3{
  font-size:1.3rem;
  margin-bottom:8px;
}

.course-body p{
  color:var(--text-secondary);
}

.course-body button{
  margin-top:16px;
  padding:12px 28px;
  border:none;
  border-radius:30px;
  background:linear-gradient(135deg,#ff7a7a,#7c7cff);
  color:#fff;
  font-weight:700;
  cursor:pointer;
  transition:.4s var(--ease-smooth);
}

.course-body button:hover{
  transform:translateY(-3px);
}

/* =========================
   CONTACT SYSTEM
========================= */
input,textarea{
  width:100%;
  padding:14px;
  margin-bottom:14px;
  border-radius:14px;
  border:none;
  background:rgba(255,255,255,0.06);
  color:#fff;
  outline:none;
}

.contact-btn{
  padding:16px 46px;
  border:none;
  border-radius:50px;
  background:linear-gradient(135deg,#ff7a7a,#7c7cff);
  color:#fff;
  font-weight:800;
  cursor:pointer;
  transition:.5s var(--ease-smooth);
}

.contact-btn:hover{
  transform:translateY(-3px);
}

/* =========================
   INFO CARD
========================= */
.info-card{
  text-align:center;
  padding:50px;
  background:rgba(255,255,255,0.04);
  backdrop-filter:blur(20px);
  border-radius:var(--radius-xl);
  border:1px solid rgba(255,255,255,.06);
  box-shadow:
    var(--glow-warm),
    var(--glow-future);
}

/* =========================
   FOOTER
========================= */
.footer{
  text-align:center;
  padding:40px;
  color:var(--text-muted);
  border-top:1px solid rgba(255,255,255,.05);
}

/* =========================
   ANIMATION SYSTEM
========================= */

/* ===== STATS ===== */
.stat-card{
  padding:50px 30px;
  text-align:center;
}
.stat-card img{
  width:64px;
  margin-bottom:16px;
}

/* ===== PATHS ===== */
.path-card{
  overflow:hidden;
}
.path-img{
  height:200px;
}
.path-img img{
  width:100%;
  height:100%;
  object-fit:cover;
}
.path-body{
  padding:30px;
}

/* ===== TESTIMONIALS ===== */
.testimonial-card{
  padding:40px;
  text-align:center;
}
.testimonial-card img{
  width:80px;
  height:80px;
  border-radius:50%;
  margin-bottom:16px;
}
.testimonial-card span{
  color:var(--text-muted);
  font-size:.9rem;
}

/* ===== FAQ ===== */
.faq-container{
  max-width:900px;
  margin:auto;
}
.faq-question{
  display:flex;
  justify-content:space-between;
  font-weight:700;
}
.faq-item{
  padding:26px 30px;
  margin-bottom:16px;
  border-radius:18px;
  background:rgba(255,255,255,0.04);
  cursor:pointer;
}
.faq-item p{
  display:none;
  margin-top:12px;
  color:var(--text-secondary);
}
.faq-item.active p{
  display:block;
}

/* =========================
   ECOSYSTEM SUPPORT BANNER
========================= */
.ecosystem-banner{
  background:
    linear-gradient(
      120deg,
      rgba(124,124,255,.9),
      rgba(255,122,122,.9),
      rgba(63,255,217,.9)
    );
  backdrop-filter:blur(14px);
  box-shadow:
    0 20px 60px rgba(0,0,0,.45);
}

.ecosystem-item{
  font-size:1.05rem;
  font-weight:800;
  letter-spacing:1.5px;
  text-transform:uppercase;
  color:#ffffff;
  opacity:.9;
  position:relative;
}

/* Subtle futuristic divider */
.ecosystem-item::after{
  content:"";
  position:absolute;
  right:-30px;
  top:50%;
  width:1px;
  height:24px;
  background:rgba(255,255,255,.35);
  transform:translateY(-50%);
}

.ecosystem-item:last-child::after{
  display:none;
}

/* Soft glow on hover */
.ecosystem-item:hover{
  opacity:1;
  text-shadow:
    0 0 20px rgba(255,255,255,.4),
    0 0 40px rgba(124,124,255,.4);
}


/* =========================
   ECOSYSTEM SUPPORT
========================= */
.ecosystem-section{
  position:relative;
}

.ecosystem-subtitle{
  max-width:720px;
  margin:0 auto 70px;
  text-align:center;
  color:var(--text-secondary);
  font-size:1.1rem;
  line-height:1.6;
}

/* Grid */
.ecosystem-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:40px;
}

/* Card */
.ecosystem-card{
  position:relative;
  padding:46px 30px;
  text-align:center;
  border-radius:var(--radius-xl);
  background:
    linear-gradient(
      180deg,
      rgba(255,255,255,0.06),
      rgba(255,255,255,0.02)
    );
  backdrop-filter:blur(18px);
  border:1px solid rgba(255,255,255,0.08);
  box-shadow:
    0 30px 80px rgba(0,0,0,.55);
  transition:all .6s var(--ease-smooth);
  overflow:hidden;
}

/* Glow layer */
.ecosystem-glow{
  position:absolute;
  inset:-40%;
  background:
    radial-gradient(
      circle,
      rgba(124,124,255,.18),
      transparent 60%
    );
  opacity:0;
  transition:.6s var(--ease-smooth);
}

/* Typography */
.ecosystem-card h3{
  font-size:1.4rem;
  font-weight:900;
  letter-spacing:.5px;
  margin-bottom:10px;
  background:linear-gradient(90deg,#ff7a7a,#7c7cff,#3fffd9);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

.ecosystem-card span{
  font-size:.95rem;
  color:var(--text-muted);
  letter-spacing:.6px;
}

/* Hover state */
.ecosystem-card:hover{
  transform:translateY(-12px) scale(1.02);
  box-shadow:
    0 50px 140px rgba(0,0,0,.75),
    var(--glow-future);
}

.ecosystem-card:hover .ecosystem-glow{
  opacity:1;
}


/* =========================
   GLOBAL SEARCH
========================= */
.search-section{
  position:relative;
}

.search-container{
  max-width:860px;
  margin:auto;
  text-align:center;
}

.search-title{
  font-size:2.6rem;
  font-weight:900;
  margin-bottom:14px;
  background:linear-gradient(90deg,#ff7a7a,#7c7cff,#3fffd9);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

.search-subtitle{
  color:var(--text-secondary);
  font-size:1.1rem;
  margin-bottom:40px;
}

/* Search box */
.search-box{
  display:flex;
  align-items:center;
  padding:10px;
  border-radius:80px;
  background:
    linear-gradient(
      180deg,
      rgba(255,255,255,0.08),
      rgba(255,255,255,0.03)
    );
  backdrop-filter:blur(18px);
  border:1px solid rgba(255,255,255,0.12);
  box-shadow:
    0 30px 90px rgba(0,0,0,.6);
}

.search-box input{
  flex:1;
  padding:18px 24px;
  background:transparent;
  border:none;
  outline:none;
  color:#fff;
  font-size:1.05rem;
}

.search-box input::placeholder{
  color:var(--text-muted);
}

.search-btn{
  padding:16px 40px;
  border-radius:60px;
  border:none;
  background:linear-gradient(135deg,#ff7a7a,#7c7cff);
  color:#fff;
  font-weight:800;
  cursor:pointer;
  transition:.5s var(--ease-smooth);
}

.search-btn:hover{
  transform:translateY(-2px);
  box-shadow:
    0 20px 60px rgba(124,124,255,.45),
    0 20px 60px rgba(255,122,122,.45);
}

/* Suggestions */
.search-suggestions{
  margin-top:28px;
  display:flex;
  justify-content:center;
  align-items:center;
  gap:12px;
  flex-wrap:wrap;
  font-size:.95rem;
  color:var(--text-muted);
}

.search-suggestions button{
  padding:8px 18px;
  border-radius:30px;
  border:1px solid rgba(255,255,255,.15);
  background:rgba(255,255,255,.05);
  color:#fff;
  cursor:pointer;
  transition:.4s var(--ease-smooth);
}

.search-suggestions button:hover{
  background:linear-gradient(135deg,#ff7a7a,#7c7cff);
  border-color:transparent;
}

/* =========================
   PROGRESS & MOMENTUM
========================= */
.progress-section{
  position:relative;
}

.progress-subtitle{
  max-width:720px;
  margin:0 auto 60px;
  text-align:center;
  color:var(--text-secondary);
  font-size:1.1rem;
}

.progress-wrapper{
  max-width:900px;
  margin:auto;
  display:flex;
  flex-direction:column;
  gap:34px;
}

/* Row */
.progress-row{
  display:flex;
  flex-direction:column;
  gap:12px;
}

/* Label */
.progress-label{
  display:flex;
  justify-content:space-between;
  align-items:center;
  font-size:1rem;
}

.progress-label span{
  color:var(--text-secondary);
  font-weight:600;
}

.progress-label strong{
  color:#fff;
  font-weight:800;
}

/* Track */
.progress-track{
  width:100%;
  height:14px;
  border-radius:20px;
  background:rgba(255,255,255,0.08);
  overflow:hidden;
  box-shadow:inset 0 0 20px rgba(0,0,0,.6);
}

/* Fill */
.progress-fill{
  height:100%;
  width:0;
  border-radius:20px;
  background:
    linear-gradient(
      90deg,
      #ff7a7a,
      #7c7cff,
      #3fffd9
    );
  box-shadow:
    0 0 30px rgba(124,124,255,.45);
  transition:width 1.6s var(--ease-smooth);
}

/* ===== ECOSYSTEM LOGOS ===== */
.ecosystem-logo{
  width:92px;
  height:92px;
  object-fit:contain;
  margin:0 auto 22px;
  filter:
    grayscale(100%)
    brightness(1.15);
  opacity:.85;
  transition:.6s var(--ease-smooth);
}

/* Hover polish */
.ecosystem-card:hover .ecosystem-logo{
  filter:grayscale(0%) brightness(1.2);
  opacity:1;
  transform:scale(1.05);
}


/* =========================
   HOW IT WORKS
========================= */
.how-card{
  padding:50px 40px;
  position:relative;
  text-align:left;
}

.how-step{
  font-size:3rem;
  font-weight:900;
  opacity:.12;
  margin-bottom:14px;
  background:linear-gradient(90deg,#ff7a7a,#7c7cff);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

.how-card h3{
  font-size:1.5rem;
  margin-bottom:12px;
}

.how-card p{
  color:var(--text-secondary);
  line-height:1.6;
}

/* === HOW SKOOL WORKS (SAFE LAYOUT) === */
.how-grid{
  display:grid;
  grid-template-columns:repeat(3, 1fr);
  gap:36px;
  width:100%;
}

@media (max-width:900px){
  .how-grid{
    grid-template-columns:1fr;
  }
}

.how-card{
  min-height:240px;
  padding:40px 32px;
  display:flex;
  flex-direction:column;
  justify-content:center;
  text-align:center;
  border-radius:var(--radius-lg);
  background:rgba(255,255,255,0.05);
  border:1px solid rgba(255,255,255,0.08);
  box-shadow:var(--shadow-soft);
  transition:.5s var(--ease-smooth);
}

.how-card:hover{
  transform:translateY(-8px);
  box-shadow:0 40px 120px rgba(0,0,0,.6);
}

.how-card h3{
  font-size:1.3rem;
  font-weight:800;
  margin-bottom:12px;
}

.how-card p{
  color:var(--text-secondary);
  line-height:1.6;
}

    .utility-wrapper{
  max-width:1100px;
  margin:0 auto;
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
  gap:32px;
}

.utility-card{
  background:rgba(255,255,255,0.85);
  border:1px solid rgba(0,0,0,0.06);
  border-radius:20px;
  padding:36px;
  box-shadow:0 20px 60px rgba(0,0,0,0.06);
}

.utility-card h3{
  font-size:1.2rem;
  font-weight:700;
  margin-bottom:12px;
}

.utility-card p{
  font-size:1rem;
  line-height:1.6;
  color:var(--text-secondary);
}

.utility-card.highlight{
  background:linear-gradient(135deg,#eef2ff,#ffffff);
  border-color:rgba(124,124,255,0.25);
}

    .roadmap{
  max-width:900px;
  margin:0 auto;
  display:flex;
  flex-direction:column;
  gap:28px;
}

.roadmap-item{
  padding:28px 32px;
  border-left:3px solid #7c7cff;
  background:rgba(255,255,255,0.85);
  border-radius:14px;
  box-shadow:0 12px 40px rgba(0,0,0,0.05);
}

.phase{
  font-size:.85rem;
  font-weight:700;
  color:#7c7cff;
  text-transform:uppercase;
  letter-spacing:.05em;
}

.roadmap-item h4{
  margin-top:8px;
  font-size:1.15rem;
  font-weight:700;
}

.roadmap-item p{
  margin-top:6px;
  color:var(--text-secondary);
  line-height:1.6;
}

.roadmap-note{
  margin-top:40px;
  text-align:center;
  font-size:.95rem;
  color:var(--text-muted);
}

    .ecosystem-marquee{
  width:100%;
  overflow:hidden;
  background:#ffffff;
  border-top:1px solid #e5e7eb;
  border-bottom:1px solid #e5e7eb;
}

.marquee-track{
  display:flex;
  width:max-content;
  animation:marquee-left-right 22s linear infinite;
}

.marquee-item{
  padding:22px 48px;
  font-weight:800;
  font-size:1rem;
  letter-spacing:.4px;
  color:#0f172a;
  white-space:nowrap;
}

/* Animation */
@keyframes marquee-left-right{
  0%{
    transform:translateX(-50%);
  }
  100%{
    transform:translateX(0%);
  }
}

/* Pause on hover (premium UX) */
.ecosystem-marquee:hover .marquee-track{
  animation-play-state:paused;
}

    
    

</style>
</head>

<body>

<!-- NAVBAR -->
<div class="nav">
  <div class="logo">
    <span style="color:blue;">B</span>
    <span style="color:orange;">U</span>
    <span style="color:red;">I</span>
    <span style="color:yellow;">L</span>
    <span style="color:gold;">D</span>
       <span style="color:skyblue;">A</span>
    <span style="color:brown;">R</span>
    <span style="color:white;">Y</span>
  </div>
  <div>
    <a href="index.php" style="color:white"   >Home</a>
    <a href="courses.php"  style="color:white"   >Courses</a>
   <!-- VIDEO HERO   <a href="donation.html"  style="color:white"   >Donations</a>  --> 
  </div>
</div>

<!-- VIDEO HERO -->
<div class="hero-video">
  <video autoplay muted loop playsinline>
    <source src="video/banvid.mp4" type="video/mp4">
  </video>
</div>

    
    <!-- MOVING ECOSYSTEM STRIP -->
<section class="ecosystem-marquee">
  <div class="marquee-track">
    <div class="marquee-item"style="background-color:skyblue"  >BuildFi AI</div>
    
      <div class="marquee-item" style="background-color:#722F37" >Heroic Tech</div>
        
         <div class="marquee-item" style="background-color:orange" >SuperteamNL</div>
      
      <div class="marquee-item" style="background-color:green" >PalmUsd</div>
    
       <div class="marquee-item" >Cyrene Ai</div>

    <!-- duplicate for smooth loop -->
    <div class="marquee-item" style="background-color:skyblue" >BuildFi AI</div>
    
    <div class="marquee-item" style="background-color:#722F37" >Heroic Tech</div>
      
      <div class="marquee-item" style="background-color:orange" >SuperteamNL</div>
      
      
      <div class="marquee-item" style="background-color:green" >PalmUsd</div>
    
    
       <div class="marquee-item" >Cyrene Ai</div>
  </div>
</section>

    

<!-- HERO -->
<section class="hero fade">
  <div>
   <h1>Hub • For • Builders</h1>
<p>Learn, Build, and Earn Real USD with PUSD on Solana</p>
    <a href="courses.php" class="hero-cta">Get Started</a>
  </div>
</section>


    
    
    <section style="max-width:800px; margin:60px auto; padding:40px; font-family:Arial, sans-serif; line-height:1.6; color:#333; background:#ffffff; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.06);">

  <h1 style="font-size:32px; font-weight:700; margin-bottom:20px; color:#111;">
   Become a Web3 Builder: Learn, Build, Earn in PUSD
  </h1>

 <p>
  Buildary is a practical builder pipeline where users don’t just learn, they earn real value. By integrating PUSD, a non-freezable USD-pegged stablecoin on Solana, builders can get paid for completing tasks, shipping projects, and contributing to real ecosystem work.
</p>

<p>
  Instead of long traditional courses, this program focuses on hands-on learning and real building experience that turns learners into active contributors. The goal is simple: help people build real projects and earn stable income directly on-chain.
</p>

<p>
  Through this pilot, participants gain practical experience, contribute to real projects, and earn PUSD for their work. This creates a direct bridge between learning and earning without relying on traditional financial systems.
</p>

<p>
  We’re starting with a small group of early participants to validate this builder-first, earn-first model and refine it based on real usage and feedback.
</p>

  <div style="text-align:center; margin-bottom:30px;">
    <p style="font-size:18px; font-weight:600; margin-bottom:15px;">
      Join the pilot waitlist to get early access and help shape the future of practical Web3 learning.
    </p>

   <a href="https://t.me/buildaryel" target="_blank" style="text-decoration:none;">
  <button style="
    background:#0066ff;
    color:white;
    padding:14px 28px;
    border:none;
    border-radius:8px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    box-shadow:0 4px 12px rgba(0,102,255,0.3);
  ">
    Join Pilot Waitlist on TG @BuildaryEL
  </button>
</a>
      
      
  </div>

  <p style="font-size:14px; color:#666; text-align:center;">
    Led by experienced Web3 builders focused on practical education, developer onboarding, and ecosystem growth.
  </p>

</section>
    
  
    
    
     
    
   <div class="section-title">Earning & Payment Layer (Powered by PUSD)</div>

  <div class="utility-wrapper">
    <div class="utility-card">
  <h3>Learn → Build → Earn (in PUSD)</h3>
  <p>
    Buildary uses PUSD as the core reward layer, enabling users to earn stable,
    real-world USD value for their contributions on-chain.
  </p>
</div>

<div class="utility-card">
  <h3>Rewards & Incentives</h3>
  <p>
    Users earn PUSD for completing courses, shipping projects,
    joining bounties, and contributing to ecosystem programs.
  </p>
</div>

<div class="utility-card">
  <h3>Payments & Opportunities</h3>
  <p>
    Builders receive payments in PUSD from ecosystem partners,
    freelance work, and project-based contributions.
  </p>
</div>

<div class="utility-card highlight">
  <h3>Why PUSD?</h3>
  <p>
    PUSD is non-freezable, meaning users have full control over their earnings.
    No restrictions, no lockups just real income on-chain.
  </p>
</div>
      </div>
</section>

    
    
<!-- GLOBAL SEARCH -->
<section class="section fade search-section">
  <div class="search-container">

    <h2 class="search-title">Search the Ecosystem</h2>
    <p class="search-subtitle">
      Instantly discover courses, learning paths, and ecosystem resources.
    </p>

    <div class="search-box"    >
      <input 
        type="text" 
        placeholder="Search courses, skills, or topics…" 
        id="globalSearch"  style="color:black"
      >
      <button class="search-btn">Search</button>
    </div>

    <div class="search-suggestions"  > 
      <span>Popular:</span>
      <button  style="background:purple"  >PHP</button>
      <button  style="background:purple"  >AI</button>
      <button  style="background:purple"  >Web3</button>
      <button  style="background:purple"  >Design</button>
      <button  style="background:purple"  >Startups</button>
    </div>

  </div>
</section>


<!-- PROGRESS & MOMENTUM 
<section class="section fade progress-section">
  <div class="section-title">Platform Momentum</div>

  <p class="progress-subtitle">
    Transparent progress across learning, community, and ecosystem growth.
  </p>

  <div class="progress-wrapper">

    <div class="progress-row">
      <div class="progress-label">
        <span>Course Development</span>
        <strong>85%</strong>
      </div>
      <div class="progress-track">
        <div class="progress-fill" data-progress="85"></div>
      </div>
    </div>

    <div class="progress-row">
      <div class="progress-label">
        <span>Community Growth</span>
        <strong>72%</strong>
      </div>
      <div class="progress-track">
        <div class="progress-fill" data-progress="72"></div>
      </div>
    </div>

    <div class="progress-row">
      <div class="progress-label">
        <span>Ecosystem Expansion</span>
        <strong>64%</strong>
      </div>
      <div class="progress-track">
        <div class="progress-fill" data-progress="64"></div>
      </div>
    </div>

    <div class="progress-row">
      <div class="progress-label">
        <span>Platform Stability</span>
        <strong>92%</strong>
      </div>
      <div class="progress-track">
        <div class="progress-fill" data-progress="92"></div>
      </div>
    </div>

  </div>
</section>

-->

<!-- COURSES -->
<section class="section fade">
  <div class="section-title">Popular Courses</div>
  <div class="grid">
<?php
$courses = [
  ['Solana Program Development (Rust/Anchor)','Learn how to build robust on-chain programs on Solana using Rust and Anchor, from basic concepts to advanced techniques.
','coursedetails.php?course_id=19','image/courseimg/claudecode.jpeg'],
  ['Deployment on Dev and Mainnet','Master the full deployment workflow for Solana programs, moving seamlessly from development environments to live mainnet applications.','coursedetails.php?course_id=18','image/courseimg/elevenlabs.jpeg'],
  ['Ecosystem Tooling','Get hands-on with the essential Solana ecosystem tools, wallets, explorers, and frameworks to efficiently build, test, and manage your projects.','coursedetails.php?course_id=20','image/courseimg/nanobanana.jpeg']
];

foreach($courses as $c){
echo "
<div class='card course-card'>
  <div class='course-img'><img src='{$c[3]}'></div>
  <div class='course-body'>
    <h3>{$c[0]}</h3>
    <p>{$c[1]}</p>
    <a href='{$c[2]}'><button>Enroll</button></a>
  </div>
</div>
";
}
?>
  </div>
</section>

<!-- PLATFORM STATS -->
<section class="section fade">
  <div class="section-title">Trusted by Learners Worldwide</div>

  <div class="grid stats-grid">
    <div class="card stat-card">
   <!--   <img src="image/ui/users.png" alt="Users"> -->
      <h2>100+</h2>
      <p>Active Learners</p>
    </div>

    <div class="card stat-card">
    <!--  <img src="image/ui/completion.png" alt="Completion"> -->
      <h2>98%</h2>
      <p>Completion Rate</p>
    </div>

    <div class="card stat-card">
    <!--  <img src="image/ui/instructors.png" alt="Instructors">  -->
      <h2>15+</h2>
      <p>Expert Mentors</p>
    </div>

    <div class="card stat-card">
    <!--  <img src="image/ui/support.png" alt="Support">  -->
      <h2>24/7</h2>
      <p>Community Support</p>
    </div>
  </div>
</section>



<!-- LEARNING PATHS -->
<section class="section fade">
  <div class="section-title">Structured Learning Paths</div>

  <div class="grid path-grid">

    <div class="card path-card">
      <div class="path-img">
        <img src="image/3.jpg" alt="Beginner Path">
      </div>
      <div class="path-body">
        <h3>Beginner Foundation</h3>
        <p>Designed for newcomers. Build confidence with guided lessons and simple projects.</p>
      </div>
    </div>

    <div class="card path-card">
      <div class="path-img">
        <img src="image/1.jpg" alt="Career Path">
      </div>
      <div class="path-body">
        <h3>Career Builder</h3>
        <p>Hands-on projects, portfolio building, and job-ready skills.We are here all through</p>
      </div>
    </div>

    <div class="card path-card">
      <div class="path-img">
        <img src="coursebanner.jpg" alt="Expert Path">
      </div>
      <div class="path-body">
        <h3>Expert Mastery</h3>
        <p>Advanced concepts, deep dives, and industry-level workflows and practicies for real application.</p>
      </div>
    </div>

  </div>
</section>


<!-- TESTIMONIALS 
<section class="section fade">
  <div class="section-title">What Our Students Say</div>

  <div class="grid testimonial-grid">

    <div class="card testimonial-card">
     <!-- <img src="image/ui/avatar1.jpg" alt="Student"> 
      <p>“The platform feels modern, smooth, and motivating. I actually enjoy learning now.”</p>
      <strong>Alex Morgan</strong>
      <span>Frontend Developer</span>
    </div>

    <div class="card testimonial-card">
     <!-- <img src="image/ui/avatar2.jpg" alt="Student"> 
      <p>“I went from zero to landing freelance work in months. The structure is perfect, I love it.”</p>
      <strong>Sarah Kim</strong>
      <span>PHP Freelancer</span>
    </div>

    <div class="card testimonial-card">
     <!-- <img src="image/ui/avatar3.jpg" alt="Student">  
      <p>“This is how online education should feel. Clean, focused, and future-ready, Thank you.”</p>
      <strong>Daniel Torres</strong>
      <span>Product Designer</span>
    </div>

  </div>
</section>

    -->
    
<!-- FAQ -->
<section class="section fade">
  <div class="section-title">Frequently Asked Questions</div>

  <div class="faq-container">

    <div class="faq-item">
      <div class="faq-question">
        <span>Is Buildary beginner friendly?</span>
        <span class="faq-icon">+</span>
      </div>
      <p>Yes. Our courses are designed for beginners and scale up to advanced mastery.</p>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>Do I get lifetime access?</span>
        <span class="faq-icon">+</span>
      </div>
      <p>Absolutely. Learn at your own pace with unlimited access.</p>
    </div>

    <div class="faq-item">
      <div class="faq-question">
        <span>Are certificates provided?</span>
        <span class="faq-icon">+</span>
      </div>
      <p>Yes. You’ll receive completion certificates for all courses.</p>
    </div>

  </div>
</section>





<!-- HOW IT WORKS -->
<section class="section fade how-section">
  <div class="section-title">How Buildary Works</div>

  <p class="ecosystem-subtitle">
    A simple, structured approach to learning practical skills
    for the modern digital economy.
  </p>

  <div class="grid how-grid">

    <div class="card how-card">
      <div class="how-step">01</div>
      <h3>Learn</h3>
      <p>
        Access curated courses designed by experienced builders
        and industry professionals.
      </p>
    </div>

    <div class="card how-card">
      <div class="how-step">02</div>
      <h3>Build</h3>
      <p>
        Apply your knowledge through structured learning paths
        and real-world projects anytime, anyplace.
      </p>
    </div>

    <div class="card how-card">
      <div class="how-step">03</div>
    <h3>Earn</h3>
<p>
  Get paid in PUSD for completing tasks, contributing to projects,
  and participating in ecosystem opportunities with no restrictions, just real earnings.
</p>
    </div>

  </div>
</section>

<section class="section">
  <div class="section-title">Roadmap</div>

  <div class="roadmap">
    <div class="roadmap-item">
      <span class="phase">Phase 1</span>
      <h4>Public MVP Launch</h4>
      <p>
        Launch the public MVP, onboard early learners, and run pilot cohorts to
        validate product-market fit.
      </p>
    </div>

    <div class="roadmap-item">
      <span class="phase">Phase 2</span>
      <h4>Bounties & Partnerships</h4>
      <p>
        Introduce bounties, project-based tracks, and early collaborations with
        ecosystem partners.
      </p>
    </div>

    <div class="roadmap-item">
      <span class="phase">Phase 3</span>
     <h4>PUSD Testnet Integration</h4>
<p>
  Integrate PUSD for rewards, bounties, and on-chain payouts across the platform.
</p>
    </div>

     
      
      
    <div class="roadmap-item">
      <span class="phase">Phase 4</span>
     <h4>Mainnet PUSD Payments & Scale</h4>
<p>
  Enable live PUSD payouts, expand partnerships, and scale global earning opportunities.
</p>
        Launch the token on mainnet, expand partnerships, and scale user
        acquisition.
      </p>
    </div>

  </div>

  <p class="roadmap-note">
    Product and traction come first.
  </p>
</section>

    </section>  <!-- END OF ROADMAP -->

<section class="section fade">
  <div class="info-card">
    <h2>Why This Matters</h2>
    <p>
      Millions of builders globally lack access to reliable payment systems.
      Buildary uses PUSD to enable anyone to learn, build, and earn stable USD
      directly on-chain without restrictions or intermediaries.
    </p>
  </div>
</section>

<!-- FINAL CTA -->
<section class="section fade">
    
<!-- FINAL CTA -->
<section class="section fade">
  <div class="info-card">
    <h2>Ready to Start Your Journey?</h2>
    <p>Join thousands building real skills for the future economy.</p>
    <a href="loginorsignup.php" class="hero-cta">Join Buildary Now</a>
  </div>
</section>
    
    

<!-- CONTACT -->
<section class="section fade">
  <div class="section-title">Contact</div>
  <div class="grid">
    <div class="card" style="padding:40px;">
      <form>
        <input type="text" placeholder="Name">
        <input type="email" placeholder="Email">
        <textarea placeholder="Message"></textarea>
        <button class="contact-btn">Send</button>
      </form>
    </div>

    <div class="info-card">
      <h2>
        <span style="color:blue;">B</span>
    <span style="color:orange;">U</span>
    <span style="color:red;">I</span>
    <span style="color:yellow;">L</span>
    <span style="color:gold;">D</span>
       <span style="color:skyblue;">A</span>
    <span style="color:brown;">R</span>
    <span style="color:black;">Y</span>
      </h2>
        <br>
      <p>Global decentralized education platform</p><br><br>
      <p>Telegram: @BuildaryEL</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<div class="footer">© 2026 Designed By Buildary • Learn Without Limits</div>

    
   

<script>
document.querySelectorAll('.faq-item').forEach(item=>{
  item.addEventListener('click',()=>{
    item.classList.toggle('active');
    const icon = item.querySelector('.faq-icon');
    icon.textContent = item.classList.contains('active') ? '−' : '+';
  });
});
</script>

<script>
/* Search suggestion autofill */
document.querySelectorAll('.search-suggestions button').forEach(btn=>{
  btn.addEventListener('click',()=>{
    document.getElementById('globalSearch').value = btn.textContent;
  });
});
</script>

<script>
/* Animate progress bars on view */
const progressBars = document.querySelectorAll('.progress-fill');

const progressObserver = new IntersectionObserver(entries=>{
  entries.forEach(entry=>{
    if(entry.isIntersecting){
      const bar = entry.target;
      bar.style.width = bar.dataset.progress + '%';
    }
  });
},{ threshold:0.4 });

progressBars.forEach(bar=>progressObserver.observe(bar));
</script>





<script>
gsap.registerPlugin(ScrollTrigger);

/* HERO */
gsap.from(".hero h1", {
  y: 60,
  opacity: 0,
  duration: 1.2,
  ease: "power4.out"
});

gsap.from(".hero p, .hero-cta", {
  y: 30,
  opacity: 0,
  duration: 1,
  delay: 0.3,
  stagger: 0.15,
  ease: "power3.out"
});

/* ECOSYSTEM CARDS */
gsap.from(".ecosystem-card", {
  scrollTrigger: {
    trigger: ".ecosystem-grid",
    start: "top 80%"
  },
  y: 60,
  opacity: 0,
  duration: 1,
  stagger: 0.15,
  ease: "power4.out"
});

/* SEARCH */
gsap.from(".search-box", {
  scrollTrigger: {
    trigger: ".search-section",
    start: "top 85%"
  },
  scale: 0.96,
  opacity: 0,
  duration: 0.8,
  ease: "power3.out"
});

/* HOW IT WORKS */
gsap.from(".how-card", {
  scrollTrigger: {
    trigger: ".how-grid",
    start: "top 80%"
  },
  y: 50,
  opacity: 0,
  duration: 0.9,
  stagger: 0.2,
  ease: "power4.out"
});
</script>



</body>
</html>
