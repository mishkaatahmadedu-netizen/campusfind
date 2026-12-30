<?php require __DIR__ . "/partials/public_header.php"; ?>

<div class="auth-box">
    <h1>Student Registration</h1>
    <p class="auth-subtitle">One student account lets you report lost items, post found items, and claim belongings.</p>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="register.php" onsubmit="return validateRegisterForm(this);">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">

        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo e($fullName ?? ""); ?>" required>
        </div>

        <div class="form-group">
            <label for="student_id">Student ID</label>
            <input type="text" id="student_id" name="student_id" class="form-control" placeholder="e.g., 22-46101-1" value="<?php echo e($studentId ?? ""); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">University Email</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="e.g., name@student.edu" value="<?php echo e($email ?? ""); ?>" required>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" class="form-control" minlength="6" required>
            <p class="form-hint">Minimum 6 characters.</p>
        </div>

        <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
    </form>

    <p class="form-hint" style="margin-top: 14px; text-align: center;">
        Already have an account? <a href="login.php" style="color: var(--blue); font-weight: 600;">Login here</a>
    </p>
</div>

<?php require __DIR__ . "/partials/public_footer.php"; ?>
