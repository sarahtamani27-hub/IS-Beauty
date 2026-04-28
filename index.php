<?php
require_once 'pages/auth.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IS Beauty — Cosmétiques Premium</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400;1,700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#f5f0eb;
      --bg2:#ede8e1;
      --white:#ffffff;
      --dark:#1a1a18;
      --mid:#5c5a56;
      --light:#9a9690;
      --accent:#8a7c6e;
      --green:#4a5a48;
      --rose:#c4a882;
      --tr:.4s cubic-bezier(.4,0,.2,1);
    }
    *{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--dark);overflow-x:hidden;}
    a{text-decoration:none;color:inherit;}
    ul{list-style:none;}
    ::-webkit-scrollbar{width:4px;}
    ::-webkit-scrollbar-thumb{background:var(--accent);border-radius:99px;}

    /* ===== HEADER ===== */
    header{
      position:fixed;top:0;left:0;right:0;z-index:1000;
      height:64px;padding:0 40px;
      display:flex;align-items:center;justify-content:space-between;
      background:rgba(245,240,235,.92);
      backdrop-filter:blur(20px);
      border-bottom:1px solid rgba(154,150,144,.15);
      transition:box-shadow var(--tr);
    }
    header.scrolled{box-shadow:0 2px 20px rgba(0,0,0,.06);}
    .logo{
      font-family:'Playfair Display',serif;
      font-size:1.5rem;font-style:italic;font-weight:700;
      color:var(--dark);letter-spacing:-.02em;
    }
    nav{display:flex;align-items:center;gap:0;}
    .nav-dd{position:relative;}
    nav a,.nav-dd>a{
      padding:8px 14px;font-size:.78rem;font-weight:400;
      letter-spacing:.08em;text-transform:uppercase;
      color:var(--mid);transition:color var(--tr);
    }
    nav a:hover,.nav-dd>a:hover{color:var(--dark);}
    .arr{font-size:.55rem;transition:transform var(--tr);}
    .nav-dd:hover .arr{transform:rotate(180deg);}
    .dd-menu{
      position:absolute;top:calc(100% + 8px);left:50%;
      transform:translateX(-50%) translateY(-6px);
      background:var(--white);
      border-radius:12px;
      box-shadow:0 12px 40px rgba(0,0,0,.1);
      border:1px solid rgba(0,0,0,.06);
      min-width:220px;padding:8px;
      opacity:0;visibility:hidden;
      transition:all var(--tr);pointer-events:none;
    }
    .nav-dd:hover .dd-menu{opacity:1;visibility:visible;transform:translateX(-50%) translateY(0);pointer-events:auto;}
    .dd-menu a{
      display:flex;align-items:center;gap:10px;
      padding:10px 14px;border-radius:8px;
      font-size:.82rem;letter-spacing:0;text-transform:none;
      color:var(--mid);transition:var(--tr);
    }
    .dd-menu a:hover{background:var(--bg);color:var(--dark);}
    .dd-div{height:1px;background:rgba(0,0,0,.06);margin:4px 10px;}
    .header-right{display:flex;align-items:center;gap:8px;}
    .cart-btn{
      width:36px;height:36px;border-radius:50%;
      background:none;border:none;cursor:pointer;
      font-size:.95rem;display:flex;align-items:center;justify-content:center;
      color:var(--mid);transition:var(--tr);position:relative;
    }
    .cart-btn:hover{background:var(--bg2);color:var(--dark);}
    .cart-badge{
      position:absolute;top:-1px;right:-1px;
      width:15px;height:15px;border-radius:50%;
      background:var(--dark);color:white;
      font-size:.52rem;font-weight:600;
      display:none;align-items:center;justify-content:center;
    }
    .btn-sm{
      padding:8px 18px;border-radius:50px;
      font-family:'Inter',sans-serif;font-size:.75rem;
      font-weight:500;letter-spacing:.06em;text-transform:uppercase;
      cursor:pointer;border:none;transition:var(--tr);
    }
    .btn-dark{background:var(--dark);color:white;}
    .btn-dark:hover{background:#333;}
    .btn-outline-dark{background:transparent;color:var(--dark);border:1px solid var(--dark);}
    .btn-outline-dark:hover{background:var(--dark);color:white;}
    .user-menu{position:relative;}
    .user-btn{
      display:flex;align-items:center;gap:6px;padding:7px 14px;
      border-radius:50px;background:var(--bg2);color:var(--dark);
      border:none;cursor:pointer;font-family:'Inter',sans-serif;
      font-size:.78rem;font-weight:500;transition:var(--tr);
    }
    .user-btn:hover{background:#e0dbd4;}
    .user-dd{
      position:absolute;top:calc(100% + 8px);right:0;
      background:var(--white);border-radius:12px;
      box-shadow:0 12px 40px rgba(0,0,0,.1);
      border:1px solid rgba(0,0,0,.06);
      min-width:160px;padding:6px;
      opacity:0;visibility:hidden;transition:all var(--tr);
    }
    .user-menu:hover .user-dd{opacity:1;visibility:visible;}
    .user-dd a{
      display:flex;align-items:center;gap:8px;
      padding:9px 12px;border-radius:8px;
      font-size:.82rem;color:#c0392b;transition:var(--tr);
    }
    .user-dd a:hover{background:#fff5f5;}

    /* ===== WELCOME ===== */
    .welcome-bar{
      background:var(--dark);color:rgba(255,255,255,.8);
      text-align:center;padding:9px;font-size:.78rem;
      letter-spacing:.04em;margin-top:64px;
    }
    .welcome-bar strong{color:var(--rose);}

    /* ===== HERO — pleine page avec grand texte ===== */
    .hero{
      position:relative;
      height:calc(100vh - 64px);
      overflow:hidden;
      background:var(--bg2);
      display:flex;align-items:flex-end;
      margin-top:64px;
    }
    .hero-bg{
      position:absolute;inset:0;
      background-image:
        url('https://img.freepik.com/photos-gratuite/haute-vue-angle-beaute-cremes-fleurs-marbre_23-2147879025.jpg?semt=ais_hybrid&w=740&q=80'),
        url('https://img.freepik.com/photos-gratuite/haute-vue-angle-beaute-cremes-fleurs-marbre_23-2147879025.jpg?semt=ais_hybrid&w=740&q=80'),
        url('https://img.freepik.com/photos-gratuite/haute-vue-angle-beaute-cremes-fleurs-marbre_23-2147879025.jpg?semt=ais_hybrid&w=740&q=80'),
        linear-gradient(160deg,#e8d5c4 0%,#d4b8a0 40%,#c4a882 100%);
      background-size:cover;
      background-position:center center;
      overflow:hidden;
    }
    .hero-bg::after{
      content:'';position:absolute;inset:0;
      background:linear-gradient(0deg,rgba(26,26,24,.72) 0%,rgba(26,26,24,.35) 50%,rgba(26,26,24,.15) 100%);
    }
    /* Grand texte décoratif en fond */
    .hero-big-text{
      position:absolute;bottom:-0.18em;left:-.02em;
      font-family:'Playfair Display',serif;
      font-size:clamp(8rem,22vw,20rem);
      font-weight:900;font-style:italic;
      color:rgba(255,255,255,.12);
      line-height:1;
      pointer-events:none;
      white-space:nowrap;
      z-index:1;
    }
    .hero-content{
      position:relative;z-index:2;
      padding:0 60px 60px;
      color:white;
      max-width:700px;
    }
    .hero-tag{
      display:inline-block;
      padding:5px 14px;border-radius:50px;
      background:rgba(255,255,255,.15);
      backdrop-filter:blur(8px);
      font-size:.72rem;font-weight:500;letter-spacing:.1em;
      text-transform:uppercase;color:rgba(255,255,255,.9);
      margin-bottom:20px;border:1px solid rgba(255,255,255,.2);
    }
    .hero h1{
      font-family:'Playfair Display',serif;
      font-size:clamp(2.5rem,6vw,5rem);
      font-weight:700;line-height:1.1;
      margin-bottom:20px;letter-spacing:-.02em;
    }
    .hero h1 em{font-style:italic;font-weight:400;}
    .hero-desc{
      font-size:.95rem;font-weight:300;
      color:rgba(255,255,255,.8);line-height:1.75;
      max-width:440px;margin-bottom:32px;
    }
    .hero-cta{display:flex;gap:12px;}
    .btn-hero{
      padding:13px 28px;border-radius:50px;
      font-family:'Inter',sans-serif;font-size:.78rem;
      font-weight:500;letter-spacing:.08em;text-transform:uppercase;
      cursor:pointer;border:none;transition:var(--tr);
    }
    .btn-hero-light{background:white;color:var(--dark);}
    .btn-hero-light:hover{background:var(--bg);transform:translateY(-2px);}
    .btn-hero-ghost{background:transparent;color:white;border:1px solid rgba(255,255,255,.5);}
    .btn-hero-ghost:hover{background:rgba(255,255,255,.12);}

    /* ===== SECTION PHILOSOPHIE (2 colonnes) ===== */
    .section{padding:100px 0;}
    .container{max-width:1180px;margin:0 auto;padding:0 48px;}

    .philo{
      display:grid;grid-template-columns:1fr 1fr;
      gap:80px;align-items:center;
    }
  
    .section-label{
      font-size:.7rem;font-weight:500;letter-spacing:.14em;
      text-transform:uppercase;color:var(--light);
      margin-bottom:18px;display:flex;align-items:center;gap:10px;
    }
    .section-label::before{content:'';width:20px;height:1px;background:var(--light);}
    .philo-left h2{
      font-family:'Playfair Display',serif;
      font-size:clamp(2rem,3.5vw,3rem);
      font-weight:700;line-height:1.2;
      color:var(--dark);margin-bottom:20px;
    }
    .philo-left p{
      font-size:.9rem;font-weight:300;
      color:var(--mid);line-height:1.85;
      margin-bottom:12px;
    }
    .btn-green{
      display:inline-flex;align-items:center;gap:8px;
      padding:11px 24px;border-radius:50px;
      background:var(--green);color:white;
      font-family:'Inter',sans-serif;font-size:.78rem;
      font-weight:500;letter-spacing:.06em;text-transform:uppercase;
      cursor:pointer;border:none;transition:var(--tr);margin-top:20px;
    }
    .btn-green:hover{background:#3a4a38;transform:translateY(-2px);}
    .philo-right{
      position:relative;
      height:420px;
      display:flex;align-items:center;justify-content:center;
    }
    .philo-img-main{
      width:320px;height:320px;border-radius:24px;
      background-image:url('https://images.ctfassets.net/0xsz2r7o7t3z/2KhUgrCf7LwtWkciCEFWGp/bb0dcd718d9f672f347af440ade3e983/Visuel_best_paysage-2.jpg'),
        url('https://images.ctfassets.net/0xsz2r7o7t3z/2KhUgrCf7LwtWkciCEFWGp/bb0dcd718d9f672f347af440ade3e983/Visuel_best_paysage-2.jpg'),
        linear-gradient(135deg,#e8d5b8,#c4a882);
      background-size:cover;
      background-position:center;
      box-shadow:0 20px 60px rgba(0,0,0,.18);
      animation:floatImg 5s ease-in-out infinite;
      overflow:hidden;
    }
    @keyframes floatImg{0%,100%{transform:translateY(0);}50%{transform:translateY(-12px);}}
    .philo-badge{
      position:absolute;
      background:white;border-radius:12px;
      padding:12px 18px;
      box-shadow:0 8px 24px rgba(0,0,0,.1);
      font-size:.78rem;font-weight:500;color:var(--dark);
      border:1px solid rgba(0,0,0,.06);
    }
    .pb1{top:40px;right:20px;}
    .pb2{bottom:60px;left:10px;}

    /* ===== GRILLE PRODUITS ===== */
    .prod-section{background:var(--white);}
    .prod-header{
      display:flex;align-items:flex-end;
      justify-content:space-between;margin-bottom:48px;
    }
    .prod-header h2{
      font-family:'Playfair Display',serif;
      font-size:clamp(2rem,3vw,2.8rem);
      font-weight:700;color:var(--dark);
    }
    .prod-grid{
      display:grid;
      grid-template-columns:repeat(4,1fr);
      gap:20px;
    }
    .prod-card{
      border-radius:16px;overflow:hidden;
      background:var(--bg);
      transition:var(--tr);cursor:pointer;
    }
    .prod-card:hover{transform:translateY(-5px);box-shadow:0 16px 40px rgba(0,0,0,.1);}
    .prod-img{
      height:220px;
      display:flex;align-items:center;justify-content:center;
      font-size:5rem;position:relative;
      transition:var(--tr);
    }
    .prod-card:hover .prod-img{transform:scale(1.04);}
    .prod-tag{
      position:absolute;top:12px;left:12px;
      padding:4px 10px;border-radius:50px;
      font-size:.62rem;font-weight:600;
      letter-spacing:.06em;text-transform:uppercase;
    }
    .tag-new{background:var(--dark);color:white;}
    .tag-sale{background:var(--rose);color:white;}
    .tag-best{background:var(--green);color:white;}
    .prod-wl{
      position:absolute;top:10px;right:10px;
      width:30px;height:30px;border-radius:50%;
      background:white;border:none;cursor:pointer;
      font-size:.8rem;display:flex;align-items:center;
      justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,.1);
      transition:var(--tr);
    }
    .prod-wl:hover{background:var(--dark);color:white;}
    .prod-info{padding:16px;}
    .prod-cat{
      font-size:.65rem;font-weight:500;letter-spacing:.1em;
      text-transform:uppercase;color:var(--light);margin-bottom:5px;
    }
    .prod-name{
      font-family:'Playfair Display',serif;
      font-size:1rem;font-weight:600;color:var(--dark);margin-bottom:4px;
    }
    .prod-desc{font-size:.75rem;color:var(--mid);margin-bottom:10px;line-height:1.5;}
    .prod-stars{color:var(--rose);font-size:.8rem;margin-bottom:10px;}
    .prod-footer{display:flex;align-items:center;justify-content:space-between;}
    .prod-price{
      font-family:'Playfair Display',serif;
      font-size:1.1rem;font-weight:600;color:var(--dark);
    }
    .add-btn{
      width:34px;height:34px;border-radius:50%;
      background:var(--dark);color:white;border:none;
      cursor:pointer;font-size:1rem;
      display:flex;align-items:center;justify-content:center;
      transition:var(--tr);
    }
    .add-btn:hover{background:var(--green);transform:scale(1.1);}

    /* ===== SECTION GRILLE IMAGES (pur care) ===== */
    .pure-section{background:var(--bg);}
    .pure-grid{
      display:grid;
      grid-template-columns:1fr 1fr 1fr 1fr;
      grid-template-rows:auto;
      gap:16px;
      align-items:center;
    }
    .pure-img{
      border-radius:14px;overflow:hidden;
      aspect-ratio:3/4;
      background:linear-gradient(145deg,var(--bg2),#c4a882);
      display:flex;align-items:center;justify-content:center;
      font-size:5rem;
      transition:var(--tr);
    }
    .pure-img:hover{transform:scale(1.02);}
    .pure-img.tall{
      aspect-ratio:2/3;
      grid-row:span 1;
    }
    .pure-text{
      padding:20px 10px;
    }
    .pure-text h2{
      font-family:'Playfair Display',serif;
      font-size:clamp(1.8rem,3vw,2.6rem);
      font-weight:700;color:var(--dark);
      line-height:1.2;margin-bottom:16px;
    }
    .pure-text p{
      font-size:.88rem;font-weight:300;
      color:var(--mid);line-height:1.85;margin-bottom:20px;
    }

    /* ===== SECTION NEW — grand texte décoratif ===== */
    .new-section{
      position:relative;
      background:var(--bg2);
      padding:80px 0;
      overflow:hidden;
    }
    .new-bg-text{
      position:absolute;
      bottom:-0.15em;left:-.02em;
      font-family:'Playfair Display',serif;
      font-size:clamp(8rem,20vw,18rem);
      font-weight:900;font-style:italic;
      color:rgba(26,26,24,.06);
      line-height:1;pointer-events:none;
      white-space:nowrap;
    }
    .new-inner{
      position:relative;z-index:1;
      display:grid;grid-template-columns:1fr 1fr;
      gap:60px;align-items:center;
    }
    .new-left h2{
      font-family:'Playfair Display',serif;
      font-size:clamp(2rem,4vw,3.2rem);
      font-weight:700;color:var(--dark);
      margin-bottom:12px;line-height:1.2;
    }
    .new-left p{
      font-size:.88rem;font-weight:300;
      color:var(--mid);line-height:1.85;margin-bottom:24px;
    }
    .new-right{
      display:grid;grid-template-columns:1fr 1fr;
      gap:12px;
    }
    .new-card{
      border-radius:14px;
      background:var(--white);
      padding:20px;
      display:flex;flex-direction:column;align-items:center;
      text-align:center;
      transition:var(--tr);
      border:1px solid rgba(0,0,0,.05);
    }
    .new-card:hover{transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,.08);}
    .new-card-emoji{font-size:3rem;margin-bottom:10px;}
    .new-card h4{
      font-family:'Playfair Display',serif;
      font-size:.95rem;font-weight:600;
      color:var(--dark);margin-bottom:6px;
    }
    .new-card p{font-size:.78rem;color:var(--mid);line-height:1.5;}
    .new-card-price{
      font-family:'Playfair Display',serif;
      font-size:1rem;font-weight:600;color:var(--accent);
      margin-top:10px;
    }
    .new-card-btn{
      margin-top:10px;padding:7px 16px;border-radius:50px;
      background:var(--dark);color:white;
      font-family:'Inter',sans-serif;font-size:.7rem;
      font-weight:500;letter-spacing:.06em;text-transform:uppercase;
      cursor:pointer;border:none;transition:var(--tr);
    }
    .new-card-btn:hover{background:var(--green);}

    /* ===== CATÉGORIES ===== */
    .cat-section{background:var(--white);}
    .cat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;}
    .cat-card{
      border-radius:16px;overflow:hidden;
      position:relative;min-height:260px;
      display:flex;flex-direction:column;justify-content:flex-end;
      transition:var(--tr);cursor:pointer;
    }
    .cat-card:hover{transform:translateY(-5px);box-shadow:0 16px 40px rgba(0,0,0,.12);}
    .cat-bg{
      position:absolute;inset:0;
      display:flex;align-items:center;justify-content:center;
      font-size:5rem;transition:transform var(--tr);
    }
    .cat-card:hover .cat-bg{transform:scale(1.06);}
    .c1{background:linear-gradient(145deg,#f0d8dc,#dbb0b8);}
    .c2{background:linear-gradient(145deg,#e8d8c8,#c8b090);}
    .c3{background:linear-gradient(145deg,#e8e0c8,#c8b880);}
    .c4{background:linear-gradient(145deg,#d8e8d8,#a8c8a8);}
    .cat-content{
      position:relative;z-index:2;padding:20px;
      background:linear-gradient(0deg,rgba(26,26,24,.8) 0%,transparent 100%);
      color:white;
    }
    .cat-label{font-size:.62rem;font-weight:500;letter-spacing:.1em;text-transform:uppercase;opacity:.7;margin-bottom:4px;}
    .cat-content h3{font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:600;margin-bottom:4px;}
    .cat-link{font-size:.72rem;opacity:.85;display:flex;align-items:center;gap:5px;transition:gap var(--tr);}
    .cat-card:hover .cat-link{gap:9px;}

    /* ===== AVANTAGES ===== */
    .avt-section{background:var(--bg);}
    .avt-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;}
    .avt-card{
      padding:28px 22px;border-radius:16px;
      background:var(--white);text-align:center;
      border:1px solid rgba(231, 117, 208, 0.05);transition:var(--tr);
    }
    .avt-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,0,0,.07);}
    .avt-icon{font-size:2rem;margin-bottom:12px;display:block;}
    .avt-card h4{font-family:'Playfair Display',serif;font-size:1.05rem;font-weight:600;color:var(--dark);margin-bottom:8px;}
    .avt-card p{font-size:.8rem;color:var(--mid);line-height:1.6;}

    /* ===== TÉMOIGNAGES ===== */
    .testi-section{background:var(--white);}
    .testi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
    .testi-card{
      background:var(--bg);border-radius:16px;
      padding:26px;transition:var(--tr);
      border:1px solid rgba(0,0,0,.04);
    }
    .testi-card:hover{transform:translateY(-4px);box-shadow:0 10px 28px rgba(0,0,0,.07);}
    .testi-stars{color:var(--rose);font-size:.9rem;margin-bottom:12px;}
    .testi-text{font-size:.86rem;line-height:1.75;color:var(--mid);font-style:italic;margin-bottom:18px;}
    .testi-author{display:flex;align-items:center;gap:10px;}
    .testi-av{
      width:38px;height:38px;border-radius:50%;
      background:var(--dark);color:white;
      display:flex;align-items:center;justify-content:center;
      font-family:'Playfair Display',serif;font-size:1rem;font-weight:600;
    }
    .testi-name{font-size:.82rem;font-weight:500;color:var(--dark);}
    .testi-meta{font-size:.72rem;color:var(--light);}

    /* ===== NEWSLETTER ===== */
    .nl-section{
      background:var(--dark);padding:80px 0;text-align:center;
    }
    .nl-inner{max-width:500px;margin:0 auto;padding:0 24px;}
    .nl-label{font-size:.7rem;font-weight:500;letter-spacing:.14em;text-transform:uppercase;color:var(--rose);margin-bottom:16px;}
    .nl-inner h2{
      font-family:'Playfair Display',serif;
      font-size:2.2rem;font-weight:700;color:white;
      margin-bottom:12px;line-height:1.2;
    }
    .nl-inner p{font-size:.88rem;color:rgba(255,255,255,.5);margin-bottom:28px;line-height:1.7;}
    .nl-form{display:flex;gap:8px;}
    .nl-form input{
      flex:1;padding:12px 18px;border-radius:50px;
      border:1px solid rgba(255,255,255,.15);
      background:rgba(255,255,255,.08);
      font-family:'Inter',sans-serif;font-size:.85rem;
      color:white;outline:none;
      transition:border-color var(--tr);
    }
    .nl-form input::placeholder{color:rgba(255,255,255,.35);}
    .nl-form input:focus{border-color:rgba(255,255,255,.4);}
    .nl-form button{
      padding:12px 24px;border-radius:50px;
      background:white;color:var(--dark);
      font-family:'Inter',sans-serif;font-size:.78rem;
      font-weight:600;letter-spacing:.06em;text-transform:uppercase;
      cursor:pointer;border:none;transition:var(--tr);white-space:nowrap;
    }
    .nl-form button:hover{background:var(--bg2);}

    /* ===== FOOTER ===== */
    footer{background:#111110;color:rgba(255,255,255,.5);padding:60px 0 0;}
    .footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:48px;margin-bottom:48px;}
    .footer-logo{font-family:'Playfair Display',serif;font-size:1.7rem;font-style:italic;font-weight:700;color:white;display:block;margin-bottom:12px;}
    .footer-brand p{font-size:.8rem;line-height:1.8;color:rgba(255,255,255,.35);max-width:220px;margin-bottom:18px;}
    .footer-social{display:flex;gap:8px;}
    .f-soc{width:34px;height:34px;border-radius:50%;background:rgba(255,255,255,.08);color:white;display:flex;align-items:center;justify-content:center;font-size:.82rem;cursor:pointer;transition:var(--tr);border:none;}
    .f-soc:hover{background:var(--accent);}
    footer h4{font-size:.68rem;font-weight:500;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:16px;}
    footer ul li{margin-bottom:10px;}
    footer ul li a{font-size:.8rem;color:rgba(255,255,255,.35);transition:color var(--tr);}
    footer ul li a:hover{color:white;}
    .footer-bottom{border-top:1px solid rgba(255,255,255,.06);padding:20px 0;display:flex;align-items:center;justify-content:space-between;font-size:.72rem;}

    /* ===== TOAST ===== */
    .toast-box{position:fixed;bottom:24px;right:24px;z-index:9999;display:flex;flex-direction:column;gap:8px;}
    .toast{background:var(--dark);color:white;padding:12px 18px;border-radius:10px;font-size:.82rem;display:flex;align-items:center;gap:10px;box-shadow:0 8px 24px rgba(0,0,0,.2);animation:tIn .3s ease;border-left:3px solid var(--rose);min-width:240px;}
    @keyframes tIn{from{transform:translateX(110%);opacity:0}to{transform:none;opacity:1}}

    /* ===== RESPONSIVE ===== */
    @media(max-width:1024px){
      .philo,.new-inner{grid-template-columns:1fr;}
      .philo-right{height:280px;}
      .cat-grid,.prod-grid,.avt-grid{grid-template-columns:repeat(2,1fr);}
      .pure-grid{grid-template-columns:1fr 1fr;}
      .footer-grid{grid-template-columns:1fr 1fr;}
    }
    @media(max-width:768px){
      header{padding:0 20px;}
      nav{display:none;}
      .hero{height:70vh;}
      .hero-content{padding:0 24px 40px;}
      .container{padding:0 20px;}
      .section{padding:64px 0;}
      .testi-grid{grid-template-columns:1fr;}
      .footer-grid{grid-template-columns:1fr;}
      .footer-bottom{flex-direction:column;gap:8px;text-align:center;}
      .nl-form{flex-direction:column;}
      .new-right{grid-template-columns:1fr;}
    }
    @media(max-width:480px){
      .cat-grid,.prod-grid,.avt-grid{grid-template-columns:1fr;}
      .pure-grid{grid-template-columns:1fr;}
    }
  </style>
</head>
<body>

<?php if($is_logged_in): ?>
<div class="welcome-bar">
  Bienvenue, <strong><?= htmlspecialchars($user_prenom) ?></strong> — Profitez de vos offres exclusives 🌸
</div>
<?php endif; ?>

<!-- HEADER -->
<header id="site-header">
  <a href="index.php" class="logo">IS Beauty</a>
  <nav>
    <a href="index.php">Accueil</a>
    <div class="nav-dd">
      <a href="javascript:void(0)">Produits <span class="arr">▾</span></a>
      <div class="dd-menu">
        <a href="pages/maquillage.php"><span>💄</span><span><strong style="display:block;font-size:.82rem;color:var(--dark)">Maquillage</strong><small style="color:var(--light);font-size:.72rem">Teint, yeux, lèvres</small></span></a>
        <div class="dd-div"></div>
        <a href="pages/hair_care.php"><span>💇</span><span><strong style="display:block;font-size:.82rem;color:var(--dark)">Soins Cheveux</strong><small style="color:var(--light);font-size:.72rem">Shampoings, masques</small></span></a>
        <div class="dd-div"></div>
        <a href="pages/parfums.php"><span>🌸</span><span><strong style="display:block;font-size:.82rem;color:var(--dark)">Parfums</strong><small style="color:var(--light);font-size:.72rem">EDP, EDT, signature</small></span></a>
        <div class="dd-div"></div>
        <a href="pages/skincare.php"><span>✨</span><span><strong style="display:block;font-size:.82rem;color:var(--dark)">Soins Visage</strong><small style="color:var(--light);font-size:.72rem">Sérums, crèmes, masques</small></span></a>
      </div>
    </div>
    <a href="pages/contact.php">Contact</a>
  </nav>
  <div class="header-right">
    <?php if($is_logged_in): ?>
      <div class="user-menu">
        <button class="user-btn">👤 <?= htmlspecialchars($user_prenom) ?> ▾</button>
        <div class="user-dd"><a href="pages/logout.php">🚪 Déconnexion</a></div>
      </div>
    <?php else: ?>
      <a href="pages/login.php" class="btn-sm btn-outline-dark">Connexion</a>
      <a href="pages/register.php" class="btn-sm btn-dark">S'inscrire</a>
    <?php endif; ?>
    <button class="cart-btn" onclick="location.href='pages/panier.php'">
      🛒 <span class="cart-badge" id="cart-badge">0</span>
    </button>
  </div>
</header>

<!-- ===== HERO ===== -->
<section class="hero" <?php if(!$is_logged_in):?>style="margin-top:64px"<?php endif;?>>
  <div class="hero-bg"></div>
  <div class="hero-big-text">IS</div>
  <div class="hero-content">
    <span class="hero-tag">✦ Nouvelle collection 2026</span>
    <h1>La beauté, <em>naturellement</em> sublime</h1>
    <p class="hero-desc">Des cosmétiques premium formulés pour révéler votre éclat naturel. Clean beauty, science et élégance au quotidien.</p>
    <div class="hero-cta">
      <a href="pages/maquillage.php" class="btn-hero btn-hero-light">Découvrir →</a>
      <a href="pages/contact.php" class="btn-hero btn-hero-ghost">En savoir plus</a>
    </div>
  </div>
</section>

<!-- ===== PHILOSOPHIE ===== -->
<section class="section">
  <div class="container">
    <div class="philo">
      <div class="philo-left">
        <div class="section-label">Notre philosophie</div>
        <h2>Une nouvelle approche<br>du soin conscient</h2>
        <p>IS Beauty, c'est la simplicité efficace — des formules soigneusement élaborées, des ingrédients thoughtfully choisis et des textures douces conçues pour la vie quotidienne.</p>
        <p>Nous croyons que les soins doivent soutenir votre peau, pas l'accabler. Une approche moderne et sereine, alliant science et minimalisme.</p>
        <a href="pages/contact.php" class="btn-green">En savoir plus sur IS Beauty →</a>
      </div>
      <div class="philo-right">
        <div class="philo-img-main"></div>
      </div>
    </div>
  </div>
</section>



<!-- ===== BEST-SELLERS ===== -->
<section class="section prod-section">
  <div class="container">
    <div class="prod-header">
      <div>
        <div class="section-label">Sélection</div>
        <h2>Best-sellers</h2>
      </div>
      <a href="pages/maquillage.php" class="btn-sm btn-outline-dark">Voir tout →</a>
    </div>
    <div class="prod-grid">
      <?php
      $cx=@mysqli_connect('localhost','root','','isbeauty');
      if($cx){
        $rx=mysqli_query($cx,"SELECT * FROM produits LIMIT 4");
        if($rx&&mysqli_num_rows($rx)>0){
          while($p=mysqli_fetch_assoc($rx)):
            $ems=['Maquillage'=>'💄','Soins Cheveux'=>'💇','Parfums'=>'🌸','Soins Visage'=>'✨'];
            $bgs=['Maquillage'=>'linear-gradient(145deg,#f0d8dc,#dbb0b8)','Soins Cheveux'=>'linear-gradient(145deg,#e8d8c8,#c8b090)','Parfums'=>'linear-gradient(145deg,#e8e0c8,#c8b880)','Soins Visage'=>'linear-gradient(145deg,#d8e8d8,#a8c8a8)'];
            $em=$ems[$p['categorie']]??'🛍️';
            $bg=$bgs[$p['categorie']]??'linear-gradient(145deg,#f0e8e0,#d4c0b0)';
            $bdg=$p['badge']??'';
            $bdgClass=$bdg==='new'?'tag-new':($bdg==='sale'?'tag-sale':($bdg?'tag-best':''));
            $bdgTxt=$bdg==='bestseller'?'Best Seller':($bdg==='new'?'Nouveau':($bdg==='sale'?'Promo':''));
      ?>
      <div class="prod-card">
        <div class="prod-img" style="background:<?=$bg?>">
          <?php if($bdgClass):?><span class="prod-tag <?=$bdgClass?>"><?=$bdgTxt?></span><?php endif;?>
          <button class="prod-wl">♡</button>
          <?php if(!empty($p['image'])):?>
            <img src="<?=htmlspecialchars($p['image'])?>" alt="" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0">
          <?php else:?><?=$em?><?php endif;?>
        </div>
        <div class="prod-info">
          <div class="prod-cat"><?=htmlspecialchars($p['sous_categorie']?:$p['categorie'])?></div>
          <div class="prod-name"><?=htmlspecialchars($p['nom'])?></div>
          <div class="prod-desc"><?=htmlspecialchars(mb_substr($p['description'],0,55))?>...</div>
          <div class="prod-stars">★★★★★</div>
          <div class="prod-footer">
            <span class="prod-price"><?=number_format($p['prix'],2,',',' ')?> €</span>
            <button class="add-btn" onclick="addToCart(<?=(int)$p['id']?>,'<?=addslashes($p['nom'])?>',<?=(float)$p['prix']?>,'<?=$em?>','<?=addslashes($p['categorie'])?>','<?=$bg?>')">+</button>
          </div>
        </div>
      </div>
      <?php endwhile;
        }else{
          $st=[['💄','Maquillage','Rouge à Lèvres Velours','Longue tenue 24h','29,90','tag-new','Nouveau'],['🌸','Parfums','Eau de Parfum Rose','Florale et envoûtante','54,00','tag-best','Best Seller'],['✨','Soins Visage','Sérum Vitamin C','Éclat et anti-taches','44,90','tag-new','Nouveau'],['💇','Soins Cheveux','Masque Karité','Nutrition profonde','26,00','','']];
          $bgss=['💄'=>'linear-gradient(145deg,#f0d8dc,#dbb0b8)','🌸'=>'linear-gradient(145deg,#e8e0c8,#c8b880)','✨'=>'linear-gradient(145deg,#d8e8d8,#a8c8a8)','💇'=>'linear-gradient(145deg,#e8d8c8,#c8b090)'];
          foreach($st as[$em,$cat,$nom,$desc,$prix,$bc,$bt]):
      ?>
      <div class="prod-card">
        <div class="prod-img" style="background:<?=$bgss[$em]??'#f0e8e0'?>">
          <?php if($bc):?><span class="prod-tag <?=$bc?>"><?=$bt?></span><?php endif;?>
          <button class="prod-wl">♡</button><?=$em?>
        </div>
        <div class="prod-info">
          <div class="prod-cat"><?=$cat?></div>
          <div class="prod-name"><?=$nom?></div>
          <div class="prod-desc"><?=$desc?></div>
          <div class="prod-stars">★★★★★</div>
          <div class="prod-footer"><span class="prod-price"><?=$prix?> €</span><button class="add-btn">+</button></div>
        </div>
      </div>
      <?php endforeach;}
        mysqli_close($cx);}?>
    </div>
  </div>
</section>



<!-- ===== AVANTAGES ===== -->
<section class="section avt-section">
  <div class="container">
    <div style="text-align:center;margin-bottom:48px">
      <div class="section-label" style="justify-content:center">Nos engagements</div>
      <h2 style="font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:700;color:var(--dark)">Pourquoi IS Beauty</h2>
    </div>
    <div class="avt-grid">
      <div class="avt-card"><span class="avt-icon">🌿</span><h4>100% Clean Beauty</h4><p>Formules sans ingrédients nocifs, respectueuses de votre peau et de l'environnement.</p></div>
      <div class="avt-card"><span class="avt-icon">🚚</span><h4>Livraison Rapide</h4><p>Livraison offerte dès 50€. Expédition sous 24h, livraison en 2-3 jours ouvrés.</p></div>
      <div class="avt-card"><span class="avt-icon">🔄</span><h4>Retours Faciles</h4><p>30 jours pour changer d'avis. Retours gratuits et remboursement intégral.</p></div>
      <div class="avt-card"><span class="avt-icon">💎</span><h4>Qualité Premium</h4><p>Produits testés dermatologiquement et approuvés par nos expertes beauté.</p></div>
    </div>
  </div>
</section>

<!-- ===== TÉMOIGNAGES ===== -->
<section class="section testi-section">
  <div class="container">
    <div style="text-align:center;margin-bottom:48px">
      <div class="section-label" style="justify-content:center">Avis clients</div>
      <h2 style="font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:700;color:var(--dark)">Ce qu'elles disent</h2>
    </div>
    <div class="testi-grid">
      <div class="testi-card"><div class="testi-stars">★★★★★</div><p class="testi-text">« Les produits IS Beauty ont transformé ma routine. Le sérum vitamine C est absolument incroyable — ma peau est lumineuse ! »</p><div class="testi-author"><div class="testi-av">S</div><div><div class="testi-name">Sophie M.</div><div class="testi-meta">Cliente depuis 2024</div></div></div></div>
      <div class="testi-card"><div class="testi-stars">★★★★★</div><p class="testi-text">« J'adore la qualité des parfums ! Les senteurs sont envoûtantes et le packaging est magnifique. Je recommande ! »</p><div class="testi-author"><div class="testi-av">L</div><div><div class="testi-name">Léa R.</div><div class="testi-meta">Cliente fidèle</div></div></div></div>
      <div class="testi-card"><div class="testi-stars">★★★★★</div><p class="testi-text">« La qualité est exceptionnelle. Service client au top, livraison ultra rapide. Une marque que je recommande à toutes ! »</p><div class="testi-author"><div class="testi-av">A</div><div><div class="testi-name">Amina K.</div><div class="testi-meta">Blogueuse beauté</div></div></div></div>
    </div>
  </div>
</section>

<!-- ===== NEWSLETTER ===== -->
<section class="nl-section">
  <div class="nl-inner">
    <div class="nl-label">✦ Newsletter</div>
    <h2>Rejoignez la communauté</h2>
    <p>Recevez en exclusivité nos nouveautés, offres spéciales et conseils beauté directement dans votre boîte mail.</p>
    <div class="nl-form">
      <input type="email" placeholder="votre@email.com">
      <button>S'abonner</button>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <span class="footer-logo">IS Beauty</span>
        <p>Cosmétiques premium clean beauty pour sublimer chaque femme au quotidien.</p>
      </div>
      <div><h4>Boutique</h4><ul>
        <li><a href="pages/maquillage.php">Maquillage</a></li>
        <li><a href="pages/hair_care.php">Soins Cheveux</a></li>
        <li><a href="pages/parfums.php">Parfums</a></li>
        <li><a href="pages/skincare.php">Soins Visage</a></li>
      </ul></div>
      <div><h4>Aide</h4><ul>
        <li><a href="#">FAQ</a></li>
        <li><a href="#">Livraison</a></li>
        <li><a href="#">Retours</a></li>
        <li><a href="pages/contact.php">Contact</a></li>
      </ul></div>
      <div><h4>Mon compte</h4><ul>
        <?php if($is_logged_in):?>
          <li><a href="pages/panier.php">🛒 Mon panier</a></li>
          <li><a href="pages/logout.php">🚪 Déconnexion</a></li>
        <?php else:?>
          <li><a href="pages/login.php">Connexion</a></li>
          <li><a href="pages/register.php">Créer un compte</a></li>
          <li><a href="pages/panier.php">Mon panier</a></li>
        <?php endif;?>
      </ul></div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 IS Beauty — Tous droits réservés</span>
      <span>CGV · Confidentialité · Cookies</span>
    </div>
  </div>
</footer>

<div class="toast-box" id="toast-box"></div>

<script>
(function(){
  var K='isb_cart_<?php echo($is_logged_in&&$user_id)?(int)$user_id:"guest";?>';
  function getCart(){try{return JSON.parse(localStorage.getItem(K))||[];}catch{return[];}}
  function saveCart(c){localStorage.setItem(K,JSON.stringify(c));}
  function addToCart(id,name,price,emoji,cat,bg){
    var items=getCart(),ex=items.find(function(i){return i.id===id;});
    if(ex)ex.qty++;else items.push({id:id,qty:1,name:name,price:price,emoji:emoji||'🛍️',cat:cat||'',bg:bg||''});
    saveCart(items);badge();toast(name+' ajouté au panier ✓');
  }
  function badge(){
    var c=getCart().reduce(function(s,i){return s+i.qty;},0);
    var b=document.getElementById('cart-badge');
    if(b){b.textContent=c;b.style.display=c>0?'flex':'none';}
  }
  function toast(msg){
    var box=document.getElementById('toast-box');
    var t=document.createElement('div');t.className='toast';
    t.innerHTML='<span>✦</span><span>'+msg+'</span>';
    box.appendChild(t);
    setTimeout(function(){t.style.animation='tIn .3s ease reverse';setTimeout(function(){t.remove();},300);},2800);
  }
  window.addToCart=addToCart;
  document.addEventListener('DOMContentLoaded',badge);
  window.addEventListener('storage',badge);
})();

// Header scroll
window.addEventListener('scroll',function(){
  document.getElementById('site-header').classList.toggle('scrolled',window.scrollY>10);
});

// Animation au scroll
var obs=new IntersectionObserver(function(entries){
  entries.forEach(function(e){
    if(e.isIntersecting){e.target.style.opacity='1';e.target.style.transform='translateY(0)';}
  });
},{threshold:0.08});
document.querySelectorAll('.prod-card,.avt-card,.testi-card,.cat-card,.new-card,.philo-img-main').forEach(function(el){
  el.style.opacity='0';el.style.transform='translateY(20px)';
  el.style.transition='opacity .65s ease,transform .65s ease';
  obs.observe(el);
});
</script>
</body>
</html>