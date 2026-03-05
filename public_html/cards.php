<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="src/css/main.css">
    <link rel="stylesheet" href="src/css/cards.css">
    <link rel="stylesheet" href="src/css/media.css">
    <title>Карточки</title>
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
    WHERE words.cards_id = $kitid";
	if(!$result = $connect->query($query))
		return die ("Ошибка получения данных: ". $connect->error);

		while($row = $result->fetch_assoc()){
		$words .= sprintf('
        <div id="%s" data-translate="%s" data-value="%s" class="menu-words__item d-flex justify-content-center align-items-center mb-4" data-image="%s">
            <p class="menu-words__item-value p-1 mb-0">%s</p>
        </div>
		', $row['id'], $row["translation"], $row['value'], $row['image_path'], $row['value']);
        }
        
    $sql = "SELECT cards.*, level.name AS level_value, languages.lang AS lang, languages.name AS language_value
    FROM cards
    JOIN level ON cards.level = level.id
    JOIN languages ON cards.language = languages.id
    WHERE cards.id = $kitid";
    
    $result = mysqli_query($connect, $sql);
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "Ошибка выполнения запроса: " . mysqli_error($connect);
    }

    $query = "SELECT words.*, image.image_path
    FROM words
    LEFT JOIN image ON words.image_id = image.id
    WHERE words.cards_id = $kitid LIMIT 1";
    if (!$result = $connect->query($query)) {
        die("Ошибка получения данных: " . $connect->error);
      }
      
      if ($firstvalue = $result->fetch_assoc()) {
        
      } else {
        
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
    <main class="main container-xxl pb-2">
        <section class="main__section-title d-flex justify-content-between mt-3 mb-3">
            <div class="section-title__description d-flex">
                <div data-lang="<?php echo($row['lang']) ?>" class="section-title__description-container">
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
                            echo "<p class='menu-words__item-value mb-0'><a href='quiz.php?id_kit={$kitid}'>Квиз</a></p>";
                        ?>
                    </div>
                    <div class="menu-words__item_ menu-words-selection menu-words__item-links d-flex justify-content-center align-items-center mb-4">
                        <?php
                            echo "<p class='menu-words__item-value mb-0'><a href='selection.php?id_kit={$kitid}'>Подбор</a></p>";
                        ?>
                    </div>
                    <h5 class="offcanvas-title mb-3" id="offcanvasRightLabel">Список слов в наборе</h5>
                    <div class="main__menu-words">
                        <?php echo $words ?>
                    </div>
                </div>
                </div>
            </div>
        </section>
        <div class="main__word container-xxl d-flex justify-content-center align-items-center">
            <div class="card w-75 mb-4"">
                <div class="card-inner">
                    <div class="front d-flex flex-column justify-content-center align-items-center">               
                    <img class="main-word__image" src="<?php echo $firstvalue['image_path']; ?>" alt="#">
                    <div class="item__words d-flex justify-content-center align-items-center">
                        <p id="<?php echo $firstvalue['id']; ?>" data-translate="<?php echo $firstvalue['translation']; ?>" 
                            id="%s" data-value="<?php echo $firstvalue['value']; ?>" data-image="<?php echo $firstvalue['image_path']; ?>" class="main-word me-3 mb-2"><?php echo $firstvalue['value']; ?></p>
                        <div class="word__volume-button word__volume-button-in">
                            <img class="volume-button" src="image/cards/volume.PNG" alt="#">
                        </div>
                    </div>
                </div>
                    <div class="back d-flex flex-column justify-content-center align-items-center">                
                        <img class="main-word__image main-word__image2" src="<?php echo $firstvalue['image_path']; ?>" alt="#">
                        <div class="item__words d-flex justify-content-center align-items-center">
                            <p id="<?php echo $firstvalue['id']; ?>" data-translate="<?php echo $firstvalue['translation']; ?>" 
                            id="%s" data-value="<?php echo $firstvalue['value']; ?>" data-image="<?php echo $firstvalue['image_path']; ?>" class="main-word main-word2 me-3 mb-2"><?php echo $firstvalue['translation']; ?></p>
                            <div class="word__volume-button word__volume-button-rus">
                                <img class="volume-button" src="image/cards/volume.PNG" alt="#">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="main__buttons container-xxl w-75 d-flex justify-content-between align-items-center">
            <button class="butons__item btn-general_blue before-button disable">Назад</button>
            <p class="main__counter"><span class="counter__before">1</span><span>/</span><span class="counter__after"></span></p>
            <button class="butons__item btn-general_blue after-button">Вперёд</button>
        </div>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script>
    const card = document.querySelector('.card');
    card.addEventListener('click', () => {
        card.style.transform = card.style.transform === 'rotateX(180deg)' ? 'rotateX(0deg)' : 'rotateX(180deg)';

    })
    const currentLang = document.querySelector('.section-title__description-container').dataset.lang;
    const beforeButton = document.querySelector('.before-button');
    const afterButton = document.querySelector('.after-button');
    const words = Array.from(document.querySelectorAll('.menu-words__item'));
    const mainWord = document.querySelector('.main-word');
    const mainWord2 = document.querySelector('.main-word2');
    const maxLength = words.length-1;
    const lastWord = words[words.length-1].id;
    let counter = 0;

    const counterBefore = document.querySelector('.counter__before');
    const counterAfter = document.querySelector('.counter__after');

    const mainWordImage = document.querySelector('.main-word__image');
    const mainWordImage2 = document.querySelector('.main-word__image2');

    counterAfter.innerHTML = words.length;

    beforeButton.addEventListener('click', (event)=> {
        if(event.target){
            if(counter > 0){
                counter--;
                counterBefore.innerHTML = counter+1;
                mainWord.innerHTML = words[counter].dataset.value;
                mainWord2.innerHTML = words[counter].dataset.translate;
                mainWord.dataset.value = words[counter].dataset.value;
                mainWord.dataset.translate = words[counter].dataset.translate;
                mainWordImage.src = words[counter].dataset.image;
                mainWordImage2.src = words[counter].dataset.image;
                afterButton.classList.remove('disable');
            }
            if(counter == 0){
                beforeButton.classList.add('disable');
            }
        }
    })
    afterButton.addEventListener('click', (event) => {
        if(event.target){
            if(counter < maxLength){
                counter++;
                counterBefore.innerHTML = counter+1;
                mainWord.innerHTML = words[counter].dataset.value;
                mainWord2.innerHTML = words[counter].dataset.translate;
                mainWordImage.src = words[counter].dataset.image;
                mainWordImage2.src = words[counter].dataset.image;
                mainWord.dataset.value = words[counter].dataset.value;
                mainWord.dataset.translate = words[counter].dataset.translate;
                beforeButton.classList.remove('disable');
            }
            if(counter == maxLength){
                afterButton.classList.add('disable');
            }
        }
    })

    const volumeButtonRus = document.querySelector('.word__volume-button-rus');

    function speakRusText(event){
        event.stopPropagation();
        window.speechSynthesis.cancel();
        const text = mainWord2.innerHTML;
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.addEventListener('start', (event) => {
            volumeButtonRus.classList.add('opacity-button');
        })
        utterance.addEventListener('end', (event) => {
            volumeButtonRus.classList.remove('opacity-button');
        })
        window.speechSynthesis.speak(utterance);
    }

    volumeButtonRus.addEventListener('click', speakRusText);


    const volumeButton = document.querySelector('.word__volume-button-in');
    function speakText(event) {
        event.stopPropagation();
        window.speechSynthesis.cancel();
        const text = mainWord.innerHTML;
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = currentLang;
        utterance.addEventListener('start', (event) => {
            volumeButton.classList.add('opacity-button');
        })
        utterance.addEventListener('end', (event) => {
            volumeButton.classList.remove('opacity-button');
        })
        window.speechSynthesis.speak(utterance);
    }

    volumeButton.addEventListener('click', speakText);

</script>
</body>
</html>