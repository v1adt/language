<?php
    session_start();
    include "../connect.php";
    if(isset($_POST['submit'])){
        header('Location: personal-area.php');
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
    <link rel="stylesheet" href="../src/css/kit.css">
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
    if(isset($_POST['submit-image'])){
        $name = $_POST['name'];
        
        if(isset($_POST['name']) && is_array($_POST['name'])){
            $length = count($_POST['name']);
            
            for($n = 0; $n < $length; $n++){
                $value = $_POST['name'][$n];
                if(isset($_FILES['file']['name'][$n])){
                    $file_name = $_FILES['file']['name'][$n];
                    $file_tmp = $_FILES['file']['tmp_name'][$n];
                    
                    $imagepath = '../image/cards-image/' . $file_name;
                    $imagepathvalue = 'image/cards-image/' . $file_name;
                    move_uploaded_file($file_tmp, $imagepath);
    
                    if(file_exists($imagepath)){
                        mysqli_query($connect, "INSERT INTO image (id, img_name, image_path) VALUES (NULL, '$value', '$imagepathvalue')");
                        $message = 'Изображение успешно загружено и добавлено в базу данных.';
                    } else {
                        echo 'Ошибка при перемещении файла в папку.';
                    }
                }
            }
        } else {
            echo 'Ошибка: Параметр values не является массивом.';
        }
    }
?>
    <main class="main container-fuild mt-5">
            <?php 
                if($_SESSION['message']){
                    echo '<div class="alert alert-warning alert-dismissible fade show message position-absolute error" role="alert">
                    <strong>'.$_SESSION['message'].'</strong>!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                    </div>';
                    unset($_SESSION['message']);
                }
                ?>
    <form enctype="multipart/form-data" method="POST" class="container-xxl main__form">
            <div class="form__cards ps-1 d-flex flex-wrap mb-3">
                <div class="cards__item py-3">
                    <p class="item__description mb-0">Название:</p>
                    <div class="item__value px-3">
                        <input autocomplete="off" maxlength="50" required class="input" name="name[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Изображение:</p>
                    <div class="item__value px-3">
                        <input autocomplete="off" accept="image/png, image/jpeg" class="input" name="file[]" type="file">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                </div>
                <div class="cards__item-new d-flex align-items-center justify-content-center">
                    <img style="pointer-events: none;" src="../image/kit-edit/create_new_card.svg" alt="#">
                </div>
            </div>
            <button name='submit-image' class="btn-general_blue btn btn-primary create-new-card" type="submit">Загрузить изображения</button>
        </form>

    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script>
    const mainButton = document.querySelector('.cards__item-new');
    const cardscontainer = document.querySelector('.form__cards');

    mainButton.addEventListener('click', (event) => {
    if(event.target){
        const newWord = document.createElement('div');
        newWord.classList.add('cards__item', 'py-3', 'position-relative');
        const newLayout = `
            <div class="cards__item py-3">
                    <p class="item__description mb-0">Название:</p>
                    <div class="item__value px-3">
                        <input autocomplete="off" accept="image/png, image/jpeg" maxlength="50" class="input" name="name[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Изображение:</p>
                    <div class="item__value px-3">
                        <input autocomplete="off" maxlength="50" class="input" name="file[]" type="file">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                </div>`;
        newWord.insertAdjacentHTML('afterbegin', newLayout);
        const xMark = document.createElement('img');
        xMark.src = '../image/kit-edit/xmark.svg';
        xMark.classList.add('xmark');
        xMark.style = `
        opacity: .6;
        right: 10px;
        top: 10px;
        width: 20px;
        position: absolute;
        cursor: pointer;
        `;
        xMark.addEventListener('click', (event) => {
            if(event.target){
                event.target.closest('.cards__item').remove();
            }
        })
        newWord.appendChild(xMark);
            event.target.before(newWord);
        }
    })
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script src="../src/main.js"></script>
</body>
</html>