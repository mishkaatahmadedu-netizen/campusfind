<?php require __DIR__ . "/partials/sidebar_layout_top.php"; ?>

<!-- Section 1: Student's Own Lost & Found Reports -->
<section class="panel">
    <div class="panel-header">
        <h2>My Lost &amp; Found Reports</h2>
        <div class="action-cell">
            <a href="report_lost.php" class="btn btn-sm btn-lost">+ Report Lost</a>
            <a href="report_found.php" class="btn btn-sm btn-found">+ Report Found</a>
        </div>
    </div>

    <?php if (mysqli_num_rows($myItems) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Item Name</th>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($myItems)): ?>
                        <tr>
                            <td>
                                <img src="<?php echo e(itemImageSrc($item["image"])); ?>" alt="<?php echo e($item["item_name"]); ?>" class="table-thumb">
                            </td>
                            <td><strong><?php echo e($item["item_name"]); ?></strong></td>
                            <td>
                                <span class="badge <?php echo $item["report_type"] === "lost" ? "badge-lost" : "badge-found"; ?>">
                                    <?php echo ucfirst(e($item["report_type"])); ?>
                                </span>
                            </td>
                            <td><?php echo e($item["category"]); ?></td>
                            <td><?php echo e($item["location"]); ?></td>
                            <td><?php echo e(date("d M Y", strtotime($item["item_date"]))); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($item["status"]); ?>">
                                    <?php echo ucfirst(e($item["status"])); ?>
                                </span>
                            </td>
                            <td class="action-cell">
                                <a href="item_details.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-xs btn-view">View</a>
                                <a href="edit_report.php?id=<?php echo (int)$item["id"]; ?>" class="btn btn-xs btn-edit">Edit</a>
                                <form method="post" action="delete_report.php" class="inline-form" onsubmit="return confirmDelete('Delete this report permanently?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                    <input type="hidden" name="id" value="<?php echo (int)$item["id"]; ?>">
                                    <button type="submit" class="btn btn-xs btn-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">You have not created any lost or found reports yet.</p>
    <?php endif; ?>
</section>

<!-- Section 2: Claims Submitted by Other Students on My Found Items (Finder Actions) -->
<section class="panel">
    <div class="panel-header">
        <h2>Claims Received for My Found Items</h2>
    </div>

    <?php if (mysqli_num_rows($finderClaims) > 0): ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Found Item</th>
                        <th>Claimant</th>
                        <th>Message &amp; Identifying Detail</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Finder Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($claim = mysqli_fetch_assoc($finderClaims)): ?>
                        <tr>
                            <td><strong><?php echo e($claim["item_name"]); ?></strong></td>
                            <td>
                                <?php echo e($claim["claimant_name"]); ?><br>
                                <small style="color: var(--text-secondary);"><?php echo e($claim["claimant_student_id"]); ?></small>
                            </td>
                            <td>
                                <?php echo e($claim["message"]); ?><br>
                                <small><strong>Proof:</strong> <?php echo e($claim["identifying_detail"]); ?></small>
                            </td>
                            <td><?php echo e($claim["contact_info"]); ?></td>
                            <td>
                                <span class="badge badge-<?php echo e($claim["status"]); ?>">
                                    <?php echo ucfirst(e($claim["status"])); ?>
                                </span>
                            </td>
                            <td class="action-cell">
                                <?php if ($claim["status"] === "pending"): ?>
                                    <form method="post" action="claim_action.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="claim_id" value="<?php echo (int)$claim["id"]; ?>">
                                        <input type="hidden" name="action" value="accept">
                                        <button type="submit" class="btn btn-xs btn-found">Accept</button>
                                    </form>
                                    <form method="post" action="claim_action.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="claim_id" value="<?php echo (int)$claim["id"]; ?>">
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn btn-xs btn-delete">Reject</button>
                                    </form>
                                <?php elseif ($claim["status"] === "accepted"): ?>
                                    <form method="post" action="claim_action.php" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?php echo e(csrfToken()); ?>">
                                        <input type="hidden" name="claim_id" value="<?php echo (int)$claim["id"]; ?>">
                                        <input type="hidden" name="action" value="returned">
                                        <button type="submit" class="btn btn-xs btn-primary">Mark Returned</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: var(--text-secondary); font-size: 12px;">No actions</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="empty-state">No students have submitted claims for your found items yet.</p>
    <?php endif; ?>
</section>

<?php require __DIR__ . "/partials/sidebar_layout_bottom.php"; ?>
