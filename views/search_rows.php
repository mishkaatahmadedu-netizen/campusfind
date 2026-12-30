<?php if (mysqli_num_rows($itemsResult) > 0): ?>
    <?php while ($item = mysqli_fetch_assoc($itemsResult)): ?>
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
                    <li><strong>Date:</strong> <?php echo e(date("d M Y", strtotime($item["item_date"]))); ?></li>
                    <li><strong>Status:</strong> <?php echo ucfirst(e($item["status"])); ?></li>
                </ul>
                <div class="item-card-actions">
                    <a href="item_details.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-sm btn-outline">View Details</a>
                    <?php if ($item["report_type"] === "found" && $item["status"] === "active" && (!isLoggedIn() || (int)$item["user_id"] !== (int)($_SESSION["user_id"] ?? 0))): ?>
                        <a href="submit_claim.php?item_id=<?php echo (int)$item["id"]; ?>" class="btn btn-sm btn-primary">Submit Claim</a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
    <?php endwhile; ?>
<?php else: ?>
    <p class="empty-state" style="grid-column: 1 / -1;">No matching items found.</p>
<?php endif; ?>
