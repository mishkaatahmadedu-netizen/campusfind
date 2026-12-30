<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<section class="panel form-box">
    <div class="panel-header">
        <h2>My Profile</h2>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="profile.php">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>Student ID</label>
                <input type="text" class="form-control" value="<?php echo e($user["student_id"]); ?>" readonly>
            </div>
            <div class="form-group">
                <label>Role</label>
                <input type="text" class="form-control" value="<?php echo ucfirst(e($user["role"])); ?>" readonly>
            </div>
        </div>

        <div class="form-group">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo e($user["full_name"]); ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-control" value="<?php echo e($user["email"]); ?>" required>
        </div>

        <div class="form-group">
            <label for="new_password">New Password (leave blank to keep current password)</label>
            <input type="password" id="new_password" name="new_password" class="form-control" minlength="6">
        </div>

        <button type="submit" class="btn btn-primary">Save Profile</button>
    </form>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
