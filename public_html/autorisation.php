<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="src/css/main.css">
    <link rel="stylesheet" href="src/css/form.css">
    <link rel="stylesheet" href="src/css/kit-edit.css">
    <link rel="stylesheet" href="src/css/user-edit.css">
    <link rel="stylesheet" href="src/css/media.css">
    <title>Авторизация</title>
</head>
<body>
<?php
    include "header.php";
    session_start();
    if(isset($_POST['submit'])){
        $login = $_POST['login'];
        $password = $_POST['password'];
        if(!$login || !$password){
            $_SESSION['message'] = 'Заполните все поля';
        }else{
            $check_user = mysqli_query($connect, "SELECT * FROM `user` WHERE `login` = '$login' AND `password` ='$password'");
            if(mysqli_num_rows($check_user) > 0){
                $user = mysqli_fetch_assoc($check_user);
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
                    if($_SESSION['user']['role'] == 'admin'){
                        header('Location: admin/index.php');
                    }
                    else{
                        header('Location: personal-area.php');
                    }
                }
            }else{
                $_SESSION['message'] = 'Неверный логин или пароль.';
            }
        }
    }
?>
    <main class="main container-fuild mt-5">
        <form method="POST" class="main__form d-flex flex-column align-items-center justify-content-center">
        <?php 
                if($_SESSION['message']){
                    echo '<div class="alert alert-warning alert-dismissible fade show message" role="alert">
                    <strong>'.$_SESSION['message'].'</strong> Вам следует проверить некоторые из этих полей ниже.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                    </div>';
                }
                unset($_SESSION['message']);
            ?>
            <div class="form__container d-flex flex-column align-items-center justify-content-center mb-5">
                <input required maxlength="20" placeholder="Логин..." name="login" type="text">
                <input required maxlength="20" placeholder="Пароль..." name="password" type="password">
            </div>
            <button name="submit" class="button-registration btn-general_blue btn btn-primary" type="submit">Авторизация</button>
            <a href="/registration.php" class="main__link">У меня нет аккаунта</a>
        </form>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script src="src/main.js"></script>
</body>
</html>