<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>STYLE X STUDIO - Collection</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: #050505;
            color: white;
            font-family: Arial, Helvetica, sans-serif;
        }

        nav {
            height: 75px;
            background: #050505;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            border-bottom: 1px solid red;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .logo span {
            color: #e50914;
        }

        .logo small {
            display: block;
            text-align: center;
            font-size: 7px;
            letter-spacing: 5px;
            color: #aaa;
        }

        .menu {
            display: flex;
            gap: 35px;
        }

        .menu a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .menu a:hover {
            color: #e50914;
        }

        .collection-header {
            padding: 100px 7% 70px;
            text-align: center;
            background: linear-gradient(
                135deg,
                #050505,
                #160000,
                #050505
            );
            border-bottom: 1px solid #222;
        }

        .small-title {
            color: #e50914;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 5px;
            margin-bottom: 20px;
        }

        .collection-header h1 {
            font-size: 65px;
            margin-bottom: 20px;
        }

        .collection-header h1 span {
            color: #e50914;
        }

        .collection-header p {
            max-width: 650px;
            margin: auto;
            color: #999;
            font-size: 14px;
            line-height: 1.8;
        }

        .collections {
            padding: 80px 7%;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .collection-card {
            height: 480px;
            position: relative;
            overflow: hidden;
            background: #111;
        }

        .collection-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .collection-card:hover img {
            transform: scale(1.05);
        }

        .collection-card::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 60%;
            background: linear-gradient(
                transparent,
                rgba(0,0,0,0.95)
            );
        }

        .collection-info {
            position: absolute;
            bottom: 35px;
            left: 35px;
            z-index: 2;
        }

        .collection-info small {
            color: #e50914;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .collection-info h2 {
            font-size: 32px;
            margin: 10px 0 18px;
        }

        .collection-btn {
            display: inline-block;
            padding: 12px 25px;
            background: #e50914;
            color: white;
            text-decoration: none;
            font-size: 11px;
            font-weight: bold;
            transition: 0.3s;
        }

        .collection-btn:hover {
            background: white;
            color: black;
        }

        .statement {
            padding: 80px 10%;
            text-align: center;
            background: #0b0b0b;
            border-top: 1px solid #222;
            border-bottom: 1px solid #222;
        }

        .statement h2 {
            font-size: 42px;
            line-height: 1.2;
        }

        .statement h2 span {
            color: #e50914;
        }

        .statement p {
            max-width: 650px;
            margin: 25px auto 0;
            color: #888;
            line-height: 1.8;
            font-size: 14px;
        }

        .explore {
            padding: 70px 7%;
            text-align: center;
        }

        .explore h2 {
            font-size: 35px;
            margin-bottom: 15px;
        }

        .explore p {
            color: #777;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .explore-btn {
            display: inline-block;
            padding: 14px 30px;
            background: #e50914;
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: bold;
            transition: 0.3s;
        }

        .explore-btn:hover {
            background: white;
            color: black;
        }

        footer {
            background: #050505;
            padding: 55px 7% 25px;
            border-top: 1px solid #222;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .footer-logo {
            font-size: 27px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .footer-logo span {
            color: #e50914;
        }

        .footer-text {
            color: #666;
            font-size: 12px;
            margin-top: 10px;
        }

        .social {
            display: flex;
            gap: 25px;
        }

        .social a {
            color: #aaa;
            text-decoration: none;
            font-size: 13px;
            transition: 0.3s;
        }

        .social a:hover {
            color: #e50914;
        }

        .copyright {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #222;
            text-align: center;
            color: #555;
            font-size: 11px;
        }

        @media (max-width: 800px) {

            .menu {
                display: none;
            }

            .collection-header h1 {
                font-size: 48px;
            }

            .collections {
                grid-template-columns: 1fr;
                padding: 60px 8%;
            }

            .collection-card {
                height: 450px;
            }

            .statement h2 {
                font-size: 32px;
            }

            .footer-content {
                flex-direction: column;
                align-items: flex-start;
                gap: 25px;
            }

        }

        @media (max-width: 500px) {

            .collection-header {
                padding: 70px 7% 50px;
            }

            .collection-header h1 {
                font-size: 38px;
            }

            .collection-card {
                height: 400px;
            }

            .collection-info {
                left: 25px;
                bottom: 25px;
            }

            .collection-info h2 {
                font-size: 26px;
            }

            .statement {
                padding: 60px 7%;
            }

        }

        .nav-toggle{display:none;background:transparent;border:1px solid #444;color:#fff;font-size:24px;padding:5px 12px;cursor:pointer}
        .nav-close{display:none}
        @media(max-width:760px){
          nav{position:sticky;top:0;z-index:1000}
          .nav-toggle{display:block}
          .menu{display:flex;position:fixed;top:0;right:-280px;width:260px;height:100vh;background:#090909;border-left:1px solid #e50914;padding:85px 25px 25px;flex-direction:column;gap:0;align-items:stretch;z-index:2000;transition:right .25s;box-shadow:-10px 0 30px #0008}
          .menu.open{right:0}
          .menu a{display:block;padding:16px 4px;border-bottom:1px solid #222;font-size:14px}
          .nav-close{display:block;position:absolute;top:20px;right:22px;background:none;border:0;color:#fff;font-size:28px;cursor:pointer}
          .menu-backdrop{display:none;position:fixed;inset:0;background:#0009;z-index:1500}
          .menu-backdrop.show{display:block}
        }

/* Left-side navigation drawer */
.nav-toggle{display:block!important;background:#e50914;border:0;color:#fff;font-size:22px;padding:8px 13px;cursor:pointer;border-radius:4px;order:-1}
nav{justify-content:flex-start;gap:24px}
.menu{display:flex;position:fixed;top:0;left:-290px;right:auto;width:270px;height:100vh;background:#090909;border-right:1px solid #e50914;padding:70px 24px 25px;flex-direction:column;gap:0;align-items:stretch;z-index:2000;transition:left .25s;box-shadow:10px 0 30px #0008;overflow-y:auto}
.menu.open{left:0}
.menu a{display:block;padding:16px 4px;border-bottom:1px solid #222;font-size:14px;color:#fff;text-decoration:none}
.menu a:hover{color:#e50914}
.nav-close{position:absolute;top:18px;right:18px;background:transparent;color:#fff;border:0;font-size:28px;cursor:pointer}
.menu-backdrop{display:none;position:fixed;inset:0;background:#0009;z-index:1500}
.menu-backdrop.show{display:block}

</style>

<style id="styleXNavFix">
/* Fixed interactive drawer + account icons pinned to the top-right */
nav{display:flex!important;align-items:center!important;gap:16px!important;position:sticky!important;top:0!important;z-index:1200!important}
.nav-toggle{display:inline-flex!important;align-items:center;justify-content:center;flex:0 0 auto;position:relative;z-index:2201;background:#e50914!important;color:#fff!important;border:0!important;border-radius:5px;padding:9px 13px!important;font-size:22px!important;cursor:pointer!important;touch-action:manipulation}
.menu{display:flex!important;position:fixed!important;top:0!important;left:-310px!important;right:auto!important;width:min(285px,85vw)!important;height:100dvh!important;box-sizing:border-box!important;background:#090909!important;border-right:2px solid #e50914!important;padding:72px 22px 25px!important;flex-direction:column!important;gap:0!important;align-items:stretch!important;z-index:2200!important;transition:left .25s ease!important;box-shadow:10px 0 30px #0009!important;overflow-y:auto!important;visibility:visible!important}
.menu.open{left:0!important}
.menu a{display:block!important;padding:16px 5px!important;border-bottom:1px solid #292929!important;color:#fff!important;text-decoration:none!important;cursor:pointer!important}
.menu a:hover{color:#e50914!important}
.nav-close{display:block!important;position:absolute!important;top:15px!important;right:18px!important;background:transparent!important;color:white!important;border:0!important;font-size:30px!important;cursor:pointer!important;z-index:2202}
.menu-backdrop{display:none;position:fixed;inset:0;background:#000a;z-index:2100;touch-action:manipulation}
.menu-backdrop.show{display:block!important}
.styleXAccountIcons{margin-left:auto!important;display:flex!important;align-items:center!important;gap:10px!important;flex:0 0 auto!important;position:relative!important;z-index:2205!important}
.styleXAccountIcons a{display:inline-flex!important;align-items:center!important;justify-content:center!important;width:40px!important;height:40px!important;border:1px solid #e50914!important;border-radius:50%!important;background:#111!important;color:#fff!important;text-decoration:none!important;font-size:20px!important;cursor:pointer!important;touch-action:manipulation}
.styleXAccountIcons a:hover{background:#e50914!important}
.styleXAccountIcons .admin-icon{font-size:18px!important}
@media(max-width:760px){nav{padding-left:12px!important;padding-right:12px!important;gap:10px!important}.logo{font-size:19px!important}.styleXAccountIcons{gap:7px!important}.styleXAccountIcons a{width:36px!important;height:36px!important;font-size:18px!important}.styleXAccountIcons .admin-icon{font-size:16px!important}}
</style>

<style id="styleXHorizontalNavCSS">
nav.styleXUniversalNav{height:auto!important;min-height:75px!important;width:100%!important;box-sizing:border-box!important;display:flex!important;align-items:center!important;justify-content:space-between!important;gap:24px!important;padding:14px 5%!important;margin:0!important;background:#000!important;border-bottom:1px solid red!important;position:sticky!important;top:0!important;z-index:10000!important;isolation:isolate!important;color:#fff!important;flex-wrap:nowrap!important}
nav.styleXUniversalNav .styleXBrand{display:block!important;flex:0 0 auto!important;color:#fff!important;text-decoration:none!important;font-size:25px!important;font-weight:900!important;letter-spacing:2px!important;white-space:nowrap!important}
nav.styleXUniversalNav .styleXBrand span{color:red!important}
nav.styleXUniversalNav .styleXMenu{display:flex!important;flex:1 1 auto!important;align-items:center!important;justify-content:center!important;gap:clamp(12px,2.7vw,35px)!important;position:static!important;inset:auto!important;width:auto!important;height:auto!important;max-height:none!important;overflow:visible!important;visibility:visible!important;opacity:1!important;transform:none!important;pointer-events:auto!important;padding:0!important;margin:0!important;background:transparent!important;border:0!important;box-shadow:none!important;flex-direction:row!important}
nav.styleXUniversalNav .styleXMenu a{display:inline-block!important;padding:8px 0!important;border:0!important;background:transparent!important;color:#fff!important;text-decoration:none!important;font-size:12px!important;font-weight:bold!important;text-transform:uppercase!important;white-space:nowrap!important;cursor:pointer!important}
nav.styleXUniversalNav .styleXMenu a:hover{color:red!important}
nav.styleXUniversalNav .styleXAccountIcon{display:inline-flex!important;align-items:center!important;justify-content:center!important;flex:0 0 42px!important;width:42px!important;height:42px!important;border:1px solid red!important;border-radius:50%!important;background:#111!important;color:#fff!important;text-decoration:none!important;font-size:21px!important;cursor:pointer!important}
nav.styleXUniversalNav .styleXAccountIcon:hover{background:red!important}
.styleXUniversalBackdrop,.nav-toggle,.nav-close{display:none!important}
@media(max-width:760px){nav.styleXUniversalNav{gap:12px!important;padding:12px 14px!important;flex-wrap:wrap!important}nav.styleXUniversalNav .styleXBrand{font-size:19px!important}nav.styleXUniversalNav .styleXMenu{order:3!important;flex:1 0 100%!important;justify-content:flex-start!important;gap:19px!important;overflow-x:auto!important;padding:3px 0 5px!important;scrollbar-width:thin!important}nav.styleXUniversalNav .styleXMenu a{font-size:11px!important}nav.styleXUniversalNav .styleXAccountIcon{margin-left:auto!important;flex-basis:38px!important;width:38px!important;height:38px!important}}
</style>
<link rel="stylesheet" href="stylex-unified.css?v=7">
</head>

<body>

    <nav class="styleXUniversalNav">

        <div class="logo">
            STYLE <span>X</span>
            <small>STUDIO</small>
        </div>

        <button class="nav-toggle" type="button" aria-label="Open navigation" aria-expanded="false">☰</button>
        <div class="menu">
            <a href="shop.php">Home</a>
            <a href="shop.php">Shop</a>
            <a href="collection.php">Collection</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="login.php">Login</a>
        </div>

    </nav>

    <section class="collection-header">

        <div class="small-title">
            STYLE X STUDIO
        </div>

        <h1>
            OUR <span>COLLECTION.</span>
        </h1>

        <p>
            Explore our carefully designed collections
            created for modern streetwear lovers.
            Find your style and create your own identity.
        </p>

    </section>

    <section class="collections">

        <div class="collection-card">

            <img src="stw.jpg" alt="Streetwear Collection">

            <div class="collection-info">

                <small>01 / COLLECTION</small>

                <h2>
                    STREETWEAR
                </h2>

                <a href="shop.php" class="collection-btn">
                    SHOP NOW →
                </a>

            </div>

        </div>

        <div class="collection-card">

            <img src="os.jpg" alt="Oversized Collection">

            <div class="collection-info">

                <small>02 / COLLECTION</small>

                <h2>
                    OVERSIZED
                </h2>

                <a href="shop.php" class="collection-btn">
                    SHOP NOW →
                </a>

            </div>

        </div>

        <div class="collection-card">

            <img src="pr.jpg" alt="Premium Collection">

            <div class="collection-info">

                <small>03 / COLLECTION</small>

                <h2>
                    PREMIUM
                </h2>

                <a href="shop.php" class="collection-btn">
                    SHOP NOW →
                </a>

            </div>

        </div>

        <div class="collection-card">

            <img src="jk.jpg" alt="New Arrivals">

            <div class="collection-info">

                <small>04 / COLLECTION</small>

                <h2>
                    NEW ARRIVALS
                </h2>

                <a href="shop.php" class="collection-btn">
                    SHOP NOW →
                </a>

            </div>

        </div>

    </section>

    <section class="statement">

        <h2>
            DON'T FOLLOW TRENDS.
            <span>CREATE YOUR OWN.</span>
        </h2>

        <p>
            Style X Studio is made for people who believe
            fashion is a way to express confidence,
            personality and identity.
        </p>

    </section>

    <section class="explore">

        <h2>
            FIND YOUR STYLE.
        </h2>

        <p>
            Explore all our latest products and discover
            something made for you.
        </p>

        <a href="shop.php" class="explore-btn">
            EXPLORE SHOP →
        </a>

    </section>

    <footer>

        <div class="footer-content">

            <div>

                <div class="footer-logo">
                    STYLE <span>X</span> STUDIO
                </div>

                <div class="footer-text">
                    Premium fashion. Unique identity.
                </div>

            </div>

            <div class="social">

                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">YouTube</a>

            </div>

        </div>

        <div class="copyright">
            © <?= date('Y') ?> Style X Studio. All Rights Reserved.
        </div>

    </footer>

<script id="styleXHorizontalNavScript">
(function(){
 function init(){
  let nav=document.querySelector('nav.styleXUniversalNav')||document.querySelector('body > nav');
  if(!nav){nav=document.createElement('nav');document.body.insertBefore(nav,document.body.firstChild);}
  nav.className='styleXUniversalNav';
  nav.innerHTML='<a class="styleXBrand" href="shop.php">STYLE <span>X</span> STUDIO</a><div class="styleXMenu"><a href="shop.php">Home</a><a href="shop.php">Shop</a><a href="collection.php">Collection</a><a href="about.php">About</a><a href="contact.php">Contact</a></div><a class="styleXAccountIcon" href="login.php" aria-label="Login" title="Login">♙</a>';
  const icon=nav.querySelector('.styleXAccountIcon');
  fetch('account_status.php',{credentials:'same-origin',cache:'no-store'}).then(r=>r.ok?r.json():Promise.reject()).then(s=>{
   if(s.role==='admin'){icon.textContent='⚙';icon.href='admin.php';icon.title='Admin Panel';icon.setAttribute('aria-label','Admin Panel');}
   else if(s.role==='user'){icon.textContent='♙';icon.href='user_panel.php';icon.title='My Account';icon.setAttribute('aria-label','My Account');}
   else{icon.textContent='♙';icon.href='login.php';icon.title='Login';icon.setAttribute('aria-label','Login');}
  }).catch(()=>{icon.textContent='♙';icon.href='login.php';});
 }
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init);else init();
})();
</script>
</body>

</html>
