<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="icon" href="imagenes/logo/logosinfondo.png" type="image/png">
    <title>Catálogo - Casa Dei Fiori</title>
    <link rel="stylesheet" href="css/styles_catalogo.css">
    <link rel="stylesheet" href="css/styles_catalogo_fixed.css">

</head>
<body>
    <header>
        <ul class="menuencabezado">
        <li><a href="index.php">INICIO</a></li>
        <li><a href="catalogo.php">CATÁLOGO</a></li>
        <li><a href="sobre_nosotros.php">SOBRE NOSOTROS</a></li>
        <li><a href="login.php">ACCEDER</a></li>
    </ul>
    <img src="imagenes/logo/logosinfondo.png" style="width: 125px; height: 90px;"></img>
    </header>
    <h1 style="text-align: center;">Catálogo de Productos</h1>

    <form method="GET" action="">
        <label for="categoria">Selecciona una categoría:</label>
        <select name="categoria" id="categoria">
            <option value="">Todas</option>
            <option value="Rosas">Rosas</option>
            <option value="Flores Secas">Flores Secas</option>
        </select>
        <button type="submit">Filtrar</button>
    </form>

    <div class="product-container">
        <?php
        include 'db.php';
        $categoriaSeleccionada = isset($_GET['categoria']) ? $_GET['categoria'] : '';
        $sql = "SELECT * FROM productos" . ($categoriaSeleccionada ? " WHERE categoria = '$categoriaSeleccionada'" : "");
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($producto = $result->fetch_assoc()) {
                echo '<div class="product" onclick="openModal(' . $producto['id'] . ')">';
                echo '<h2>' . $producto['nombre'] . '</h2>';
                echo '<img src="' . $producto['imagen'] . '" alt="' . $producto['nombre'] . '">';
                echo '<p>Precio: ' . number_format($producto['precio'], 0, ',', '.') . ' COP</p>';
                echo '</div>';
            }
        } else {
            echo '<p>No hay productos disponibles.</p>';
        }
        $conn->close();
        ?>
    </div>

    <!-- Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <img class="modal-img" id="modalImg" src="" alt="Product Image">
            <div class="modal-details">
                <h2 id="modalTitle"></h2>
                <p id="modalDescription"></p>
                <p><strong>Precio:</strong> <span id="modalPrice"></span> COP</p>
                <p><strong>Categoría:</strong> <span id="modalCategory"></span></p>
            </div>
        </div>
    </div>

    <footer>
        <p>© 2025 Casa Dei Fiori. Todos los derechos reservados.</p>
    </footer>
    <script>

        // Funcionalidad del modal
        function openModal(productId) {
            fetch('get_product_details.php?id=' + productId)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('modalImg').src = data.imagen;
                    document.getElementById('modalTitle').textContent = data.nombre;
                    document.getElementById('modalDescription').textContent = data.descripcion;
                    document.getElementById('modalPrice').textContent = numberFormat(data.precio);
                    document.getElementById('modalCategory').textContent = data.categoria;
                    document.getElementById('productModal').style.display = 'block';
                });
        }

        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
        }

        // Cerrar modal al hacer clic fuera
        window.onclick = function(event) {
            var modal = document.getElementById('productModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        function numberFormat(number) {
            return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
    </script>
</body>
</html>
