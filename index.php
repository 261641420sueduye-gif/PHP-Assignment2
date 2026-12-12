<?php
session_start();

/*
  التكليف الثاني - تطوير الويب
  السؤال الثاني: برنامج PHP متعدد الوظائف
*/

if (!isset($_SESSION['uses'])) {
    $_SESSION['uses'] = 0;
}
if (!isset($_SESSION['page_theme'])) {
    $_SESSION['page_theme'] = 'default';
}

$message = '';
$error = '';
$selected_operation = $_POST['operation'] ?? '';

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function factorialNumber($number) {
    $result = 1;
    for ($i = 1; $i <= $number; $i++) {
        $result *= $i;
    }
    return $result;
}

function cityCountry($city) {
    // المحافظات اليمنية الـ22، مع قبول الاسم مع كلمة "محافظة" أو بدونها.
    $governorates = [
        'أمانة العاصمة' => 'أمانة العاصمة (صنعاء)',
        'صنعاء' => 'أمانة العاصمة (صنعاء)',
        'محافظة صنعاء' => 'محافظة صنعاء',
        'تعز' => 'محافظة تعز', 'محافظة تعز' => 'محافظة تعز',
        'إب' => 'محافظة إب', 'اب' => 'محافظة إب', 'محافظة إب' => 'محافظة إب',
        'الحديدة' => 'محافظة الحديدة', 'محافظة الحديدة' => 'محافظة الحديدة',
        'ذمار' => 'محافظة ذمار', 'محافظة ذمار' => 'محافظة ذمار',
        'حجة' => 'محافظة حجة', 'محافظة حجة' => 'محافظة حجة',
        'صعدة' => 'محافظة صعدة', 'محافظة صعدة' => 'محافظة صعدة',
        'عمران' => 'محافظة عمران', 'محافظة عمران' => 'محافظة عمران',
        'المحويت' => 'محافظة المحويت', 'محافظة المحويت' => 'محافظة المحويت',
        'ريمة' => 'محافظة ريمة', 'محافظة ريمة' => 'محافظة ريمة',
        'البيضاء' => 'محافظة البيضاء', 'محافظة البيضاء' => 'محافظة البيضاء',
        'مأرب' => 'محافظة مأرب', 'مارب' => 'محافظة مأرب', 'محافظة مأرب' => 'محافظة مأرب',
        'الجوف' => 'محافظة الجوف', 'محافظة الجوف' => 'محافظة الجوف',
        'عدن' => 'محافظة عدن', 'محافظة عدن' => 'محافظة عدن',
        'حضرموت' => 'محافظة حضرموت', 'المكلا' => 'محافظة حضرموت', 'محافظة حضرموت' => 'محافظة حضرموت',
        'لحج' => 'محافظة لحج', 'محافظة لحج' => 'محافظة لحج',
        'أبين' => 'محافظة أبين', 'ابين' => 'محافظة أبين', 'محافظة أبين' => 'محافظة أبين',
        'شبوة' => 'محافظة شبوة', 'عتق' => 'محافظة شبوة', 'محافظة شبوة' => 'محافظة شبوة',
        'المهرة' => 'محافظة المهرة', 'الغيضة' => 'محافظة المهرة', 'محافظة المهرة' => 'محافظة المهرة',
        'الضالع' => 'محافظة الضالع', 'محافظة الضالع' => 'محافظة الضالع',
        'أرخبيل سقطرى' => 'محافظة أرخبيل سقطرى',
        'سقطرى' => 'محافظة أرخبيل سقطرى',
        'محافظة أرخبيل سقطرى' => 'محافظة أرخبيل سقطرى',
        'محافظة سقطرى' => 'محافظة أرخبيل سقطرى'
    ];

    $key = trim($city);
    $key = preg_replace('/\s+/u', ' ', $key);
    if (isset($governorates[$key])) {
        return $governorates[$key];
    }

    // مدن يمنية إضافية معروفة، مرتبطة بمحافظاتها.
    $otherYemeniCities = [
        'المخا' => 'محافظة تعز', 'التربة' => 'محافظة تعز',
        'يريم' => 'محافظة إب', 'زبيد' => 'محافظة الحديدة',
        'بيت الفقيه' => 'محافظة الحديدة', 'رداع' => 'محافظة البيضاء',
        'سيئون' => 'محافظة حضرموت', 'تريم' => 'محافظة حضرموت',
        'الشحر' => 'محافظة حضرموت', 'زنجبار' => 'محافظة أبين',
        'الحوطة' => 'محافظة لحج', 'بيحان' => 'محافظة شبوة',
        'حوف' => 'محافظة المهرة'
    ];
    if (isset($otherYemeniCities[$key])) {
        return $otherYemeniCities[$key];
    }

    // مدن عربية أخرى كانت موجودة في المثال.
    $otherCountries = [
        'الرياض' => 'المملكة العربية السعودية',
        'جدة' => 'المملكة العربية السعودية',
        'مكة' => 'المملكة العربية السعودية',
        'دبي' => 'الإمارات العربية المتحدة',
        'أبوظبي' => 'الإمارات العربية المتحدة',
        'القاهرة' => 'مصر',
        'الإسكندرية' => 'مصر',
        'عمّان' => 'الأردن',
        'بغداد' => 'العراق',
        'دمشق' => 'سوريا',
        'الدوحة' => 'قطر',
        'مسقط' => 'عُمان',
        'المنامة' => 'البحرين',
        'الكويت' => 'الكويت',
        'بيروت' => 'لبنان'
    ];
    return $otherCountries[$key] ?? null;
}

