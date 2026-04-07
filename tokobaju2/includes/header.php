<?php
$base = '';
if (strpos($_SERVER['PHP_SELF'], '/admin/') !== false || strpos($_SERVER['PHP_SELF'], '/user/') !== false) {
    $base = '../';
}
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?php echo $base; ?>css/style.css">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="../index.php">TokoBaju</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if(isset($_SESSION['role']) && $_SESSION['role']=='user'): ?>
                    <li class="nav-item">
                        <a href="../user/cart.php" class="nav-link btn btn-warning btn-sm text-white me-2">Keranjang</a>
                    </li>
                <?php endif; ?>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link btn btn-danger btn-sm text-white">Logout</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
