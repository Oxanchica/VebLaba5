<!DOCTYPE html>
<html>
    <head>
        <meta charset='UTF-8'>
        <link rel="stylesheet" href="styleForm">
        <title>Лабораторная 5</title>
    </head>

    <body align="center"><form enctype="application/x-www-form-urlencoded" method="get" action="index.php">
        <p style="font-size: larger;"><?php
        include 'connect.php';
        $file = $_FILES['image'];
        $result = mysqli_query($link, 'INSERT INTO images (name, definition, image) VALUE ("'.$_POST['name'].'",
        "'.$_POST['definition'].'", "'.$file['name'].'");');
        if(mysqli_affected_rows($link) == 1){
            echo 'Определение успешно добавлено.';
        }
        else{
            echo 'Что-то пошло не так: не удалось добавить термин.';
        }
        ?></p><input type="submit" value="Вернуться на главную страницу">
</form></body></html>