function selectedTheme($color) {
    $allowed = ['blue', 'green', 'purple'];
    return in_array($color, $allowed, true) ? $color : 'default';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset'])) {
    $_SESSION['uses'] = 0;
    $_SESSION['page_theme'] = 'default';
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['operation'])) {
    if ($_SESSION['uses'] >= 5) {
        $error = 'لقد استنفدت مرات الاستخدام الخمس. يمكنك إعادة تشغيل البرنامج من زر إعادة البدء.';
    } else {
        $operation = $_POST['operation'];

        if ($operation === 'age') {
            $birthYear = filter_input(INPUT_POST, 'birth_year', FILTER_VALIDATE_INT);
            $currentYear = (int)date('Y');
            if ($birthYear === false || $birthYear === null || $birthYear < 1900 || $birthYear > $currentYear) {
                $error = 'يرجى إدخال سنة ميلاد صحيحة بين 1900 والسنة الحالية.';
            } else {
                $age = $currentYear - $birthYear;
                $message = "عمرك التقريبي هو: {$age} سنة.";
            }
        } elseif ($operation === 'math') {
            $mathChoice = $_POST['math_choice'] ?? '';
            if ($mathChoice === 'factorial') {
                $number = filter_input(INPUT_POST, 'number', FILTER_VALIDATE_INT);
                if ($number === false || $number === null || $number < 0 || $number > 20) {
                    $error = 'أدخل عددًا صحيحًا من 0 إلى 20 لحساب المضروب.';
                } else {
                    $result = factorialNumber($number);
                    $message = "مضروب العدد {$number} يساوي: {$result}.";
                }
            } elseif ($mathChoice === 'equation') {
                $y = filter_input(INPUT_POST, 'y', FILTER_VALIDATE_FLOAT);
                $z = filter_input(INPUT_POST, 'z', FILTER_VALIDATE_FLOAT);
                if ($y === false || $y === null || $z === false || $z === null) {
                    $error = 'يرجى إدخال قيمتين رقميتين صحيحتين لـ y و z.';
                } elseif ((float)$z == 0.0) {
                    $error = 'لا يمكن أن تكون قيمة z صفرًا لأن القسمة على صفر غير ممكنة.';
                } else {
                    $result = 4 / $z * $y;
                    $message = "نتيجة المعادلة 4 / z * y هي: " . $result;
                }
            } elseif ($mathChoice === 'day') {
                $dayNumber = filter_input(INPUT_POST, 'day_number', FILTER_VALIDATE_INT);
                $days = [1 => 'السبت', 2 => 'الأحد', 3 => 'الاثنين', 4 => 'الثلاثاء', 5 => 'الأربعاء', 6 => 'الخميس', 7 => 'الجمعة'];
                if ($dayNumber === false || $dayNumber === null || !isset($days[$dayNumber])) {
                    $error = 'أدخل رقمًا من 1 إلى 7.';
                } else {
                    $message = "اليوم المقابل للرقم {$dayNumber} هو: {$days[$dayNumber]}.";
                }
            } else {
                $error = 'يرجى اختيار عملية حسابية صحيحة.';
            }
        } elseif ($operation === 'city') {
            $city = trim($_POST['city'] ?? '');
            if ($city === '') {
                $error = 'يرجى كتابة اسم مدينة الميلاد.';
            } else {
                $country = cityCountry($city);
                $message = $country
                    ? "المدينة أو المحافظة {$city} تتبع دولة اليمن، واسم المحافظة/المنطقة هو: {$country}."
                    : "لم تُدرج مدينة {$city} في قاعدة البيانات الحالية. جرّب إدخال اسم إحدى المحافظات اليمنية الـ22 أو مدينة مدعومة في الكود.";
            }
        } elseif ($operation === 'color') {
            $color = selectedTheme($_POST['color'] ?? '');
            if ($color === 'default') {
                $error = 'يرجى اختيار لون من القائمة.';
            } else {
                $_SESSION['page_theme'] = $color;
                $message = 'تم تغيير لون خلفية الصفحة بنجاح.';
            }
        } elseif ($operation === 'image') {
            $_SESSION['page_theme'] = 'image';
            $message = 'تم تغيير خلفية الصفحة إلى صورة.';
        } else {
            $error = 'اختيار غير صحيح.';
        }

        if ($error === '') {
            $_SESSION['uses']++;
        }
    }
}

