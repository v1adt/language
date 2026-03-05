<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="src/css/main.css">
    <link rel="stylesheet" href="src/css/cards.css">
    <link rel="stylesheet" href="src/css/quiz.css">
    <link rel="stylesheet" href="src/css/media.css">
    <title>Квиз</title>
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
        
    $sql = "SELECT cards.*, level.name AS level_value, languages.name AS language_value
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

    // $query = "SELECT * FROM words WHERE cards_id = $kitid LIMIT 1";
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
        <div class="main__word main__word-visit container-xxl d-flex justify-content-center align-items-center">
            <div class="word__item d-flex flex-column justify-content-center align-items-center w-75 mb-4 py-2">
                <img class="main-word__image" src="<?php echo $firstvalue['image_path']; ?>" alt="#">

                <div class="item__words d-flex justify-content-center align-items-center">
                    <p id="<?php echo $firstvalue['id']; ?>" data-translate="<?php echo $firstvalue['translation']; ?>" 
                 id="%s" data-value="<?php echo $firstvalue['value']; ?>" data-image="<?php echo $firstvalue['image_path']; ?>" class="main-word me-3 mb-2"><?php echo $firstvalue['value']; ?></p>
                </div>
                <p class="main__counter"><span class="counter__before">1</span>/<span class="counter__after"></span></p>
                <ul class="word__answer">
                    <li class="answer__item">
                        <input id="a" name="value" type="radio" class="answer-input">
                        <label class="answer-label" for="a">Answer</label>
                    </li>
                    <li class="answer__item">
                        <input id="b" name="value" type="radio" class="answer-input">
                        <label class="answer-label" for="b">Answer</label>
                    </li>
                    <li class="answer__item">
                        <input id="c" name="value" type="radio" class="answer-input">
                        <label class="answer-label" for="c">Answer</label>
                    </li>
                    <li class="answer__item">
                        <input id="d" name="value" type="radio" class="answer-input">
                        <label class="answer-label" for="d">Answer</label>
                    </li>
                </ul>
                <div class="main__buttons container-xxl w-75 d-flex justify-content-center">
                    <button class="butons__item btn-general_blue after-button disable" style="height: 46px;">Выбрать</button>
                </div>
            </div>
        </div>
        <div class="main__word main__word-quiz d-flex container-xxl justify-content-center align-items-center d-none">
            <div class="word__item d-flex flex-column justify-content-center align-items-center w-75 mb-4">
                <div class="item__words mb-2 d-flex justify-content-center align-items-center">
                    <p class>Вы набрали <span class="current-value"></span> баллов из <span class="finally-value"></span>!!!</p>
                </div>
                <div class="main__buttons container-xxl w-75 d-flex justify-content-center">
                    <?php
                       echo "<a href='quiz.php?id_kit={$kitid}'><button class='butons__item btn-general_blue' style='height: 46px;'>Начать снова</button></a>";
                    ?>
                </div>
            </div>
        </div>
    </main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script>

    const mainWordVisit = document.querySelector('.main__word-visit');
    const mainQuizInfo = document.querySelector('.main__word-quiz');

    const afterButton = document.querySelector('.after-button');
    const words = Array.from(document.querySelectorAll('.menu-words__item'));
    const mainWord = document.querySelector('.main-word');
    const maxLength = words.length-1;
    const firstWord = words[0].i;
    const lastWord = words[words.length-1].id;
    let counter = 0;

    let wordsValueArray = new Array();


    words.forEach((element) => {
        wordsValueArray.push(element.dataset.translate);
    })


    const counterBefore = document.querySelector('.counter__before');
    const counterAfter = document.querySelector('.counter__after');

    const spanCurrentValue = document.querySelector('.current-value');
    const spanFinnalyValue = document.querySelector('.finally-value');

    const mainWordImage = document.querySelector('.main-word__image');

    counterAfter.innerHTML = words.length;

    let answerCounter = 0;

    afterButton.addEventListener('click', (event) => {
        if(event.target){
            if(inputValidation){
                if(currentInput == mainWord.dataset.translate){
                    answerCounter++;
                }
                if(counter < maxLength){
                    inputValidation = 0;
                    counter++;
                    counterBefore.innerHTML = counter+1;
                    mainWord.innerHTML = words[counter].dataset.value;
                    mainWord.dataset.value = words[counter].dataset.value;
                    mainWord.dataset.translate = words[counter].dataset.translate;
                    mainWordImage.src = words[counter].dataset.image;
                    afterButton.classList.add('disable');
                    getMultipleRandom(wordsValueArray, 3);

                    inputs.forEach((el) => {
                        el.checked = false;
                    })
                }else{
                    spanCurrentValue.innerHTML = answerCounter;
                    spanFinnalyValue.innerHTML = maxLength+1;
                    afterButton.classList.add('disable');
                    mainWordVisit.classList.add('d-none');
                    mainQuizInfo.classList.remove('d-none');
                }
            }
        }
    })

    const inputs = document.querySelectorAll('.answer-input');
    const labels = document.querySelectorAll('.answer-label');

    let label1 = labels[0];
    let label2 = labels[1];
    let label3 = labels[2];
    let label4 = labels[3];

    let input1 = inputs[0];
    let input2 = inputs[1];
    let input3 = inputs[2];
    let input4 = inputs[3];

    function getMultipleRandom(arr, num) {        
        const shuffled = [...arr].sort(() => 0.5 - Math.random());
        
        shuffled.forEach((el, index) => {
            if(el == mainWord.dataset.translate){
                shuffled.splice(index, 1);
            }
        })
        
        let currentVeluesArray = shuffled.slice(0, 3);

        currentVeluesArray.push(mainWord.dataset.translate);
        currentVeluesArray.sort(() => 0.5 - Math.random());


        label1.innerHTML = currentVeluesArray[0];
        label2.innerHTML = currentVeluesArray[1];
        label3.innerHTML = currentVeluesArray[2];
        label4.innerHTML = currentVeluesArray[3];

        input1.value = currentVeluesArray[0];
        input2.value = currentVeluesArray[1];
        input3.value = currentVeluesArray[2];
        input4.value = currentVeluesArray[3];
    }

    getMultipleRandom(wordsValueArray, 3);

    inputs.forEach((el) => {
        el.addEventListener('change', inputChecked);
    })

    let inputValidation = 0;

    let currentInput;
    
    function inputChecked(event){
        inputValidation = 1;
        currentInput = event.target.value;
        afterButton.classList.remove('disable');
    }
</script>
</body>
</html>