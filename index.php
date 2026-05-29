<?php

include "conexion.php";

$stmt = $pdo ->query("SELECT * FROM clientes");
$usuarios = $stmt->fetchall();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>usuarios</title>
</head>
<body>
    <table border='1'>
        <thead>
            <tr>
                <th>id</th>
                <th>nombre</th>
                <th>email</th>
                <th>telefono</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if(count($usuarios)>0){
                foreach ($usuarios as $u){
                    echo "<tr>";
                    echo "<td>" . $u->id . "</td>";
                    echo  "<td>" .$u->nombre. "</td>";
                    echo "<td>" . $u->email ."</td>";
                    echo "<td>" . $u->telefono . "</td>";
                    echo "<td><a href='eliminar.php?id=" . $u -> id . "'>Eliminar</a></td>";
                    echo "</tr>";
                }

               
            }
             else {
                    echo '<tr><td colspan "4"> No hay usuarios</td></tr>';
                }
            ?>
       </tbody>
    </table> 
</body>
</html>
