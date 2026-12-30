<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<section class="panel">
    <div class="panel-header">
        <h2>All Lost &amp; Found Reports</h2>
        <form method="get" action="admin_reports.php" class="action-cell">
            <select name="status" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="">All Statuses</option>
                <option value="pending" <?php echo $statusFilter === "pending" ? "selected" : ""; ?>>Pending</option>
                <option value="active" <?php echo $statusFilter === "active" ? "selected" : ""; ?>>Active</option>
                <option value="resolved" <?php echo $statusFilter === "resolved" ? "selected" : ""; ?>>Resolved</option>
                <option value="rejected" <?php echo $statusFilter === "rejected" ? "selected" : ""; ?>>Rejected</option>
            </select>
            <select name="type" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="">All Types</option>
                <option value="lost" <?php echo $typeFilter === "lost" ? "selected" : ""; ?>>Lost</option>
                <option value="found" <?php echo $typeFilter === "found" ? "selected" : ""; ?>>Found</option>
            </select>
        </form>
    </div>

    <?php if (mysqli_num_rows($allReports) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Item Name</th>
                        <th>Type</th>
                        <th>Reporter</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Admin Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($allReports)): ?>
                        <tr>
                            <td>#<?php echo (int)$item["id"]; ?></td>
                            <td><strong><?php echo e($item["item_name"]); ?></strong></td>
                            <td>
                                <span class="badge <?php echo $item["report_type"] === "lost" ? "badge-lost" : "badge-found"; ?>">
                                    <?php echo ucfirst(e($item["report_type"])); ?>
                                </span>
                            </td>
                            <td>
                                <?php echo e($item["reporter_name"]); ?><br>
                                <small style="color: var(--text-secondary);"><?php echo e($item["reporter_student_id"]); ?></small>
                            </td>
                            <td><?php echo e($item["location"]); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($item["status"]); ?>">
                                    <?php echo ucfirst(e($item["status"])); ?>
                                </span>
                            </td>
                            <td class="action-cell">
                                <a href="item_details.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-xs btn-view">View</a>

                                <?php if ($item["status"] !== "active"): ?>
                                    <form method="post" action="admin_reports.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="item_id" value="<?php echo (int)$item["id"]; ?>">
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="btn btn-xs btn-found">Approve</button>
                                    </form>
                                <?php endif; ?>

                                <?php if ($item["status"] !== "rejected"): ?>
                                    <form method="post" action="admin_reports.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="item_id" value="<?php echo (int)$item["id"]; ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn btn-xs btn-edit">Reject</button>
                                    </form>
                                <?php endif; ?>

                                <form method="post" action="admin_reports.php" class="inline-form" onsubmit="return confirmDelete('Remove this report permanently?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                    <input type="hidden" name="item_id" value="<?php echo (int)$item["id"]; ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <button type="submit" class="btn btn-xs btn-delete">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">No item reports match the selected filter.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
