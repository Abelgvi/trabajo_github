<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles_listadecompra.css">
    <title>Carrito</title>
</head>
<body>
    <header>
        <h1>Tu Carrito de Compras</h1>
    </header>
    <div class="carrito-container">
        <h2>Productos en tu carrito:</h2>
        <?php
        session_start();
        if (isset($_SESSION['carrito'])) {
            if (!empty($_SESSION['carrito'])) {
                echo "<ul>";
                foreach ($_SESSION['carrito'] as $producto) {
                    echo "<li>" . htmlspecialchars($producto['nombre']) . " - Precio: " . htmlspecialchars($producto['precio']) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p>Tu carrito está vacío.</p>";
            }
        } else {
            echo "<p>No has añadido ningún producto a tu carrito.</p>";
        }
        ?>
    </div>
</body>
</html>