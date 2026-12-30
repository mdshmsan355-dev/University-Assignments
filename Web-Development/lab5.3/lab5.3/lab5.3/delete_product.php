<?php
require_once "auth.php";
require_once "db.php";
require_admin();
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['pro_id'])){
    $id=(int)$_POST['pro_id'];
    $stmt=$conn->prepare("SELECT pro_photo FROM products WHERE pro_id=?");
    $stmt->execute([$id]);
    $photo=$stmt->fetchColumn();
    $delete=$conn->prepare("DELETE FROM products WHERE pro_id=?");
    $delete->execute([$id]);
    if($photo && str_starts_with($photo,'images/') && is_file(__DIR__.'/'.$photo)){
        @unlink(__DIR__.'/'.$photo);
    }
}
header("Location: admin_products.php");exit;
