<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Робота з URL-параметрами</title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; margin: 20px; background-color: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        ul { margin-bottom: 20px; }
        li { margin: 10px 0; }
        code { background: #eee; padding: 2px 5px; border-radius: 4px; color: #d1105a; }
        .result { margin-top: 20px; padding: 15px; border-left: 5px solid #007bff; background: #e7f3ff; }
    </style>
</head>
<body>

<div class="container">
    <h1>Домашнє завдання: GET-запити</h1>

    <h3>Список посилань:</h3>
    <ul>
        <li>
            <a href="index.php">Без параметрів</a> 
            <code>/?</code>
        </li>

        <li>
            <a href="index.php?x=10&x=20">Масив параметрів</a> 
            <code>/?x=10&x=20</code>
        </li>

        <li>
            <a href="index.php?q=it+step%20%D0%B0%D0%BA%D0%B0%D0%B4%D0%B5%D0%BC%D1%96%D1%8F">URL-кодовані параметри</a> 
            <code>/?q=it+step...</code>
        </li>
    </ul>

    <hr>

    <div class="result">
        <h3>Результат обробки сервером:</h3>
        <?php
        if (!empty($_GET)) {
            echo "<p>Отримані дані з масиву <code>\$_GET</code>:</p>";
            echo "<pre>";
            // htmlspecialchars використовується для безпечного виведення тексту
            print_r($_GET); 
            echo "</pre>";
        } else {
            echo "<p>Параметри відсутні. Натисніть на посилання вище.</p>";
        }
        ?>
    </div>
</div>

</body>
</html>