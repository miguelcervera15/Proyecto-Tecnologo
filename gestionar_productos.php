<?php
session_start();
include 'db.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php'); // Redirigir a la página de inicio de sesión
    exit();
}

// Mensaje de depuración para verificar la sesión
echo "Usuario autenticado: " . $_SESSION['usuario'];

// Manejar la adición de productos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar'])) {
    $nombreProducto = trim($_POST['nombre']);
    $descripcionProducto = trim($_POST['descripcion']);
    $precioProducto = trim($_POST['precio']);
    $categoriaProducto = trim($_POST['categoria']);

    // Manejo de la carga de archivos
    $imagenProducto = $_FILES['imagen']['name'];
    $videoProducto = $_FILES['video']['name'];
    $targetDir = "imagenes/";
    $targetFileImage = $targetDir . basename($imagenProducto);
    $targetFileVideo = $targetDir . basename($videoProducto);
    $uploadOk = 1;

    // Validación de datos
    if (empty($nombreProducto) || empty($descripcionProducto) || empty($precioProducto) || empty($imagenProducto) || empty($categoriaProducto)) {
        $mensaje = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($precioProducto) || $precioProducto <= 0) {
        $mensaje = "El precio debe ser un número positivo.";
    } else {
        // Verificar si el archivo de imagen es una imagen real o un falso
        $check = getimagesize($_FILES['imagen']['tmp_name']);
        if($check === false) {
            $mensaje = "El archivo no es una imagen.";
            $uploadOk = 0;
        }

        // Verificar si el archivo ya existe
        if (file_exists($targetFileImage)) {
            $mensaje = "Lo siento, la imagen ya existe.";
            $uploadOk = 0;
        }

        // Verificar el tamaño del archivo de imagen
        if ($_FILES['imagen']['size'] > 5000000) { // Cambiado a 5 MB
            $mensaje = "Lo siento, tu archivo de imagen es demasiado grande.";
            $uploadOk = 0;
        }

        // Verificar el tamaño del archivo de video
        if ($_FILES['video']['size'] > 10000000) { // Tamaño máximo de 10 MB para videos
            $mensaje = "Lo siento, tu archivo de video es demasiado grande.";
            $uploadOk = 0;
        }

        // Permitir ciertos formatos de archivo
        $imageFileType = strtolower(pathinfo($targetFileImage, PATHINFO_EXTENSION));
        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
            $mensaje = "Lo siento, solo se permiten archivos JPG, JPEG, PNG y GIF.";
            $uploadOk = 0;
        }

        // Verificar si $uploadOk está en 0 por un error
        if ($uploadOk == 0) {
            $mensaje = "Lo siento, tu archivo no fue subido.";
        } else {
            // Si todo está bien, intenta subir el archivo
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetFileImage)) {
                // SQL para agregar el producto
                $sql = "INSERT INTO productos (nombre, descripcion, precio, imagen, categoria) VALUES (?, ?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssdss", $nombreProducto, $descripcionProducto, $precioProducto, $targetFileImage, $categoriaProducto);

                if ($stmt->execute()) {
                    $mensaje = "Producto '$nombreProducto' agregado con éxito.";
                } else {
                    $mensaje = "Error al agregar el producto: " . $conn->error;
                }
            } else {
                $mensaje = "Lo siento, hubo un error al subir tu archivo.";
            }
        }
    }
}

// Manejar la eliminación de productos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['eliminar'])) {
    $idProducto = $_POST['id'];

    // Validación de ID
    if (empty($idProducto) || !is_numeric($idProducto)) {
        $mensaje = "ID del producto inválido.";
    } else {
        // SQL para eliminar el producto
        $sql = "DELETE FROM productos WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $idProducto);

        if ($stmt->execute()) {
            $mensaje = "Producto con ID '$idProducto' eliminado con éxito.";
        } else {
            $mensaje = "Error al eliminar el producto: " . $conn->error;
        }
    }
}

