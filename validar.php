<?php


include("conexion.php");


$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

$sql = "SELECT * FROM user WHERE usuario = '$usuario' AND clave = '$clave'";


$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){

    header("location: bienvenido.php");
    exit();

}
else
{
    echo "Usuario o contraseña incorrectos";
}
?>