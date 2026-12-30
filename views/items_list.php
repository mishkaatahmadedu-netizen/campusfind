<?php
if (isLoggedIn()) {
    require __DIR__ . "/partials/sidebar_layout_top.php";
} else {
    require __DIR__ . "/partials/public_header.php";
}
?>

<section class="panel">
    <div class="panel-header">
        <h2><?php echo $reportType === "lost" ? "Browse Lost Items" : "Browse Found Items"; ?></h2>
        <?php if (isLoggedIn() && !isAdmin()): ?>
            <a href="<?php echo $reportType === "lost" ? "report_lost.php" : "report_found.php"; ?>"
               class="btn btn-sm <?php echo $reportType === "lost" ? "btn-lost" : "btn-found"; ?>">
                <?php echo $reportType === "lost" ? "+ Report Lost Item" : "+ Report Found Item"; ?>
            </a>
        <?php endif; ?>
    </div>

    <!-- Search and Filter Form (GET parameters + live AJAX onkeyup/onchange) -->
    <form method="get" action="<?php echo $reportType === "lost" ? "lost_items.php" : "found_items.php"; ?>" class="filter-bar">
        <div>
            <label for="liveKeyword" class="form-hint" style="display:block; margin-bottom:4px;">Keyword / Item Name</label>
            <input type="text"
                   id="liveKeyword"
                   name="keyword"
                   class="form-control"
                   placeholder="Search by item name or keyword..."
                   value="<?php echo e($keyword); ?>"
                   onkeyup="liveSearchItems('<?php echo e($reportType); ?>')">
        </div>

        <div>
            <label for="filterCategory" class="form-hint" style="display:block; margin-bottom:4px;">Category</label>
            <select id="filterCategory" name="category" class="form-control" onchange="liveSearchItems('<?php echo e($reportType); ?>')">
                <option value="">All Categories</option>
                <?php foreach (Item::categories() as $cat): ?>
                    <option value="<?php echo e($cat); ?>" <?php echo $category === $cat ? "selected" : ""; ?>>
                        <?php echo e($cat); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label for="filterLocation" class="form-hint" style="display:block; margin-bottom:4px;">Location</label>
            <input type="text"
                   id="filterLocation"
                   name="location"
                   class="form-control"
                   placeholder="e.g., Library"
                   value="<?php echo e($location); ?>"
                   onkeyup="liveSearchItems('<?php echo e($reportType); ?>')">
        </div>

        <div>
            <label for="filterDate" class="form-hint" style="display:block; margin-bottom:4px;">Date</label>
            <input type="date"
                   id="filterDate"
                   name="item_date"
                   class="form-control"
                   value="<?php echo e($itemDate); ?>"
                   onchange="liveSearchItems('<?php echo e($reportType); ?>')">
        </div>

        <div>
            <label for="filterStatus" class="form-hint" style="display:block; margin-bottom:4px;">Status</label>
            <select id="filterStatus" name="status" class="form-control" onchange="liveSearchItems('<?php echo e($reportType); ?>')">
                <option value="active" <?php echo $status === "active" ? "selected" : ""; ?>>Active</option>
                <option value="resolved" <?php echo $status === "resolved" ? "selected" : ""; ?>>Resolved</option>
            </select>
        </div>

        <div class="action-cell">
            <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            <a href="<?php echo $reportType === "lost" ? "lost_items.php" : "found_items.php"; ?>" class="btn btn-sm btn-outline">Clear</a>
        </div>
    </form>

    <!-- Results Grid (updated dynamically by AJAX or full page load) -->
    <div id="itemsGridResult" class="items-grid">
        <?php require __DIR__ . "/search_rows.php"; ?>
    </div>
</section>

<?php
if (isLoggedIn()) {
    require __DIR__ . "/partials/sidebar_layout_bottom.php";
} else {
    require __DIR__ . "/partials/public_footer.php";
}
?>
