<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<section class="panel">
    <div class="panel-header">
        <h2>Registered Users</h2>
    </div>

    <?php if (mysqli_num_rows($allUsers) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Student ID</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = mysqli_fetch_assoc($allUsers)): ?>
                        <tr>
                            <td>#<?php echo (int)$u["id"]; ?></td>
                            <td><strong><?php echo e($u["full_name"]); ?></strong></td>
                            <td><?php echo e($u["student_id"]); ?></td>
                            <td><?php echo e($u["email"]); ?></td>
                            <td><?php echo ucfirst(e($u["role"])); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($u["status"]); ?>">
                                    <?php echo ucfirst(e($u["status"])); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ((int)$u["id"] === (int)$_SESSION["user_id"]): ?>
                                    <span style="color: var(--text-secondary); font-size: 12px;">Current Admin</span>
                                <?php elseif ($u["status"] === "active"): ?>
                                    <form method="post" action="admin_users.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="user_id" value="<?php echo (int)$u["id"]; ?>">
                                        <input type="hidden" name="action" value="deactivate">
                                        <button type="submit" class="btn btn-xs btn-delete">Deactivate</button>
                                    </form>
                                <?php else: ?>
                                    <form method="post" action="admin_users.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="user_id" value="<?php echo (int)$u["id"]; ?>">
                                        <input type="hidden" name="action" value="activate">
                                        <button type="submit" class="btn btn-xs btn-found">Activate</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">No users found.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
