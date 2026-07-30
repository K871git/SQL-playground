<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="base-url" content="<?= base_url() ?>">

    <title><?= isset($pageTitle) ? esc($pageTitle) . ' — SQL Playground' : 'SQL Playground' ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">

    <!-- Prevent flash of wrong theme — must run before CSS paints -->
    <script>
        (function() {
            const saved = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', saved);
        })();
    </script>

    <?= $this->renderSection('styles') ?>
</head>

<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg app-navbar sticky-top">
        <div class="container-xl">

            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
                <div class="brand-icon">
                    <i class="bi bi-terminal-fill"></i>
                </div>
                <span class="brand-name">SQL Playground</span>
            </a>

            <div class="d-flex align-items-center gap-3 ms-auto">

                <a href="<?= base_url('history') ?>"
                   class="nav-link-item <?= (uri_string() === 'history') ? 'active' : '' ?>">
                    <i class="bi bi-clock-history me-1"></i>History
                </a>

                <button id="darkModeToggle" class="btn btn-sm theme-toggle rounded-pill"
                        title="Toggle dark mode" aria-label="Toggle dark mode">
                    <i class="bi bi-moon-fill" id="darkModeIcon"></i>
                </button>

            </div>
        </div>
    </nav>

    <main class="flex-grow-1 main-content">
        <div class="container-xl py-4">
            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <footer class="app-footer text-center py-3">
        <small class="text-muted">
            SQL Playground &mdash; Built with CodeIgniter 4
        </small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/app.js') ?>"></script>

    <?= $this->renderSection('scripts') ?>

</body>

</html>