$uses = (int)$_SESSION['uses'];
$remaining = max(0, 5 - $uses);
$theme = $_SESSION['page_theme'];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التكليف الثاني - تطوير الويب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="theme-<?php echo h($theme); ?>">
    <main class="container">
        <header class="hero">
            <div class="eyebrow">PHP • WEB DEVELOPMENT</div>
            <h1>التكليف الثاني – تطوير الويب</h1>
            <p>برنامج تفاعلي لتنفيذ المتطلبات باستخدام لغة PHP</p>
        </header>

        <section class="status-card">
            <div>
                <span class="muted">عدد مرات الاستخدام</span>
                <strong><?php echo $uses; ?> <small>/ 5</small></strong>
            </div>
            <div class="progress" aria-label="نسبة الاستخدام">
                <?php
                // حلقة تكرارية لعرض خمس وحدات تمثل مرات الاستخدام.
                for ($i = 1; $i <= 5; $i++) {
                    echo '<span class="' . ($i <= $uses ? 'done' : '') . '"></span>';
                }
                ?>
            </div>
            <div class="remaining">المتبقي: <strong><?php echo $remaining; ?></strong></div>
        </section>

        <?php if ($message !== ''): ?>
            <div class="notice success" role="status"><?php echo h($message); ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="notice error" role="alert"><?php echo h($error); ?></div>
        <?php endif; ?>

        <?php if ($uses < 5): ?>
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <span class="section-label">القائمة الرئيسية</span>
                    <h2>اختر العملية المطلوبة</h2>
                </div>
                <span class="step-badge">العملية <?php echo $uses + 1; ?> من 5</span>
            </div>

            <form method="post" action="index.php" id="mainForm">
                <label for="operation">القائمة المنسدلة</label>
                <select name="operation" id="operation" required>
                    <option value="">-- اختر من القائمة --</option>
                    <option value="age">1 - حساب العمر</option>
                    <option value="math">2 - تنفيذ العمليات الحسابية</option>
                    <option value="city">3 - تحديد الدولة حسب مدينة الميلاد</option>
                    <option value="color">4 - تغيير لون خلفية الصفحة</option>
                    <option value="image">5 - تغيير خلفية الصفحة إلى صورة</option>
                </select>

                <div id="ageFields" class="dynamic-fields">
                    <label for="birth_year">أدخل سنة ميلادك</label>
                    <input type="number" name="birth_year" id="birth_year" min="1900" max="<?php echo (int)date('Y'); ?>" placeholder="مثال: 2005">
                </div>

                <div id="mathFields" class="dynamic-fields">
                    <label for="math_choice">اختر العملية الحسابية</label>
                    <select name="math_choice" id="math_choice">
                        <option value="factorial">A - حساب المضروب (Factorial)</option>
                        <option value="equation">B - حساب المعادلة 4 / z * y</option>
                        <option value="day">C - معرفة يوم الأسبوع</option>
                    </select>
                    <div id="factorialFields">
                        <label for="number">أدخل العدد</label>
                        <input type="number" name="number" id="number" min="0" max="20" placeholder="مثال: 5">
                    </div>
                    <div id="equationFields" class="hidden">
                        <label for="y">أدخل قيمة y</label>
                        <input type="number" step="any" name="y" id="y" placeholder="مثال: 2">
                        <label for="z">أدخل قيمة z</label>
                        <input type="number" step="any" name="z" id="z" placeholder="مثال: 4">
                    </div>
                    <div id="dayFields" class="hidden">
                        <label for="day_number">اختر رقم اليوم (1 إلى 7)</label>
                        <select name="day_number" id="day_number">
                            <option value="1">1 - السبت</option>
                            <option value="2">2 - الأحد</option>
                            <option value="3">3 - الاثنين</option>
                            <option value="4">4 - الثلاثاء</option>
                            <option value="5">5 - الأربعاء</option>
                            <option value="6">6 - الخميس</option>
                            <option value="7">7 - الجمعة</option>
                        </select>
                    </div>
                </div>

                <div id="cityFields" class="dynamic-fields">
                    <label for="city">أدخل مدينة الميلاد</label>
                    <input type="text" name="city" id="city" placeholder="مثال: صنعاء">
                    <small>أمثلة مدعومة: صنعاء، عدن، تعز، الرياض، القاهرة، دبي وغيرها.</small>
                </div>

                <div id="colorFields" class="dynamic-fields">
                    <label for="color">اختر لون الخلفية</label>
                    <select name="color" id="color">
                        <option value="blue">أزرق</option>
                        <option value="green">أخضر</option>
                        <option value="purple">بنفسجي</option>
                    </select>
                </div>

                <div id="imageFields" class="dynamic-fields">
                    <p class="image-description">سيتم استخدام صورة الخلفية المرفقة داخل مجلد assets.</p>
                </div>

                <button type="submit" class="primary-button" id="submitButton">تنفيذ العملية</button>
            </form>
        </section>
        <?php else: ?>
            <section class="panel finished">
                <div class="finished-icon">✓</div>
                <h2>اكتملت مرات الاستخدام الخمس</h2>
                <p>انتهى البرنامج بعد تنفيذ خمس عمليات بنجاح. يمكنك إعادة تشغيله لتجربته مرة أخرى.</p>
                <form method="post">
                    <button type="submit" name="reset" value="1" class="primary-button">إعادة تشغيل البرنامج</button>
                </form>
            </section>
        <?php endif; ?>

        <footer>
            <p>إعداد الطالب: معتز صالح علي الأنسي</p>
            <p>مقرر تطوير الويب النظري • 2026</p>
        </footer>
    </main>

    <script src="script.js"></script>
</body>
</html>
