<?php
    session_start();
    include "../connect.php";
    if(isset($_POST['submit']) || isset($_POST['submit-edit'])){
        header('Location: index.php');
    }
    if(isset($_POST['logout'])){
        unset($_SESSION['user']);
        session_destroy();
        header('Location: index.php');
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
    <link rel="stylesheet" href="../src/css/cards.css">
    <link rel="stylesheet" href="../src/css/kit-edit.css">
    <link rel="stylesheet" href="../src/css/personal.css">
    <link rel="stylesheet" href="../src/css/user-edit.css">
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
                                <a class="nav-link" href="image-edit.php">Загрузить изображения</a>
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
                ?>
            </div>
        </div>
    </header>

<?php 
    session_start();
    if(isset($_POST['submit-edit'])){
        $_SESSION['filename'] = $_FILES['file']['name'];
        $_SESSION['filesize'] = $_FILES['file']['size'];
        $_SESSION['filetype'] = $_FILES['file']['type'];
        $_SESSION['files'] = $_FILES['file']['tmp_name'];
        $newname = $_POST['name'];
        $newsurname = $_POST['surname'];
        $newmail = $_POST['mail'];
        $newlogin = $_POST['login'];
        if(!$newname || !$newsurname || !$newlogin || !$newmail){
            $_SESSION['message'] = 'Заполните все поля.';
        }
        else{
            if(!file_exists($_FILES['file']['tmp_name']) || !is_uploaded_file($_FILES['file']['tmp_name'])) {
                mysqli_query($connect, "UPDATE `user` SET `name` = '$newname', `surname` = '$newsurname', `mail` = '$newmail', `login` = '$newlogin' WHERE user.id = " . $_SESSION['user']['id']);
                $_SESSION['user']['name'] = $newname;
                $_SESSION['user']['login'] = $newlogin;
                $_SESSION['user']['mail'] = $newmail;
                $_SESSION['user']['surname'] = $newsurname;
            }
            else{
                $_SESSION['user']['avatar_path'] = '../image/user-avatar/'.$_SESSION['filename'];
                move_uploaded_file($_FILES['file']['tmp_name'], __DIR__.'//image/user-avatar/'. $_FILES["file"]['name']);
                $newavatar = '/image/user-avatar/'.$_FILES['file']['name'];
                mysqli_query($connect, "UPDATE `user` SET `name` = '$newname', `surname` = '$newsurname', `mail` = '$newmail', `login` = '$newlogin', `avatar_path` = '$newavatar' WHERE user.id = " . $_SESSION['user']['id']);
                $_SESSION['user']['name'] = $newname;
                $_SESSION['user']['login'] = $newlogin;
                $_SESSION['user']['mail'] = $newmail;
                $_SESSION['user']['surname'] = $newsurname;
                $_SESSION['user']['avatar_path'] = $newavatar;
            }
        }
    }
?>
    <main class="main container-fuild mt-5">
        <form enctype="multipart/form-data" method="POST" class="main__form d-flex flex-column align-items-center justify-content-center position-relative">
            <?php 
                if($_SESSION['message']){
                    echo '<div class="alert alert-warning alert-dismissible fade show message position-absolute top-0" role="alert">
                    <strong>'.$_SESSION['message'].'</strong> Вам следует проверить некоторые из этих полей ниже.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                    </div>';
                }
                unset($_SESSION['message']);
            ?>
            <div class="form__container d-flex align-items-center justify-content-around mb-5">
                <div class="form__buttons d-flex flex-column justify-content-center align-items-center">
                    <p class="form__input-desc mb-1 mt-3">Имя</p>
                    <input value="<?php echo $_SESSION['user']['name']?>" name="name" type="text">
                    <p class="form__input-desc mb-1 mt-3">Фамилия</p>
                    <input value="<?php echo $_SESSION['user']['surname']?>" name="surname" type="text">
                    <p class="form__input-desc mb-1 mt-3">Логин</p>
                    <input value="<?php echo $_SESSION['user']['login']?>" name="login" type="text">
                    <p class="form__input-desc mb-1 mt-3">Почта</p>
                    <input value="<?php echo $_SESSION['user']['mail']?>" name="mail" type="text">
                    <label class="input-file mt-5">
                        <input class="image-input" type="file" name="file">		
                        <span>Загрузить изображение</span>
                    </label>
                </div>
                <div class="form__preview" style="background-image: url('<?php echo $_SESSION['user']['avatar_path'] ?>')"></div>
            </div>
            <button name="submit-edit" class="button-registration btn-general_blue btn btn-primary" type="submit">Сохранить</button>
        </form>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script>
    const preview = document.querySelector('.form__preview');
    const input = document.querySelector('.image-input');
    let imageUrl;
    input.addEventListener('change', (event) => {
        imageUrl = URL.createObjectURL(event.target.files[0]);
        preview.style.backgroundImage = `url(${imageUrl})`;
    })
</script>
</body>
</html>