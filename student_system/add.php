<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$name = trim($_POST["name"] ?? "");
$status = $_POST["status"] ?? "";

if ($name === "" || !in_array($status, ["ناجح", "راسب"], true)) {
    die("الرجاء إدخال اسم صحيح واختيار حالة الطالب.");
}

if (!isset($_FILES["image"]) || $_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
    die("الرجاء اختيار صورة صالحة.");
}

$allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/gif" => "gif", "image/webp" => "webp"];
$tmp = $_FILES["image"]["tmp_name"];
$mime = mime_content_type($tmp);

if (!isset($allowed[$mime])) {
    die("نوع الصورة غير مدعوم. استخدم JPG أو PNG أو GIF أو WEBP.");
}

if ($_FILES["image"]["size"] > 5 * 1024 * 1024) {
    die("حجم الصورة يجب ألا يتجاوز 5 ميجابايت.");
}

$filename = uniqid("student_", true) . "." . $allowed[$mime];
$uploadDir = __DIR__ . "/uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!move_uploaded_file($tmp, $uploadDir . $filename)) {
    die("تعذر حفظ الصورة.");
}

$stmt = $conn->prepare("INSERT INTO students (image, name, status) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $filename, $name, $status);

if ($stmt->execute()) {
    header("Location: index.php?success=1");
    exit;
}

if (file_exists($uploadDir . $filename)) {
    unlink($uploadDir . $filename);
}
die("حدث خطأ أثناء حفظ البيانات.");
?>