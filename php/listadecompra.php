<?php

error_reporting(0);
ini_set('display_errors', 0);

require_once __DIR__ . '/conexion.php';
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../html/login.html");
    exit();
} else {
    // El usuario está autenticado, puedes mostrar la lista de compra
    $conexion = getPDO();
    $consulta = "SELECT nombre_corto,PVP FROM producto";
    $stmt = $conexion->prepare($consulta);
    $stmt->execute();
    $resultado = $stmt->fetchAll();

    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = array();
    }
}



if($_SERVER['REQUEST_METHOD'] == 'POST'){
   
    if($_POST['nombre_corto']){
    $productoSeleccionado = $_POST['nombre_corto'];
    $precioSeleccionado = $_POST['PVP'];

    
    array_push($_SESSION['carrito'], array('nombre' => $productoSeleccionado, 'precio' => $precioSeleccionado));
    }
    
}



?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles_listadecompra.css">
    <title>Lista de Compra</title>

</head>

<header>
    <h1>Bienvenido a tu Lista de Compra, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</h1>
</header>

<body>
    <div class="lista-compra-container">

        <p>Aquí puedes gestionar tus artículos de compra.</p>

        <ul>
            <?php
            // Aquí iría la lógica para mostrar y gestionar la lista de compra del usuario
            foreach ($resultado as $producto) {
                echo "<form action='" . htmlspecialchars($_SERVER['PHP_SELF']) . "' method='POST'>
                    <li>" . htmlspecialchars($producto['nombre_corto']) . " - Precio: " . htmlspecialchars($producto['PVP']) . "
                    <input type='hidden' name='nombre_corto' value='" . htmlspecialchars($producto['nombre_corto']) . "'>
                    <input type='hidden' name='PVP' value='" . htmlspecialchars($producto['PVP']) . "'>
                    <button type='submit'>Añadir al carrito</button>
                    </li>
                </form>";
            }
            ?>
        </ul>
    </div>
    

    <div class="carrito-container">
        <h2>Carrito de Compras</h2>
        <?php
        if (!empty($_SESSION['carrito'])) {
            echo "<ul>";
            foreach ($_SESSION['carrito'] as $producto) {
                echo "<li>" . htmlspecialchars($producto['nombre']) . " - Precio: " . htmlspecialchars($producto['precio']) . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>Tu carrito está vacío.</p>";
        }
        ?>
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
            <input type="hidden" name="proceder_pago" value="proceder_pago">
        <button type="submit">proceder con el pago</button>    
        <input type="hidden" name="vaciar_carrito" value="vaciar_carrito">
        <button type="submit"> vaciar carrito</button>
        </form>

        <?php
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['vaciar_carrito'])){
                $_SESSION['carrito'] = array();
                header("Location: " . htmlspecialchars($_SERVER['PHP_SELF']));
                exit();
            }

            if(isset($_POST['proceder_pago'])){
                header("Location: pago.php");
                exit();
            }
        }
        ?>
    </div>
        
</body>

</html>