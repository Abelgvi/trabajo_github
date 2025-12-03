<?php
    require_once __DIR__ . '/conexion.php';
    //acceder si el usuario esta registrado en la base de datos 

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    $conexion = getPDO();

    //conexion a la base de datos
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario = :usuario AND contrasena = :contrasena");
    $resultado=$stmt->execute(array(':usuario'=>$usuario, ':contrasena'=>$contrasena));
    $registro = $stmt->fetch();



    if($registro){
        session_start();
        $_SESSION['usuario'] = $usuario;
        header("Location: ../php/listadecompra.php");
    } else {
        echo "Usuario o contraseña incorrectos <br><a href='../html/login.html'>Intenta de nuevo</a>";
    }
}
?>