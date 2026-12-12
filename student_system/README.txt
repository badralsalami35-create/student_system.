طريقة تشغيل المشروع على XAMPP:

1- فك ضغط مجلد student_system.
2- انسخ المجلد إلى:
   C:\xampp\htdocs\
   ليصبح المسار:
   C:\xampp\htdocs\student_system

3- افتح XAMPP وشغّل Apache و MySQL.
4- افتح المتصفح واكتب:
   http://localhost/phpmyadmin
5- اختر Import، ثم اختر ملف database.sql واضغط Go.
6- افتح المشروع من الرابط:
   http://localhost/student_system

ملاحظات:
- بيانات الاتصال الافتراضية في db.php هي root وكلمة مرور فارغة، وهي الإعدادات المعتادة في XAMPP المحلي.
- الصور تحفظ داخل مجلد uploads.
- إذا كان لدى MySQL كلمة مرور مختلفة، عدّل قيمة password في db.php.
