<?php
include "conexion.php";

$id = $_GET['id'];
$stmt = $pdo ->prepare("DELETE FROM clientes WHERE id = :id");

$stmt -> execute([':id' =>$id]);

echo "Cliente eliminado";
echo "<a href= 'index.php'>Volver</a>";