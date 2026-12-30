<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<section class="panel">
    <div class="panel-header">
        <h2>My Claim Requests</h2>
        <a href="found_items.php" class="btn btn-sm btn-primary">Browse Found Items</a>
    </div>

    <?php if (mysqli_num_rows($myClaims) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Claim Date</th>
                        <th>Finder</th>
                        <th>Status</th>
                        <th>Handover Contact</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($claim = mysqli_fetch_assoc($myClaims)): ?>
                        <tr>
                            <td><strong><?php echo e($claim["item_name"]); ?></strong></td>
                            <td><?php echo e(date("d M Y", strtotime($claim["created_at"]))); ?></td>
                            <td><?php echo e($claim["finder_name"]); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($claim["status"]); ?>">
                                    <?php echo ucfirst(e($claim["status"])); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($claim["status"] === "accepted" || $claim["status"] === "completed"): ?>
                                    <?php echo e($claim["contact_preference"]); ?>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary);">Available if accepted</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="item_details.php?id=<?php echo (int)$claim["item_id"]; ?>" class="btn btn-xs btn-view">View Item</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">You have not submitted any claim requests yet.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
