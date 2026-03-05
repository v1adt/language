<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="src/css/main.css">
    <link rel="stylesheet" href="src/css/kit.css">
    <link rel="stylesheet" href="src/css/cards.css">
    <link rel="stylesheet" href="src/css/media.css">
    <title>Наборы</title>
</head>
<body>
<?php
session_start();
include "header.php";

$language = "";
$level = "";
$kit = "";

$sql = "SELECT * FROM languages";
if (!$result = $connect->query($sql)) {
    return die("Ошибка получения данных: " . $connect->error);
}

while ($row = $result->fetch_assoc()) {
    $language .= sprintf('
        <option id="%s" value="%s">%s</option>
    ', $row['id'], $row["id"], $row['name']);
}

$sql = "SELECT * FROM level";
if (!$result = $connect->query($sql)) {
    return die("Ошибка получения данных: " . $connect->error);
}

while ($row = $result->fetch_assoc()) {
    $level .= sprintf('
        <option id="%s" value="%s">%s</option>
    ', $row['id'], $row["id"], $row['name']);
}

if (empty($_POST['language']) && empty($_POST['level'])) {
    $sql2 = "SELECT cards.id, cards.is_show, cards.name, user.avatar_path AS avatar, l.name AS language, le.name AS level, cards.cards_number, user.name AS user_name 
FROM cards 
INNER JOIN user 
ON cards.id_user = user.id 
INNER JOIN languages l
ON cards.language = l.id
INNER JOIN level le
ON cards.level = le.id
WHERE cards.is_show=1";

    $result = mysqli_query($connect, $sql2);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $kit .= sprintf('
            <div id="%s" class="kit p-3">
            <div class="kit__description d-flex justify-content-between">
            <div class="kit__user d-flex align-items-center">
                <img src="%s" alt="#" class="user__avatar me-2">
                <p class="user__name m-0">%s</p>
            </div>
            <div class="kit__info">
                <p class="kit__language m-0">Язык: <span class="lang">%s</span></p>
                <p class="kit__level m-0">Уровень: <span class="level">%s</span></p>
            </div>
        </div>
        <p class="kit__name m-0">%s</p>
        <p class="kit__quantity m-0">%s</p>
        <a href="cards.php?id_kit=%s">
            <button class="btn-general_blue kit__button">Начать</button>
        </a>
            </div>
        ', $row['id'], $row['avatar'], $row['user_name'], $row["language"], $row['level'], $row['name'], $row['cards_number'], $row['id']);
        }
    } else {
        $kit = '<p class="kit__name m-0">Ничего не найдено</p>';
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $languageFilter = isset($_POST['language']) ? intval($_POST['language']) : 0;
    $levelFilter = isset($_POST['level']) ? intval($_POST['level']) : 0;

    $sql2 = "SELECT cards.id, cards.is_show, cards.name, user.avatar_path AS avatar, l.name AS language, le.name AS level, cards.cards_number, user.name AS user_name 
    FROM cards 
    INNER JOIN user 
    ON cards.id_user = user.id 
    INNER JOIN languages l
    ON cards.language = l.id
    INNER JOIN level le
    ON cards.level = le.id
    WHERE cards.is_show=1";
    
    if ($languageFilter != 0) {
        $sql2 .= " AND cards.language = $languageFilter";
    }
    
    if ($levelFilter != 0) {
        $sql2 .= " AND cards.level = $levelFilter";
    }
    
    $result = mysqli_query($connect, $sql2);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $kit .= sprintf('
            <div id="%s" class="kit p-3">
            <div class="kit__description d-flex justify-content-between">
            <div class="kit__user d-flex align-items-center">
                <img src="%s" alt="#" class="user__avatar me-2">
                <p class="user__name m-0">%s</p>
            </div>
            <div class="kit__info">
                <p class="kit__language m-0">Язык: <span class="lang">%s</span></p>
                <p class="kit__level m-0">Уровень: <span class="level">%s</span></p>
            </div>
        </div>
        <p class="kit__name m-0">%s</p>
        <p class="kit__quantity m-0">%s</p>
        <a href="cards.php?id_kit=%s">
            <button class="btn-general_blue kit__button">Начать</button>
        </a>
            </div>
        ', $row['id'], $row['avatar'], $row['user_name'], $row["language"], $row['level'], $row['name'], $row['cards_number'], $row['id']);
        }
    } else {
        $kit = '<p class="kit-info">Ничего не найдено</p>';
    }
}
?>

<main class="main container-fluid">
<div class="main__options container-xxl my-4">
            <form method="POST" class="d-flex align-items-center">
                <select name="language" class="options__select options__select-language ps-2 me-3">
                    <option value="0" disabled selected>Язык</option>
                    <?= $language; ?>
                </select>
                <select name="level" class="options__select options__select-level ps-2 me-3">
                    <option value="0" disabled selected>Уровень</option>
                    <?= $level; ?>            
                </select>
                <button class="btn-general_blue btn btn-primary" type="submit">Поиск</button>
            </form>
        </div>
        <div class="main__kits container-xxl d-flex flex-wrap gap-4 ps-4">
            <?= $kit; ?>
        </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>
</html>
