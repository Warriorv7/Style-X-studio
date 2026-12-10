<?php
require_once __DIR__.'/config.php';
$id=(int)($_GET['id']??0); $size=strtoupper(trim($_GET['size']??'M'));
if(!in_array($size,['XS','S','M','L','XL','XXL'],true)){ header('Location: product.php?id='.$id.'&size_error=1'); exit; }
if(empty($_SESSION['user_id'])) { $next='add_to_cart.php%3Fid%3D'.$id.'%26size%3D'.rawurlencode($size); header('Location: login.php?next='.$next); exit; }
$q=$pdo->prepare('SELECT id,stock FROM products WHERE id=? AND active=1'); $q->execute([$id]); $product=$q->fetch();
if(!$product || (int)$product['stock']<1){ header('Location: shop.php'); exit; }
$check=$pdo->prepare('SELECT quantity FROM cart_items WHERE user_id=? AND product_id=?');$check->execute([$_SESSION['user_id'],$id]);$inCart=(int)($check->fetchColumn()?:0);
if($inCart >= (int)$product['stock']){ header('Location: product.php?id='.$id.'&stock_error=1'); exit; }
$st=$pdo->prepare('INSERT INTO cart_items(user_id,product_id,size,quantity) VALUES(?,?,?,1) ON DUPLICATE KEY UPDATE quantity=quantity+1,size=VALUES(size)');
$st->execute([$_SESSION['user_id'],$id,$size]); header('Location: cart.php?added=1'); exit;
?>