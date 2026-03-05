<?php

	$connect = new mysqli("localhost", "f0928163_cardflipp", "ugizrubuma", "f0928163_cardflipp");
	$connect->set_charset("utf8");

	if (!$connect) {
		die('Ошибка подключения к базе данных: ' . mysqli_connect_error());
	}