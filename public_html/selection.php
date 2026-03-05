<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="src/css/main.css">
    <link rel="stylesheet" href="src/css/form.css">
    <link rel="stylesheet" href="src/css/cards.css">
    <link rel="stylesheet" href="src/css/media.css">
    <title>Подбор</title>
</head>
<body>
<?php 
    include "header.php";
    $_SESSION["id_kit"] = $_GET["id_kit"];
    $kitid = $_SESSION['id_kit'];
    $userid = $_SESSION['user']['id'];

    $query = "SELECT words.*, image.image_path
    FROM words
    LEFT JOIN image ON words.image_id = image.id
    WHERE words.cards_id = $kitid ORDER BY RAND() LIMIT 5";
	if(!$result = $connect->query($query))
		return die ("Ошибка получения данных: ". $connect->error);

		while($row = $result->fetch_assoc()){
		$words .= sprintf('
        <div id="%s" data-translate="%s" data-value="%s" class="menu-words__item menu-words__item-drag d-flex" data-image="%s">
            <p class="menu-words__item-value p-1">%s</p>
            <div data-translate="%s" data-value="%s" class="drag-container"> </div>
        </div>
		', $row['id'], $row["translation"], $row['value'], $row['image_path'], $row['value'], $row["translation"], $row['value']);
        }
        

        $query = "SELECT words.*, image.image_path
        FROM words
        LEFT JOIN image ON words.image_id = image.id
        WHERE words.cards_id = $kitid LIMIT 5";
        if(!$result = $connect->query($query))
            return die ("Ошибка получения данных: ". $connect->error);
    
            while($row = $result->fetch_assoc()){
            $wordsinto .= sprintf('
            <div id="%s" data-translate="%s" data-value="%s" class="menu-words__item menu-words__item mb-4" data-image="%s">
                <p class="menu-words__item-value p-1 mb-0">%s</p>
            </div>
            ', $row['id'], $row["translation"], $row['value'], $row['image_path'], $row['value']);
            }



    $sql = "SELECT cards.*, level.name AS level_value, languages.name AS language_value
    FROM cards
    JOIN level ON cards.level = level.id
    JOIN languages ON cards.language = languages.id
    WHERE cards.id = $kitid";
    
    $result = mysqli_query($connect, $sql);
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        // Ваша дальнейшая логика обработки результата
    } else {
        // Обработка ошибки запроса
        echo "Ошибка выполнения запроса: " . mysqli_error($connect);
    }

      
        if(isset($_POST['favorites-submit'])){
        mysqli_query($connect, "INSERT INTO favorites (id_user, cards_id) VALUES ('$userid', '$kitid')");
        }    
        if(isset($_POST['favorites-remove'])){
            mysqli_query($connect, "DELETE FROM favorites WHERE id_user = '$userid' AND cards_id = '$kitid'");
        }  

        if($_SESSION['user']){
            $sql = "SELECT * FROM favorites WHERE id_user = '$userid' AND cards_id = '$kitid'";
            $result = $connect->query($sql);
            
            if ($result->num_rows > 0) {
                $favoritebutton = '
                <form method="POST" class="d-flex justify-content-center align-items-center">
                <button name="favorites-remove" style="background-color: transparent; border: none;" type="submit"><i class="fa-solid fa-star fa-2x section-title__img-active"></i></button>
                </form>
                ';
            } 
            else {   
                $favoritebutton = '
                <form method="POST" class="d-flex justify-content-center align-items-center">
                <button name="favorites-submit" style="background-color: transparent; border: none;" type="submit"><i class="fa-solid fa-star fa-2x section-title__img"></i></button>
                </form>
                ';
            }
        }
        
?>
    <main class="main container-xxl">
        <section class="main__section-title d-flex justify-content-between mt-3 mb-3">
            <div class="section-title__description d-flex">
                <div class="section-title__description-container">
                    <p class="d-flex justify-content-between description-language p-0 m-0"> <?php echo($row['language_value']); ?>  <span class="description-language-level"> <?php echo($row['level_value']); ?></span></p>
                    <p class="description-name p-0 m-0"><?php echo($row['name']); ?></p>
                </div>
                <?php echo $favoritebutton ?>
            </div>
            <div class="main__menu d-flex justify-content-center align-items-center">
                <img class="menu__button" src="image/cards/menu.svg" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" alt="#">
                <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                    <img class="menu__button-close" src="image/cards/close-menu-button.svg" data-bs-dismiss="offcanvas" alt="#">
                </div>
                <div class="offcanvas-body">
                    <h5 class="offcanvas-title mb-3" id="offcanvasRightLabel">Мини игры</h5>
                    <div class="menu-words__item_ menu-words__item-links d-flex justify-content-center align-items-center mb-4">
                        <?php
                            echo "<p class='menu-words__item-value mb-0'><a href='cards.php?id_kit={$kitid}'>Карточки</a></p>";
                        ?>
                    </div>
                    <div class="menu-words__item_ menu-words__item-links d-flex justify-content-center align-items-center mb-4">
                        <?php
                            echo "<p class='menu-words__item-value mb-0'><a href='quiz.php?id_kit={$kitid}'>Квиз</a></p>";
                        ?>
                    </div>
                    <h5 class="offcanvas-title mb-3" id="offcanvasRightLabel">Список слов в наборе</h5>
                    <div class="main__menu-words">
                        <?php echo $wordsinto ?>
                    </div>
                </div>
            </div>
        </section>
        <div class="main__word container-xxl d-flex justify-content-center align-items-center flex-column">
            <div class="word__item d-flex justify-content-center w-75">
                <div class="d-flex justify-content-center flex-column" style="gap: 10px;">
                    <?php echo $words ?>
                </div>
            </div>
            <div class="word__drag d-flex justify-content-start w-75 p-1 my-2 flex-wrap">
                
            </div>
            <button class="butons__item btn-general_blue drag-button">Проверить</button>
        </div>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script>
    const words = Array.from(document.querySelectorAll('.menu-words__item-drag'));
    const dragContainer = document.querySelector('.word__drag');
    let valuesArray = new Array();
    words.forEach((el) => {
        valuesArray.push(el.dataset.translate);
    })
    valuesArray.sort(() => 0.5 - Math.random());
    valuesArray.forEach((el, index) => {
        let pElement = document.createElement('p');
        pElement.classList.add('menu-words__item', 'menu-words__item-dragElem');
        pElement.innerHTML = el;
        pElement.style.padding = '5px';
        pElement.draggable = 'true';
        pElement.id = 'drag-' + index; 
        pElement.addEventListener('selectstart', () => {
            return false;
        })
        pElement.addEventListener('mousedown', () => {
            return false;
        })
        dragContainer.append(pElement);
    })
    const dragElement = document.querySelectorAll('.menu-words__item-dragElem');
    const dragInputs = document.querySelectorAll('.drag-container');
    dragInputs.forEach((el) => {
        el.addEventListener('dragover', (event)=> {
            event.preventDefault();
        })
        el.addEventListener('drop', (event) => {
            let itemId = event.dataTransfer.getData('id');
            event.target.append(document.querySelector(`#${itemId}`))
        })
    })
    dragElement.forEach((el) => {
        el.addEventListener('dragstart', (event) => {
            event.dataTransfer.setData('id', event.target.id);
        })
    })
    dragContainer.addEventListener('dragover', (event) => {
        event.preventDefault();
    })
    dragContainer.addEventListener('drop', (event) => {
        let itemId = event.dataTransfer.getData('id');
        event.target.append(document.querySelector(`#${itemId}`))
    })

    const dragButton = document.querySelector('.drag-button');
    dragButton.addEventListener('click', () => {
        dragInputs.forEach((el) => {
            if(el.firstElementChild){
                if(el.firstElementChild.innerHTML == el.dataset.translate){
                    el.classList.add('drag-container-green');
                    el.classList.remove('drag-container-red');
                }
                else{
                    el.classList.remove('drag-container-green');
                    el.classList.add('drag-container-red');
                }
            }
            else{
                el.classList.add('drag-container-red');
            }
        })
    })
</script>
</body>
</html>