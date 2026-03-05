<?php
    session_start();
    include "connect.php";
    if(isset($_POST['logout'])){
        unset($_SESSION['user']);
        session_destroy();
        header('Location: index.php');
    }
?>
    <header class="header container-fuild">
        <div class="header__container container-xxl d-flex justify-content-between align-items-center">
            <h1 class="header__logo"><a href="/index.php" class="logo-link">CardFlipp</a></h1>
            <div class="header__buttons d-flex align-items-center">
                <?php 
                    if($_SESSION['user']){
                        echo '
                        <ul class="nav">
                            <li class="nav-item">
                                <a class="nav-link active" aria-current="page" href="cards-kit.php">Наборы</a>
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
                          <li><a class="dropdown-item" href="personal-area.php">Личный кабинет</a></li>
                          <form method="POST"><li><button name="logout" class="btn">Выйти</button></li></form>
                        </ul>
                      </div>';
                    }
                    else{
                        echo '
                        <ul class="nav">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="cards-kit.php">Наборы</a>
                        </li>
                        </ul>';
                        echo '<a href="/autorisation.php" class="button-login btn-general_white btn btn-primary">Вход</a>';
                        echo '<a href="/registration.php" class="button-registration btn-general_white btn btn-primary">Регистрация</a>';
                    }
                ?>
            </div>
        </div>
    </header>