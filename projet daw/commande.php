<?php
session_start();

// تحقق هل المستخدم مسجل
if(!isset($_SESSION['id'])){
    echo "يجب تسجيل الدخول أولا";
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "Base_Client");

// جلب البيانات
$id = $_SESSION['id'];
$vendeur = $_POST['vendeur'];
$prix = $_POST['prix'];
$ref = $_POST['ref'];
$couleur = $_POST['couleur'];
$quantite = $_POST['quantite'];

// إدخال الطلب
$sql = "INSERT INTO Commande_produit 
VALUES ('$id','$vendeur','$prix','$ref','$couleur','$quantite')";

if(mysqli_query($conn, $sql)){
    echo "تم الطلب بنجاح";
} else {
    echo "خطأ في الطلب";
}

mysqli_close($conn);
?>