<!DOCTYPE html>
<html>
    <head>
        <meta charset='UTF-8'>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Caveat">
        
        <title>Лабораторная 5</title>
    </head>

    <body style="font-size: large;">
        <h1>Таблица определений</h1>
        <?php
        include 'connect.php';
        $result = mysqli_query($link, 'SELECT * FROM images');
        ?>

    <table rules="all" style="border: solid grey;">
        <tr><th><div style="font-family: 'Caveat', serif; font-size: 40px; color: plum;">Термин</div></th>
        <th><div style="font-family: 'Caveat', serif; font-size: 40px; color: plum;">Иллюстрация</div></th>
        <th><div style="font-family: 'Caveat', serif; font-size: 40px; color: plum;">Определение</div></th></tr>
            <?php while($name = mysqli_fetch_assoc($result)){?>
                <tr><td><?php echo $name['name'];?></td><td><img src="image/<?php echo $name['image'];
                ?>" title="<?php echo $name['name'];?>"></td><td><?php echo $name['definition'];?></td></tr><?php }?>
    </table>
    <form enctype="multipart/form-data" method="post" action="add.php">
        <label style="font-size: large">Добавить определение термина</label>
        <p><input style="font-size: large;" type="text" name="name" placeholder="Термин" required></p>
        <p><textarea name="definition" col="100" rows="5" placeholder="Определение" style="width: 620px; height: 200px;
	color: burlywood; font-size: large"></textarea></p>
        <p><input type="file" name="image"></p>
        <input type="submit" value="Добавить">
    </form></body></html>