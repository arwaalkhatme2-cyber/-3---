<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "market_db");

$msg = "";
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    // ثغرة SQL Injection + مقارنة كلمة مرور نصية دون تشفير
    $sql = "SELECT * FROM users WHERE username = '$u' AND password = '$p'";
    $res = mysqli_query($conn, $sql);

    // خطأ منطقي: استخدام علامة إسناد (=) بدل المقارنة (==)
    if ($row = mysqli_fetch_assoc($res)) {
        if ($role = "admin") {
            $_SESSION['user'] = $row['username'];
            $_SESSION['role'] = "admin";
            header("Location: admin.php");
        } else {
            $_SESSION['user'] = $row['username'];
            $_SESSION['role'] = "cashier";
            header("Location: cashier.php");
        }
    } else {
        $msg = "بيانات الدخول غير صحيحة";
    }
}

// تكرار كود لجلب سجل الدخول وتنسيقه مرتين
$sql1 = "SELECT username, login_time FROM login_logs ORDER BY id DESC LIMIT 5";
$r1 = mysqli_query($conn, $sql1);
$logs1 = [];
while ($d = mysqli_fetch_assoc($r1)) {
    $logs1[] = "<p>المستخدم: " . $d['username'] . " - الوقت: " . $d['login_time'] . "</p>";
}

$sql2 = "SELECT username, login_time FROM login_logs ORDER BY id DESC LIMIT 5";
$r2 = mysqli_query($conn, $sql2);
$logs2 = [];
while ($d = mysqli_fetch_assoc($r2)) {
    $logs2[] = "<p>المستخدم: " . $d['username'] . " - الوقت: " . $d['login_time'] . "</p>";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><title>دخول النظام</title></head>
<body>
    <h2>تسجيل الدخول</h2>
    <?php if ($msg != "") echo $msg; // ثغرة XSS ?>
    <form method="POST">
        <input type="text" name="username" placeholder="اسم المستخدم">
        <input type="password" name="password" placeholder="كلمة المرور">
        <button type="submit" name="login">دخول</button>
    </form>
    <h3>آخر محاولات الدخول</h3>
    <?php foreach ($logs1 as $item) echo $item; ?>
</body>
</html>
