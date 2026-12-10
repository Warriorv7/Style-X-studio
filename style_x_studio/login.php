<?php require 'config.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST') { $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??''; $q=$pdo->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email=?'); $q->execute([$email]); $u=$q->fetch(); if($u && password_verify($password,$u['password_hash'])) { session_regenerate_id(true); $_SESSION['user_id']=$u['id']; $_SESSION['user_name']=$u['name']; $_SESSION['user_email']=$u['email']; $_SESSION['user_role']=$u['role']; if ($u['role'] === 'admin') { header('Location: admin.php'); exit; }
$next = $_GET['next'] ?? '';
$allowed = ['shop.php', 'cart.php'];
$destination = in_array($next, $allowed, true) ? $next : 'user_panel.php';
if (preg_match('/^(add_to_cart|buy_now)\.php\?id=([0-9]+)(?:&size=(XS|S|M|L|XL|XXL))?$/', $next, $m)) { $destination = $m[1] . '.php?id=' . (int)$m[2] . (empty($m[3]) ? '' : '&size=' . $m[3]); }
header('Location: ' . $destination); exit; } $error='Incorrect email or password. Please try again.'; }
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login | STYLE X</title><link rel="stylesheet" href="panel.css">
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
</head><body>
<nav class="styleXUniversalNav"><a class="styleXBrand" href="shop.php">STYLE <span>X</span> STUDIO</a></nav><header><strong>STYLE X STUDIO</strong><a href="shop.php">Back to website</a><?php if (!empty($_SESSION['user_id'])): ?><a href="<?= e(($_SESSION['user_role'] ?? '') === 'admin' ? 'admin.php' : 'user_panel.php') ?>">My Panel</a><a href="logout.php">Logout</a><?php else: ?><a href="login.php">Login</a><a href="register.php">Register</a><?php endif; ?></header><main><div class="card"><h1>Login</h1><?php if(isset($_GET['registered'])) echo '<p class="success">Your account has been created successfully. Please log in.</p>'; ?><?php if($error) echo '<p class="error">'.e($error).'</p>'; ?><form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><button class="btn" type="submit">Login</button></form><p>Don't have an account? <a href="register.php?next=<?= e($_GET['next'] ?? '') ?>">Register here</a></p></div></main>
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
</body></html>