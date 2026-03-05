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
    if(isset($_POST['submit'])){
        $_SESSION['usersetting'] = [
            "name" => $_POST['name'],
            "surname" => $_POST['surname'],
            "mail" => $_POST['mail'],
            "password" => $_POST['password'],
            "login" => $_POST['login']
        ];
        $name = $_POST['name'];
        $surname = $_POST['surname'];
        $mail = $_POST['mail'];
        $password = $_POST['password'];
        $login = $_POST['login'];
        $passwordrepeat = $_POST['passwordrepeat'];
        $check_existing_user = mysqli_query($connect, "SELECT * FROM user WHERE login = '$login'");
        $check_existing_user_mail = mysqli_query($connect, "SELECT * FROM user WHERE mail = '$mail'");
        if($password != $passwordrepeat){
            $_SESSION['message'] = 'Пароли не совпадают. ';
        }else if(mysqli_num_rows($check_existing_user) > 0){
            $_SESSION['message'] = 'Такой логин уже занят. ';
        }else if(mysqli_num_rows($check_existing_user_mail) > 0){
        $_SESSION['message'] = 'Данная почта уже используется. ';
        }
            else{$_SESSION['message-code'] = 'Четырехзначный код отправлен на почту! ';
            header('Location: code-verify.php');
            $_SESSION['code'] = rand(1000, 9999);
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
        color: rgb(51, 51, 51) !important;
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
        height: 40px;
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
        
    }
    
?>
    <main class="main container-fuild mt-5">
        <form method="POST" id="form" class="main__form d-flex flex-column align-items-center justify-content-center">
            <div class="form__container d-flex flex-column align-items-center justify-content-center mb-5 position-relative">
                <?php 
                if($_SESSION['message']){
                    echo '<div class="alert alert-warning alert-dismissible fade show message position-absolute error" role="alert">
                    <strong>'.$_SESSION['message'].'</strong> Вам следует проверить некоторые из этих полей ниже.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                    </div>';
                    unset($_SESSION['message']);
                }
                ?>
                <input maxlength="20" required autocomplete="off" placeholder="Имя..." name="name" type="text">
                <input maxlength="20" required autocomplete="off" placeholder="Фамилия..." name="surname" type="text">
                <input maxlength="20" required autocomplete="off" placeholder="Логин..." name="login" type="text">
                <input maxlength="30" required autocomplete="off" placeholder="Почта..." name="mail" type="email">
                <input minlength="6" maxlength="20" required autocomplete="off" placeholder="Пароль..." name="password" type="password">
                <input minlength="6" maxlength="20" required autocomplete="off" placeholder="Повторите пароль..." name="passwordrepeat" type="password">
            </div>
            <button name="submit" class="button-registration btn-general_blue btn btn-primary" type="submit">Регистрация</button>
            <a href="/autorisation.php" class="main__link">У меня есть аккаунт</a>
        </form>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script src="src/main.js"></script>
</body>
</html>