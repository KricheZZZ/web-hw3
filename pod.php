<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Этапы выполнения | Лабораторная работа №3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>📌 Этапы выполнения лабораторной работы №3</h1>

    <div class="task">
        <h2>1. Создание рабочего каталога на сервере</h2>
        <div class="description">
            <p>Создаём каталог <code>~/www/hw3</code> и переходим в него.</p>
        </div>
        <div class="screenshot">
            <img src="1.png" alt="Создание каталога">
            <div class="caption">Скриншот 1: mkdir -p ~/www/hw3 и cd</div>
        </div>
    </div>

    <div class="task">
        <h2>2. Создание базы данных и таблиц</h2>
        <div class="description">
            <p>Подключаемся к MySQL, создаём таблицы <code>application</code>, <code>language</code>, <code>application_language</code> и заполняем справочник языков.</p>
        </div>
        <div class="screenshot">
            <img src="2.png" alt="Вход в MySQL">
            <div class="caption">Скриншот 2: mysql -u u82315 -p</div>
        </div>
        <div class="screenshot">
            <img src="3.png" alt="SQL-запросы">
            <div class="caption">Скриншот 3: Создание таблиц и вставка языков</div>
        </div>
    </div>

    <div class="task">
        <h2>3. Инициализация Git и отправка на GitHub</h2>
        <div class="description">
            <p>Локальный репозиторий создан, добавлены файлы <code>index.php</code>, <code>form.php</code>, <code>style.css</code>, <code>view.php</code>, <code>pod.php</code> и скриншоты 1–3. Выполнен push на GitHub.</p>
        </div>
        <div class="screenshot">
            <img src="4.png" alt="Git push">
            <div class="caption">Скриншот 4: git push -u origin main</div>
        </div>
    </div>

    <div class="task">
        <h2>4. Клонирование репозитория на сервер</h2>
        <div class="description">
            <p>На сервере клонируем репозиторий и копируем файлы в веб-каталог.</p>
        </div>
        <div class="screenshot">
            <img src="5.png" alt="Клонирование и копирование">
            <div class="caption">Скриншот 5: git clone и cp -r</div>
        </div>
    </div>

    <div class="task">
        <h2>5. Проверка сохранённых данных</h2>
        <div class="description">
            <p>После отправки анкет проверяем содержимое таблицы <code>application</code>.</p>
        </div>
        <div class="screenshot">
            <img src="6.png" alt="SELECT из application">
            <div class="caption">Скриншот 6: Просмотр записей в БД</div>
        </div>
    </div>

    <div class="footer-links">
        <a href="index.php">← Вернуться к форме</a>
    </div>
</div>
</body>
</html>