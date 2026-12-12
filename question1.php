<?php
/*
  السؤال الأول: تطبيق دوال السيرفر (Server Functions)
  يتم تنفيذ هذه الدوال على السيرفر باستخدام PHP.
*/

function calculateAge($birthYear) {
    $currentYear = (int)date("Y");
    return $currentYear - $birthYear;
}

function calculateFactorial($number) {
    $result = 1;
    for ($i = 1; $i <= $number; $i++) {
        $result *= $i;
    }
    return $result;
}

function calculateEquation($y, $z) {
    if ($z == 0) {
        return "لا يمكن القسمة على صفر";
    }
    return 4 / $z * $y;
}

$currentYear = (int)date("Y");
$age = calculateAge(2005);
$factorial = calculateFactorial(5);
$equation = calculateEquation(2, 4);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>السؤال الأول - Server Functions</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="theme-default">
<main class="container">
    <header class="hero">
        <div class="eyebrow">PHP • SERVER FUNCTIONS</div>
        <h1>السؤال الأول: دوال السيرفر</h1>
        <p>تعريف الدوال واستدعاؤها وتنفيذها على السيرفر</p>
    </header>
    <section class="panel">
        <h2>نتيجة تنفيذ الدوال</h2>
        <div class="result-line"><span>السنة الحالية</span><strong><?php echo $currentYear; ?></strong></div>
        <div class="result-line"><span>العمر التقريبي لمواليد 2005</span><strong><?php echo $age; ?> سنة</strong></div>
        <div class="result-line"><span>مضروب العدد 5</span><strong><?php echo $factorial; ?></strong></div>
        <div class="result-line"><span>نتيجة المعادلة 4 / 4 * 2</span><strong><?php echo $equation; ?></strong></div>
        <p class="success-text">تم تعريف الدوال واستدعاؤها وعرض النتائج باستخدام PHP.</p>
        <a class="secondary-link" href="index.php">الانتقال إلى السؤال الثاني</a>
    </section>
    <footer>
        <p>إعداد الطالب: معتز صالح علي الأنسي</p>
        <p>مقرر تطوير الويب النظري • 2026</p>
    </footer>
</main>
</body>
</html>
