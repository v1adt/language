<?php
    session_start();
    include "../connect.php";
    if(isset($_POST['logout'])){
        unset($_SESSION['user']);
        session_destroy();
        header('Location: ../index.php');
    }
    if(!$_SESSION['user']['id']){
        unset($_SESSION['user']);
        session_destroy();
        header('Location: ../index.php');
    }
    if($_SESSION['user']['role'] != 'admin'){
        unset($_SESSION['user']);
        session_destroy();
        header('Location: ../index.php');
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../src/css/main.css">
    <link rel="stylesheet" href="../src/css/form.css">
    <link rel="stylesheet" href="../src/css/kit.css">
    <link rel="stylesheet" href="../src/css/personal.css">
    <link rel="stylesheet" href="../src/css/media.css">
    <title>CardFlipp</title>
</head>
<body>
    <header class="header container-fuild">
        <div class="header__container container-xxl d-flex justify-content-between align-items-center">
        <h1 class="header__logo logo-link">CardFlipp</h1>
            <div class="header__buttons d-flex">
                <?php 
                    if($_SESSION['user']){
                        echo '
                        <ul class="nav">
                            <li class="nav-item">
                                <a class="nav-link" href="image-edit.php">Изображения</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="kit-edit.php">Редактор</a>
                            </li>
                            </ul>';
                        echo '<div class="dropdown">
                        <button class="button-dropdown btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-solid fa-user"></i>
                        </button>
                        <ul class="dropdown-menu">
                          <li><a class="dropdown-item" href="index.php">Личный кабинет</a></li>
                          <form method="POST"><li><button name="logout" class="btn">Выйти</button></li></form>
                        </ul>
                      </div>';
                    }
                    else{
                        echo '
                        <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="../cards-kit.php">Наборы</a>
                        </li>
                        </ul>';
                        echo '<a href="/autorisation.php" class="button-login btn-general_white btn btn-primary" type="submit">Вход</a>';
                        echo '<a href="/registration.php" class="button-registration btn-general_white btn btn-primary" type="submit">Зарегистрироваться</a>';
                    }
                ?>
            </div>
        </div>
    </header>
<?php 
    session_start();
    echo($_FILES[0]);
    if(!$_SESSION['user']){
        $_SESSION['user'] = [
            "id" => $user['id'],
            "name" => $user['name'],
            "surname" => $user['surname'],
            "mail" => $user['mail'],
            "login" => $user['login'],
            "avatar_path" => $user['avatar_path'],
            "role" => $user['role']
        ];
    }
    $userlogin = $_SESSION['user']['login'];
    $usermail = $_SESSION['user']['mail'];
    $imageurl = $_SESSION['user']['avatar_path'];
    $useravatar = '<img src="'.$imageurl.'" alt="#" class="user-panel__avatar me-3">';

    $id = $_SESSION['user']['id'];

    $sql2 = "SELECT cards.id, cards.is_show, cards.name, user.avatar_path AS avatar, l.name AS language, le.name AS level, cards.cards_number, user.name AS user_name 
    FROM cards 
    INNER JOIN user 
    ON cards.id_user = user.id 
    INNER JOIN languages l
    ON cards.language = l.id
    INNER JOIN level le
    ON cards.level = le.id
    WHERE cards.id_user=$id";

    $result = mysqli_query($connect, $sql2);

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
                <a class="btn-general_blue kit__button" href="kit-change.php?id_kit=%s">
                    Изменить
                </a>
            </div>
        ', $row['id'], $row['avatar'] ,$row['user_name'], $row["language"], $row['level'], $row['name'], $row['cards_number'], $row['id'], $row['id']);
}


$sqlQuery = "SELECT cards.id, cards.is_show, cards.name, user.avatar_path AS avatar, l.name AS language, le.name AS level, cards.cards_number, user.name AS user_name, user.id AS id_user 
FROM cards 
INNER JOIN user 
ON cards.id_user = user.id 
INNER JOIN languages l
ON cards.language = l.id
INNER JOIN level le
ON cards.level = le.id
WHERE cards.id_user!=$id";

$resultQuery = mysqli_query($connect, $sqlQuery);

while ($row = $resultQuery->fetch_assoc()) {
$kituser .= sprintf('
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
        <a class="btn-general_blue kit__button" href="kit-user-change.php?id_kit=%s&id_user=%s">
            Изменить
        </a>
    </div>
', $row['id'], $row['avatar'], $row['user_name'], $row["language"], $row['level'], $row['name'], $row['cards_number'], $row['id'], $row['id_user']);

}
?>
    <main class="main container-fuild">
        <div class="main__user-panel container-xxl d-flex align-items-center justify-content-start my-4">
            <?php
                echo $useravatar;
            ?>
            <div class="user-panel__info">
                <p class="user-login m-0">
                    <?php echo $userlogin; ?>
                </p>
                <p class="user-mail m-0">
                    <?php echo $usermail ?>
                </p>
            </div>
            <a href="admin-edit.php"><img src="../image/personal-area/pencil.svg" alt="#" class="user-panel__button ms-3"></a>
        </div>
        <section class="user-kits container-xxl">
            <h2 class="user-kits__title">Системные наборы:</h2>
            <div class="main__kits d-flex flex-wrap gap-4 ps-4 my-4">
                <?php echo $kit ?>
            </div>
            <a href="kit-edit.php" class="kit__button btn-general_blue" style="text-align: center;">Создать набор</a>
        </section>
        <section class="user-kits container-xxl">
            <h2 class="user-kits__title">Пользовательские наборы:</h2>
            <div class="main__kits d-flex flex-wrap gap-4 ps-4 my-4">
                <?php echo $kituser ?>
            </div>
        </section>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script src="../src/main.js"></script>
</body>
</html>