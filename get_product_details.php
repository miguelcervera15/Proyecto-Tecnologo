<?php
header('Content-Type: application/json');

include 'db.php';

if (isset($_GET['id'])) {
    $productId = $_GET['id'];
    $sql = "SELECT * FROM productos WHERE id = $productId";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $product = $result->fetch_assoc();
        echo json_encode([
            'id' => $product['id'],
            'nombre' => $product['nombre'],
            'descripcion' => $product['descripcion'],
            'precio' => $product['precio'],
            'imagen' => $product['imagen'],
            'categoria' => $product['categoria']
        ]);
    } else {
        echo json_encode(['error' => 'Producto no encontrado']);
    }
} else {
    echo json_encode(['error' => 'ID de producto no proporcionado']);
}

$conn->close();
?>
