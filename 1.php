<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Задание 1: RGB Color</title>
    <style>
        .color-box {
            padding: 20px;
            font-weight: bold;
            display: inline-block;
            margin-top: 20px;
            border: 1px solid #000;
        }
    </style>
</head>

<body>
    <?php
    $r = $g = $b = 255;
    $comp_r = $comp_g = $comp_b = 0;

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $r = max(0, min(255, (int)$_POST['r']));
        $g = max(0, min(255, (int)$_POST['g']));
        $b = max(0, min(255, (int)$_POST['b']));

        $comp_r = 255 - $r;
        $comp_g = 255 - $g;
        $comp_b = 255 - $b;
    }
    ?>

    <form method="post">
        R: <input type="number" name="r" min="0" max="255" value="<?php echo $r; ?>" required>
        G: <input type="number" name="g" min="0" max="255" value="<?php echo $g; ?>" required>
        B: <input type="number" name="b" min="0" max="255" value="<?php echo $b; ?>" required>
        <button type="submit">Accept</button>
    </form>

    <span class="color-box" style="background-color: rgb(<?php echo "$r, $g, $b"; ?>); color: rgb(<?php echo "$comp_r, $comp_g, $comp_b"; ?>);">
        Пример текста в теге SPAN
    </span>
</body>

</html>