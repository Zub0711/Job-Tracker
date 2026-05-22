<?php require __DIR__ . '/../layout/header.php'; ?>



<!-- Top Bar -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="fa-solid fa-chart-line me-2"></i> Dashboard
    </h2>
    <a href="index.php?action=create" class="btn btn-success shadow-sm">
        <i class="fa-solid fa-plus me-1"></i> Add Job
    </a>
</div>
<!-- Search -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <form method="GET" class="row g-3 align-items-end">

            <input type="hidden" name="action" value="index">

            <!-- Search -->
            <div class="col-md-5">
                <label class="form-label">Search</label>
                <input 
                    type="text" 
                    name="search" 
                    class="form-control" 
                    placeholder="🔍 Search company or title..."
                    value="<?= $_GET['search'] ?? '' ?>">
            </div>

            <!-- Status -->
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" id="statusSelect" class="form-select">
                    <option value="">All Status</option>
                    <option value="Applied" <?= ($_GET['status'] ?? '') == 'Applied' ? 'selected' : '' ?>>🟦 Applied</option>
                    <option value="Interview" <?= ($_GET['status'] ?? '') == 'Interview' ? 'selected' : '' ?>>🟨 Interview</option>
                    <option value="Rejected" <?= ($_GET['status'] ?? '') == 'Rejected' ? 'selected' : '' ?>>🟥 Rejected</option>
                    <option value="Offer" <?= ($_GET['status'] ?? '') == 'Offer' ? 'selected' : '' ?>>🟩 Offer</option>
                </select>
            </div>

            <!-- Search Button -->
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    🔍 Search
                </button>
            </div>

            <!-- Reset Button -->
            <?php if (!empty($_GET['search']) || !empty($_GET['status'])): ?>
            <div class="col-md-1">
                <a href="index.php" class="btn btn-outline-secondary w-100">
                    ↺
                </a>
            </div>
            <?php endif; ?>

        </form>

    </div>
</div>
<!-- Stats -->
<div class="row g-3 mb-4 justify-content-center">

    <div class="col-md-2 col-sm-6">
        <div class="card stats-card shadow-sm text-center p-3 border-start border-4 border-secondary">
            <h6 class="text-muted">
                <i class="fa-solid fa-chart-line me-2"></i> Total
            </h6>
            <h3><?= $stats['total'] ?></h3>
        </div>
    </div>

    <div class="col-md-2 col-sm-6">
        <div class="card stats-card shadow-sm text-center p-3 border-start border-4 border-primary">
            <h6 class="text-muted">
                <i class="fa-solid fa-paper-plane me-2"></i> Applied
            </h6>
            <h3><?= $stats['applied'] ?></h3>
        </div>
    </div>

    <div class="col-md-2 col-sm-6">
        <div class="card stats-card shadow-sm text-center p-3 border-start border-4 border-warning">
            <h6 class="text-muted">
                <i class="fa-solid fa-comments me-2"></i> Interviews
            </h6>
            <h3><?= $stats['interview'] ?></h3>
        </div>
    </div>

    <div class="col-md-2 col-sm-6">
        <div class="card stats-card shadow-sm text-center p-3 border-start border-4 border-danger">
            <h6 class="text-muted">
                <i class="fa-solid fa-xmark me-2"></i> Rejected
            </h6>
            <h3><?= $stats['rejected'] ?></h3>
        </div>
    </div>

    <div class="col-md-2 col-sm-6">
        <div class="card stats-card shadow-sm text-center p-3 border-start border-4 border-success">
            <h6 class="text-muted">
                <i class="fa-solid fa-check me-2"></i> Offers
            </h6>
            <h3><?= $stats['offer_count'] ?></h3>
        </div>
    </div>

</div>

<!-- Table -->
<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-hover align-middle mb-0">

        <thead class="table-dark">
                <tr>
                    <th>Company</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Date Applied</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

<?php $hasJobs = false; ?>

<?php while ($row = $jobs->fetch(PDO::FETCH_ASSOC)): ?>
<?php $hasJobs = true; ?>
<tr>
    <td><?= htmlspecialchars($row['company']) ?></td>
    <td><?= htmlspecialchars($row['title']) ?></td>
    <td>
        <?php
        $status = $row['status'];
        $badge = 'secondary';

        if ($status == 'Applied') $badge = 'primary';
        elseif ($status == 'Interview') $badge = 'warning';
        elseif ($status == 'Rejected') $badge = 'danger';
        elseif ($status == 'Offer') $badge = 'success';
        ?>
        <span class="badge bg-<?= $badge ?>">
            <?= htmlspecialchars($status) ?>
        </span>
    </td>
    <td><?= htmlspecialchars($row['applied_date']) ?></td>
<td>
    <span 
        class="note-popover"
        data-bs-toggle="popover"
        data-bs-trigger="hover focus"
        data-bs-content="<?= htmlspecialchars($row['notes']) ?>"
    >
        <?= strlen($row['notes']) > 40 
            ? htmlspecialchars(substr($row['notes'], 0, 40)) . '...' 
            : htmlspecialchars($row['notes']) ?>
    </span>
</td>

    <td>
        <a href="index.php?action=edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
            <i class="fa-solid fa-pen"></i>
        </a>

        <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $row['id'] ?>">
            <i class="fa-solid fa-trash"></i>
        </button>
    </td>
</tr>
<?php endwhile; ?>

<?php if (!$hasJobs): ?>
<tr>
    <td colspan="6" class="text-center py-5 text-muted">
        <i class="fa-solid fa-folder-open fa-2x mb-2"></i><br>
        No job applications yet
    </td>
</tr>
<?php endif; ?>

            </tbody>

        </table>

    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>