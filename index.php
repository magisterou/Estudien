<?php
$nota = '15';
$asis = '75';
$producto = "Laptop";
$precio = 1500;
$moneda = "USD";
$all = "La  $producto  cuesta $precio  $moneda";
$favoritos = ["pepe", "silksong", "gta ", "hollow"];
$fav = [
    "title" => "Hollow Knight",
    "genero" => "Metroidvania",
    "price" => 15,
];
$cata = [
    ["title" => "Hollow Knight", "genero" => "Metroidvania", "price" => 15],
    ["title" => "Silksong", "genero" => "Metroidvania", "price" => 20],
    ["title" => "GTA V", "genero" => "Accion", "price" => 30]
];
$user = "admin";
$pass = "123";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHPractice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="icon" href="cat.png" type="image/png">
</head>

<body>
    <h1>Hello guayin</h1>
    <h1><img src="gojo.jpg" alt="gojojo" width="500" class=gojo></h1>
    <?php
    echo "La " . $producto . " cuesta " . $precio . $moneda; ?>
    <hr>
    <?= $all  ?>
    <br>
    <?php foreach ($favoritos as $favo): ?>
        <?= $favo  ?><br>
    <?php endforeach; ?>


    <table class="tabla" border="1">
        <tr>
            <td>
                <?= $fav['title'] ?>
            </td>
        </tr>
        <td>
            <?= $fav['genero'] ?>
        </td>
        </tr>
        <td>
            <?= $fav['price'] ?>
        </td>
        </tr>

    </table>
    <br><br>


    <table border="1">
        <thead>
            <tr>
                <th> Titulo </th>
                <th> genero </th>
                <th> precio </th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($cata as $cat): ?>
                <tr>
                    <td><?= $cat['title'] ?></td>
                    <td><?= $cat['genero'] ?></td>
                    <td><?= $cat['price'] ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>

    </table>

    <hr>
    <form action="index.php" method="GET">
        <label for="usuario"> Usuario :</label> <br>
        <input type="text" name="usuarios" placeholder="ej: JONNYO">
        <br>
        <label for="clave">Contraseña : &nbsp; </label> <br>
        <input type="password" name="claves" placeholder="Ingrese su contraseña">

        <input type="submit" value="enviar">

    </form>


    <hr> <br>
    <form action=index.php method="POST">

        <label for=usuario> Nombre : </label>
        <input type="text" name="nombre" placeholder="Ingrese su nombre">
        <br>
        <label for=clave> clave : </label>
        <input type="password" name="clave" placeholder="Ingrese su clave">
        <input type="submit" value="enviar">


    </form>
    <?php if (isset($_POST['nombre']) && isset($_POST['clave'])): ?>
        <?php $Nam = $_POST['nombre'] ?>
        <?php $Clav = $_POST['clave'] ?>
        <?php if ($Nam == $user && $Clav == $pass): ?>
            <h1>Bienvenido <?= $Nam ?> </h1>
        <?php else: ?>
            <h1>Usuario o contraseña incorrecta</h1>
        <?php endif; ?>
    <?php endif; ?>
    <br>
    <hr> <br>


    <form action=index.php method="POST">

        <label for=account> Cuenta : </label>
        <input type="text" name="account" placeholder="Ingrese su cuenta">
        <br>
        <label for=mont> Monto : </label>
        <input type="number" name="mont" placeholder="Ingrese su monto">
        <br>
        <label for=cupon> Cupon : </label>
        <input type="text" name="cupon" placeholder="Ingrese su cupon">
        <input type="submit" value="enviar">
    </form>

    <?php if (isset($_POST['account']) && isset($_POST['mont']) && isset($_POST['cupon'])): ?>
        <?php $mont = $_POST['mont'];
        $cupon = $_POST['cupon'];
        if ($mont > 100 && $cupon == "DESCUENTO10"): ?>
            <h1>Su monto es mayor a 100 aplica para el descuento</h1>
            <?php $mont = $mont * 0.8; ?>
            <h1>Su monto con descuento es <?= $mont ?> </h1>
        <?php elseif ($mont > 100 && $cupon != "DESCUENTO10"): ?>
            <h1>Su monto es mayor a 100 pero no aplica para el descuento</h1>
            <?php $mont = $mont * 0.9; ?>
        <?php else: ?>
            <h1>Su monto es menor a 100 no aplica para el descuento y no se aplica ningún descuento</h1>
        <?php endif; ?>

        <?php if (isset($mont)): ?>
            <h1> Client: <?= $_POST['account'] ?> </h1>
            <h1> Monto original: <?= $_POST['mont'] ?> </h1>
            <h1> Monto final: <?= $mont ?> </h1>
        <?php endif; ?>
    <?php endif; ?>



</body>

</html>