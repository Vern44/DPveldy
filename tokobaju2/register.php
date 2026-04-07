<?php
include 'includes/koneksi.php';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $username=$_POST['username'];
    $password=password_hash($_POST['password'],PASSWORD_BCRYPT);

    $stmt=mysqli_prepare($conn,"INSERT INTO users(username,password,role) VALUES(?,?,'user')");
    mysqli_stmt_bind_param($stmt,"ss",$username,$password);

    if(mysqli_stmt_execute($stmt)){
        header("Location: index.php");
        exit();
    } else {
        $error="Username sudah ada!";
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-4 col-md-6 col-sm-8 col-10">
            <div class="card shadow p-4">
            <h4 class="text-center mb-3">Register</h4>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="username" class="form-control mb-3" required>
                <input type="password" name="password" class="form-control mb-3" required>
                <button class="btn btn-success w-100">Daftar</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
