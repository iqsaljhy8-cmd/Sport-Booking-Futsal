<?php include __DIR__ . '/../partials/header.php'; ?>
<div class="container mt-5">
    <div class="col-md-4 mx-auto card p-4">
        <h3 class="text-center mb-4 text-danger"><i class="fas fa-lock"></i> ADMIN PANEL</h3>
        <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="POST" action="AuthController.php?action=admin_login">
            <input type="text" name="username" class="form-control mb-3" placeholder="Admin Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button class="btn btn-danger w-100">Login System</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/../partials/footer.php'; ?>
