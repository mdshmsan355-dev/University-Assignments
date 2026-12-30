<?php
require_once "auth.php";
require_once "db.php";
require_admin();
$product=null;
$error="";
if(isset($_GET['id'])){
    $stmt=$conn->prepare("SELECT * FROM products WHERE pro_id=?");
    $stmt->execute([(int)$_GET['id']]);
    $product=$stmt->fetch();
    if(!$product){http_response_code(404);exit("المنتج غير موجود.");}
}
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['save'])){
    $id=(int)($_POST['pro_id']??0);
    $name=trim($_POST['product_name']??'');
    $price=$_POST['price']??'';
    $discount=$_POST['discount']??'0';
    if($name==='' || mb_strlen($name)>100 || !is_numeric($price) || !is_numeric($discount) || (float)$price<0 || (float)$discount<0 || (float)$discount>(float)$price){
        $error="تحقق من اسم المنتج والسعر والخصم. يجب ألا يتجاوز الخصم سعر المنتج.";
    } else {
        $oldPhoto='';
        if($id>0){$old=$conn->prepare("SELECT pro_photo FROM products WHERE pro_id=?");$old->execute([$id]);$oldPhoto=(string)$old->fetchColumn();}
        $photo=$oldPhoto;
        if(isset($_FILES['image']) && $_FILES['image']['error']!==UPLOAD_ERR_NO_FILE){
            if($_FILES['image']['error']!==UPLOAD_ERR_OK){$error="تعذر رفع الصورة. حاول مرة أخرى.";}
            elseif($_FILES['image']['size']>5*1024*1024){$error="حجم الصورة يجب ألا يتجاوز 5 ميجابايت.";}
            else{
                $finfo=new finfo(FILEINFO_MIME_TYPE);$mime=$finfo->file($_FILES['image']['tmp_name']);
                $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                if(!isset($allowed[$mime])){$error="نوع الصورة غير مدعوم. استخدم JPG أو PNG أو WEBP.";}
                else{
                    $filename=bin2hex(random_bytes(12)).'.'.$allowed[$mime];
                    $target=__DIR__.'/images/'.$filename;
                    if(!move_uploaded_file($_FILES['image']['tmp_name'],$target)){$error="فشل حفظ الصورة على الخادم.";}
                    else{$photo='images/'.$filename;}
                }
            }
        }
        if($error===''){
            if($id>0){$sql=$conn->prepare("UPDATE products SET pro_name=?,pro_price=?,pro_cobon=?,pro_photo=? WHERE pro_id=?");$sql->execute([$name,(float)$price,(float)$discount,$photo,$id]);}
            else{$sql=$conn->prepare("INSERT INTO products(pro_name,pro_price,pro_cobon,pro_photo) VALUES(?,?,?,?)");$sql->execute([$name,(float)$price,(float)$discount,$photo]);}
            header("Location: admin_products.php");exit;
        }
    }
}
?>
<!DOCTYPE html><html lang="ar" dir="rtl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=$product?'تعديل المنتج':'إضافة منتج'?> | متجر تكليف</title><link rel="stylesheet" href="../fontawesome-free-7/css/all.min.css"><link rel="stylesheet" href="assets/css/app.css"></head><body>
<nav class="topbar"><a class="brand" href="protcol_page.php"><span class="brand-mark"><i class="fa-solid fa-bag-shopping"></i></span><span>متجر تكليف<small>إدارة المتجر</small></span></a><a class="btn btn-outline" href="admin_products.php">العودة للمنتجات</a></nav>
<main class="container"><section class="panel form-card"><div class="form-title"><span class="eyebrow">كتالوج المتجر</span><h1><?=$product?'تعديل بيانات المنتج':'إضافة منتج جديد'?></h1><p><?=$product?'حدّث بيانات المنتج ثم احفظ التغييرات.':'أدخل بيانات المنتج ليظهر مباشرة في واجهة المتجر.'?></p></div>
<?php if($error!==''):?><div class="alert"><?=e($error)?></div><?php endif;?>
<form method="POST" enctype="multipart/form-data"><input type="hidden" name="pro_id" value="<?=(int)($product['pro_id']??0)?>">
<div class="form-grid"><div class="field full"><label for="product_name">اسم المنتج</label><input id="product_name" type="text" name="product_name" maxlength="100" required value="<?=e($_POST['product_name']??$product['pro_name']??'')?>" placeholder="مثال: سماعة لاسلكية"></div>
<div class="field"><label for="price">السعر (ريال)</label><input id="price" type="number" name="price" min="0" step="0.01" required value="<?=e($_POST['price']??$product['pro_price']??'')?>"></div>
<div class="field"><label for="discount">قيمة الخصم (ريال)</label><input id="discount" type="number" name="discount" min="0" step="0.01" required value="<?=e($_POST['discount']??$product['pro_cobon']??'0')?>"><small>اجعل القيمة 0 إذا لم يوجد خصم.</small></div>
<div class="field full"><label for="image">صورة المنتج</label><?php if(!empty($product['pro_photo'])&&is_file(__DIR__.'/'.$product['pro_photo'])):?><img class="image-preview" src="<?=e($product['pro_photo'])?>" alt="الصورة الحالية"><?php endif;?><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"><small>JPG أو PNG أو WEBP — بحد أقصى 5 ميجابايت. اترك الحقل فارغاً للاحتفاظ بالصورة الحالية.</small></div></div>
<div class="form-actions"><button class="btn btn-primary" type="submit" name="save"><?=$product?'حفظ التعديلات':'حفظ المنتج'?></button><a class="btn btn-outline" href="admin_products.php">إلغاء</a></div></form></section></main></body></html>
