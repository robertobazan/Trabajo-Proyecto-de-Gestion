<?php 
    include("connection.php");
    session_start();
    $msg='';
    if(isset($_POST['submit'])){
        $email=$_POST['email'];
        $password=$_POST['password'];

        $select1="SELECT * FROM `users` WHERE email='$email' and password='$password'";
        
        $select_user=mysqli_query($conn, $select1);
        if(mysqli_num_rows($select_user) > 0){
            $row1=mysqli_fetch_assoc($select_user);
            if($row1['user_type']=='user'){
                $_SESSION['user']=$row1['email'];
                $_SESSION['name']=$row1['name'];
                $_SESSION['id']=$row1['id'];
                header('location:user.php');
            }
            elseif($row1['user_type']=='admin'){
                $_SESSION['admin']=$row1['email'];
                $_SESSION['name']=$row1['name'];
                $_SESSION['id']=$row1['id'];
                header('location:admin.php');
            }
            else{
                $msg="email o contraseña incorrectos";
            }
                
        }
        
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom styles (after Bootstrap so it can override) -->
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-page d-flex justify-content-center align-items-center min-vh-100">
        <form action="" method="post" class="card auth-card p-4 shadow-sm">
            <h2 class="mb-3">Iniciar sesión</h2>
            <p class="msg mb-2"><?php echo isset($msg)? $msg : '' ?></p>

            <div class="mb-3">
                <input type="email" name="email" placeholder="Email" class="form-control" required>
            </div>

            <div class="mb-3">
                <input type="password" name="password" placeholder="Contraseña" class="form-control" required>
            </div>

            <button class="btn btn-primary fw-bold w-100" name="submit">Entrar</button>
            <p class="mt-3 text-center">¿No tienes una cuenta? <a href="register.php">Regístrate</a></p>
        </form>
    </div>

    <!-- Bootstrap JS bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

