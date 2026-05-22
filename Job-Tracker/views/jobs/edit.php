<?php require __DIR__ . '/../layout/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="card shadow-sm">
            <div class="card-body">

                <h4 class="mb-4 fw-bold">✏️ Edit Job</h4>

                <form method="POST" action="index.php?action=update">

                    <input type="hidden" name="id" value="<?= $job['id'] ?>">

                    <!-- Company -->
                    <div class="mb-3">
                        <label class="form-label">Company</label>
                        <input 
                            type="text" 
                            name="company" 
                            class="form-control"
                            value="<?= htmlspecialchars($job['company']) ?>" 
                            required>
                    </div>

                    <!-- Job Title -->
                    <div class="mb-3">
                        <label class="form-label">Job Title</label>
                        <input 
                            type="text" 
                            name="title" 
                            class="form-control"
                            value="<?= htmlspecialchars($job['title']) ?>" 
                            required>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">

                            <option value="Applied" <?= $job['status'] == 'Applied' ? 'selected' : '' ?>>Applied</option>
                            <option value="Interview" <?= $job['status'] == 'Interview' ? 'selected' : '' ?>>Interview</option>
                            <option value="Rejected" <?= $job['status'] == 'Rejected' ? 'selected' : '' ?>>Rejected</option>
                            <option value="Offer" <?= $job['status'] == 'Offer' ? 'selected' : '' ?>>Offer</option>

                        </select>
                    </div>

                    <!-- Date -->
                    <div class="mb-3">
                        <label class="form-label">Date Applied</label>
                        <input 
                            type="date" 
                            name="applied_date" 
                            class="form-control"
                            value="<?= $job['applied_date'] ?>">
                    </div>

                    <!-- Notes -->
                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea 
                            name="notes" 
                            class="form-control" 
                            rows="3"><?= htmlspecialchars($job['notes']) ?></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="index.php" class="btn btn-outline-secondary">← Back</a>
                        <button type="submit" class="btn btn-primary">Update Job</button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/../layout/footer.php'; ?>