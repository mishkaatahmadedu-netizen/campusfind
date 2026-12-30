<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<section class="panel">
    <div class="panel-header">
        <h2>All Claim Requests</h2>
    </div>

    <?php if (mysqli_num_rows($allClaims) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Claim ID</th>
                        <th>Item Name</th>
                        <th>Claimant</th>
                        <th>Finder</th>
                        <th>Identifying Detail</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($claim = mysqli_fetch_assoc($allClaims)): ?>
                        <tr>
                            <td>#<?php echo (int)$claim["id"]; ?></td>
                            <td>
                                <a href="item_details.php?id=<?php echo (int)$claim["item_id"]; ?>" style="color: var(--blue); font-weight: 600;">
                                    <?php echo e($claim["item_name"]); ?>
                                </a>
                            </td>
                            <td>
                                <?php echo e($claim["claimant_name"]); ?><br>
                                <small style="color: var(--text-secondary);"><?php echo e($claim["claimant_student_id"]); ?></small>
                            </td>
                            <td><?php echo e($claim["finder_name"]); ?></td>
                            <td>
                                <?php echo e($claim["message"]); ?><br>
                                <small><strong>Proof:</strong> <?php echo e($claim["identifying_detail"]); ?></small>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo e($claim["status"]); ?>">
                                    <?php echo ucfirst(e($claim["status"])); ?>
                                </span>
                            </td>
                            <td><?php echo e(date("d M Y", strtotime($claim["created_at"]))); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">No claims have been submitted yet.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
