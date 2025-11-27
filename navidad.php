<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QUE TENGAS FELIZ NAVIDAD</title>
    <style>
        body {
            background: url('https://www.gratistodo.com/wp-content/uploads/2016/11/navidad-fondos-6.jpg');
            background-size: cover;
            color: white;
            text-align: center;
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        .caja {
            background: rgba(0,0,0,0.5);
            padding: 30px;
            border-radius: 10px;
            display: inline-block;
        }
        h1 {
            font-size: 50px;
            text-shadow: 0 0 10px red;
        }

    </style>
</head>
<body>
<nav>
 <nav>
    <div class="caja">
        <h1>🎄 QUE TENGAS FELIZ NAVIDAD 🎅</h1>
        <p>Que tengas una feliz navidad, que la pases muy en en este 2025, el año ya casi de acaba. Que cumplas todas tus metas</p>
        <br>
        <p>ESTOS SON LOS REGALOS REGISTRADOS</p>

<?php 
$conexion = mysqli_connect("localhost", "root", "", "regalosnavidad");
$sqlConsulta = "select * from regalos";
$resultado = mysqli_query($conexion, $sqlConsulta);
?>

<center><table>
    <thead>
        <tr>
            <th>nombre</th>
            <th>regalo</th>
        </tr>
    </thead>

<?php
while($filas = mysqli_fetch_assoc($resultado)) {
?>
<tr>
    <td><?php echo $filas['nombre'] ?></td>
    <td><?php echo $filas['regalo'] ?></td>
</tr>
<?php
}
?>
</table></center>

        
        <img src="images.jpg">
    </div>

</body>
</html>