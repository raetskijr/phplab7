<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Лабораторная работа 7</title>
    <style>
        body { font-family: Verdana, Arial, sans-serif; margin: 32px; color: #242424; }
        label { display: block; margin-top: 12px; }
        input, select, textarea, button { width: 100%; max-width: 660px; padding: 9px; box-sizing: border-box; border: 1px solid #777; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #777; padding: 9px; text-align: left; vertical-align: top; }
        th { background: #f3f3f3; }
        button { background: #2d2d2d; color: #fff; cursor: pointer; }
        .msg { padding: 9px; border: 1px solid #777; max-width: 660px; background: #fafafa; }
    </style>
</head>
<body>
    <h1>Лабораторная работа 7. Шаблонизация</h1>
    <p><strong>Выполнил:</strong> Raetchi Danila, группа I2402</p>
    <p>Режим:
        <a href="?view=php">PHP-шаблоны</a>
        <a href="?view=twig">Twig</a>
    </p>

    <?php require __DIR__ . '/form.php'; ?>
    <?php require __DIR__ . '/list.php'; ?>
</body>
</html>
