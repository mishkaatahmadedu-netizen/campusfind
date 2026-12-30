<?php
if (isLoggedIn()) {
    require __DIR__ . "/partials/sidebar_layout_top.php";
} else {
    require __DIR__ . "/partials/public_header.php";
}
?>

<section class="panel" style="margin-bottom: 24px;">
    <div class="panel-header">
        <h2><?php echo e($item["item_name"]); ?></h2>
        <div class="action-cell">
            <span class="badge <?php echo $item["report_type"] === "lost" ? "badge-lost" : "badge-found"; ?>">
                <?php echo ucfirst(e($item["report_type"])); ?>
            </span>
            <span class="badge badge-<?php echo e($item["status"]); ?>">
                <?php echo ucfirst(e($item["status"])); ?>
            </span>
        </div>
    </div>

    <div class="details-grid">
        <div>
            <img src="<?php echo e(itemImageSrc($item["image"])); ?>" alt="<?php echo e($item["item_name"]); ?>" class="details-img">
        </div>

        <div>
            <ul class="details-list">
                <li><strong>Report ID:</strong> #<?php echo (int)$item["id"]; ?></li>
                <li><strong>Category:</strong> <?php echo e($item["category"]); ?></li>
                <li><strong>Location:</strong> <?php echo e($item["location"]); ?></li>
                <li><strong>Date:</strong> <?php echo e(date("d F Y", strtotime($item["item_date"]))); ?></li>
                <li><strong>Reported By:</strong> <?php echo e($item["reporter_name"]); ?></li>
                <li>
                    <strong>Contact Preference:</strong>
                    <?php if ($canViewContact): ?>
                        <?php echo e($item["contact_preference"]); ?>
                    <?php else: ?>
                        <span style="color: var(--text-secondary);">Hidden for privacy (visible after claim acceptance)</span>
                    <?php endif; ?>
                </li>
            </ul>

            <div class="details-desc">
                <strong>Description:</strong><br>
                <?php echo nl2br(e($item["description"])); ?>
            </div>

            <div class="action-cell">
                <?php if ($item["report_type"] === "found" && $item["status"] === "active" && (!isLoggedIn() || (int)$item["user_id"] !== (int)($_SESSION["user_id"] ?? 0))): ?>
                    <a href="submit_claim.php?item_id=<?php echo (int)$item["id"]; ?>" class="btn btn-primary">Submit Claim</a>
                <?php endif; ?>

                <?php if (isLoggedIn() && (int)$item["user_id"] === (int)$_SESSION["user_id"]): ?>
                    <a href="edit_report.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-edit">Edit Report</a>
                <?php endif; ?>

                <a href="<?php echo $item["report_type"] === "lost" ? "lost_items.php" : "found_items.php"; ?>" class="btn btn-outline">Back to Listings</a>
            </div>
        </div>
    </div>
</section>

<!-- Allow logged-in students to report suspicious or inappropriate listings -->
<?php if (isLoggedIn() && (int)$item["user_id"] !== (int)$_SESSION["user_id"] && !isAdmin()): ?>
    <section class="panel form-box">
        <div class="panel-header">
            <h2>Report Suspicious Listing</h2>
        </div>

        <form method="post" action="item_details.php?id=<?php echo (int)$item["id"]; ?>">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
            <input type="hidden" name="action" value="flag_item">

            <div class="form-group">
                <label for="reason">Reason for reporting this listing</label>
                <textarea id="reason" name="reason" rows="3" class="form-control" placeholder="Explain why this report is fake, spam, or inappropriate..." required></textarea>
            </div>

            <button type="submit" class="btn btn-sm btn-danger">Submit Content Report</button>
        </form>
    </section>
<?php endif; ?>

<?php
if (isLoggedIn()) {
    require __DIR__ . "/partials/sidebar_layout_bottom.php";
} else {
    require __DIR__ . "/partials/public_footer.php";
}
?>
