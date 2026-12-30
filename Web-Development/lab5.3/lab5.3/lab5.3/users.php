<?php
require_once "auth.php";
require_once "db.php";
require_admin();
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete_user'])){
    $id=(int)$_POST['delete_user'];
    $stmt=$conn->prepare("SELECT us_name FROM users WHERE us_id=?");
    $stmt->execute([$id]);
    $name=$stmt->fetchColumn();
    if($name && $name!=='mdshamsan'){
        $del=$conn->prepare("DELETE FROM users WHERE us_id=?");
        $del->execute([$id]);
    }
    header("Location: users.php");exit;
}
$users=$conn->query("SELECT us_id,us_name FROM users ORDER BY us_id DESC")->fetchAll();
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>إدارة المستخدمين | متجري</title><link rel="stylesheet" href="assets/css/app.css"></head><body>
<div class="admin-layout"><aside class="sidebar"><a class="brand" href="protcol_page.php"><span class="brand-mark">م</span><span>متجري<small>إدارة المتجر</small></span></a><div class="side-label">القائمة الرئيسية</div><nav><a class="side-link" href="protcol_page.php"><span class="side-icon">⌂</span>نظرة عامة</a><a class="side-link" href="admin_products.php"><span class="side-icon">▦</span>إدارة المنتجات</a><a class="side-link active" href="users.php"><span class="side-icon">♙</span>إدارة المستخدمين</a></nav><div class="sidebar-bottom"><a class="side-link" href="products_page.php"><span class="side-icon">↗</span>عرض المتجر</a><a class="side-link" href="users_page.php?logout=1"><span class="side-icon">⇥</span>تسجيل الخروج</a></div></aside>
<main class="admin-main"><header class="admin-top"><strong>إدارة المستخدمين</strong><span style="color:var(--muted);font-size:13px">مرحباً، <?=e($_SESSION['username'])?></span></header><div class="admin-content"><div class="welcome-line"><div><span class="eyebrow">حسابات المتجر</span><h1>المستخدمون</h1><p>عرض الحسابات المسجلة وإدارة الوصول الأساسي.</p></div><span class="count"><?=count($users)?> حساب</span></div>
<section class="panel table-panel"><div class="table-toolbar"><h2>قائمة الحسابات</h2><input class="search-input" id="tableSearch" type="search" placeholder="ابحث باسم المستخدم..."></div><div class="table-wrap"><table id="productsTable"><thead><tr><th>اسم المستخدم</th><th>نوع الحساب</th><th>الإجراء</th></tr></thead><tbody><?php foreach($users as $u):?><tr><td><strong><?=e($u['us_name'])?></strong></td><td><?= $u['us_name']==='mdshamsan'?'مدير النظام':'مستخدم' ?></td><td><?php if($u['us_name']!=='mdshamsan'):?><form method="POST" onsubmit="return confirm('هل تريد حذف حساب هذا المستخدم؟')"><input type="hidden" name="delete_user" value="<?=(int)$u['us_id']?>"><button class="icon-btn danger" type="submit">حذف الحساب</button></form><?php else:?><span style="color:var(--muted);font-size:12px">حساب المدير الأساسي</span><?php endif;?></td></tr><?php endforeach;?></tbody></table></div></section></div></main></div><script src="assets/js/app.js"></script></body></html>
