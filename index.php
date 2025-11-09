<?php
require_once 'Electronico.php';
require_once 'Alimento.php';
require_once 'Ropa.php';

// Crear productos
$producto1 = new Electronico("Tv", 15000, 5, "LG");
$producto2 = new Alimento("Platanos", 50, 100, "2025-11-09");
$producto3 = new Ropa("Pantalones", 300, 20, "M");

// Guardarlos en un arreglo
$inventario = [$producto1, $producto2, $producto3];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inventario de Productos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; padding: 20px; }
        h1 { text-align: center; color: #333; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: center; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>
    <h1>Inventario de Productos</h1>
    <table>
        <tr>
            <th>Tipo</th>
            <th>Información</th>
        </tr>
        <?php
        foreach ($inventario as $producto) {
            echo "<tr>";
            // Tipo de producto
            if ($producto instanceof Electronico) echo "<td>Electrónico</td>";
            elseif ($producto instanceof Alimento) echo "<td>Alimento</td>";
            elseif ($producto instanceof Ropa) echo "<td>Ropa</td>";

            // Mostrar información usando el método polimórfico
            ob_start();
            $producto->mostrarInformacion();
            $info = ob_get_clean();

            echo "<td>$info</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
