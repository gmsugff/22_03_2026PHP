<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Задание 2: Календарь</title>
    <style>
        table {
            border-collapse: collapse;
            width: 300px;
            font-family: Arial, sans-serif;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f4f4f4;
        }

        .weekend {
            color: red;
            background-color: #fff0f0;
        }

        .error {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <?php
    function draw_calendar($month)
    {
        if (!is_numeric($month) || $month < 1 || $month > 12) {
            echo "<p class='error'>Ошибка: Некорректный номер месяца. Введите число от 1 до 12.</p>";
            return;
        }

        $year = date("Y");
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $firstDay = date("w", mktime(0, 0, 0, $month, 1, $year));

        $firstDay = ($firstDay == 0) ? 6 : $firstDay - 1;

        $monthNames = [
            "Январь",
            "Февраль",
            "Март",
            "Апрель",
            "Май",
            "Июнь",
            "Июль",
            "Август",
            "Сентябрь",
            "Октябрь",
            "Ноябрь",
            "Декабрь"
        ];

        echo "<h3>" . $monthNames[$month - 1] . " $year</h3>";
        echo "<table>";
        echo "<tr><th>Пн</th><th>Вт</th><th>Ср</th><th>Чт</th><th>Пт</th><th class='weekend'>Сб</th><th class='weekend'>Вс</th></tr><tr>";

        for ($i = 0; $i < $firstDay; $i++) {
            echo "<td></td>";
        }

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDayOfWeek = ($firstDay + $day - 1) % 7;

            $class = ($currentDayOfWeek >= 5) ? "class='weekend'" : "";

            echo "<td $class>$day</td>";

            if ($currentDayOfWeek == 6) {
                echo "</tr><tr>";
            }
        }

        echo "</tr></table>";
    }

    draw_calendar(4);
    ?>

</body>

</html>