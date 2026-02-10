<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./registro.css">
    <title>formulario registro</title>
    
</head>
<body>
    <div class="img-merc">
        <img class="img-merc-logo"   src="./img/mercado .png" alt="">
    </div>
    <form class= "form-register"  method= "post">
        <h4>formulario de registro</h4><br><br>
        <input class="control" type="text" name="name" id="nombres" placeholder="nombres"><br> <br>
        <input class="control" type="email" name="email" id="correo" placeholder="ingrese su correo"><br> <br>
        <input class="button" type="submit" name= "register"  >
        </form>

        <?php
        include("registro.php");
        ?>
    
</body>
</html> 