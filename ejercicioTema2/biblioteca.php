<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
</head>
<body>
<?php

$libros = [
    "libro1" => [
        "titulo" => "PHP para Principiantes",
        "autor" => "Carlos Ruiz",
        "precio" => 19.99,
        "categoria" => "Desarrollo web"
    ],
    "libro2" => [
        "titulo" => "JavaScript Avanzado",
        "autor" => "Laura García",
        "precio" => 25.99,
        "categoria" => "Desarrollo web"
    ],
    "libro3" => [
        "titulo" => "Algoritmos en Python",
        "autor" => "Miguel Fernández",
        "precio" => 29.99,
        "categoria" => "Algoritmos"
    ]
];

$filtredLibros = array_filter ($libros, function($libro) {
    return $libro["categoria"] === "Desarrollo web";
});

$discountedLibros = array_map(function($libro) {
    $libro["precio"] *= 0.85;
    return $libro;
}, $filtredLibros);
?>

<h2>Información de todos los libros</h2>
<table border="1" cellspacing="10" cellpadding="10">
    <?php
        foreach($libros as $libro) {
    ?>
    <tr>
        <th>
            <?php
                echo $libro["titulo"];
            ?>
        </th>
        <th>
            <?php
                echo $libro["autor"];
            ?>
        </th>
        <th>
            <?php
                echo $libro["precio"];
            ?>
        </th>
        <th>
            <?php
                echo $libro["categoria"];
            ?>
        </th>
    </tr>
    <?php
        }
    ?>
    <!-- mostrad en esta tabla todos los libros -->
</table>

<h2>Libros de Categoría "Desarrollo Web"</h2>
<ul>
    <?php
        foreach($filtredLibros as $libro) {
    ?>
    <li>
        <?php
            echo $libro["titulo"];
        ?>
    </li>
    <?php
        }
    ?>
</ul>

<h2>Libros de Categoría "Desarrollo Web" con descuento</h2>

<ul>
    <?php
        foreach($discountedLibros as $libro) {
    ?>
    <li>
        <?php
            echo $libro["titulo"]." Precio = ".$libro["precio"];
        ?>
    </li>

    <?php
        }
    ?>
</ul>
</body>
</html>