<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<!-- ==================== WELCOME SECTION ==================== -->
<section class="welcome-section">
    <div class="welcome-text">
        <h2>Welcome back, <?php echo e(explode(" ", $_SESSION["full_name"] ?? "Student")[0]); ?>!</h2>
        <p>Find your lost belongings or help someone recover theirs.</p>
    </div>
    <div class="welcome-actions">
        <a href="report_lost.php" class="btn btn-lost">Report Lost Item</a>
        <a href="report_found.php" class="btn btn-found">Report Found Item</a>
    </div>
</section>

<!-- ==================== STATISTICS CARDS ==================== -->
<section class="stats-section" aria-label="Student Summary">
    <article class="stat-card">
        <div class="stat-icon icon-orange" aria-hidden="true">📢</div>
        <div class="stat-details">
            <h3>My Lost Items</h3>
            <p class="stat-number"><?php echo str_pad((string)$lostCount, 2, "0", STR_PAD_LEFT); ?></p>
            <p class="stat-desc">Items reported lost</p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon icon-green" aria-hidden="true">📦</div>
        <div class="stat-details">
            <h3>My Found Items</h3>
            <p class="stat-number"><?php echo str_pad((string)$foundCount, 2, "0", STR_PAD_LEFT); ?></p>
            <p class="stat-desc">Items reported found</p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon icon-blue" aria-hidden="true">⏳</div>
        <div class="stat-details">
            <h3>Active Claims</h3>
            <p class="stat-number"><?php echo str_pad((string)$activeClaimsCount, 2, "0", STR_PAD_LEFT); ?></p>
            <p class="stat-desc">Claims awaiting review</p>
        </div>
    </article>

    <article class="stat-card">
        <div class="stat-icon icon-navy" aria-hidden="true">🎉</div>
        <div class="stat-details">
            <h3>Items Recovered</h3>
            <p class="stat-number"><?php echo str_pad((string)$recoveredCount, 2, "0", STR_PAD_LEFT); ?></p>
            <p class="stat-desc">Successfully returned</p>
        </div>
    </article>
</section>

<!-- ==================== RECENT ACTIVITY SECTION ==================== -->
<section class="panel">
    <div class="panel-header">
        <h2>Recent Activity</h2>
        <a href="my_reports.php" class="panel-link">Manage My Reports &rarr;</a>
    </div>

    <?php if (mysqli_num_rows($recentActivity) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Report Type</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($recentActivity)): ?>
                        <tr>
                            <td><strong><?php echo e($row["item_name"]); ?></strong></td>
                            <td>
                                <span class="badge <?php echo $row["report_type"] === "lost" ? "badge-lost" : "badge-found"; ?>">
                                    <?php echo ucfirst(e($row["report_type"])); ?>
                                </span>
                            </td>
                            <td><?php echo e($row["location"]); ?></td>
                            <td><?php echo e(date("d M Y", strtotime($row["item_date"]))); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($row["status"]); ?>">
                                    <?php echo ucfirst(e($row["status"])); ?>
                                </span>
                            </td>
                            <td>
                                <a href="item_details.php?id=<?php echo (int)$row["id"]; ?>" class="btn btn-xs btn-view">View</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">You have not reported any lost or found items yet.</p>
    <?php endif; ?>
</section>

<!-- ==================== MY RECENT CLAIMS SECTION ==================== -->
<section class="panel">
    <div class="panel-header">
        <h2>My Recent Claims</h2>
        <a href="my_claims.php" class="panel-link">View All Claims &rarr;</a>
    </div>

    <?php if (mysqli_num_rows($recentClaims) > 0): ?>
        <div class="claims-grid">
            <?php
            $shown = 0;
            while ($claim = mysqli_fetch_assoc($recentClaims)):
                if ($shown >= 2) {
                    break;
                }
                $shown++;
            ?>
                <article class="claim-card">
                    <div class="claim-card-top">
                        <h3><?php echo e($claim["item_name"]); ?></h3>
                        <span class="badge badge-<?php echo e($claim["status"]); ?>">
                            <?php echo ucfirst(e($claim["status"])); ?>
                        </span>
                    </div>
                    <p class="claim-meta">
                        <strong>Claim Date:</strong> <?php echo e(date("d F Y", strtotime($claim["created_at"]))); ?>
                    </p>
                    <p class="claim-desc">
                        <?php if ($claim["status"] === "pending"): ?>
                            Your claim is awaiting review by the finder.
                        <?php elseif ($claim["status"] === "accepted"): ?>
                            The finder has accepted your claim. Please arrange the handover.
                        <?php elseif ($claim["status"] === "completed"): ?>
                            Item handover completed and marked as returned.
                        <?php else: ?>
                            This claim was rejected by the finder.
                        <?php endif; ?>
                    </p>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="empty-state">You have not submitted any claims yet.</p>
    <?php endif; ?>
</section>

<!-- ==================== RECENTLY REPORTED ITEMS SECTION ==================== -->
<section class="panel">
    <div class="panel-header">
        <h2>Recently Reported Items</h2>
        <a href="found_items.php" class="panel-link">Browse All &rarr;</a>
    </div>

    <?php if (mysqli_num_rows($recentCampusItems) > 0): ?>
        <div class="items-grid">
            <?php while ($item = mysqli_fetch_assoc($recentCampusItems)): ?>
                <article class="item-card">
                    <img src="<?php echo e(itemImageSrc($item["image"])); ?>" alt="<?php echo e($item["item_name"]); ?>" class="item-card-img">
                    <div class="item-card-body">
                        <div class="item-card-top">
                            <h3><?php echo e($item["item_name"]); ?></h3>
                            <span class="badge <?php echo $item["report_type"] === "lost" ? "badge-lost" : "badge-found"; ?>">
                                <?php echo ucfirst(e($item["report_type"])); ?>
                            </span>
                        </div>
                        <ul class="item-meta">
                            <li><strong>Category:</strong> <?php echo e($item["category"]); ?></li>
                            <li><strong>Location:</strong> <?php echo e($item["location"]); ?></li>
                            <li><strong>Date:</strong> <?php echo e(date("d F Y", strtotime($item["item_date"]))); ?></li>
                        </ul>
                        <div class="item-card-actions">
                            <a href="item_details.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-sm btn-outline">View Details</a>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="empty-state">No active items found on campus yet.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
