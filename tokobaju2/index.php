<?php
include 'includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD']=='POST') {

    $username=$_POST['username'];
    $password=$_POST['password'];

    $stmt=mysqli_prepare($conn,"SELECT id,password,role FROM users WHERE username=?");
    mysqli_stmt_bind_param($stmt,"s",$username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt,$id,$hash,$role);
    mysqli_stmt_fetch($stmt);

    if(password_verify($password,$hash)){
        $_SESSION['user_id']=$id;
        $_SESSION['role']=$role;

        if($role=='admin'){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: user/dashboard.php");
        }
        exit();
    } else {
        $error="Login gagal!";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6 col-sm-8 col-10">
            <div class="card shadow p-4">
            <h4 class="text-center mb-3">Login</h4>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
                <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                <button class="btn btn-primary w-100">Login</button>
            </form>

            <p class="text-center mt-3">
                Belum punya akun? <a href="register.php">Register</a>
            </p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
