<?php
include("connection.php");
session_start();

// Redirigir al login si el usuario no ha iniciado sesión
if (!isset($_SESSION['user'])) {
    header('location:login.php');
    exit();
}

// Lógica para agregar un nuevo cliente
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_client'])) {
    $nombre_cliente = mysqli_real_escape_string($conn, $_POST['nombre_cliente']);
    $id_plan = (int)$_POST['id_plan'];

    if (!empty($nombre_cliente) && $id_plan > 0) {
        $stmt = $conn->prepare("INSERT INTO clientes (nombre_cliente, id_plan) VALUES (?, ?)");
        $stmt->bind_param("si", $nombre_cliente, $id_plan);
        
        if ($stmt->execute()) {
            // Redirigir para evitar reenvío de formulario (Patrón PRG)
            header("Location: user.php");
            exit();
        }
    }
}

// Consulta para obtener todos los planes con sus precios y nombres de los clientes
$query = "SELECT
    clientes.nombre_cliente,
    planes.name_plan,
    planes.precio
FROM
    clientes
JOIN
    planes ON clientes.id_plan = planes.id_plan";
$plans_result = mysqli_query($conn, $query);

// Consulta para obtener los planes disponibles para el formulario del modal
$available_plans_result = mysqli_query($conn, "SELECT id_plan, name_plan, precio FROM planes ORDER BY name_plan");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container py-5">
        <div class="card mx-auto shadow-sm" style="max-width:820px;">
            <div class="card-body text-center">
                <h2 class="card-title mb-3">Bienvenido</h2>
                <p class="mb-4">Usuario: <?php echo isset($_SESSION['name'])? htmlspecialchars($_SESSION['name']) : '' ; ?></p>
                
                <!-- Botón para abrir el modal -->
                <div class="text-end mb-3">
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addClientModal">
                        + Nuevo Cliente
                    </button>
                </div>

                <table class="table table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>Cliente</th>
                            <th>Plan</th>
                            <th>Precio</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($plans_result)) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                                <td><?php echo htmlspecialchars($row['name_plan']); ?></td>
                                <td>$<?php echo htmlspecialchars(number_format($row['precio'], 2)); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <a href="logout.php" class="btn btn-danger fw-bold">Salir</a>
            </div>
        </div>
    </div>

    <!-- Modal para Añadir Cliente -->
    <div class="modal fade" id="addClientModal" tabindex="-1" aria-labelledby="addClientModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addClientModalLabel">Añadir Nuevo Cliente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="user.php" method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre_cliente" class="form-label">Nombre del Cliente</label>
                            <input type="text" name="nombre_cliente" id="nombre_cliente" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_plan" class="form-label">Plan</label>
                            <select name="id_plan" id="id_plan" class="form-select" required>
                                <option value="" disabled selected>Selecciona un plan...</option>
                                <?php while ($plan = mysqli_fetch_assoc($available_plans_result)): ?>
                                    <option value="<?php echo $plan['id_plan']; ?>">
                                        <?php echo htmlspecialchars($plan['name_plan']); ?> ($<?php echo number_format($plan['precio'], 2); ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="add_client" class="btn btn-primary">Guardar Cliente</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>