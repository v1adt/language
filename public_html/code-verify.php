<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="src/css/main.css">
    <link rel="stylesheet" href="src/css/form.css">
    <link rel="stylesheet" href="src/css/user-edit.css">
    <link rel="stylesheet" href="src/css/media.css">
    <title>CardFlipp</title>
</head>
<body>
<?php
    session_start();
    include "header.php";

    if(isset($_POST['code-submit'])){
        if($_SESSION['code'] != $_POST['code']){
            $_SESSION['message-code'] = 'Введен неверный код.';
        }else{
            $name = $_SESSION['usersetting']['name'];
            $surname = $_SESSION['usersetting']['surname'];
            $mail = $_SESSION['usersetting']['mail'];
            $password = $_SESSION['usersetting']['password'];
            $login = $_SESSION['usersetting']['login'];
            
            mysqli_query($connect, "INSERT INTO `user` (`id`, `name`, `surname`, `mail`, `password`, `login`, `avatar_path`, `role`) VALUES (NULL, '$name', '$surname', '$mail', '$password', '$login', '/image/user-avatar/noavatar.png', 'user')");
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
                    header('Location: personal-area.php');                    
                    unset($_SESSION['usersetting']);
                    unset($_SESSION['code']);
                }
            }
        }
    }
    if(isset($_POST['code-resend'])){
            $_SESSION['message-code'] = 'Код повторно отправлен на почту.';
            $to      = $_SESSION['usersetting']['mail'];
            $subject = 'Код подтверждения';
            $message = '
<html>
<head>
    <title>Код подтверждения</title>
    <style>
    <style>
    body {
        font-family: Arial, sans-serif;
    }
    p {
        color: rgb(51, 51, 51);
        font-size: 16px;
    }
    a{
        text-decoration: none;
    }
    .header{
        background-color: rgb(75, 74, 239);
        height: 65px;
        display: flex;
        justify-content: center;
        align-items: center
    }
    .logo-link{
        color: #fff;
    }
    .mb{
        margin-bottom: 30px;
    }
    </style>
</head>
<body>
    <header class="header" style="
        background-color: rgb(75, 74, 239);
        height: 80px;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;">
        <h1 class="header__logo"><a href="http://cardflipp.ru/" target="_blank" class="logo-link">CardFlipp</a></h1>
    </header>
    <main class="main mb">
        <p>Ваш код подтверждения: <strong>' . $_SESSION['code'] . '</strong></p>
        <p class="mb">Если вы не регистрировались на сайте, просто удалите это письмо и не обращайте внимания.</p>
        <p>С уважением, </p>
        <p>команда Cardflipp</p>
    </main>
    <footer class="footer">
        <p>По всем вопросам обращаться: <a href="mailto:company@cardflipp.ru">company@cardflipp.ru</a></p>
    </footer>
</body>
</html>
            ';
            $headers = 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
            $headers .= 'From: company@cardflipp.ru';
            
            mail($to, $subject, $message, $headers);
    }
?>
    <main class="main container-fuild mt-5">
        <form method="POST" id="form" class="main__form d-flex flex-column align-items-center justify-content-center">
            <div class="form__container d-flex flex-column align-items-center justify-content-center mb-3 position-relative">
                <?php 
                if($_SESSION['message-code']){
                    echo '<div class="alert alert-warning alert-dismissible fade show message position-absolute error" role="alert">
                    <strong>'.$_SESSION['message-code'].'</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                    </div>';
                    unset($_SESSION['message-code']);
                }
                ?>
                <input maxlength="4" autocomplete="off" placeholder="Код..." name="code" type="text">
            </div>
            <button name="code-submit" class="button-registration btn-general_blue btn btn-primary mb-2" type="submit">Подтвердить</button>
            <button style="padding: 6px 5px !important;" name="code-resend" class="button-registration mb-2 btn-general_blue btn btn-primary" type="submit">Отправить код снова</button>
            <p class="section__subtitle h-50" style="font-size: 16px;">В случае, если письмо долго не приходит, проверьте "спам".</p>
        </form>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script src="src/main.js"></script>
</body>
</html>