<?php
//Conexion a Base de datos
$conn=mysqli_connect("localhost","root","","login_db");
if(!($conn))
{
    echo "Error en la conexion";
}
?>