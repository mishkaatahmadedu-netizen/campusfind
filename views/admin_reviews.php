<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<section class="panel">
    <div class="panel-header">
        <h2>Flagged Content Reports</h2>
    </div>

    <?php if (mysqli_num_rows($allContentReports) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Flagged Item</th>
                        <th>Reported By</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Admin Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($rep = mysqli_fetch_assoc($allContentReports)): ?>
                        <tr>
                            <td>#<?php echo (int)$rep["id"]; ?></td>
                            <td>
                                <a href="item_details.php?id=<?php echo (int)$rep["item_id"]; ?>" style="color: var(--blue); font-weight: 600;">
                                    <?php echo e($rep["item_name"]); ?>
                                </a>
                            </td>
                            <td>
                                <?php echo e($rep["reporter_name"]); ?><br>
                                <small style="color: var(--text-secondary);"><?php echo e($rep["reporter_student_id"]); ?></small>
                            </td>
                            <td><?php echo e($rep["reason"]); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($rep["status"]); ?>">
                                    <?php echo ucfirst(e($rep["status"])); ?>
                                </span>
                            </td>
                            <td class="action-cell">
                                <?php if ($rep["status"] === "pending"): ?>
                                    <form method="post" action="admin_reviews.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="report_id" value="<?php echo (int)$rep["id"]; ?>">
                                        <input type="hidden" name="item_id" value="<?php echo (int)$rep["item_id"]; ?>">
                                        <input type="hidden" name="action" value="remove_item">
                                        <button type="submit" class="btn btn-xs btn-delete" onclick="return confirmDelete('Reject and hide this listing?');">Reject Item</button>
                                    </form>
                                    <form method="post" action="admin_reviews.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="report_id" value="<?php echo (int)$rep["id"]; ?>">
                                        <input type="hidden" name="action" value="dismiss">
                                        <button type="submit" class="btn btn-xs btn-outline">Dismiss</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary); font-size: 12px;">Processed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">No flagged content reports at the moment.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
