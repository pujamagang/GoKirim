<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GoKirim — Kirim Lebih Cepat, Hidup Lebih Mudah</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
<style>
:root {
  --g50:#F0FDF4; --g100:#DCFCE7; --g200:#BBF7D0;
  --g400:#4ADE80; --g500:#22C55E; --g600:#16A34A;
  --g700:#15803D; --g800:#166534; --g900:#14532D;
  --ink:#0A1A0E; --ink2:#1E3A24; --muted:#4B7A57;
  --ghost:rgba(255,255,255,0.06);
  --r:18px;
}

*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}

body{
  font-family:'DM Sans',sans-serif;
  background:#0A1A0E;
  color:#fff;
  overflow-x:hidden;
}

/* ═══ NOISE OVERLAY ═══ */
body::before{
  content:'';
  position:fixed;inset:0;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  pointer-events:none;z-index:9999;opacity:.5;
}

/* ═══ NAV ═══ */
nav{
  position:fixed;top:0;left:0;right:0;z-index:100;
  padding:18px 6%;
  display:flex;align-items:center;justify-content:space-between;
  border-bottom:1px solid rgba(255,255,255,0.06);
  background:rgba(10,26,14,0.8);
  backdrop-filter:blur(20px);
  -webkit-backdrop-filter:blur(20px);
}
.nav-logo{
  font-family:'Syne',sans-serif;
  font-size:22px;font-weight:800;
  color:#fff;
  display:flex;align-items:center;gap:10px;
  text-decoration:none;
}
.nav-logo-icon{
  width:36px;height:36px;border-radius:10px;
  background:linear-gradient(135deg,var(--g500),var(--g700));
  display:flex;align-items:center;justify-content:center;
  font-size:18px;
  box-shadow:0 0 20px rgba(34,197,94,0.4);
}
.nav-links{display:flex;align-items:center;gap:32px;}
.nav-links a{
  color:rgba(255,255,255,0.55);
  text-decoration:none;font-size:14px;font-weight:500;
  transition:color .2s;
}
.nav-links a:hover{color:#fff;}
.nav-cta{
  background:linear-gradient(135deg,var(--g500),var(--g700));
  color:#fff;font-family:'Syne',sans-serif;
  font-size:13.5px;font-weight:700;
  padding:9px 22px;border-radius:100px;
  text-decoration:none;
  box-shadow:0 0 24px rgba(34,197,94,0.3);
  transition:transform .2s,box-shadow .2s;
}
.nav-cta:hover{transform:translateY(-1px);box-shadow:0 0 32px rgba(34,197,94,0.5);}

/* ═══ HERO ═══ */
.hero{
  min-height:100vh;
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  text-align:center;
  padding:120px 6% 80px;
  position:relative;overflow:hidden;
}

/* Glow orbs */
.hero::before{
  content:'';
  position:absolute;
  width:700px;height:700px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(34,197,94,0.18) 0%,transparent 70%);
  top:-100px;left:50%;transform:translateX(-50%);
  pointer-events:none;
  animation:breathe 6s ease-in-out infinite;
}
.hero::after{
  content:'';
  position:absolute;
  width:400px;height:400px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(74,222,128,0.1) 0%,transparent 70%);
  bottom:0;right:-100px;
  pointer-events:none;
  animation:breathe 8s ease-in-out infinite reverse;
}

@keyframes breathe{
  0%,100%{transform:translateX(-50%) scale(1);}
  50%{transform:translateX(-50%) scale(1.15);}
}

.hero-badge{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(34,197,94,0.12);
  border:1px solid rgba(34,197,94,0.3);
  border-radius:100px;padding:6px 16px;
  font-size:12.5px;font-weight:500;color:var(--g400);
  margin-bottom:28px;
  animation:fadeUp .6s ease both;
}
.badge-dot{width:6px;height:6px;border-radius:50%;background:var(--g400);animation:pulse 2s infinite;}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(74,222,128,.6);}50%{box-shadow:0 0 0 5px rgba(74,222,128,0);}}

