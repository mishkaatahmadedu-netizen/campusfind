<?php require __DIR__ . "/partials/public_header.php"; ?>

<div class="auth-box">
    <h1>Login to CampusFind</h1>
    <p class="auth-subtitle">Sign in using your Student or Administrator account.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo e($email ?? ""); ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
    </form>

    <p class="form-hint" style="margin-top: 14px; text-align: center;">
        New student? <a href="register.php" style="color: var(--blue); font-weight: 600;">Create an account</a>
    </p>
</div>

<?php require __DIR__ . "/partials/public_footer.php"; ?>
