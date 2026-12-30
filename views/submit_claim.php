<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<section class="panel form-box">
    <div class="panel-header">
        <h2>Submit Claim for Found Item</h2>
        <a href="item_details.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-sm btn-outline">Back to Item</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo e($error); ?></div>
    <?php endif; ?>

    <div class="details-desc" style="margin-bottom: 18px;">
        <strong>Item:</strong> <?php echo e($item["item_name"]); ?> (ID #<?php echo (int)$item["id"]; ?>)<br>
        <strong>Found at:</strong> <?php echo e($item["location"]); ?> on <?php echo e(date("d M Y", strtotime($item["item_date"]))); ?>
    </div>

    <form method="post" action="submit_claim.php?item_id=<?php echo (int)$item["id"]; ?>">
        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>Item ID</label>
                <input type="text" class="form-control" value="#<?php echo (int)$item["id"]; ?>" readonly>
            </div>
            <div class="form-group">
                <label>Claimant ID</label>
                <input type="text" class="form-control" value="<?php echo e($_SESSION["student_id"] ?? ""); ?>" readonly>
            </div>
        </div>

        <div class="form-group">
            <label for="message">Claim Message</label>
            <textarea id="message" name="message" rows="3" class="form-control"
                      placeholder="Explain when and where you lost this item..." required><?php echo e($message ?? ""); ?></textarea>
        </div>

        <div class="form-group">
            <label for="identifying_detail">Private Identifying Detail</label>
            <input type="text" id="identifying_detail" name="identifying_detail" class="form-control"
                   value="<?php echo e($identifyingDetail ?? ""); ?>"
                   placeholder="Mention a hidden mark, sticker, card inside, or wallpaper to prove ownership" required>
        </div>

        <div class="form-group">
            <label for="contact_info">Your Contact Information</label>
            <input type="text" id="contact_info" name="contact_info" class="form-control"
                   value="<?php echo e($contactInfo ?? ($_SESSION["email"] ?? "")); ?>"
                   placeholder="e.g., phone number or university email" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit Claim Request</button>
    </form>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