.hero-title{
  font-family:'Syne',sans-serif;
  font-size:clamp(48px,7vw,96px);
  font-weight:800;
  line-height:1.0;
  letter-spacing:-2px;
  margin-bottom:24px;
  animation:fadeUp .7s .1s ease both;
}
.hero-title .line1{display:block;color:#fff;}
.hero-title .line2{
  display:block;
  background:linear-gradient(90deg,var(--g400),var(--g600));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
  background-clip:text;
}
.hero-title .line3{display:block;color:rgba(255,255,255,0.3);}

.hero-sub{
  font-size:clamp(16px,2vw,19px);
  color:rgba(255,255,255,0.5);
  line-height:1.7;
  max-width:560px;
  margin-bottom:44px;
  font-weight:300;
  animation:fadeUp .7s .2s ease both;
}

.hero-btns{
  display:flex;align-items:center;gap:14px;flex-wrap:wrap;justify-content:center;
  margin-bottom:72px;
  animation:fadeUp .7s .3s ease both;
}
.btn-primary{
  display:inline-flex;align-items:center;gap:9px;
  background:linear-gradient(135deg,var(--g500),var(--g700));
  color:#fff;font-family:'Syne',sans-serif;
  font-size:15px;font-weight:700;
  padding:14px 32px;border-radius:100px;
  text-decoration:none;
  box-shadow:0 0 32px rgba(34,197,94,0.35);
  transition:all .2s;
  border:none;cursor:pointer;
}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 0 48px rgba(34,197,94,0.5);}
.btn-secondary{
  display:inline-flex;align-items:center;gap:9px;
  background:rgba(255,255,255,0.06);
  border:1px solid rgba(255,255,255,0.12);
  color:#fff;font-family:'Syne',sans-serif;
  font-size:15px;font-weight:600;
  padding:14px 32px;border-radius:100px;
  text-decoration:none;
  transition:all .2s;
}
.btn-secondary:hover{background:rgba(255,255,255,0.1);border-color:rgba(255,255,255,0.2);}

