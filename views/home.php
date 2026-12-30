<?php require __DIR__ . "/partials/public_header.php"; ?>

<!-- Hero Introduction & Search Section -->
<section class="hero-banner">
    <h1>Find What You Lost. Return What You Found.</h1>
    <p>
        CampusFind is our university's central Lost &amp; Found portal. Report lost belongings,
        post found items, search campus listings, and verify ownership safely.
    </p>

    <div class="hero-actions">
        <a href="<?php echo isLoggedIn() ? "report_lost.php" : "login.php"; ?>" class="btn btn-lost">Report Lost Item</a>
        <a href="<?php echo isLoggedIn() ? "report_found.php" : "login.php"; ?>" class="btn btn-found">Report Found Item</a>
    </div>

    <form class="hero-search" method="get" action="found_items.php">
        <input type="text" name="keyword" placeholder="Search found items (e.g., wallet, earbuds, library)..." aria-label="Search found items">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>
</section>

<!-- Recent Lost Items Section -->
<section class="panel" style="margin-bottom: 24px;">
    <div class="panel-header">
        <h2>Recent Lost Items</h2>
        <a href="lost_items.php" class="panel-link">Browse All Lost Items &rarr;</a>
    </div>

    <?php if (mysqli_num_rows($recentLost) > 0): ?>
        <div class="items-grid">
            <?php while ($item = mysqli_fetch_assoc($recentLost)): ?>
                <article class="item-card">
                    <img src="<?php echo e(itemImageSrc($item["image"])); ?>" alt="<?php echo e($item["item_name"]); ?>" class="item-card-img">
                    <div class="item-card-body">
                        <div class="item-card-top">
                            <h3><?php echo e($item["item_name"]); ?></h3>
                            <span class="badge badge-lost">Lost</span>
                        </div>
                        <ul class="item-meta">
                            <li><strong>Category:</strong> <?php echo e($item["category"]); ?></li>
                            <li><strong>Location:</strong> <?php echo e($item["location"]); ?></li>
                            <li><strong>Date:</strong> <?php echo e(date("d M Y", strtotime($item["item_date"]))); ?></li>
                        </ul>
                        <div class="item-card-actions">
                            <a href="item_details.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-sm btn-outline">View Details</a>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="empty-state">No active lost items reported yet.</p>
    <?php endif; ?>
</section>

<!-- Recent Found Items Section -->
<section class="panel" style="margin-bottom: 24px;">
    <div class="panel-header">
        <h2>Recent Found Items</h2>
        <a href="found_items.php" class="panel-link">Browse All Found Items &rarr;</a>
    </div>

    <?php if (mysqli_num_rows($recentFound) > 0): ?>
        <div class="items-grid">
            <?php while ($item = mysqli_fetch_assoc($recentFound)): ?>
                <article class="item-card">
                    <img src="<?php echo e(itemImageSrc($item["image"])); ?>" alt="<?php echo e($item["item_name"]); ?>" class="item-card-img">
                    <div class="item-card-body">
                        <div class="item-card-top">
                            <h3><?php echo e($item["item_name"]); ?></h3>
                            <span class="badge badge-found">Found</span>
                        </div>
                        <ul class="item-meta">
                            <li><strong>Category:</strong> <?php echo e($item["category"]); ?></li>
                            <li><strong>Location:</strong> <?php echo e($item["location"]); ?></li>
                            <li><strong>Date:</strong> <?php echo e(date("d M Y", strtotime($item["item_date"]))); ?></li>
                        </ul>
                        <div class="item-card-actions">
                            <a href="item_details.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-sm btn-outline">View Details</a>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p class="empty-state">No active found items reported yet.</p>
    <?php endif; ?>
</section>

<!-- How It Works Section -->
<section class="panel">
    <div class="panel-header">
        <h2>How It Works</h2>
    </div>
    <div class="how-grid">
        <article class="how-card">
            <span class="how-step">1</span>
            <h3>Report Lost or Found</h3>
            <p>Submit item details, location, date, and an optional photo using your student account.</p>
        </article>
        <article class="how-card">
            <span class="how-step">2</span>
            <h3>Search &amp; Submit a Claim</h3>
            <p>Browse found items and submit a claim with a private identifying detail to prove ownership.</p>
        </article>
        <article class="how-card">
            <span class="how-step">3</span>
            <h3>Verify &amp; Recover</h3>
            <p>Once the finder accepts your claim, arrange a campus handover and mark the item returned.</p>
        </article>
    </div>
</section>

<?php require __DIR__ . "/partials/public_footer.php"; ?>
