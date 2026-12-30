<?php
require_once "auth.php";
require_once "db.php";
$stmt = $conn->query("SELECT * FROM products ORDER BY pro_id DESC");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>متجر تكليف | المنتجات</title><link rel="stylesheet" href="../fontawesome-free-7/css/all.min.css"><link rel="stylesheet" href="assets/css/app.css"></head><body>
<nav class="topbar"><a class="brand" href="products_page.php"><span class="brand-mark"><i class="fa-solid fa-bag-shopping"></i></span><span>متجر تكليف<small>منتجات مختارة بعناية</small></span></a><div class="nav-actions"><?php if (is_admin()): ?><a class="btn btn-outline" href="protcol_page.php">لوحة الإدارة</a><?php endif; ?><?php if (is_logged_in()): ?><span style="font-size:13px;color:var(--muted)"><i class="fa-solid fa-user"></i> مرحباً، <?= e($_SESSION['username']) ?></span><a class="btn btn-outline" href="users_page.php?logout=1">خروج</a><?php else: ?><a class="btn btn-primary" href="users_page.php">دخول / حساب جديد</a><?php endif; ?></div></nav>
<main class="container">
<section class="hero"><div class="hero-copy"><span class="hero-kicker">اختياراتنا لهذا اليوم</span><h1>اكتشف ما يناسبك.</h1><p>تصفح مجموعتنا المختارة، وقارن الأسعار واستفد من الخصومات المتاحة.</p></div><div class="hero-art" aria-hidden="true">✦</div></section>
<div class="section-head"><div><h2>جميع المنتجات</h2><p>مجموعة المتجر المتاحة حالياً</p></div><span class="count"><?= count($products) ?> منتج</span></div>
<section class="products-grid" id="productsGrid">
<?php if ($products): foreach ($products as $product): $price=(float)$product['pro_price']; $discount=max(0,(float)$product['pro_cobon']); $final=max(0,$price-$discount); ?>
<article class="product-card panel" data-name="<?= e(mb_strtolower($product['pro_name'])) ?>">
<div class="product-visual"><?php if (!empty($product['pro_photo']) && is_file(__DIR__.'/'.$product['pro_photo'])): ?><img src="<?= e($product['pro_photo']) ?>" alt="<?= e($product['pro_name']) ?>"><?php else: ?><span style="font-size:42px;color:#9bbab3">◇</span><?php endif; ?></div>
<div class="product-info"><h3 class="product-name"><?= e($product['pro_name']) ?></h3><div class="price-row"><span class="price"><?= number_format($final,2) ?> ريال</span><?php if($discount>0): ?><span class="old-price"><?= number_format($price,2) ?> ريال</span><span class="discount-tag">خصم <?= number_format($discount,2) ?></span><?php endif; ?></div><div class="product-meta"><span>السعر النهائي</span><span>متوفر في المتجر</span></div></div>
</article>
<?php endforeach; else: ?><div class="empty-state panel"><div class="empty-icon">◇</div><h3>لا توجد منتجات حالياً</h3><p>ستظهر المنتجات هنا عند إضافتها من إدارة المتجر.</p></div><?php endif; ?>
</section></main><footer class="footer">جميع الحقوق محفوظة © <?= date('Y') ?> متجر تكليف</footer>
</body></html>
