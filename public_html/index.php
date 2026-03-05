<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="src/css/main.css">
    <link rel="stylesheet" href="src/css/media.css">
    <title>CardFlipp</title>
</head>
<body>
<?php 
    include "header.php";
?>
    <mian class="main container-fuild">
        <h2 class="text-center mb-5 main__title">Изучайте иностранные языки вместе с CardFlipp</h2>
        <div class="container-xxl">
            <section class="main__section-about d-flex mb-5">
                <div class="section-about__description d-flex flex-column justify-content-center flex-grow-1 w-50">
                    <h3 class="section__title">Изучайте и запоминайте новые слова с помощью готовых наборов карточек</h3>
                    <p class="section__subtitle h-50">Независимо от вашего уровня владения языком, у нас есть наборы карточек, которые подойдут именно вам</p>
                    <a href="/cards-kit.php" class="btn-general_white btn btn-primary button-index" type="submit">Начать</a>
                </div>
                <img src="image/main/main_about_1.svg" class="flex-grow-1 w-50" alt="#">
            </section>
            <section class="main__section-about d-flex aling-items-center mb-5">
                <img src="image/main/main_about_2.svg" class="w-50" alt="#">
                <div class="section-about__description d-flex flex-column justify-content-center align-items-end">
                    <h3 class="section__title text-end">Изучайте карточки других пользователей</h3>
                    <p class="section__subtitle text-end">На нашем ресурсе вы можете изучать карточки, созданные другими пользователями</p>
                    <a href="/cards-kit.php" class="btn-general_white btn btn-primary button-index" type="submit">Начать</a>
                </div>
            </section>
            <section class="main__section-about d-flex mb-5">
                <div class="section-about__description d-flex flex-column justify-content-center flex-grow-1 w-50">
                    <h3 class="section__title">Создавайте свои собственные наборы карточек</h3>
                    <p class="section__subtitle h-50">Выберите слова, фразы или понятия, которые вы хотите изучить, и создайте свои уникальные карточки.</p>
                    <?php
                        if($_SESSION['user']){
                            echo '<a href="/kit-edit.php" class="btn-general_white btn btn-primary button-index" type="submit">Начать</a>';
                        }
                        else{
                            echo '<a href="/autorisation.php" class="btn-general_white btn btn-primary button-index" type="submit">Начать</a>';
                        }
                    ?>
                </div>
                <img src="image/main/main_about_3.svg" class="flex-grow-1 w-50" alt="#">
            </section>
        </div>
    </mian>
    <footer class="footer container-fuild">
        <div class="container-xxl text-center d-flex flex-column justify-content-center align-items-center pt-3 pb-2 ps-0 pe-0">
            <p class="footer__title mb-3">Почему именно мы?</p>
            <p class="footer__subtitle mb-0">Большой выбор тем и слов</p>
            <p class="footer__description mb-1">Независимо от того, какой уровень языка у вас есть и какие знания вы хотите получить, мы готовы предложить вам огромное разнообразие материалов для продвижения вперед!</p>
            <p class="footer__subtitle mb-0">Изучай в собственном темпе</p>
            <p class="footer__description mb-1">Последовать темпу, наиболее комфортному и эффективному для вас, это ключ к успешному обучению. Погрузитесь в уникальный процесс обучения и достигайте желаемых результатов. Время и темп – в ваших руках!</p>
            <p class="footer__subtitle mb-0">Создай свои карточки</p>
            <p class="footer__description mb-0">Хотите сделать процесс обучения еще более интересным и эффективным? У нас есть для вас отличное решение - создание собственных карточек! Эти карточки можно использовать в вашей учебе и повторять их в удобное время!</p>
        </div>
    </footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>
</html>