/* Phone mockup */
.hero-mockup{
  position:relative;
  animation:fadeUp .8s .4s ease both;
  z-index:1;
}
.phone-wrap{
  position:relative;
  width:280px;
  margin:0 auto;
}
.phone-frame{
  width:280px;
  background:linear-gradient(145deg,#1A3022,#0F1F14);
  border:1.5px solid rgba(34,197,94,0.2);
  border-radius:40px;
  padding:18px;
  box-shadow:
    0 0 0 6px rgba(34,197,94,0.06),
    0 40px 80px rgba(0,0,0,0.6),
    0 0 80px rgba(34,197,94,0.12);
}
.phone-screen{
  background:linear-gradient(160deg,#0F2714,#0A1A0E);
  border-radius:28px;
  padding:20px 16px;
  min-height:480px;
  border:1px solid rgba(34,197,94,0.1);
  overflow:hidden;
  position:relative;
}
.phone-notch{
  width:80px;height:22px;background:#0A1A0E;
  border-radius:0 0 16px 16px;
  margin:0 auto 16px;
  border:1px solid rgba(34,197,94,0.1);
  border-top:none;
}
.phone-status{
  display:flex;justify-content:space-between;
  font-size:10px;color:rgba(255,255,255,0.4);
  margin-bottom:18px;
  font-family:'Syne',sans-serif;font-weight:600;
}

/* mini card in phone */
.mini-hero-card{
  background:linear-gradient(135deg,var(--g700),var(--g900));
  border-radius:16px;padding:14px;margin-bottom:12px;
  position:relative;overflow:hidden;
}
.mini-hero-card::before{
  content:'🚚';position:absolute;right:-4px;bottom:-4px;
  font-size:52px;opacity:0.15;
}
.mhc-label{font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;opacity:.6;margin-bottom:4px;}
.mhc-value{font-family:'Syne',sans-serif;font-size:22px;font-weight:800;}
.mhc-sub{font-size:9.5px;opacity:.65;margin-top:3px;}

.mini-stats{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:12px;}
.mini-stat{
  background:rgba(255,255,255,0.05);
  border:1px solid rgba(34,197,94,0.15);
  border-radius:12px;padding:10px;
}
.ms-icon{font-size:14px;margin-bottom:4px;}
.ms-val{font-family:'Syne',sans-serif;font-size:14px;font-weight:800;}
.ms-lbl{font-size:9px;color:rgba(255,255,255,0.45);font-weight:500;}

.mini-order{
  background:rgba(255,255,255,0.04);
  border:1px solid rgba(34,197,94,0.1);
  border-radius:12px;padding:10px 12px;
  margin-bottom:8px;
  display:flex;align-items:center;gap:10px;
}
.mo-dot{width:8px;height:8px;border-radius:50%;background:var(--g400);flex-shrink:0;animation:pulse 2s infinite;}
.mo-info{flex:1;}
.mo-resi{font-size:10px;font-weight:700;color:var(--g400);font-family:monospace;}
.mo-addr{font-size:9.5px;color:rgba(255,255,255,0.45);}
.mo-price{font-size:11px;font-weight:800;color:#fff;}

/* Floating badges around phone */
.float-badge{
  position:absolute;
  background:rgba(10,26,14,0.9);
  border:1px solid rgba(34,197,94,0.3);
  border-radius:12px;padding:10px 14px;
  backdrop-filter:blur(10px);
  font-size:12px;font-weight:600;
  white-space:nowrap;
  box-shadow:0 8px 32px rgba(0,0,0,0.4);
}
.fb-1{top:40px;right:-110px;animation:floatY 4s ease-in-out infinite;}
.fb-2{bottom:120px;left:-120px;animation:floatY 5s 1s ease-in-out infinite;}
.fb-3{bottom:40px;right:-90px;animation:floatY 4.5s .5s ease-in-out infinite;}
@keyframes floatY{0%,100%{transform:translateY(0);}50%{transform:translateY(-8px);}}

/* ═══ STATS BAND ═══ */
.stats-band{
  padding:60px 6%;
  border-top:1px solid rgba(255,255,255,0.06);
  border-bottom:1px solid rgba(255,255,255,0.06);
  display:grid;grid-template-columns:repeat(4,1fr);
  gap:40px;
}
@media(max-width:768px){.stats-band{grid-template-columns:repeat(2,1fr);gap:24px;}}
.sb-item{text-align:center;}
.sb-num{
  font-family:'Syne',sans-serif;
  font-size:clamp(36px,4vw,52px);
  font-weight:800;
  background:linear-gradient(135deg,#fff,var(--g400));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;
  background-clip:text;
  margin-bottom:6px;
}
.sb-lbl{font-size:14px;color:rgba(255,255,255,0.4);font-weight:400;}

/* ═══ FEATURES ═══ */
.features{padding:100px 6%;}
.section-tag{
  display:inline-flex;align-items:center;gap:8px;
  background:rgba(34,197,94,0.1);border:1px solid rgba(34,197,94,0.2);
  border-radius:100px;padding:5px 14px;
  font-size:12px;font-weight:600;color:var(--g400);
  margin-bottom:16px;
}
.section-title{
  font-family:'Syne',sans-serif;
  font-size:clamp(32px,4vw,52px);
  font-weight:800;line-height:1.1;
  letter-spacing:-1px;
  margin-bottom:16px;
}
.section-sub{
  font-size:17px;color:rgba(255,255,255,0.45);
  line-height:1.7;max-width:500px;font-weight:300;
}

.features-grid{
  display:grid;grid-template-columns:repeat(3,1fr);
  gap:16px;margin-top:60px;
}
@media(max-width:900px){.features-grid{grid-template-columns:1fr 1fr;}}
@media(max-width:580px){.features-grid{grid-template-columns:1fr;}}

.feat-card{
  background:rgba(255,255,255,0.03);
  border:1px solid rgba(255,255,255,0.07);
  border-radius:20px;padding:28px;
  transition:all .3s;
  position:relative;overflow:hidden;
}
.feat-card::before{
  content:'';
  position:absolute;inset:0;
  background:linear-gradient(135deg,rgba(34,197,94,0.06),transparent);
  opacity:0;transition:opacity .3s;
  border-radius:20px;
}
.feat-card:hover{
  border-color:rgba(34,197,94,0.25);
  transform:translateY(-4px);
  box-shadow:0 20px 40px rgba(0,0,0,0.3);
}
.feat-card:hover::before{opacity:1;}
.feat-icon{
  width:48px;height:48px;border-radius:14px;
  background:linear-gradient(135deg,rgba(34,197,94,0.2),rgba(22,163,74,0.1));
  border:1px solid rgba(34,197,94,0.2);
  display:flex;align-items:center;justify-content:center;
  font-size:22px;margin-bottom:18px;
}
.feat-title{
  font-family:'Syne',sans-serif;
  font-size:17px;font-weight:700;margin-bottom:10px;
}
.feat-desc{font-size:14px;color:rgba(255,255,255,0.45);line-height:1.7;font-weight:300;}

/* ═══ HOW IT WORKS ═══ */
.how{
  padding:100px 6%;
  background:rgba(255,255,255,0.015);
  border-top:1px solid rgba(255,255,255,0.06);
  border-bottom:1px solid rgba(255,255,255,0.06);
}
.steps{
  display:grid;grid-template-columns:repeat(4,1fr);
  gap:0;margin-top:60px;
  position:relative;
}
.steps::before{
  content:'';
  position:absolute;
  top:32px;left:12.5%;right:12.5%;
  height:1px;
  background:linear-gradient(90deg,transparent,rgba(34,197,94,0.3),rgba(34,197,94,0.3),transparent);
}
@media(max-width:768px){
  .steps{grid-template-columns:1fr 1fr;gap:32px;}
  .steps::before{display:none;}
}
.step{text-align:center;padding:0 20px;}
.step-num{
  width:64px;height:64px;
  border-radius:50%;
  background:linear-gradient(135deg,var(--g600),var(--g800));
  border:3px solid var(--g700);
  display:flex;align-items:center;justify-content:center;
  font-family:'Syne',sans-serif;font-size:22px;font-weight:800;
  margin:0 auto 20px;
  position:relative;z-index:1;
  box-shadow:0 0 24px rgba(34,197,94,0.3);
}
.step-title{font-family:'Syne',sans-serif;font-size:16px;font-weight:700;margin-bottom:8px;}
.step-desc{font-size:13.5px;color:rgba(255,255,255,0.4);line-height:1.6;font-weight:300;}

/* ═══ ROLES ═══ */
.roles{padding:100px 6%;}
.roles-grid{display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px;margin-top:60px;}
@media(max-width:768px){.roles-grid{grid-template-columns:1fr;}}

.role-card{
  border-radius:24px;padding:36px;
  position:relative;overflow:hidden;
  transition:transform .3s;
}
.role-card:hover{transform:translateY(-6px);}
.role-card.customer{
  background:linear-gradient(145deg,#0F2420,#091810);
  border:1px solid rgba(34,197,94,0.2);
}
.role-card.driver{
  background:linear-gradient(145deg,#101C2E,#08111E);
  border:1px solid rgba(59,130,246,0.2);
}
.role-card.admin{
  background:linear-gradient(145deg,#1E1408,#120D04);
  border:1px solid rgba(245,158,11,0.2);
}
.role-bg{
  position:absolute;right:-20px;bottom:-20px;
  font-size:120px;opacity:0.07;
  pointer-events:none;
}
.role-chip{
  display:inline-flex;align-items:center;gap:6px;
  font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.8px;
  padding:4px 12px;border-radius:100px;margin-bottom:20px;
}
.customer .role-chip{background:rgba(34,197,94,0.15);color:var(--g400);border:1px solid rgba(34,197,94,0.2);}
.driver   .role-chip{background:rgba(59,130,246,0.15);color:#60A5FA;border:1px solid rgba(59,130,246,0.2);}
.admin    .role-chip{background:rgba(245,158,11,0.15);color:#FCD34D;border:1px solid rgba(245,158,11,0.2);}

.role-title{
  font-family:'Syne',sans-serif;
  font-size:26px;font-weight:800;margin-bottom:12px;
}
.role-desc{
  font-size:14px;color:rgba(255,255,255,0.45);
  line-height:1.7;font-weight:300;margin-bottom:24px;
}
.role-features{list-style:none;display:flex;flex-direction:column;gap:8px;}
.role-features li{
  display:flex;align-items:center;gap:8px;
  font-size:13.5px;color:rgba(255,255,255,0.6);
}
.role-features li::before{
  content:'✓';
  width:18px;height:18px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:10px;font-weight:700;flex-shrink:0;
}
.customer .role-features li::before{background:rgba(34,197,94,0.2);color:var(--g400);}
.driver   .role-features li::before{background:rgba(59,130,246,0.2);color:#60A5FA;}
.admin    .role-features li::before{background:rgba(245,158,11,0.2);color:#FCD34D;}

/* ═══ CTA ═══ */
.cta-section{
  padding:120px 6%;
  text-align:center;
  position:relative;overflow:hidden;
}
.cta-section::before{
  content:'';
  position:absolute;
  width:600px;height:600px;
  border-radius:50%;
  background:radial-gradient(circle,rgba(34,197,94,0.15) 0%,transparent 70%);
  top:50%;left:50%;transform:translate(-50%,-50%);
  pointer-events:none;
}
.cta-title{
  font-family:'Syne',sans-serif;
  font-size:clamp(36px,5vw,68px);
  font-weight:800;line-height:1.1;
  letter-spacing:-1.5px;
  margin-bottom:20px;
  position:relative;
}
.cta-sub{
  font-size:18px;color:rgba(255,255,255,0.45);
  margin-bottom:44px;font-weight:300;
  position:relative;
}
.cta-btns{
  display:flex;align-items:center;justify-content:center;
  gap:14px;flex-wrap:wrap;
  position:relative;
}
.cta-download{
  display:inline-flex;align-items:center;gap:10px;
  background:rgba(255,255,255,0.06);
  border:1px solid rgba(255,255,255,0.12);
  border-radius:14px;padding:12px 20px;
  text-decoration:none;color:#fff;
  transition:all .2s;
}
.cta-download:hover{background:rgba(255,255,255,0.1);transform:translateY(-2px);}
.cta-download-icon{font-size:28px;}
.cta-download-text{text-align:left;}
.cta-download-text small{display:block;font-size:10px;color:rgba(255,255,255,0.4);font-weight:400;}
.cta-download-text strong{display:block;font-family:'Syne',sans-serif;font-size:15px;font-weight:700;}

/* ═══ FOOTER ═══ */
footer{
  padding:60px 6% 40px;
  border-top:1px solid rgba(255,255,255,0.06);
}
.footer-grid{
  display:grid;grid-template-columns:2fr 1fr 1fr 1fr;
  gap:48px;margin-bottom:48px;
}
@media(max-width:768px){.footer-grid{grid-template-columns:1fr 1fr;gap:32px;}}
.footer-brand p{
  font-size:13.5px;color:rgba(255,255,255,0.35);
  line-height:1.7;margin-top:14px;max-width:280px;font-weight:300;
}
.footer-col-title{
  font-family:'Syne',sans-serif;
  font-size:13px;font-weight:700;text-transform:uppercase;
  letter-spacing:.8px;color:rgba(255,255,255,0.3);
  margin-bottom:16px;
}
.footer-links{list-style:none;display:flex;flex-direction:column;gap:10px;}
.footer-links a{
  font-size:14px;color:rgba(255,255,255,0.5);
  text-decoration:none;transition:color .2s;font-weight:300;
}
.footer-links a:hover{color:#fff;}
.footer-bottom{
  display:flex;align-items:center;justify-content:space-between;
  padding-top:28px;border-top:1px solid rgba(255,255,255,0.06);
  font-size:13px;color:rgba(255,255,255,0.25);
  flex-wrap:wrap;gap:12px;
}

/* ═══ SCROLL REVEAL ═══ */
.reveal{opacity:0;transform:translateY(30px);transition:opacity .7s ease,transform .7s ease;}
.reveal.visible{opacity:1;transform:translateY(0);}

/* Stagger */
.reveal-d1{transition-delay:.1s;}
.reveal-d2{transition-delay:.2s;}
.reveal-d3{transition-delay:.3s;}
.reveal-d4{transition-delay:.4s;}

@keyframes fadeUp{from{opacity:0;transform:translateY(24px);}to{opacity:1;transform:translateY(0);}}

/* ═══ RESPONSIVE NAV ═══ */
@media(max-width:768px){
  .nav-links{display:none;}
  .float-badge{display:none;}
  .phone-wrap{width:240px;}
  .phone-frame{width:240px;}
}
</style>
</head>
<body>

<!-- NAV -->
<nav>
  <a href="#" class="nav-logo">
    <div class="nav-logo-icon">🚚</div>
    GoKirim
  </a>
  <div class="nav-links">
    <a href="#features">Fitur</a>
    <a href="#how">Cara Kerja</a>
    <a href="#roles">Untuk Siapa</a>
    <a href="#cta">Download</a>
  </div>
  <div style="display:flex;align-items:center;gap:10px;">
    <a href="{{ route('login') }}" style="color:rgba(255,255,255,0.65);text-decoration:none;font-size:14px;font-weight:500;transition:color .2s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.65)'">Masuk</a>
    <a href="{{ route('register') }}" class="nav-cta">Daftar Gratis →</a>
  </div>
</nav>


<!-- HERO -->
<section class="hero">
  <div class="hero-badge">
    <span class="badge-dot"></span>
    Platform pengiriman terpercaya di Yogyakarta
  </div>
  <h1 class="hero-title">
    <span class="line1">Kirim Lebih</span>
    <span class="line2">Cepat & Mudah</span>
    <span class="line3">Bersama GoKirim</span>
  </h1>
  <p class="hero-sub">
    Solusi pengiriman barang dan antar jemput yang cepat, transparan, dan terpercaya. Hubungkan customer dengan driver profesional dalam hitungan detik.
  </p>
  <div class="hero-btns">
    <a href="{{ route('register') }}" class="btn-primary">
      🚀 Daftar Sekarang — Gratis
    </a>
    <a href="{{ route('login') }}" class="btn-secondary">
      Sudah punya akun →
    </a>
  </div>

  <!-- Phone Mockup -->
  <div class="hero-mockup">
    <div class="phone-wrap">
      <div class="phone-frame">
        <div class="phone-screen">
          <div class="phone-notch"></div>
          <div class="phone-status">
            <span>9:41</span>
            <span>GoKirim</span>
            <span>●●●</span>
          </div>

          <div class="mini-hero-card">
            <div class="mhc-label">Pendapatan Hari Ini</div>
            <div class="mhc-value">Rp 245.500</div>
            <div class="mhc-sub">↑ 12% dari kemarin · 8 order selesai</div>
          </div>

          <div class="mini-stats">
            <div class="mini-stat">
              <div class="ms-icon">📦</div>
              <div class="ms-val">3</div>
              <div class="ms-lbl">Order Masuk</div>
            </div>
            <div class="mini-stat">
              <div class="ms-icon">⭐</div>
              <div class="ms-val">4.9</div>
              <div class="ms-lbl">Rating</div>
            </div>
            <div class="mini-stat">
              <div class="ms-icon">✅</div>
              <div class="ms-val">47</div>
              <div class="ms-lbl">Selesai</div>
            </div>
            <div class="mini-stat">
              <div class="ms-icon">🗺️</div>
              <div class="ms-val">GPS</div>
              <div class="ms-lbl">Live</div>
            </div>
          </div>

          <div class="mini-order">
            <div class="mo-dot"></div>
            <div class="mo-info">
              <div class="mo-resi">#00142</div>
              <div class="mo-addr">Malioboro → Kotagede</div>
            </div>
            <div class="mo-price">Rp 18k</div>
          </div>

          <div class="mini-order" style="opacity:.6">
            <div class="mo-dot" style="background:#3B82F6;"></div>
            <div class="mo-info">
              <div class="mo-resi" style="color:#60A5FA">#00141</div>
              <div class="mo-addr">Sleman → Bantul</div>
            </div>
            <div class="mo-price">Rp 35k</div>
          </div>

        </div>
      </div>

      <!-- Floating badges -->
      <div class="float-badge fb-1">
        ✅ Order diterima!
      </div>
      <div class="float-badge fb-2">
        📍 Driver 2 menit lagi
      </div>
      <div class="float-badge fb-3">
        💰 +Rp 18.000
      </div>
    </div>
  </div>
</section>


<!-- STATS BAND -->
<div class="stats-band reveal">
  <div class="sb-item">
    <div class="sb-num">10K+</div>
    <div class="sb-lbl">Pengiriman Selesai</div>
  </div>
  <div class="sb-item">
    <div class="sb-num">500+</div>
    <div class="sb-lbl">Driver Aktif</div>
  </div>
  <div class="sb-item">
    <div class="sb-num">4.9★</div>
    <div class="sb-lbl">Rating Platform</div>
  </div>
  <div class="sb-item">
    <div class="sb-num">< 5 mnt</div>
    <div class="sb-lbl">Respons Driver</div>
  </div>
</div>


<!-- FEATURES -->
<section class="features" id="features">
  <div class="reveal">
    <div class="section-tag">⚡ Fitur Unggulan</div>
    <h2 class="section-title">Semua yang kamu<br>butuhkan, ada di sini.</h2>
    <p class="section-sub">Dari pelacakan real-time hingga sistem pembayaran yang aman — GoKirim punya segalanya.</p>
  </div>
  <div class="features-grid">
    <div class="feat-card reveal reveal-d1">
      <div class="feat-icon">📍</div>
      <div class="feat-title">Tracking Real-time</div>
      <div class="feat-desc">Pantau posisi driver secara langsung di peta. Tidak ada lagi tebak-tebakan, semua transparan.</div>
    </div>
    <div class="feat-card reveal reveal-d2">
      <div class="feat-icon">⚡</div>
      <div class="feat-title">Respons Cepat</div>
      <div class="feat-desc">Driver menerima notifikasi instan. Order kamu diproses dalam hitungan detik, bukan menit.</div>
    </div>
    <div class="feat-card reveal reveal-d3">
      <div class="feat-icon">💳</div>
      <div class="feat-title">Multi Pembayaran</div>
      <div class="feat-desc">Bayar via transfer bank, QRIS, e-wallet, atau tunai. Semua metode didukung dengan aman.</div>
    </div>
    <div class="feat-card reveal reveal-d1">
      <div class="feat-icon">🏍️</div>
      <div class="feat-title">Pilih Kendaraan</div>
      <div class="feat-desc">Motor, mobil, pickup, atau truk — pilih sesuai kebutuhanmu. Driver yang cocok otomatis ditugaskan.</div>
    </div>
    <div class="feat-card reveal reveal-d2">
      <div class="feat-icon">⭐</div>
      <div class="feat-title">Sistem Rating</div>
      <div class="feat-desc">Berikan ulasan setelah pengiriman. Kualitas terjaga karena kami peduli dengan kepuasan kamu.</div>
    </div>
    <div class="feat-card reveal reveal-d3">
      <div class="feat-icon">💬</div>
      <div class="feat-title">Chat Langsung</div>
      <div class="feat-desc">Komunikasi langsung dengan driver via fitur chat in-app. Tidak perlu berbagi nomor pribadi.</div>
    </div>
  </div>
</section>


<!-- HOW IT WORKS -->
<section class="how" id="how">
  <div style="text-align:center;" class="reveal">
    <div class="section-tag">📋 Cara Kerja</div>
    <h2 class="section-title">Mudah dalam 4 langkah</h2>
    <p class="section-sub" style="margin:0 auto;">Dari pesan hingga barang sampai — prosesnya sesederhana ini.</p>
  </div>
  <div class="steps">
    <div class="step reveal reveal-d1">
      <div class="step-num">1</div>
      <div class="step-title">Buat Order</div>
      <div class="step-desc">Isi alamat penjemputan, tujuan, jenis kendaraan, dan detail barang.</div>
    </div>
    <div class="step reveal reveal-d2">
      <div class="step-num">2</div>
      <div class="step-title">Driver Menerima</div>
      <div class="step-desc">Driver terdekat dengan kendaraan yang sesuai menerima order kamu secara otomatis.</div>
    </div>
    <div class="step reveal reveal-d3">
      <div class="step-num">3</div>
      <div class="step-title">Lacak Perjalanan</div>
      <div class="step-desc">Pantau posisi driver secara real-time. Chat langsung jika ada pertanyaan.</div>
    </div>
    <div class="step reveal reveal-d4">
      <div class="step-num">4</div>
      <div class="step-title">Barang Tiba!</div>
      <div class="step-desc">Konfirmasi penerimaan, bayar, dan beri rating untuk driver kamu.</div>
    </div>
  </div>
</section>


<!-- ROLES -->
<section class="roles" id="roles">
  <div class="reveal">
    <div class="section-tag">👥 Untuk Siapa</div>
    <h2 class="section-title">Satu platform,<br>tiga peran.</h2>
    <p class="section-sub">GoKirim dirancang untuk memenuhi kebutuhan semua pihak dalam ekosistem pengiriman.</p>
  </div>
  <div class="roles-grid">

    <div class="role-card customer reveal reveal-d1">
      <div class="role-bg">📦</div>
      <div class="role-chip">👤 Customer</div>
      <div class="role-title">Kirim & Terima Barang</div>
      <div class="role-desc">Pesan pengiriman kapan saja, pantau statusnya, dan bayar dengan cara yang paling nyaman.</div>
      <ul class="role-features">
        <li>Buat order dalam 1 menit</li>
        <li>Tracking GPS real-time</li>
        <li>Multi metode pembayaran</li>
        <li>Riwayat lengkap pesanan</li>
        <li>Sistem rating & ulasan</li>
      </ul>
    </div>

    <div class="role-card driver reveal reveal-d2">
      <div class="role-bg">🚚</div>
      <div class="role-chip" style="background:rgba(59,130,246,0.15);color:#60A5FA;border-color:rgba(59,130,246,0.2)">🚚 Driver</div>
      <div class="role-title">Terima Order & Cuan</div>
      <div class="role-desc">Terima order sesuai kendaraanmu, navigasi terintegrasi, dan lihat penghasilan secara transparan.</div>
      <ul class="role-features" style="--chip-bg:rgba(59,130,246,0.2);--chip-color:#60A5FA;">
        <li>Order sesuai jenis kendaraan</li>
        <li>Dashboard penghasilan detail</li>
        <li>GPS navigasi terintegrasi</li>
        <li>Tarik saldo langsung</li>
        <li>Statistik performa harian</li>
      </ul>
    </div>

    <div class="role-card admin reveal reveal-d3">
      <div class="role-bg">⚙️</div>
      <div class="role-chip" style="background:rgba(245,158,11,0.15);color:#FCD34D;border-color:rgba(245,158,11,0.2)">🛡️ Admin</div>
      <div class="role-title">Kelola Semua</div>
      <div class="role-desc">Monitor seluruh aktivitas platform, verifikasi pembayaran, kelola driver, dan analisa performa bisnis.</div>
      <ul class="role-features">
        <li>Dashboard revenue real-time</li>
        <li>Manajemen driver & customer</li>
        <li>Verifikasi & refund pembayaran</li>
        <li>Sistem voucher & promo</li>
        <li>Laporan statistik lengkap</li>
      </ul>
    </div>

  </div>
</section>


<!-- CTA -->
<section class="cta-section" id="cta">
  <h2 class="cta-title reveal">
    Siap memulai<br>
    <span style="background:linear-gradient(90deg,var(--g400),var(--g600));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">perjalanan bersama?</span>
  </h2>
  <p class="cta-sub reveal">Bergabung dengan ribuan pengguna dan driver yang sudah mempercayai GoKirim.</p>
  <div class="cta-btns reveal">
    <a href="{{ route('register') }}" class="btn-primary" style="font-size:16px;padding:16px 36px;">
      🚀 Daftar Sekarang — Gratis
    </a>
    <a href="{{ route('login') }}" class="btn-secondary" style="font-size:16px;padding:16px 36px;">
      Masuk ke Akun →
    </a>
  </div>
  <div style="margin-top:20px;font-size:13px;color:rgba(255,255,255,0.25);" class="reveal">
    Tidak perlu kartu kredit · Daftar dalam 30 detik
  </div>
</section>


<!-- FOOTER -->
<footer>
  <div class="footer-grid">
    <div class="footer-brand">
      <a href="#" class="nav-logo" style="font-size:20px;">
        <div class="nav-logo-icon" style="width:32px;height:32px;font-size:16px;">🚚</div>
        GoKirim
      </a>
      <p>Platform pengiriman barang dan antar jemput terpercaya. Menghubungkan customer dan driver secara efisien dan transparan.</p>
    </div>
    <div>
      <div class="footer-col-title">Platform</div>
      <ul class="footer-links">
        <li><a href="#">Untuk Customer</a></li>
        <li><a href="#">Untuk Driver</a></li>
        <li><a href="#">Untuk Bisnis</a></li>
        <li><a href="#">Harga</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Perusahaan</div>
      <ul class="footer-links">
        <li><a href="#">Tentang Kami</a></li>
        <li><a href="#">Karir</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Press</a></li>
      </ul>
    </div>
    <div>
      <div class="footer-col-title">Bantuan</div>
      <ul class="footer-links">
        <li><a href="#">FAQ</a></li>
        <li><a href="#">Hubungi Kami</a></li>
        <li><a href="#">Kebijakan Privasi</a></li>
        <li><a href="#">Syarat & Ketentuan</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <span>© 2026 GoKirim. Semua hak dilindungi.</span>
    <span>Dibuat dengan ❤️ di Yogyakarta</span>
  </div>
</footer>


<script>
// Scroll reveal
const observer = new IntersectionObserver((entries) => {
  entries.forEach(el => {
    if (el.isIntersecting) {
      el.target.classList.add('visible');
    }
  });
}, { threshold: 0.12 });

document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

// Counter animation
function animateCounter(el, target, suffix='') {
  let current = 0;
  const step  = target / 60;
  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = Math.floor(current).toLocaleString('id-ID') + suffix;
    if (current >= target) clearInterval(timer);
  }, 16);
}

// Animate stats on scroll
const statsObs = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      statsObs.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });
</script>

</body>
</html>