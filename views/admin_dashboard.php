<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<!-- Admin Statistics Cards -->
<section class="stats-section stats-5" aria-label="Admin Statistics">
    <article class="stat-card">
        <div class="stat-icon icon-navy" aria-hidden="true">👥</div>
        <div class="stat-details">
            <h3>Total Students</h3>
            <p class="stat-number"><?php echo (int)$totalStudents; ?></p>
            <p class="stat-desc">Registered students</p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon icon-orange" aria-hidden="true">📢</div>
        <div class="stat-details">
            <h3>Lost Reports</h3>
            <p class="stat-number"><?php echo (int)$totalLost; ?></p>
            <p class="stat-desc">Total lost listings</p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon icon-green" aria-hidden="true">📦</div>
        <div class="stat-details">
            <h3>Found Reports</h3>
            <p class="stat-number"><?php echo (int)$totalFound; ?></p>
            <p class="stat-desc">Total found listings</p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon icon-blue" aria-hidden="true">⏳</div>
        <div class="stat-details">
            <h3>Pending Claims</h3>
            <p class="stat-number"><?php echo (int)$pendingClaims; ?></p>
            <p class="stat-desc">Awaiting finder action</p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon icon-green" aria-hidden="true">🎉</div>
        <div class="stat-details">
            <h3>Resolved Items</h3>
            <p class="stat-number"><?php echo (int)$resolvedItems; ?></p>
            <p class="stat-desc">Recovered belongings</p>
        </div>
    </article>
</section>

<!-- Pending Reports Awaiting Admin Approval -->
<section class="panel">
    <div class="panel-header">
        <h2>Pending Item Reports (Awaiting Approval)</h2>
        <a href="admin_reports.php" class="panel-link">View All Reports &rarr;</a>
    </div>

    <?php if (mysqli_num_rows($pendingReports) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Reporter</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($pendingReports)): ?>
                        <tr>
                            <td><strong><?php echo e($item["item_name"]); ?></strong></td>
                            <td>
                                <span class="badge <?php echo $item["report_type"] === "lost" ? "badge-lost" : "badge-found"; ?>">
                                    <?php echo ucfirst(e($item["report_type"])); ?>
                                </span>
                            </td>
                            <td><?php echo e($item["category"]); ?></td>
                            <td><?php echo e($item["reporter_name"]); ?></td>
                            <td><?php echo e(date("d M Y", strtotime($item["item_date"]))); ?></td>
                            <td class="action-cell">
                                <a href="item_details.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-xs btn-view">View</a>
                                <form method="post" action="admin_reports.php" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                    <input type="hidden" name="item_id" value="<?php echo (int)$item["id"]; ?>">
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="btn btn-xs btn-found">Approve</button>
                                </form>
                                <form method="post" action="admin_reports.php" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                    <input type="hidden" name="item_id" value="<?php echo (int)$item["id"]; ?>">
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit" class="btn btn-xs btn-delete">Reject</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">No pending reports awaiting approval right now.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
