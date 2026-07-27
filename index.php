<?php

if (isset($_POST['num1'])) {
    // گرفتن مقادیر از فرم
    $num1 = $_POST["num1"];
    $num2 = $_POST["num2"];
    $operator = $_POST["operator"];
    $result ='';
    $eror =false;

    // انجام محاسبات بر اساس عملگر

    if ($operator == "+") {
        $result = $num1 + $num2;
    } elseif ($operator == "-") {
        $result = $num1 - $num2;
    } elseif ($operator == "*") {
        $result = $num1 * $num2;
    } elseif ($operator == "/" && $num1!=0 && $num2!=0) {
        $result = $num1 / $num2;
    } elseif ($operator == "/" && $num1==0 && $num2==0) {
        echo '<div class="error">⚠️ صفر تقسیم بر صفر ممکن نیست!</div>';
        $eror=true;
    }

    // نمایش نتیجه
    if ($eror == false) {
    echo '<div class="result">';
    echo "✅ نتیجه: <span style=\"direction: ltr;\">$result</span>";
    echo '</div>';
    }
}
?>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ماشین حساب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <br>
    <h1>🧮 ماشین حساب</h1>

    <br>
    <br>
    
    
    <form method="post" action="index.php" style="text-align: center;">
        <input type="number" name="num1" placeholder="عدد اول" required>
        <select name="operator">
            <option value="+">+</option>
            <option value="-">−</option>
            <option value="*">×</option>
            <option value="/">÷</option>
        </select>
        <input type="number" name="num2" placeholder="عدد دوم" required>
        <br>
        <button type="submit">محاسبه</button>
    </form>
</body>
</html>