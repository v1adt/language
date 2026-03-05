<?php
    session_start();
    include "../connect.php";
    if(isset($_POST['submit']) || isset($_POST['submit-edit'])){
        header('Location: admin/index.php');
    }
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
                            <a class="nav-link" href="image-edit.php">Изображения</a>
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
    $_SESSION["id_kit"] = $_GET["id_kit"];

    if(isset($_POST['submit-kit'])){
        $kitname = $_POST['name'];
        $kitlanguage = $_POST['language'];
        $kitlevel = $_POST['level'];
        $kitagree = $_POST['agree'];
        $iduser = $_SESSION['user']['id'];
        $length = count($_POST["values"]);

        $_SESSION['message'] = 'Набор создан';

        $sql = "SELECT id FROM cards ORDER BY id DESC LIMIT 1";
        $result = mysqli_query($connect, $sql);
        $row = mysqli_fetch_assoc($result);
        $lastid = $row['id'];
        $newid = $lastid + 1;

        for($n = 0; $n < $length; $n++){
            $value = $_POST['values'][$n];
            $translate = $_POST['translate'][$n];
            $imageid = $_POST['image'][$n];
            if($imageid){
                mysqli_query($connect, "INSERT INTO words (id, value, translation, cards_id, image_id) VALUES (NULL, '$value', '$translate', '$newid', $imageid);");
            }
            else{
                mysqli_query($connect, "INSERT INTO words (id, value, translation, cards_id, image_id) VALUES (NULL, '$value', '$translate', '$newid', NULL);");
            }
        }
        if($kitagree){
            mysqli_query($connect, "INSERT INTO `cards` (`id`, `id_user`, `is_show`, `name`, `language`, `level`, `cards_number`) VALUES ('$newid', '$iduser', '$kitagree', '$kitname', '$kitlanguage', '$kitlevel', '$length')");
        }
        else{
            mysqli_query($connect, "INSERT INTO `cards` (`id`, `id_user`, `is_show`, `name`, `language`, `level`, `cards_number`) VALUES ('$newid', '$iduser', '0', '$kitname', '$kitlanguage', '$kitlevel', '$length')");
        }
    }
    $sql = "SELECT * FROM `languages`";
	if(!$result = $connect->query($sql))
		return die ("Ошибка получения данных: ". $connect->error);

		while($row = $result->fetch_assoc())
		$language .= sprintf('
					<option id="%s" value="%s">%s</option>
		', $row['id'], $row["id"], $row['name']);
    
    $sql = "SELECT * FROM `level`";
	if(!$result = $connect->query($sql))
		return die ("Ошибка получения данных: ". $connect->error);

		while($row = $result->fetch_assoc())
		$level .= sprintf('
					<option id="%s" value="%s">%s</option>
		', $row['id'], $row["id"], $row['name']);

?>
    <main class="main container-xxl mt-4 pb-4">
    <?php 
                if($_SESSION['message']){
                    echo '<div class="alert alert-warning alert-dismissible fade show message position-absolute error" role="alert">
                    <strong>'.$_SESSION['message'].'</strong>!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
                    </div>';
                    unset($_SESSION['message']);
                }
                $sql = "SELECT * FROM `image`";
                if(!$result = $connect->query($sql))
                    return die ("Ошибка получения данных: ". $connect->error);
            
                    while($row = $result->fetch_assoc())
                    $image .= sprintf('
                                <option>%s | %s</option>
                    ', $row['id'], $row["img_name"]);
                ?>
        <form method="POST" class="container-xxl main__form">
            <div class="form__title d-flex flex-wrap align-items-center p-4">
                <div class="form__kit-into d-flex flex-shrink-1 w-100">
                    <input maxlength="30" required class="me-5" placeholder="Название набора..." name="name" type="text">
                    <select required name='language' class="options__select ps-2 me-5">
                        <option value="" disabled selected>Язык</option>
                        <?php echo $language ?>
                    </select>
                    <select required name='level' class="options__select ps-2">
                        <option value="" disabled selected>Уровень</option>
                        <?php echo $level ?>
                    </select>
                </div>
                <label for="isname" class="d-flex align-items-center flex-shrink-1 mt-3 form__agreement"><input id="isname" name='agree' class="form__agreement-input me-2" value="1" checked="checked" type="checkbox"/>Другие пользователи могут видеть набор</label>
            </div>
            <div class="d-flex align-items-center flex-wrap">
                <p class="form__signature my-3 ps-4">Набор должен содержать минимум 5 слов*</p>
                <select name='image' class="options__select ms-4 ps-2">
                    <option value="" disabled selected>Изображения</option>
                    <?php echo $image ?>
                </select>
            </div>
            <div class="form__cards ps-1 d-flex flex-wrap mb-3">
                <div class="cards__item py-3">
                    <p class="item__description mb-0">Иностранное слово/фраза:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="values[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Перевод:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="translate[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Изображение:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="image[]" type="number">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                </div>
                <div class="cards__item py-3">
                    <p class="item__description mb-0">Иностранное слово/фраза:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="values[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Перевод:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="translate[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Изображение:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="image[]" type="number">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                </div>
                <div class="cards__item py-3">
                        <p class="item__description mb-0">Иностранное слово/фраза:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="values[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Перевод:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" required class="input" name="translate[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Изображение:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="image[]" type="number">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                </div>
                <div class="cards__item py-3">
                    <p class="item__description mb-0">Иностранное слово/фраза:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" required class="input" name="values[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Перевод:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" required class="input" name="translate[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Изображение:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="image[]" type="number">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                </div>
                <div class="cards__item py-3">
                    <p class="item__description mb-0">Иностранное слово/фраза:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" required class="input" name="values[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Перевод:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" required class="input" name="translate[]" type="text">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                    <p class="item__description mb-0">Изображение:</p>
                    <div class="item__value px-3">
                        <input maxlength="50" class="input" name="image[]" type="number">
                        <img src="../image/personal-area/pencil.svg" alt="#" class="">
                    </div>
                </div>
                <div class="cards__item-new d-flex align-items-center justify-content-center">
                    <img style="pointer-events: none;" src="../image/kit-edit/create_new_card.svg" alt="#">
                </div>
            </div>
            <button name='submit-kit' class="btn-general_blue btn btn-primary create-new-card" type="submit">Сохранить набор</button>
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
                        <p class="item__description mb-0">Иностранное слово/фраза:</p>
                        <div class="item__value px-3">
                            <input maxlength="50" required class="input" name="values[]" type="text">
                            <img style="pointer-events: none;" src="../image/personal-area/pencil.svg" alt="#" class="">
                        </div>
                        <p class="item__description mb-0">Перевод:</p>
                        <div class="item__value px-3">
                            <input maxlength="50" required class="input" name="translate[]" type="text">
                            <img src="../image/personal-area/pencil.svg" alt="#" class="">
                        </div>
                        <p class="item__description mb-0">Изображение:</p>
                        <div class="item__value px-3">
                            <input maxlength="50" class="input" name="image[]" type="number">
                            <img src="../image/personal-area/pencil.svg" alt="#" class="">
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
</body>
</html>