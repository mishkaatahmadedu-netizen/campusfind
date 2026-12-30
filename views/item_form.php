<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<section class="panel form-box">
    <div class="panel-header">
        <h2><?php echo e($formTitle); ?></h2>
        <a href="my_reports.php" class="btn btn-sm btn-outline">Back to My Reports</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <form method="post" action="<?php echo e($formAction); ?>" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="item_name">Item Name</label>
                <input type="text" id="item_name" name="item_name" class="form-control"
                       value="<?php echo e($itemName); ?>" placeholder="e.g., Black Leather Wallet" required>
            </div>

            <div class="form-group">
                <label for="category">Category</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach (Item::categories() as $cat): ?>
                        <option value="<?php echo e($cat); ?>" <?php echo $category === $cat ? "selected" : ""; ?>>
                            <?php echo e($cat); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label for="location"><?php echo $reportType === "lost" ? "Lost Location" : "Found Location"; ?></label>
                <input type="text" id="location" name="location" class="form-control"
                       value="<?php echo e($location); ?>" placeholder="e.g., University Library" required>
            </div>

            <div class="form-group">
                <label for="item_date"><?php echo $reportType === "lost" ? "Lost Date" : "Found Date"; ?></label>
                <input type="date" id="item_date" name="item_date" class="form-control"
                       value="<?php echo e($itemDate); ?>" max="<?php echo date("Y-m-d"); ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" class="form-control"
                      placeholder="Describe color, brand, unique marks, or contents..." required><?php echo e($description); ?></textarea>
        </div>

        <div class="form-group">
            <label for="contact_preference">Contact Preference (kept private until handover)</label>
            <input type="text" id="contact_preference" name="contact_preference" class="form-control"
                   value="<?php echo e($contactPreference); ?>" placeholder="e.g., Campus Email or Phone Number" required>
        </div>

        <div class="form-group">
            <label for="item_image">Optional Item Photo (JPG, JPEG, PNG, WebP — max 2 MB)</label>
            <input type="file" id="item_image" name="item_image" class="form-control"
                   accept=".jpg,.jpeg,.png,.webp" onchange="previewItemImage(this)">
            <div class="image-preview-box">
                <img id="imagePreview"
                     src="<?php echo e(itemImageSrc($currentImage ?? "assets/images/placeholder.png")); ?>"
                     alt="Image Preview">
            </div>
        </div>

        <button type="submit" class="btn <?php echo $reportType === "lost" ? "btn-lost" : "btn-found"; ?>">
            <?php echo e($submitLabel); ?>
        </button>
    </form>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
