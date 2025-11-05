<?php
include("connection.php");
session_start();

// Proteger la página: solo para administradores
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

$msg = '';
$id_cliente = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_cliente <= 0) {
    header('location:admin.php');
    exit();
}

// Procesar el formulario de actualización
if (isset($_POST['submit'])) {
    $nombre_cliente = mysqli_real_escape_string($conn, $_POST['nombre_cliente']);
    $id_plan = (int)$_POST['id_plan'];

    $stmt = $conn->prepare("UPDATE clientes SET nombre_cliente = ?, id_plan = ? WHERE id_cliente = ?");
    $stmt->bind_param("sii", $nombre_cliente, $id_plan, $id_cliente);

    if ($stmt->execute()) {
        header('location:admin.php');
        exit();
    } else {
        $msg = "Error al actualizar el cliente: " . $stmt->error;
    }
    $stmt->close();
}

// Obtener datos del cliente para pre-rellenar el formulario
$stmt_cliente = $conn->prepare("SELECT nombre_cliente, id_plan FROM clientes WHERE id_cliente = ?");
$stmt_cliente->bind_param("i", $id_cliente);
$stmt_cliente->execute();
$result_cliente = $stmt_cliente->get_result();
$cliente = $result_cliente->fetch_assoc();

if (!$cliente) {
    // Si el cliente no existe, redirigir
    header('location:admin.php');
    exit();
}

// Obtener todos los planes disponibles para el <select>
$planes_result = mysqli_query($conn, "SELECT id_plan, name_plan FROM planes");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container py-5">
        <div class="card mx-auto shadow-sm" style="max-width:500px;">
            <div class="card-body">
                <h2 class="card-title mb-4 text-center">Actualizar Cliente</h2>
                <?php if ($msg): ?>
                    <div class="alert alert-danger"><?php echo $msg; ?></div>
                <?php endif; ?>
                <form action="update_client.php?id=<?php echo $id_cliente; ?>" method="post">
                    <div class="mb-3">
                        <label for="nombre_cliente" class="form-label">Nombre del Cliente</label>
                        <input type="text" name="nombre_cliente" id="nombre_cliente" class="form-control" value="<?php echo htmlspecialchars($cliente['nombre_cliente']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_plan" class="form-label">Plan</label>
                        <select name="id_plan" id="id_plan" class="form-select" required>
                            <?php while ($plan = mysqli_fetch_assoc($planes_result)): ?>
                                <option value="<?php echo $plan['id_plan']; ?>" <?php if ($plan['id_plan'] == $cliente['id_plan']) echo 'selected'; ?>>
                                    <?php echo htmlspecialchars($plan['name_plan']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary w-100">Actualizar</button>
                    <a href="admin.php" class="btn btn-secondary w-100 mt-2">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>