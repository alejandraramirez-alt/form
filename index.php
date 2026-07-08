<?php
include("conexion.php");

$registros = 5;
$pagina = isset($_GET['pagina']) ? $_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $registros;

$sql = "SELECT * FROM productos LIMIT $inicio, $registros";
$resultado = mysqli_query($conexion, $sql);

$total = mysqli_query($conexion, "SELECT * FROM productos");
$num_total = mysqli_num_rows($total);
$paginas = ceil($num_total / $registros);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Consultar y Modificar Productos</title>
</head>

<body>

<h2>Lista de Productos</h2>

<table border="1" cellpadding="8">

<tr>
    <th>ID</th>
    <th>Producto</th>
    <th>Precio</th>
    <th>Cantidad</th>
    <th>Acciones</th>
</tr>

<?php while($fila = mysqli_fetch_assoc($resultado)){ ?>

<tr>

<td><?php echo $fila['id']; ?></td>
<td><?php echo $fila['nombre']; ?></td>
<td><?php echo $fila['precio']; ?></td>
<td><?php echo $fila['cantidad']; ?></td>

<td>
<a href="editar.php?id=<?php echo $fila['id']; ?>">Editar</a> |

<a href="eliminar.php?id=<?php echo $fila['id']; ?>"
onclick="return confirm('¿Está seguro de eliminar este producto?')">
Eliminar
</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<?php
for($i=1; $i<=$paginas; $i++){
    echo "<a href='index.php?pagina=$i'>$i</a> ";
}
?>

</body>
</html>