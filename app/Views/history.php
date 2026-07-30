<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<div class="page-header mb-4 d-flex align-items-start justify-content-between flex-wrap gap-3">
    <div>
        <h1 class="page-title">
            <i class="bi bi-clock-history text-primary me-2"></i>
            Query History
        </h1>
        <p class="page-subtitle text-muted">Last 100 queries executed in this playground.</p>
    </div>
    <a href="<?= base_url('/') ?>" class="btn btn-outline-primary btn-sm d-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        Back to Editor
    </a>
</div>

<div class="card app-card">
    <div class="card-header app-card-header d-flex align-items-center justify-content-between">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-list-ul text-primary"></i>
            <strong>Recent Queries</strong>
        </span>
        <span class="badge bg-primary-subtle text-primary rounded-pill">
            <?= count($history) ?> entries
        </span>
    </div>

    <div class="card-body p-0">

        <?php if (empty($history)): ?>
        <div class="empty-state text-center py-5 px-3">
            <div class="empty-state-icon mb-3">
                <i class="bi bi-clock text-muted"></i>
            </div>
            <p class="text-muted mb-0">No queries have been run yet.</p>
            <a href="<?= base_url('/') ?>" class="btn btn-primary btn-sm mt-3">Open Editor</a>
        </div>

        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-sm history-table mb-0">
                <thead>
                    <tr>
                        <th style="width:3rem">#</th>
                        <th>Query</th>
                        <th style="width:6rem" class="text-end">Rows</th>
                        <th style="width:7rem" class="text-end">Time (ms)</th>
                        <th style="width:6.5rem" class="text-center">Status</th>
                        <th style="width:10rem" class="text-end">Run At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($history as $i => $entry): ?>
                    <tr class="history-row">
                        <td class="text-muted small"><?= count($history) - $i ?></td>
                        <td>
                            <code class="history-query"><?= esc($entry['sql_query']) ?></code>
                            <?php if ($entry['status'] === 'error' && $entry['error_message']): ?>
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i><?= esc($entry['error_message']) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-muted small">
                            <?= $entry['status'] === 'success' ? number_format((int)$entry['row_count']) : '—' ?>
                        </td>
                        <td class="text-end text-muted small">
                            <?= number_format((float)$entry['execution_time'], 2) ?>
                        </td>
                        <td class="text-center">
                            <?php if ($entry['status'] === 'success'): ?>
                                <span class="badge bg-success-subtle text-success">success</span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger">error</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end text-muted small">
                            <?= esc($entry['created_at']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>
