<?php
require "db.php";
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام بيانات الطلاب</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Tahoma, Arial, sans-serif; background: #f3f6fb; color: #243247; }
        .container { width: min(1000px, 94%); margin: 35px auto; }
        h1 { text-align: center; color: #203b63; }
        .form-box, .student-card { background: white; border-radius: 14px; padding: 22px; box-shadow: 0 4px 16px #172b4d12; }
        .form-box { max-width: 560px; margin: 25px auto 35px; }
        label { display: block; margin: 13px 0 7px; font-weight: bold; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ccd5e2; border-radius: 8px; font-size: 15px; }
        button { width: 100%; margin-top: 18px; padding: 12px; border: 0; border-radius: 8px; background: #245da8; color: white; font-size: 16px; cursor: pointer; }
        button:hover { background: #19477f; }
        .students { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; }
        .student-card { text-align: center; }
        .student-card img { width: 125px; height: 125px; border-radius: 50%; object-fit: cover; border: 3px solid #e2eaf5; }
        .student-card h3 { margin: 12px 0; }
        .status { display: inline-block; padding: 7px 18px; border-radius: 20px; font-weight: bold; }
        .success { color: #176b3a; background: #dff5e7; }
        .fail { color: #a52b35; background: #fde3e5; }
        .message { text-align: center; margin: 15px 0; color: #176b3a; }
        .empty { text-align: center; color: #69788d; grid-column: 1 / -1; }
    </style>
</head>
<body>
<div class="container">
    <h1>نظام إضافة بيانات الطلاب</h1>

    <div class="form-box">
        <h2>إضافة طالب جديد</h2>
        <?php if (isset($_GET["success"])): ?>
            <p class="message">تمت إضافة الطالب بنجاح.</p>
        <?php endif; ?>

        <form action="add.php" method="POST" enctype="multipart/form-data">
            <label>صورة الطالب</label>
            <input type="file" name="image" accept="image/*" required>

            <label>اسم الطالب</label>
            <input type="text" name="name" required>

            <label>حالة الطالب</label>
            <select name="status" required>
                <option value="">اختر الحالة</option>
                <option value="ناجح">ناجح</option>
                <option value="راسب">راسب</option>
            </select>

            <button type="submit">إضافة الطالب</button>
        </form>
    </div>

    <h2>الطلاب المضافون</h2>
    <div class="students">
        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($student = $result->fetch_assoc()): ?>
                <div class="student-card">
                    <img src="uploads/<?php echo htmlspecialchars($student['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="صورة الطالب">
                    <h3><?php echo htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8'); ?></h3>
                    <span class="status <?php echo $student['status'] === 'ناجح' ? 'success' : 'fail'; ?>">
                        <?php echo htmlspecialchars($student['status'], ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty">لا توجد بيانات طلاب حتى الآن.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>