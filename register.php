<?php 
    include("connection.php");

    $msg='';
    if(isset($_POST['submit']))
    {
        $name=$_POST['name'];
        $email=$_POST['email'];
        $user_type=$_POST['user_type'];
        $password=$_POST['password'];
        $cpassword=$_POST['cpassword'];
        if($password != $cpassword){
            $msg="Las contraseñas no coinciden";
        }

        $select1="SELECT * FROM `users` WHERE email='$email' and password='$password'";
        $select_user=mysqli_query($conn, $select1);
        if(mysqli_num_rows($select_user) > 0)
        {
            $msg="Usuario ya existe";
        }
        else    
        {
            $insert1="INSERT INTO `users`(`name`, `email`, `password`, `user_type`) VALUES ('$name','$email','$password','$user_type')";
            mysqli_query($conn, $insert1);
            header('location:login.php');
        }

    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse</title>
    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom styles -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-page d-flex justify-content-center align-items-center min-vh-100">
        <form action="" method="post" class="card auth-card p-4 shadow-sm">
            <h2 class="mb-3">Crear cuenta</h2>
            <p class="msg mb-2"><?php echo $msg ?></p>

            <div class="mb-3">
                <input type="text" name="name" placeholder="Nombre" class="form-control" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" placeholder="Email" class="form-control" required>
            </div>
            <div class="mb-3">
                <select name="user_type" class="form-select">
                    <option value="user">Usuario</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>
            <div class="mb-3">
                <input type="password" name="password" placeholder="Contraseña" class="form-control" required>
            </div>
            <div class="mb-3">
                <input type="password" name="cpassword" placeholder="Confirma contraseña" class="form-control" required>
            </div>

            <button class="btn btn-success fw-bold w-100" name="submit">Registrarse</button>
            <p class="mt-3 text-center">¿Ya tienes una cuenta? <a href="login.php">Iniciar sesión</a></p>
        </form>
    </div>

    <!-- Bootstrap JS bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>