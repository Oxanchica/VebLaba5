<?php
$link = mysqli_connect("localhost", "root", "", "definition");
if(!$link){
    echo 'Ошибка подключения к БД.';
}
?>