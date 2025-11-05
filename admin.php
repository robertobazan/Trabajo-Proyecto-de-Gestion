<?php
include("connection.php");
session_start();

// Redirigir al login si no es un administrador
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

// Lógica para agregar un nuevo plan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_plan'])) {
    $name_plan = mysqli_real_escape_string($conn, $_POST['name_plan']);
    $precio = (float)$_POST['precio'];

    if (!empty($name_plan) && $precio >= 0) {
        $stmt = $conn->prepare("INSERT INTO planes (name_plan, precio) VALUES (?, ?)");
        $stmt->bind_param("sd", $name_plan, $precio);
        if ($stmt->execute()) {
            header("Location: admin.php");
            exit();
        }
        // Se podría añadir un mensaje de error aquí si falla
    }
}

// Lógica para agregar un nuevo usuario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];

    // Es crucial hashear la contraseña por seguridad
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Usar sentencias preparadas para insertar el nuevo usuario
    if (!empty($name) && !empty($email) && !empty($password) && !empty($user_type)) {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, user_type) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashed_password, $user_type);
        if ($stmt->execute()) {
            header("Location: admin.php");
            exit();
        }
    }
}

// Consulta para obtener todos los clientes
$clients_query = "SELECT c.id_cliente, c.nombre_cliente, p.name_plan, p.precio
          FROM clientes c
          JOIN planes p ON c.id_plan = p.id_plan
          ORDER BY c.nombre_cliente ASC";
$clients_result = mysqli_query($conn, $clients_query);

// Consulta para obtener todos los planes
$plans_result = mysqli_query($conn, "SELECT id_plan, name_plan, precio FROM planes ORDER BY name_plan");

// Consulta para obtener todos los usuarios
$users_result = mysqli_query($conn, "SELECT id, name, email, user_type FROM users ORDER BY name");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container py-5">
        <div class="card mx-auto shadow-sm" style="max-width:920px;">
            <div class="card-header text-center">
                <h2 class="card-title mb-1">Panel de Administrador</h2>
                <p class="mb-0">Admin: <?php echo isset($_SESSION['name'])? htmlspecialchars($_SESSION['name']) : '' ; ?></p>
            </div>
            <div class="card-body">
                <!-- Pestañas de Navegación -->
                <ul class="nav nav-tabs" id="adminTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="clientes-tab" data-bs-toggle="tab" data-bs-target="#clientes-tab-pane" type="button" role="tab" aria-controls="clientes-tab-pane" aria-selected="true">Gestión de Clientes</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="planes-tab" data-bs-toggle="tab" data-bs-target="#planes-tab-pane" type="button" role="tab" aria-controls="planes-tab-pane" aria-selected="false">Gestión de Planes</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="usuarios-tab" data-bs-toggle="tab" data-bs-target="#usuarios-tab-pane" type="button" role="tab" aria-controls="usuarios-tab-pane" aria-selected="false">Gestión de Usuarios</button>
                    </li>
                </ul>
                <!-- Contenido de las Pestañas -->
                <div class="tab-content" id="adminTabContent">
                    <!-- Pestaña de Clientes -->
                    <div class="tab-pane fade show active p-3" id="clientes-tab-pane" role="tabpanel" aria-labelledby="clientes-tab" tabindex="0">
                        <table class="table table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>Afiliado</th>
                                    <th>Plan</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($clients_result)) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['nombre_cliente']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name_plan']); ?></td>
                                    <td>$<?php echo htmlspecialchars(number_format($row['precio'], 2)); ?></td>
                                    <td>
                                        <a href="update_client.php?id=<?php echo $row['id_cliente']; ?>" class="btn btn-primary btn-sm">Actualizar</a>
                                        <a href="delete_client.php?id=<?php echo $row['id_cliente']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de que quieres eliminar a este cliente?');">Eliminar</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pestaña de Planes -->
                    <div class="tab-pane fade p-3" id="planes-tab-pane" role="tabpanel" aria-labelledby="planes-tab" tabindex="0">
                        <div class="text-end mb-3">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addPlanModal">+ Nuevo Plan</button>
                        </div>
                        <table class="table table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>Nombre del Plan</th>
                                    <th>Precio</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php mysqli_data_seek($plans_result, 0); // Reiniciar puntero del resultado ?>
                                <?php while ($plan = mysqli_fetch_assoc($plans_result)) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($plan['name_plan']); ?></td>
                                    <td>$<?php echo htmlspecialchars(number_format($plan['precio'], 2)); ?></td>
                                    <td>
                                        <a href="update_plan.php?id=<?php echo $plan['id_plan']; ?>" class="btn btn-primary btn-sm">Actualizar</a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pestaña de Usuarios -->
                    <div class="tab-pane fade p-3" id="usuarios-tab-pane" role="tabpanel" aria-labelledby="usuarios-tab" tabindex="0">
                        <div class="text-end mb-3">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addUserModal">+ Nuevo Usuario</button>
                        </div>
                        <table class="table table-striped">
                            <thead class="table-primary">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Email</th>
                                    <th>Tipo</th>
                                    <!-- Se podrían añadir acciones como editar/eliminar en el futuro -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($user = mysqli_fetch_assoc($users_result)) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                                    <td><?php echo htmlspecialchars($user['user_type']); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="card-footer text-center">
                <a href="logout.php" class="btn btn-danger fw-bold">Salir</a>
            </div>
        </div>
    </div>

    <!-- Modal para Añadir Plan -->
    <div class="modal fade" id="addPlanModal" tabindex="-1" aria-labelledby="addPlanModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addPlanModalLabel">Añadir Nuevo Plan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="admin.php" method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name_plan" class="form-label">Nombre del Plan</label>
                            <input type="text" name="name_plan" id="name_plan" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="precio" class="form-label">Precio</label>
                            <input type="number" name="precio" id="precio" class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="add_plan" class="btn btn-primary">Guardar Plan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal para Añadir Usuario -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Añadir Nuevo Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="admin.php" method="post">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre</label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="user_type" class="form-label">Tipo de Usuario</label>
                            <select name="user_type" id="user_type" class="form-select" required>
                                <option value="user">Usuario</option>
                                <option value="admin">Administrador</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" name="add_user" class="btn btn-primary">Guardar Usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>