<?php
require 'config.php';
require_login();
if (($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Admin access only.');
}

function sx_money(float $amount): string {
    return '₹' . number_format($amount, 2);
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'order_status') {
        $status = $_POST['status'] ?? 'Pending';
        if (in_array($status, ['Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled'], true)) {
            $q = $pdo->prepare('UPDATE orders SET status=? WHERE id=?');
            $q->execute([$status, (int)($_POST['order_id'] ?? 0)]);
            $message = 'Order #' . (int)($_POST['order_id'] ?? 0) . ' status updated to ' . $status . '.';
        }
    } elseif ($action === 'save_margin') {
        $marginRaw = trim((string)($_POST['default_profit_margin'] ?? '30'));
        if ($marginRaw !== '' && is_numeric($marginRaw)) {
            $marginVal = max(0.0, min(95.0, round((float)$marginRaw, 1)));
            $q = $pdo->prepare('INSERT INTO store_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
            $q->execute(['default_profit_margin', (string)$marginVal]);
            $message = 'Default estimated profit margin updated to ' . $marginVal . '%.';
        } else {
            $error = 'Enter a valid profit margin percentage between 0 and 95.';
        }
    } elseif ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? 'Streetwear');
        $description = trim($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $saleRaw = trim($_POST['sale_price'] ?? '');
        $salePrice = $saleRaw === '' ? null : (float)$saleRaw;
        $costRaw = trim($_POST['cost_price'] ?? '');
        $costPrice = $costRaw === '' ? null : (float)$costRaw;
        $department = $_POST['department'] ?? 'unisex';
        if (!in_array($department, ['men', 'women', 'kids', 'unisex'], true)) {
            $department = 'unisex';
        }
        $image = trim($_POST['image'] ?? '');
        $stock = max(0, (int)($_POST['stock'] ?? 0));

        if (!empty($_FILES['image_upload']['name']) && ($_FILES['image_upload']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            if ((int)$_FILES['image_upload']['size'] > 5 * 1024 * 1024) {
                $error = 'Product image must be 5 MB or smaller.';
            } else {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($_FILES['image_upload']['tmp_name']);
                $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
                if (!isset($types[$mime])) {
                    $error = 'Use a JPG, PNG or WEBP product image.';
                } else {
                    $uploadDir = __DIR__ . '/uploads/products';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $fileName = 'product_' . bin2hex(random_bytes(8)) . '.' . $types[$mime];
                    if (move_uploaded_file($_FILES['image_upload']['tmp_name'], $uploadDir . '/' . $fileName)) {
                        $image = 'uploads/products/' . $fileName;
                    } else {
                        $error = 'The product image could not be uploaded.';
                    }
                }
            }
        }

        if ($error === '' && $name !== '' && $price > 0 && ($salePrice === null || ($salePrice > 0 && $salePrice < $price)) && ($costPrice === null || $costPrice >= 0)) {
            if ($id > 0) {
                $q = $pdo->prepare('UPDATE products SET name=?,category=?,description=?,price=?,sale_price=?,cost_price=?,department=?,image=?,stock=?,active=1 WHERE id=?');
                $q->execute([$name, $category, $description, $price, $salePrice, $costPrice, $department, $image, $stock, $id]);
                $message = 'Product updated successfully.';
            } else {
                $q = $pdo->prepare('INSERT INTO products (name,category,description,price,sale_price,cost_price,department,image,stock,active) VALUES (?,?,?,?,?,?,?,?,?,1)');
                $q->execute([$name, $category, $description, $price, $salePrice, $costPrice, $department, $image, $stock]);
                $message = 'Product added successfully.';
            }
        } elseif ($error === '') {
            $error = 'Enter a product name, a price above zero, a valid cost price (0 or more), and a sale price lower than the regular price.';
        }
    } elseif ($action === 'delete') {
        $q = $pdo->prepare('UPDATE products SET active=0 WHERE id=?');
        $q->execute([(int)($_POST['id'] ?? 0)]);
        $message = 'Product removed from the shop.';
    }
}

$defaultMarginPct = 30.0;
try {
    $mq = $pdo->prepare("SELECT setting_value FROM store_settings WHERE setting_key = 'default_profit_margin'");
    $mq->execute();
    $mVal = $mq->fetchColumn();
    if ($mVal !== false && is_numeric($mVal)) {
        $defaultMarginPct = max(0.0, min(95.0, (float)$mVal));
    }
} catch (Throwable $e) {
    $defaultMarginPct = 30.0;
}

$edit = null;
if (isset($_GET['edit'])) {
    $q = $pdo->prepare('SELECT * FROM products WHERE id=?');
    $q->execute([(int)$_GET['edit']]);
    $edit = $q->fetch();
}

$users = $pdo->query('SELECT id,name,email,role,created_at FROM users ORDER BY id DESC')->fetchAll();
$products = $pdo->query('SELECT * FROM products WHERE active=1 ORDER BY id DESC')->fetchAll();
$orders = $pdo->query('SELECT o.*, u.email FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.id DESC')->fetchAll();
$contactMessages = $pdo->query('SELECT cm.*, u.name AS account_name FROM contact_messages cm LEFT JOIN users u ON u.id=cm.user_id ORDER BY cm.id DESC')->fetchAll();

$orderItemsRaw = $pdo->query('SELECT oi.*, p.cost_price AS product_cost_price FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id')->fetchAll();
$itemsByOrder = [];
foreach ($orderItemsRaw as $item) {
    $oid = (int)$item['order_id'];
    $itemsByOrder[$oid][] = $item;
}

// Compute Dashboard Analytics
$allStatuses = ['Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled'];
$activeStatuses = ['Pending', 'Confirmed', 'Shipped'];

$statusStats = [];
foreach ($allStatuses as $st) {
    $statusStats[$st] = ['count' => 0, 'amount' => 0.0];
}

$totalOrders = count($orders);
$validOrdersCount = 0;
$totalSales = 0.0;
$deliveredSales = 0.0;
$activeSales = 0.0;
$cancelledSales = 0.0;

$totalProfit = 0.0;
$deliveredProfit = 0.0;
$activeProfit = 0.0;
$totalCost = 0.0;
$totalUnitsSold = 0;

$exactItemsCount = 0;
$estimatedItemsCount = 0;

$todayDate = date('Y-m-d');
$currentMonth = date('Y-m');
$todaySales = 0.0;
$todayProfit = 0.0;
$todayOrders = 0;
$monthSales = 0.0;
$monthProfit = 0.0;
$monthOrders = 0;

$paymentStats = [
    'COD' => ['count' => 0, 'amount' => 0.0],
    'UPI' => ['count' => 0, 'amount' => 0.0],
];

// Last 7 days series
$dailyTrend = [];
for ($d = 6; $d >= 0; $d--) {
    $dayKey = date('Y-m-d', strtotime("-{$d} days"));
    $dailyTrend[$dayKey] = [
        'label' => date('d M', strtotime($dayKey)),
        'sales' => 0.0,
        'profit' => 0.0,
        'orders' => 0,
    ];
}

$topProducts = [];
$orderProfitMap = [];

foreach ($orders as $o) {
    $oid = (int)$o['id'];
    $st = in_array($o['status'] ?? 'Pending', $allStatuses, true) ? $o['status'] : 'Pending';
    $orderTotal = (float)$o['total'];
    $createdDate = substr((string)($o['created_at'] ?? ''), 0, 10);
    $createdMonth = substr((string)($o['created_at'] ?? ''), 0, 7);

    $statusStats[$st]['count']++;
    $statusStats[$st]['amount'] += $orderTotal;

    $orderItems = $itemsByOrder[$oid] ?? [];
    $orderItemsRevenue = 0.0;
    $orderItemsCost = 0.0;
    $orderUnits = 0;

    foreach ($orderItems as $it) {
        $qty = max(1, (int)$it['quantity']);
        $unitPrice = (float)$it['price'];
        $lineRev = $unitPrice * $qty;

        if ($it['cost_price'] !== null && $it['cost_price'] !== '') {
            $unitCost = (float)$it['cost_price'];
            $isExact = true;
        } elseif ($it['product_cost_price'] !== null && $it['product_cost_price'] !== '') {
            $unitCost = (float)$it['product_cost_price'];
            $isExact = true;
        } else {
            $unitCost = $unitPrice * (1.0 - ($defaultMarginPct / 100.0));
            $isExact = false;
        }

        $lineCost = $unitCost * $qty;
        $orderItemsRevenue += $lineRev;
        $orderItemsCost += $lineCost;
        $orderUnits += $qty;

        if ($st !== 'Cancelled') {
            if ($isExact) {
                $exactItemsCount += $qty;
            } else {
                $estimatedItemsCount += $qty;
            }

            $pKey = !empty($it['product_id']) ? ('p_' . (int)$it['product_id']) : ('n_' . strtolower(trim((string)$it['product_name'])));
            if (!isset($topProducts[$pKey])) {
                $topProducts[$pKey] = [
                    'name' => $it['product_name'],
                    'units' => 0,
                    'revenue' => 0.0,
                    'profit' => 0.0,
                ];
            }
            $topProducts[$pKey]['units'] += $qty;
            $topProducts[$pKey]['revenue'] += $lineRev;
            $topProducts[$pKey]['profit'] += ($lineRev - $lineCost);
        }
    }

    if ($orderItemsRevenue > 0) {
        $orderProfit = $orderTotal - $orderItemsCost;
    } else {
        $orderProfit = $orderTotal * ($defaultMarginPct / 100.0);
        if ($st !== 'Cancelled' && $orderTotal > 0) {
            $estimatedItemsCount++;
        }
    }
    $orderProfitMap[$oid] = $orderProfit;

    if ($st === 'Cancelled') {
        $cancelledSales += $orderTotal;
        continue;
    }

    $validOrdersCount++;
    $totalSales += $orderTotal;
    $totalProfit += $orderProfit;
    $totalCost += $orderItemsCost;
    $totalUnitsSold += $orderUnits;

    if ($st === 'Delivered') {
        $deliveredSales += $orderTotal;
        $deliveredProfit += $orderProfit;
    } else {
        $activeSales += $orderTotal;
        $activeProfit += $orderProfit;
    }

    if ($createdDate === $todayDate) {
        $todaySales += $orderTotal;
        $todayProfit += $orderProfit;
        $todayOrders++;
    }
    if ($createdMonth === $currentMonth) {
        $monthSales += $orderTotal;
        $monthProfit += $orderProfit;
        $monthOrders++;
    }
    if (isset($dailyTrend[$createdDate])) {
        $dailyTrend[$createdDate]['sales'] += $orderTotal;
        $dailyTrend[$createdDate]['profit'] += $orderProfit;
        $dailyTrend[$createdDate]['orders']++;
    }

    $pm = ($o['payment_method'] ?? 'COD') === 'UPI' ? 'UPI' : 'COD';
    $paymentStats[$pm]['count']++;
    $paymentStats[$pm]['amount'] += $orderTotal;
}

$activeOrdersCount = $statusStats['Pending']['count'] + $statusStats['Confirmed']['count'] + $statusStats['Shipped']['count'];
$pendingOrdersCount = $statusStats['Pending']['count'];
$deliveredOrdersCount = $statusStats['Delivered']['count'];
$cancelledOrdersCount = $statusStats['Cancelled']['count'];
$avgOrderValue = $validOrdersCount > 0 ? ($totalSales / $validOrdersCount) : 0.0;
$profitMarginPct = $totalSales > 0 ? (($totalProfit / $totalSales) * 100.0) : 0.0;

if ($exactItemsCount > 0 && $estimatedItemsCount === 0) {
    $profitBasisLabel = 'Exact (Product Cost)';
    $profitBasisClass = 'badge-good';
} elseif ($exactItemsCount > 0 && $estimatedItemsCount > 0) {
    $profitBasisLabel = 'Mixed (Exact + Est. ' . $defaultMarginPct . '%)';
    $profitBasisClass = 'badge-info';
} else {
    $profitBasisLabel = 'Est. ' . $defaultMarginPct . '% Margin';
    $profitBasisClass = 'badge-warn';
}

usort($topProducts, static function ($a, $b) {
    return $b['revenue'] <=> $a['revenue'];
});
$topProducts = array_slice($topProducts, 0, 5);

$maxDailySales = 1.0;
foreach ($dailyTrend as $day) {
    if ($day['sales'] > $maxDailySales) {
        $maxDailySales = $day['sales'];
    }
}

$lowStockProducts = [];
$outOfStockCount = 0;
$totalStockUnits = 0;
$missingCostCount = 0;
foreach ($products as $p) {
    $stk = (int)$p['stock'];
    $totalStockUnits += $stk;
    if ($stk === 0) {
        $outOfStockCount++;
        $lowStockProducts[] = $p;
    } elseif ($stk <= 5) {
        $lowStockProducts[] = $p;
    }
    if ($p['cost_price'] === null || $p['cost_price'] === '') {
        $missingCostCount++;
    }
}
usort($lowStockProducts, static function ($a, $b) {
    return (int)$a['stock'] <=> (int)$b['stock'];
});

$customerCount = 0;
foreach ($users as $u) {
    if (($u['role'] ?? 'customer') !== 'admin') {
        $customerCount++;
    }
}

$statusFilter = trim((string)($_GET['status'] ?? 'all'));
$validFilters = ['all', 'active', 'Pending', 'Confirmed', 'Shipped', 'Delivered', 'Cancelled'];
if (!in_array($statusFilter, $validFilters, true)) {
    $statusFilter = 'all';
}
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Dashboard | STYLE X STUDIO</title>
<link rel="stylesheet" href="panel.css">
<style>
.formgrid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.formgrid input,.formgrid textarea,.formgrid select{width:100%;padding:10px;border:1px solid #ddd}
.formgrid textarea{min-height:70px;grid-column:1/-1}
.role-icon{display:inline-flex;align-items:center;gap:7px;padding:9px 12px;background:#e50914;color:#fff!important;text-decoration:none;border-radius:4px;font-weight:bold}
header{align-items:center}
@media(max-width:650px){.formgrid{grid-template-columns:1fr}}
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
<style id="sxAdminDashboardCSS">
.sx-dash-header{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:18px}
.sx-dash-header h1{margin:0 0 4px;font-size:28px;font-weight:900;letter-spacing:-.5px;color:#111}
.sx-dash-sub{color:#666;font-size:13px;margin:0}
.sx-quick-nav{display:flex;gap:8px;flex-wrap:wrap}
.sx-quick-nav a{padding:8px 13px;background:#f5f5f5;border:1px solid #e4e4e4;color:#222;text-decoration:none;font-size:12px;font-weight:700;border-radius:2px}
.sx-quick-nav a:hover{background:#171717;color:#fff;border-color:#171717}
.sx-alert{padding:12px 15px;border-radius:2px;margin:12px 0;font-size:13px;font-weight:600}
.sx-alert-ok{background:#edf9f0;border:1px solid #b7e4c2;color:#146c2e}
.sx-alert-err{background:#fff0f2;border:1px solid #f5c2c7;color:#a51d2a}

.sx-kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin:18px 0}
.sx-kpi{background:#fff;border:1px solid #e6e6e6;padding:18px;border-radius:2px;position:relative;display:flex;flex-direction:column;justify-content:space-between;gap:10px}
.sx-kpi.kpi-sales{border-top:3px solid #171717}
.sx-kpi.kpi-profit{border-top:3px solid #16834a}
.sx-kpi.kpi-active{border-top:3px solid #0b6bcb}
.sx-kpi.kpi-pending{border-top:3px solid #e6005c}
.sx-kpi-top{display:flex;justify-content:space-between;align-items:center;gap:8px}
.sx-kpi-label{font-size:11px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;color:#666}
.sx-kpi-val{font-size:28px;font-weight:900;color:#111;letter-spacing:-.7px;line-height:1.1}
.sx-kpi-meta{font-size:12px;color:#555;line-height:1.5;border-top:1px solid #f1f1f1;padding-top:9px}
.sx-kpi-meta strong{color:#111}
.sx-kpi-link{display:inline-block;margin-top:4px;font-size:11px;font-weight:800;color:#e6005c;text-decoration:none;text-transform:uppercase;letter-spacing:.4px}
.sx-kpi-link:hover{text-decoration:underline}

.sx-badge{display:inline-flex;align-items:center;padding:3px 8px;border-radius:2px;font-size:10px;font-weight:800;letter-spacing:.4px;text-transform:uppercase;white-space:nowrap}
.badge-good{background:#e8f7ed;color:#146c2e}
.badge-warn{background:#fff5e0;color:#9a5b00}
.badge-info{background:#eaf3ff;color:#0b57b7}
.badge-danger{background:#ffeef1;color:#b8142c}
.badge-neutral{background:#f2f2f2;color:#444}

.sx-mini-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:10px;margin:0 0 18px}
.sx-mini{background:#fafafa;border:1px solid #eaeaea;padding:12px 14px;border-radius:2px}
.sx-mini small{display:block;font-size:10px;font-weight:700;text-transform:uppercase;color:#777;letter-spacing:.5px;margin-bottom:4px}
.sx-mini strong{font-size:17px;color:#111;font-weight:800}

.sx-analytics-grid{display:grid;grid-template-columns:1fr 1.25fr;gap:16px;margin:16px 0}
.sx-panel{background:#fff;border:1px solid #e6e6e6;padding:20px;border-radius:2px}
.sx-panel h3{margin:0 0 14px;font-size:14px;font-weight:800;text-transform:uppercase;letter-spacing:.6px;color:#171717;display:flex;justify-content:space-between;align-items:center;gap:8px}

.sx-status-list{display:flex;flex-direction:column;gap:11px}
.sx-status-row{display:block;text-decoration:none;color:inherit;padding:8px 10px;border:1px solid #f0f0f0;border-radius:2px;transition:background .15s,border-color .15s}
.sx-status-row:hover{background:#fafafa;border-color:#d8d8d8}
.sx-status-head{display:flex;justify-content:space-between;align-items:center;font-size:12px;margin-bottom:6px;gap:8px}
.sx-bar-track{height:7px;background:#f0f0f0;border-radius:99px;overflow:hidden}
.sx-bar-fill{height:100%;border-radius:99px}
.fill-pending{background:#e69500}
.fill-confirmed{background:#0b6bcb}
.fill-shipped{background:#6f42c1}
.fill-delivered{background:#16834a}
.fill-cancelled{background:#d92d46}

.sx-chart-wrap{display:flex;flex-direction:column;gap:12px}
.sx-chart-bars{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:10px;align-items:end;height:185px;padding:16px 6px 8px;border-bottom:1px solid #e9e9e9;background:linear-gradient(to top,#fafafa 1px,transparent 1px) 0 0/100% 42px}
.sx-day-col{display:flex;flex-direction:column;align-items:center;height:100%;justify-content:flex-end;gap:6px;min-width:0}
.sx-day-pair{display:flex;align-items:flex-end;gap:4px;height:132px;width:100%;justify-content:center}
.sx-bar-sales,.sx-bar-profit{width:14px;min-height:3px;border-radius:2px 2px 0 0;transition:opacity .15s}
.sx-bar-sales{background:#171717}
.sx-bar-profit{background:#16834a}
.sx-day-lbl{font-size:10px;font-weight:700;color:#666;white-space:nowrap}
.sx-day-amt{font-size:10px;font-weight:700;color:#111;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
.sx-legend{display:flex;gap:16px;font-size:11px;color:#555;align-items:center;flex-wrap:wrap}
.sx-dot{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:5px}

.sx-margin-form{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:8px;padding-top:10px;border-top:1px dashed #e5e5e5}
.sx-margin-form label{margin:0;font-size:11px;color:#555;font-weight:700}
.sx-margin-form input{width:78px!important;padding:6px 8px!important;font-size:12px!important}
.sx-margin-form button{margin-top:0!important;padding:7px 11px!important;font-size:11px!important}

.sx-filter-bar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin:12px 0 16px}
.sx-tabs{display:flex;gap:6px;flex-wrap:wrap}
.sx-tab{padding:7px 12px;border:1px solid #ddd;background:#fff;color:#333;font-size:11px;font-weight:700;text-decoration:none;border-radius:2px;cursor:pointer}
.sx-tab:hover{border-color:#171717;color:#111}
.sx-tab.active{background:#171717;color:#fff;border-color:#171717}
.sx-search-box{min-width:230px;flex:0 1 280px}
.sx-search-box input{width:100%;padding:8px 11px!important;font-size:12px!important}

.sx-list-row{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #f0f0f0;font-size:12px}
.sx-list-row:last-child{border-bottom:0}

@media(max-width:1024px){
 .sx-kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .sx-mini-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
 .sx-analytics-grid{grid-template-columns:1fr}
}
@media(max-width:600px){
 .sx-kpi-grid{grid-template-columns:1fr}
 .sx-mini-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
 .sx-bar-sales,.sx-bar-profit{width:10px}
}
</style>
</head>
<body>
<nav class="styleXUniversalNav"><a class="styleXBrand" href="shop.php">STYLE <span>X</span> STUDIO</a></nav>
<header>
  <strong>STYLE X STUDIO — ADMIN PANEL</strong>
  <a class="role-icon" title="Admin account" href="admin.php">⚙ Dashboard</a>
  <a href="shop.php">Website Home</a>
  <a href="shop.php">Shop</a>
  <a href="logout.php">Logout</a>
</header>

<main>
  <!-- DASHBOARD OVERVIEW -->
  <section class="card" id="dashboard">
    <div class="sx-dash-header">
      <div>
        <h1>Store Business Dashboard</h1>
        <p class="sx-dash-sub">Welcome back, <strong><?= e($_SESSION['user_name']) ?></strong>. Live overview of sales, profit, active pipeline &amp; pending orders.</p>
      </div>
      <div class="sx-quick-nav">
        <a href="#orders">Orders (<?= $totalOrders ?>)</a>
        <a href="#add-product">+ Add Product</a>
        <a href="#products">Products (<?= count($products) ?>)</a>
        <a href="#messages">Messages (<?= count($contactMessages) ?>)</a>
        <a href="#customers">Customers (<?= $customerCount ?>)</a>
      </div>
    </div>

    <?php if ($message !== ''): ?>
      <div class="sx-alert sx-alert-ok"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
      <div class="sx-alert sx-alert-err"><?= e($error) ?></div>
    <?php endif; ?>

    <!-- 4 PRIMARY KPI CARDS -->
    <div class="sx-kpi-grid">
      <!-- TOTAL SALES -->
      <div class="sx-kpi kpi-sales">
        <div>
          <div class="sx-kpi-top">
            <span class="sx-kpi-label">Total Sales (Revenue)</span>
            <span class="sx-badge badge-neutral"><?= $validOrdersCount ?> Valid Orders</span>
          </div>
          <div class="sx-kpi-val"><?= e(sx_money($totalSales)) ?></div>
        </div>
        <div class="sx-kpi-meta">
          Delivered: <strong><?= e(sx_money($deliveredSales)) ?></strong><br>
          Today: <strong><?= e(sx_money($todaySales)) ?></strong> (<?= $todayOrders ?>) &middot; Month: <strong><?= e(sx_money($monthSales)) ?></strong><br>
          Avg Order Value: <strong><?= e(sx_money($avgOrderValue)) ?></strong>
        </div>
      </div>

      <!-- TOTAL PROFIT -->
      <div class="sx-kpi kpi-profit">
        <div>
          <div class="sx-kpi-top">
            <span class="sx-kpi-label">Total Profit</span>
            <span class="sx-badge <?= $profitBasisClass ?>"><?= e($profitBasisLabel) ?></span>
          </div>
          <div class="sx-kpi-val" style="color:<?= $totalProfit >= 0 ? '#146c2e' : '#b8142c' ?>"><?= e(sx_money($totalProfit)) ?></div>
        </div>
        <div class="sx-kpi-meta">
          Net Margin: <strong><?= number_format($profitMarginPct, 1) ?>%</strong><br>
          Realized (Delivered): <strong><?= e(sx_money($deliveredProfit)) ?></strong><br>
          In-Flight (Active): <strong><?= e(sx_money($activeProfit)) ?></strong>
          <form method="post" class="sx-margin-form">
            <input type="hidden" name="action" value="save_margin">
            <label for="default_profit_margin">Est. Margin %:</label>
            <input id="default_profit_margin" type="number" step="0.5" min="0" max="95" name="default_profit_margin" value="<?= e($defaultMarginPct) ?>" title="Used for products without an explicit Cost Price">
            <button class="btn" type="submit">Update</button>
          </form>
        </div>
      </div>

      <!-- ACTIVE ORDERS -->
      <div class="sx-kpi kpi-active">
        <div>
          <div class="sx-kpi-top">
            <span class="sx-kpi-label">Active Orders</span>
            <span class="sx-badge badge-info">In Progress</span>
          </div>
          <div class="sx-kpi-val"><?= $activeOrdersCount ?></div>
        </div>
        <div class="sx-kpi-meta">
          Pipeline Value: <strong><?= e(sx_money($activeSales)) ?></strong><br>
          Confirmed: <strong><?= $statusStats['Confirmed']['count'] ?></strong> &middot; Shipped: <strong><?= $statusStats['Shipped']['count'] ?></strong><br>
          Pending Action: <strong><?= $pendingOrdersCount ?></strong>
          <div><a class="sx-kpi-link" href="?status=active#orders">View Active Orders →</a></div>
        </div>
      </div>

      <!-- PENDING ORDERS -->
      <div class="sx-kpi kpi-pending">
        <div>
          <div class="sx-kpi-top">
            <span class="sx-kpi-label">Pending Orders</span>
            <span class="sx-badge <?= $pendingOrdersCount > 0 ? 'badge-danger' : 'badge-good' ?>">
              <?= $pendingOrdersCount > 0 ? 'Needs Action' : 'All Clear' ?>
            </span>
          </div>
          <div class="sx-kpi-val" style="color:<?= $pendingOrdersCount > 0 ? '#e6005c' : '#146c2e' ?>"><?= $pendingOrdersCount ?></div>
        </div>
        <div class="sx-kpi-meta">
          Pending Value: <strong><?= e(sx_money($statusStats['Pending']['amount'])) ?></strong><br>
          Delivered: <strong><?= $deliveredOrdersCount ?></strong> &middot; Cancelled: <strong><?= $cancelledOrdersCount ?></strong><br>
          Cancelled Value: <strong><?= e(sx_money($cancelledSales)) ?></strong>
          <div><a class="sx-kpi-link" href="?status=Pending#orders">Review Pending Orders →</a></div>
        </div>
      </div>
    </div>

    <!-- SECONDARY KPI STRIP -->
    <div class="sx-mini-grid">
      <div class="sx-mini">
        <small>Total Orders</small>
        <strong><?= $totalOrders ?></strong>
      </div>
      <div class="sx-mini">
        <small>Delivered Orders</small>
        <strong><?= $deliveredOrdersCount ?></strong>
      </div>
      <div class="sx-mini">
        <small>Units Sold</small>
        <strong><?= $totalUnitsSold ?></strong>
      </div>
      <div class="sx-mini">
        <small>Customers</small>
        <strong><?= $customerCount ?></strong>
      </div>
      <div class="sx-mini">
        <small>Active Products</small>
        <strong><?= count($products) ?> <span style="font-size:11px;color:#666;font-weight:600">(<?= $totalStockUnits ?> stock)</span></strong>
      </div>
      <div class="sx-mini">
        <small>Low / Out of Stock</small>
        <strong style="color:<?= count($lowStockProducts) > 0 ? '#c62828' : '#146c2e' ?>"><?= count($lowStockProducts) ?></strong>
      </div>
    </div>

    <!-- ORDER STATUS PIPELINE & 7-DAY TREND -->
    <div class="sx-analytics-grid">
      <div class="sx-panel">
        <h3>
          <span>Order Status Breakdown</span>
          <span class="muted" style="font-size:11px;font-weight:600">Click any status to filter</span>
        </h3>
        <div class="sx-status-list">
          <?php
          $statusMeta = [
              'Pending'   => ['cls' => 'fill-pending',   'badge' => 'badge-warn'],
              'Confirmed' => ['cls' => 'fill-confirmed', 'badge' => 'badge-info'],
              'Shipped'   => ['cls' => 'fill-shipped',   'badge' => 'badge-info'],
              'Delivered' => ['cls' => 'fill-delivered', 'badge' => 'badge-good'],
              'Cancelled' => ['cls' => 'fill-cancelled', 'badge' => 'badge-danger'],
          ];
          foreach ($allStatuses as $st):
              $cnt = $statusStats[$st]['count'];
              $amt = $statusStats[$st]['amount'];
              $pct = $totalOrders > 0 ? round(($cnt / $totalOrders) * 100, 1) : 0;
              $meta = $statusMeta[$st];
          ?>
            <a class="sx-status-row" href="?status=<?= urlencode($st) ?>#orders">
              <div class="sx-status-head">
                <span><span class="sx-badge <?= $meta['badge'] ?>"><?= e($st) ?></span> &nbsp;<strong><?= $cnt ?></strong> orders (<?= $pct ?>%)</span>
                <strong><?= e(sx_money($amt)) ?></strong>
              </div>
              <div class="sx-bar-track">
                <div class="sx-bar-fill <?= $meta['cls'] ?>" style="width:<?= $pct ?>%"></div>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="sx-panel">
        <h3>
          <span>Last 7 Days Sales &amp; Profit</span>
          <span class="muted" style="font-size:11px;font-weight:600">Excludes Cancelled</span>
        </h3>
        <div class="sx-chart-wrap">
          <div class="sx-chart-bars">
            <?php foreach ($dailyTrend as $day):
                $salesH = $day['sales'] > 0 ? max(6, round(($day['sales'] / $maxDailySales) * 128)) : 3;
                $profitH = $day['profit'] > 0 ? max(4, round(($day['profit'] / $maxDailySales) * 128)) : 3;
            ?>
              <div class="sx-day-col" title="<?= e($day['label']) ?>: Sales <?= e(sx_money($day['sales'])) ?> | Profit <?= e(sx_money($day['profit'])) ?> | <?= $day['orders'] ?> orders">
                <div class="sx-day-amt"><?= $day['sales'] > 0 ? '₹' . number_format($day['sales'], 0) : '—' ?></div>
                <div class="sx-day-pair">
                  <div class="sx-bar-sales" style="height:<?= $salesH ?>px"></div>
                  <div class="sx-bar-profit" style="height:<?= $profitH ?>px"></div>
                </div>
                <div class="sx-day-lbl"><?= e($day['label']) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="sx-legend">
            <span><i class="sx-dot" style="background:#171717"></i>Sales (Revenue)</span>
            <span><i class="sx-dot" style="background:#16834a"></i>Profit</span>
            <span style="margin-left:auto">Today: <strong><?= e(sx_money($todaySales)) ?></strong> sale / <strong><?= e(sx_money($todayProfit)) ?></strong> profit</span>
          </div>
        </div>
      </div>
    </div>

    <!-- TOP PRODUCTS & STORE HEALTH -->
    <div class="sx-analytics-grid" style="grid-template-columns:1fr 1fr;margin-bottom:0">
      <div class="sx-panel">
        <h3>
          <span>Top Selling Products</span>
          <span class="muted" style="font-size:11px;font-weight:600">By Revenue</span>
        </h3>
        <?php if (!$topProducts): ?>
          <p class="muted" style="font-size:13px">No completed or active order items yet.</p>
        <?php else: ?>
          <?php foreach ($topProducts as $idx => $tp): ?>
            <div class="sx-list-row">
              <div>
                <strong>#<?= $idx + 1 ?> <?= e($tp['name']) ?></strong><br>
                <span class="muted"><?= (int)$tp['units'] ?> units sold</span>
              </div>
              <div style="text-align:right">
                <strong><?= e(sx_money($tp['revenue'])) ?></strong><br>
                <span style="color:#146c2e;font-size:11px;font-weight:700">Profit: <?= e(sx_money($tp['profit'])) ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="sx-panel">
        <h3>
          <span>Payment Split &amp; Inventory Alerts</span>
          <span class="muted" style="font-size:11px;font-weight:600"><?= $missingCostCount ?> items missing cost price</span>
        </h3>
        <div class="sx-list-row">
          <span><strong>Cash on Delivery (COD)</strong></span>
          <span><?= $paymentStats['COD']['count'] ?> orders &middot; <strong><?= e(sx_money($paymentStats['COD']['amount'])) ?></strong></span>
        </div>
        <div class="sx-list-row">
          <span><strong>UPI / Online</strong></span>
          <span><?= $paymentStats['UPI']['count'] ?> orders &middot; <strong><?= e(sx_money($paymentStats['UPI']['amount'])) ?></strong></span>
        </div>
        <div style="margin-top:12px">
          <strong style="font-size:12px;text-transform:uppercase;letter-spacing:.4px;color:#333">Low / Out-of-Stock Products (≤ 5 left)</strong>
          <?php if (!$lowStockProducts): ?>
            <p class="muted" style="font-size:12px;margin:8px 0 0">All active products have healthy stock levels.</p>
          <?php else: ?>
            <?php foreach (array_slice($lowStockProducts, 0, 5) as $lp): ?>
              <div class="sx-list-row">
                <span><?= e($lp['name']) ?></span>
                <span>
                  <?php if ((int)$lp['stock'] === 0): ?>
                    <span class="sx-badge badge-danger">Out of Stock</span>
                  <?php else: ?>
                    <span class="sx-badge badge-warn">Only <?= (int)$lp['stock'] ?> left</span>
                  <?php endif; ?>
                  &nbsp;<a href="admin.php?edit=<?= (int)$lp['id'] ?>#add-product" style="font-size:11px;font-weight:700">Restock</a>
                </span>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- CUSTOMER ORDERS MANAGEMENT -->
  <section class="card" id="orders">
    <h2>Customer Orders</h2>
    <div class="sx-filter-bar">
      <div class="sx-tabs" id="orderStatusTabs">
        <?php
        $tabCounts = [
            'all'       => $totalOrders,
            'active'    => $activeOrdersCount,
            'Pending'   => $statusStats['Pending']['count'],
            'Confirmed' => $statusStats['Confirmed']['count'],
            'Shipped'   => $statusStats['Shipped']['count'],
            'Delivered' => $statusStats['Delivered']['count'],
            'Cancelled' => $statusStats['Cancelled']['count'],
        ];
        foreach ($tabCounts as $tabKey => $tabCnt):
            $tabLabel = $tabKey === 'all' ? 'All Orders' : ($tabKey === 'active' ? 'Active' : $tabKey);
        ?>
          <button type="button" class="sx-tab <?= $statusFilter === $tabKey ? 'active' : '' ?>" data-status-filter="<?= e($tabKey) ?>">
            <?= e($tabLabel) ?> (<?= $tabCnt ?>)
          </button>
        <?php endforeach; ?>
      </div>
      <div class="sx-search-box">
        <input id="orderSearchInput" type="search" placeholder="Search order #, customer, phone, email...">
      </div>
    </div>

    <div style="overflow-x:auto">
      <table id="ordersTable">
        <thead>
          <tr>
            <th>Order</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Items</th>
            <th>Sale Total</th>
            <th>Est./Exact Profit</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Update</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$orders): ?>
            <tr><td colspan="11">No orders placed yet.</td></tr>
          <?php else: foreach ($orders as $o):
              $oid = (int)$o['id'];
              $oi = $itemsByOrder[$oid] ?? [];
              $st = $o['status'] ?? 'Pending';
              $oProfit = $orderProfitMap[$oid] ?? 0.0;
              $stBadge = $statusMeta[$st]['badge'] ?? 'badge-neutral';
              $searchBlob = strtolower('#' . $oid . ' ' . ($o['customer_name'] ?? '') . ' ' . ($o['email'] ?? '') . ' ' . ($o['phone'] ?? '') . ' ' . $st);
          ?>
            <tr class="order-row" data-status="<?= e($st) ?>" data-search="<?= e($searchBlob) ?>">
              <td><strong>#<?= $oid ?></strong></td>
              <td><?= e($o['customer_name']) ?><br><span class="muted"><?= e($o['email'] ?? '—') ?></span></td>
              <td><?= e($o['phone']) ?></td>
              <td><?= e($o['address']) ?></td>
              <td>
                <?php foreach ($oi as $it): ?>
                  <?= e($it['product_name']) ?> × <?= (int)$it['quantity'] ?> <span class="muted">(<?= e($it['size'] ?? 'M') ?>)</span><br>
                <?php endforeach; ?>
              </td>
              <td><strong><?= e(sx_money((float)$o['total'])) ?></strong></td>
              <td style="color:<?= $st === 'Cancelled' ? '#888' : ($oProfit >= 0 ? '#146c2e' : '#b8142c') ?>;font-weight:700">
                <?= $st === 'Cancelled' ? '—' : e(sx_money($oProfit)) ?>
              </td>
              <td><?= e($o['payment_method'] ?? 'COD') ?></td>
              <td><span class="sx-badge <?= $stBadge ?>"><?= e($st) ?></span></td>
              <td>
                <form method="post" style="display:flex;gap:6px;min-width:175px;align-items:center">
                  <input type="hidden" name="action" value="order_status">
                  <input type="hidden" name="order_id" value="<?= $oid ?>">
                  <select name="status" style="padding:7px">
                    <?php foreach ($allStatuses as $opt): ?>
                      <option value="<?= e($opt) ?>" <?= $st === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn" type="submit" style="margin-top:0;padding:8px 11px">Save</button>
                </form>
              </td>
              <td><?= e($o['created_at']) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
      <p id="noMatchingOrders" class="muted" style="display:none;padding:12px 0">No orders match the current filter.</p>
    </div>
  </section>

  <!-- ADD / EDIT PRODUCT -->
  <section class="card" id="add-product">
    <h2><?= $edit ? 'Edit Product' : 'Add New Product' ?></h2>
    <form method="post" enctype="multipart/form-data">
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= e($edit['id'] ?? 0) ?>">
      <div class="formgrid">
        <input name="name" placeholder="Product name" required value="<?= e($edit['name'] ?? '') ?>">
        <input name="category" placeholder="Category e.g. T-Shirts" value="<?= e($edit['category'] ?? 'Streetwear') ?>">
        <input type="number" step="0.01" min="0" name="price" placeholder="Selling Price (₹)" required value="<?= e($edit['price'] ?? '') ?>">
        <input type="number" step="0.01" min="0" name="sale_price" placeholder="Sale price (optional)" value="<?= e($edit['sale_price'] ?? '') ?>">
        <input type="number" step="0.01" min="0" name="cost_price" placeholder="Cost price ₹ (optional — for exact profit)" value="<?= e($edit['cost_price'] ?? '') ?>">
        <input type="number" min="0" name="stock" placeholder="Stock quantity" value="<?= e($edit['stock'] ?? 10) ?>">
        <select name="department">
          <option value="unisex" <?= ($edit['department'] ?? 'unisex') === 'unisex' ? 'selected' : '' ?>>Unisex</option>
          <option value="men" <?= ($edit['department'] ?? '') === 'men' ? 'selected' : '' ?>>Men</option>
          <option value="women" <?= ($edit['department'] ?? '') === 'women' ? 'selected' : '' ?>>Women</option>
          <option value="kids" <?= ($edit['department'] ?? '') === 'kids' ? 'selected' : '' ?>>Kids</option>
        </select>
        <input name="image" placeholder="Existing image filename or URL" value="<?= e($edit['image'] ?? '') ?>">
        <input type="file" name="image_upload" accept="image/jpeg,image/png,image/webp">
        <textarea name="description" placeholder="Product description"><?= e($edit['description'] ?? '') ?></textarea>
      </div>
      <p class="muted">Upload a JPG, PNG or WEBP image (max 5 MB), or paste an image URL. Enter <strong>Cost price</strong> to calculate exact product profit; otherwise the dashboard uses the <?= e($defaultMarginPct) ?>% default margin.</p>
      <button class="btn" type="submit"><?= $edit ? 'Update Product' : 'Add Product' ?></button>
      <?php if ($edit): ?><a class="btn secondary" href="admin.php#add-product">Cancel</a><?php endif; ?>
    </form>
  </section>

  <!-- MANAGE PRODUCTS -->
  <section class="card" id="products">
    <h2>Manage Products (<?= count($products) ?>)</h2>
    <div style="overflow-x:auto">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Department</th>
            <th>Price</th>
            <th>Sale</th>
            <th>Cost</th>
            <th>Unit Profit</th>
            <th>Stock</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p):
              $sellUnit = (!empty($p['sale_price']) && (float)$p['sale_price'] > 0 && (float)$p['sale_price'] < (float)$p['price'])
                  ? (float)$p['sale_price'] : (float)$p['price'];
              $hasCost = ($p['cost_price'] !== null && $p['cost_price'] !== '');
              $unitProfit = $hasCost ? ($sellUnit - (float)$p['cost_price']) : null;
              $stk = (int)$p['stock'];
          ?>
            <tr>
              <td><?= (int)$p['id'] ?></td>
              <td><?= e($p['name']) ?></td>
              <td><?= e($p['category']) ?></td>
              <td><?= e(strtoupper($p['department'] ?? 'unisex')) ?></td>
              <td>₹<?= e($p['price']) ?></td>
              <td><?= !empty($p['sale_price']) ? '₹' . e($p['sale_price']) : '—' ?></td>
              <td><?= $hasCost ? e(sx_money((float)$p['cost_price'])) : '<span class="muted">Est. ' . e($defaultMarginPct) . '%</span>' ?></td>
              <td style="font-weight:700;color:<?= $unitProfit === null ? '#666' : ($unitProfit >= 0 ? '#146c2e' : '#b8142c') ?>">
                <?= $unitProfit !== null ? e(sx_money($unitProfit)) : e(sx_money($sellUnit * ($defaultMarginPct / 100.0))) . ' <span class="muted">(est)</span>' ?>
              </td>
              <td>
                <?php if ($stk === 0): ?>
                  <span class="sx-badge badge-danger">0</span>
                <?php elseif ($stk <= 5): ?>
                  <span class="sx-badge badge-warn"><?= $stk ?></span>
                <?php else: ?>
                  <?= $stk ?>
                <?php endif; ?>
              </td>
              <td style="white-space:nowrap">
                <a class="btn" href="admin.php?edit=<?= (int)$p['id'] ?>#add-product">Edit</a>
                <form method="post" style="display:inline" onsubmit="return confirm('Remove this product from the shop?')">
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                  <button class="btn" type="submit" style="margin-top:0">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- CONTACT MESSAGES -->
  <section class="card" id="messages">
    <h2>Contact Messages (<?= count($contactMessages) ?>)</h2>
    <p class="muted">Messages submitted from the Contact page.</p>
    <div style="overflow-x:auto">
      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Account</th><th>Date</th></tr>
        </thead>
        <tbody>
          <?php if (!$contactMessages): ?>
            <tr><td colspan="7">No contact messages yet.</td></tr>
          <?php else: foreach ($contactMessages as $cm): ?>
            <tr>
              <td><?= (int)$cm['id'] ?></td>
              <td><?= e($cm['name']) ?></td>
              <td><?= e($cm['email']) ?></td>
              <td><?= e($cm['subject']) ?></td>
              <td style="white-space:pre-wrap;min-width:220px"><?= e($cm['message']) ?></td>
              <td><?= e($cm['account_name'] ?: 'Guest / not logged in') ?></td>
              <td><?= e($cm['created_at']) ?></td>
            </tr>
          <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <!-- REGISTERED CUSTOMERS -->
  <section class="card" id="customers">
    <h2>Registered Users (<?= count($users) ?>)</h2>
    <div style="overflow-x:auto">
      <table>
        <thead>
          <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= (int)$u['id'] ?></td>
              <td><?= e($u['name']) ?></td>
              <td><?= e($u['email']) ?></td>
              <td><span class="sx-badge <?= ($u['role'] ?? '') === 'admin' ? 'badge-info' : 'badge-neutral' ?>"><?= e($u['role']) ?></span></td>
              <td><?= e($u['created_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

<script>
(function(){
  const tabs = document.querySelectorAll('#orderStatusTabs .sx-tab');
  const rows = document.querySelectorAll('#ordersTable tbody tr.order-row');
  const searchInput = document.getElementById('orderSearchInput');
  const emptyNotice = document.getElementById('noMatchingOrders');
  let currentFilter = <?= json_encode($statusFilter) ?>;
  const activeStatuses = new Set(['Pending', 'Confirmed', 'Shipped']);

  function applyOrderFilters() {
    if (!rows.length) return;
    const term = (searchInput ? searchInput.value : '').toLowerCase().trim();
    let visible = 0;
    rows.forEach(row => {
      const st = row.dataset.status || '';
      const blob = row.dataset.search || '';
      const statusOk = currentFilter === 'all'
        ? true
        : (currentFilter === 'active' ? activeStatuses.has(st) : st === currentFilter);
      const searchOk = !term || blob.includes(term);
      const show = statusOk && searchOk;
      row.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    if (emptyNotice) emptyNotice.style.display = visible === 0 ? 'block' : 'none';
  }

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      currentFilter = tab.dataset.statusFilter || 'all';
      applyOrderFilters();
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', applyOrderFilters);
  }
  applyOrderFilters();
})();
</script>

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
