<?php
include("connection.php");
session_start();

// Proteger la página: solo para administradores
if (!isset($_SESSION['admin'])) {
    header('location:login.php');
    exit();
}

$msg = '';
$id_plan = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_plan <= 0) {
    header('location:admin.php');
    exit();
}

// Procesar el formulario de actualización
if (isset($_POST['submit'])) {
    $name_plan = mysqli_real_escape_string($conn, $_POST['name_plan']);
    $precio = (float)$_POST['precio'];

    $stmt = $conn->prepare("UPDATE planes SET name_plan = ?, precio = ? WHERE id_plan = ?");
    $stmt->bind_param("sdi", $name_plan, $precio, $id_plan);

    if ($stmt->execute()) {
        header('location:admin.php');
        exit();
    } else {
        $msg = "Error al actualizar el plan: " . $stmt->error;
    }
    $stmt->close();
}

// Obtener datos del plan para pre-rellenar el formulario
$stmt_plan = $conn->prepare("SELECT name_plan, precio FROM planes WHERE id_plan = ?");
$stmt_plan->bind_param("i", $id_plan);
$stmt_plan->execute();
$result_plan = $stmt_plan->get_result();
$plan = $result_plan->fetch_assoc();

if (!$plan) {
    header('location:admin.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Plan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container py-5">
        <div class="card mx-auto shadow-sm" style="max-width:500px;">
            <div class="card-body">
                <h2 class="card-title mb-4 text-center">Actualizar Plan</h2>
                <?php if ($msg): ?>
                    <div class="alert alert-danger"><?php echo $msg; ?></div>
                <?php endif; ?>
                <form action="update_plan.php?id=<?php echo $id_plan; ?>" method="post">
                    <div class="mb-3">
                        <label for="name_plan" class="form-label">Nombre del Plan</label>
                        <input type="text" name="name_plan" id="name_plan" class="form-control" value="<?php echo htmlspecialchars($plan['name_plan']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="precio" class="form-label">Precio</label>
                        <input type="number" name="precio" id="precio" class="form-control" value="<?php echo htmlspecialchars($plan['precio']); ?>" step="0.01" min="0" required>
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