// Manejar la edición de productos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar'])) {
    $idProducto = $_POST['id'];
    $nombreProducto = trim($_POST['nombre']);
    $descripcionProducto = trim($_POST['descripcion']);
    $precioProducto = trim($_POST['precio']);
    $categoriaProducto = trim($_POST['categoria']);

    // Validación de datos
    if (empty($idProducto) || !is_numeric($idProducto)) {
        $mensaje = "ID del producto inválido.";
    } elseif (empty($nombreProducto) || empty($descripcionProducto) || empty($precioProducto) || empty($categoriaProducto)) {
        $mensaje = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($precioProducto) || $precioProducto <= 0) {
        $mensaje = "El precio debe ser un número positivo.";
    } else {
        // SQL para actualizar el producto
        $sql = "UPDATE productos SET nombre=?, descripcion=?, precio=?, categoria=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssdsi", $nombreProducto, $descripcionProducto, $precioProducto, $categoriaProducto, $idProducto);

        if ($stmt->execute()) {
            $mensaje = "Producto con ID '$idProducto' actualizado con éxito.";
        } else {
            $mensaje = "Error al actualizar el producto: " . $conn->error;
        }
    }
}

// Consultar todos los productos
$sql = "SELECT * FROM productos";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Productos - Casa Dei Fiori</title>
    <link rel="stylesheet" href="css/styles_gestion.css">

</head>
<body>
    <h1>Gestionar Productos</h1>
    <form method="POST" action="logout.php">
        <button type="submit">Cerrar Sesión</button>
    </form>
    <?php if (isset($mensaje)) { echo "<p style='color:green;'>$mensaje</p>"; } ?>
    
    <div class="form-container">
        <h2>Agregar Producto</h2>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="text" name="nombre" placeholder="Nombre del Producto" required>
            <input type="text" name="descripcion" placeholder="Descripción del Producto" required>
            <input type="number" name="precio" placeholder="Precio del Producto (en COP)" required min="0" max="9999999999" step="0.01">
            <input type="file" name="imagen" placeholder="Cargar Imagen" required>
            <input type="file" name="video" placeholder="Cargar Video">
            <select name="categoria" required>
                <option value="">Selecciona una categoría</option>
                <option value="Rosas">Rosas</option>
                <option value="Flores Secas">Flores Secas</option>
                <!-- Agregar más categorías según sea necesario -->
            </select>
            <button type="submit" name="agregar">Agregar Producto</button>
        </form>
    </div>

    <div class="form-container">
        <h2>Eliminar Producto</h2>
        <form method="POST" action="">
            <input type="number" name="id" placeholder="ID del Producto a Eliminar" required>
            <button type="submit" name="eliminar">Eliminar Producto</button>
        </form>
    </div>

    <div class="form-container">
        <h2>Editar Producto</h2>
        <form method="POST" action="">
            <input type="number" name="id" placeholder="ID del Producto a Editar" required>
            <input type="text" name="nombre" placeholder="Nuevo Nombre del Producto" required>
            <input type="text" name="descripcion" placeholder="Nueva Descripción del Producto" required>
            <input type="number" name="precio" placeholder="Nuevo Precio del Producto (en COP)" required min="0" max="9999999999" step="0.01">
            <select name="categoria" required>
                <option value="">Selecciona una nueva categoría</option>
                <option value="Rosas">Rosas</option>
                <option value="Flores Secas">Flores Secas</option>
                <!-- Agregar más categorías según sea necesario -->
            </select>
            <button type="submit" name="editar">Actualizar Producto</button>
        </form>
    </div>

    <div class="product-list">
        <h2>Lista de Productos</h2>
        <?php if ($result->num_rows > 0): ?>
            <?php while($producto = $result->fetch_assoc()): ?>
                <div class="product-item">
                    <h3><?php echo $producto['nombre']; ?></h3>
                    <p><?php echo $producto['descripcion']; ?></p>
                    <p>Precio: <?php echo $producto['precio']; ?></p>
                    <p>Categoría: <?php echo $producto['categoria']; ?></p>
                    <p>ID: <?php echo $producto['id']; ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No hay productos disponibles.</p>
        <?php endif; ?>
    </div>
</body>
</html>
