<?php
require_once "db.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["crear_usuario"])) {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, correo, rol) VALUES (?, ?, ?)");
        $stmt->execute([$_POST["nombre"], $_POST["correo"], $_POST["rol"]]);
        $mensaje = "Usuario registrado correctamente.";
    }

    if (isset($_POST["crear_cliente"])) {
        $stmt = $pdo->prepare("INSERT INTO clientes (nombre, identificacion, telefono, correo, direccion) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST["nombre"],
            $_POST["identificacion"],
            $_POST["telefono"],
            $_POST["correo"],
            $_POST["direccion"]
        ]);
        $mensaje = "Cliente registrado correctamente.";
    }

    if (isset($_POST["crear_categoria"])) {
        $stmt = $pdo->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)");
        $stmt->execute([$_POST["nombre"], $_POST["descripcion"]]);
        $mensaje = "Categoría registrada correctamente.";
    }

    if (isset($_POST["crear_producto"])) {
        $stmt = $pdo->prepare("INSERT INTO productos (nombre, categoria_id, precio, stock) VALUES (?, ?, ?, ?)");
        $stmt->execute([
            $_POST["nombre"],
            $_POST["categoria_id"],
            $_POST["precio"],
            $_POST["stock"]
        ]);
        $mensaje = "Producto registrado correctamente.";
    }

    if (isset($_POST["crear_factura"])) {
        $producto_id = $_POST["producto_id"];
        $cantidad = $_POST["cantidad"];

        $stmtProducto = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmtProducto->execute([$producto_id]);
        $producto = $stmtProducto->fetch(PDO::FETCH_ASSOC);

        if ($producto && $producto["stock"] >= $cantidad) {
            $subtotal = $producto["precio"] * $cantidad;

            $stmtFactura = $pdo->prepare("INSERT INTO facturas (cliente_id, total) VALUES (?, ?)");
            $stmtFactura->execute([$_POST["cliente_id"], $subtotal]);

            $factura_id = $pdo->lastInsertId();

            $stmtDetalle = $pdo->prepare("INSERT INTO factura_detalle (factura_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)");
            $stmtDetalle->execute([
                $factura_id,
                $producto_id,
                $cantidad,
                $producto["precio"],
                $subtotal
            ]);

            $stmtStock = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmtStock->execute([$cantidad, $producto_id]);

            $mensaje = "Factura generada correctamente.";
        } else {
            $mensaje = "No existe stock suficiente para generar la factura.";
        }
    }
}

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$clientes = $pdo->query("SELECT * FROM clientes ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

$productos = $pdo->query("
    SELECT productos.*, categorias.nombre AS categoria 
    FROM productos 
    LEFT JOIN categorias ON productos.categoria_id = categorias.id
    ORDER BY productos.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$facturas = $pdo->query("
    SELECT facturas.id, clientes.nombre AS cliente, facturas.fecha, facturas.total
    FROM facturas
    INNER JOIN clientes ON facturas.cliente_id = clientes.id
    ORDER BY facturas.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$reporteProductos = $pdo->query("
    SELECT productos.nombre, SUM(factura_detalle.cantidad) AS total_vendido
    FROM factura_detalle
    INNER JOIN productos ON factura_detalle.producto_id = productos.id
    GROUP BY productos.id
    ORDER BY total_vendido DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Facturación AWS</title>
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<header>
    <h1>Sistema Web de Facturación</h1>
    <p>Proyecto desplegado con AWS EC2, Docker, PHP, MySQL y phpMyAdmin</p>
</header>

<nav>
    <a href="#login">Login</a>
    <a href="#usuarios">Usuarios</a>
    <a href="#clientes">Clientes</a>
    <a href="#razon">Razón Social</a>
    <a href="#categorias">Categorías</a>
    <a href="#productos">Productos</a>
    <a href="#facturacion">Facturación</a>
    <a href="#reportes">Reportes</a>
</nav>

<main>

    <?php if ($mensaje): ?>
        <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <section id="login" class="card">
        <h2>Mod Login</h2>
        <p>Ingreso demostrativo al sistema de facturación.</p>

        <form>
            <input type="email" placeholder="Correo electrónico">
            <input type="password" placeholder="Contraseña">
            <button type="button">Ingresar</button>
        </form>
    </section>

    <section id="usuarios" class="card">
        <h2>Mod Registro Usuarios</h2>

        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre del usuario" required>
            <input type="email" name="correo" placeholder="Correo" required>
            <select name="rol" required>
                <option value="Administrador">Administrador</option>
                <option value="Vendedor">Vendedor</option>
                <option value="Auditor">Auditor</option>
            </select>
            <button type="submit" name="crear_usuario">Registrar usuario</button>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
            </tr>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= $usuario["id"] ?></td>
                    <td><?= htmlspecialchars($usuario["nombre"]) ?></td>
                    <td><?= htmlspecialchars($usuario["correo"]) ?></td>
                    <td><?= htmlspecialchars($usuario["rol"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section id="clientes" class="card">
        <h2>Mod Registro Clientes</h2>

        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre del cliente" required>
            <input type="text" name="identificacion" placeholder="Cédula o RUC" required>
            <input type="text" name="telefono" placeholder="Teléfono">
            <input type="email" name="correo" placeholder="Correo">
            <input type="text" name="direccion" placeholder="Dirección">
            <button type="submit" name="crear_cliente">Registrar cliente</button>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Identificación</th>
                <th>Teléfono</th>
                <th>Correo</th>
            </tr>
            <?php foreach ($clientes as $cliente): ?>
                <tr>
                    <td><?= $cliente["id"] ?></td>
                    <td><?= htmlspecialchars($cliente["nombre"]) ?></td>
                    <td><?= htmlspecialchars($cliente["identificacion"]) ?></td>
                    <td><?= htmlspecialchars($cliente["telefono"]) ?></td>
                    <td><?= htmlspecialchars($cliente["correo"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section id="razon" class="card">
        <h2>Mod Razón Social</h2>
        <p>Empresa Demo Facturación</p>
        <p>RUC: 1000000000001</p>
        <p>Dirección: Ibarra - Ecuador</p>
        <p>Correo: empresa@demo.com</p>
    </section>

    <section id="categorias" class="card">
        <h2>Mod Registro Categoría Producto</h2>

        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre de categoría" required>
            <input type="text" name="descripcion" placeholder="Descripción">
            <button type="submit" name="crear_categoria">Registrar categoría</button>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Categoría</th>
                <th>Descripción</th>
            </tr>
            <?php foreach ($categorias as $categoria): ?>
                <tr>
                    <td><?= $categoria["id"] ?></td>
                    <td><?= htmlspecialchars($categoria["nombre"]) ?></td>
                    <td><?= htmlspecialchars($categoria["descripcion"]) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section id="productos" class="card">
        <h2>Mod Registro Productos</h2>

        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre del producto" required>

            <select name="categoria_id" required>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= $categoria["id"] ?>">
                        <?= htmlspecialchars($categoria["nombre"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="number" step="0.01" name="precio" placeholder="Precio" required>
            <input type="number" name="stock" placeholder="Stock" required>
            <button type="submit" name="crear_producto">Registrar producto</button>
        </form>

        <table>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Categoría</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= $producto["id"] ?></td>
                    <td><?= htmlspecialchars($producto["nombre"]) ?></td>
                    <td><?= htmlspecialchars($producto["categoria"]) ?></td>
                    <td>$<?= number_format($producto["precio"], 2) ?></td>
                    <td><?= $producto["stock"] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section id="facturacion" class="card">
        <h2>Mod Facturación</h2>

        <form method="POST">
            <select name="cliente_id" required>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?= $cliente["id"] ?>">
                        <?= htmlspecialchars($cliente["nombre"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="producto_id" required>
                <?php foreach ($productos as $producto): ?>
                    <option value="<?= $producto["id"] ?>">
                        <?= htmlspecialchars($producto["nombre"]) ?> - $<?= number_format($producto["precio"], 2) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="number" name="cantidad" placeholder="Cantidad" min="1" required>
            <button type="submit" name="crear_factura">Generar factura</button>
        </form>

        <table>
            <tr>
                <th>N° Factura</th>
                <th>Cliente</th>
                <th>Fecha</th>
                <th>Total</th>
            </tr>
            <?php foreach ($facturas as $factura): ?>
                <tr>
                    <td><?= $factura["id"] ?></td>
                    <td><?= htmlspecialchars($factura["cliente"]) ?></td>
                    <td><?= $factura["fecha"] ?></td>
                    <td>$<?= number_format($factura["total"], 2) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

    <section id="reportes" class="card">
        <h2>Mod Reportes - Producto más vendido</h2>

        <table>
            <tr>
                <th>Producto</th>
                <th>Cantidad vendida</th>
            </tr>
            <?php foreach ($reporteProductos as $reporte): ?>
                <tr>
                    <td><?= htmlspecialchars($reporte["nombre"]) ?></td>
                    <td><?= $reporte["total_vendido"] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </section>

</main>

<footer>
    <p>Evaluación práctica AWS - Proyecto facturacion-web-aws</p>
    <p>Autor: Santiago Avila</p>
</footer>

</body>
</html>
