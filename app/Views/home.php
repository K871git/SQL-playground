<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.17/codemirror.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.17/theme/dracula.min.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header mb-4">
    <h1 class="page-title">
        <i class="bi bi-terminal-fill text-primary me-2"></i>
        SQL Editor
    </h1>
    <p class="page-subtitle text-muted">
        Write and execute SQL queries. Only SELECT, SHOW, DESCRIBE, and EXPLAIN are allowed.
    </p>
</div>

<!-- Editor Card -->
<div class="card app-card mb-3">
    <div class="card-header app-card-header d-flex align-items-center justify-content-between">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-code-square text-primary"></i>
            <strong>Query Editor</strong>
        </span>
        <span class="badge bg-primary-subtle text-primary rounded-pill">SQL</span>
    </div>

    <div class="card-body p-0">
        <!-- CodeMirror replaces this textarea on load -->
        <textarea id="sqlEditor" spellcheck="false">SELECT * FROM information_schema.TABLES
WHERE TABLE_SCHEMA = DATABASE()
LIMIT 20;</textarea>
    </div>

    <div class="card-footer app-card-footer">
        <div class="d-flex align-items-center gap-2 flex-wrap">

            <button id="runQueryBtn" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-play-fill"></i>
                Run Query
                <kbd class="ms-1">Ctrl+Enter</kbd>
            </button>

            <button id="clearEditorBtn" class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-2">
                <i class="bi bi-x-circle"></i>
                Clear
            </button>

        </div>
    </div>
</div>

<!-- Results Card -->
<div class="card app-card" id="resultsCard">
    <div class="card-header app-card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="d-flex align-items-center gap-2">
            <i class="bi bi-table text-primary"></i>
            <strong>Results</strong>
        </span>

        <div class="d-flex align-items-center gap-3">
            <div id="queryStats" class="d-none d-flex align-items-center gap-3">
                <span class="stat-item">
                    <i class="bi bi-clock text-muted me-1"></i>
                    <span id="executionTime" class="text-muted small">—</span>
                </span>
                <span class="stat-item">
                    <i class="bi bi-grid-3x2 text-muted me-1"></i>
                    <span id="rowCount" class="text-muted small">—</span>
                </span>
            </div>

            <button id="exportCsvBtn" class="btn btn-sm btn-outline-secondary d-none d-flex align-items-center gap-1">
                <i class="bi bi-download"></i>
                CSV
            </button>
        </div>
    </div>

    <div class="card-body results-body p-0" id="resultsBody">

        <!-- Empty state -->
        <div class="empty-state text-center py-5 px-3" id="emptyState">
            <div class="empty-state-icon mb-3">
                <i class="bi bi-play-circle text-muted"></i>
            </div>
            <p class="text-muted mb-0">Run a query to see results here.</p>
        </div>

        <!-- Loading state -->
        <div class="text-center py-5 d-none" id="loadingState">
            <div class="spinner-border text-primary" style="width:1.75rem;height:1.75rem;" role="status">
                <span class="visually-hidden">Running...</span>
            </div>
            <p class="text-muted mt-3 mb-0 small">Executing query…</p>
        </div>

        <!-- Error state -->
        <div class="d-none px-3 py-3" id="errorState">
            <div class="alert alert-danger d-flex align-items-start gap-2 mb-0">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
                <div>
                    <strong class="d-block mb-1" id="errorLabel">Query Error</strong>
                    <code id="errorMessage" class="d-block" style="white-space:pre-wrap;font-size:0.82rem;"></code>
                </div>
            </div>
        </div>

        <!-- Results table -->
        <div id="resultsTableWrap" class="d-none results-table-wrap">
            <div id="truncatedNotice" class="d-none alert alert-warning m-3 mb-0 py-2 small">
                <i class="bi bi-info-circle me-1"></i>
                Result set is large — showing first 500 rows only.
            </div>
            <div class="table-responsive">
                <table class="table table-sm results-table mb-0" id="resultsTable">
                    <thead id="resultsHead"></thead>
                    <tbody id="resultsBody2"></tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.17/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.17/mode/sql/sql.min.js"></script>
<script>
(function () {
    'use strict';

    const BASE_URL = document.querySelector('meta[name="base-url"]').content.replace(/\/$/, '');

    /* ── CodeMirror init ─────────────────────────────── */
    const currentTheme = document.documentElement.getAttribute('data-bs-theme');

    const sqlEditor = CodeMirror.fromTextArea(document.getElementById('sqlEditor'), {
        mode           : 'text/x-mysql',
        theme          : currentTheme === 'dark' ? 'dracula' : 'default',
        lineNumbers    : true,
        autofocus      : true,
        indentWithTabs : false,
        smartIndent    : true,
        tabSize        : 4,
        matchBrackets  : true,
        lineWrapping   : true,
        extraKeys      : {
            'Ctrl-Enter' : runQuery,
            'Cmd-Enter'  : runQuery,
        },
    });

    // Keep CodeMirror theme in sync when dark mode toggles
    new MutationObserver(function () {
        const t = document.documentElement.getAttribute('data-bs-theme');
        sqlEditor.setOption('theme', t === 'dark' ? 'dracula' : 'default');
    }).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });

    /* ── Button wiring ───────────────────────────────── */
    document.getElementById('runQueryBtn').addEventListener('click', runQuery);

    document.getElementById('clearEditorBtn').addEventListener('click', function () {
        sqlEditor.setValue('');
        sqlEditor.focus();
        setResultsState('empty');
    });

    document.getElementById('exportCsvBtn').addEventListener('click', exportCsv);

    /* ── State helpers ───────────────────────────────── */
    let lastResult = null;

    function setResultsState(state, data) {
        const ids = ['emptyState', 'loadingState', 'errorState', 'resultsTableWrap'];
        ids.forEach(function (id) {
            document.getElementById(id).classList.add('d-none');
        });

        const stats     = document.getElementById('queryStats');
        const exportBtn = document.getElementById('exportCsvBtn');
        stats.classList.add('d-none');
        exportBtn.classList.add('d-none');

        if (state === 'empty') {
            document.getElementById('emptyState').classList.remove('d-none');
            return;
        }

        if (state === 'loading') {
            document.getElementById('loadingState').classList.remove('d-none');
            return;
        }

        // Both 'results' and 'error' show the stats bar
        stats.classList.remove('d-none');
        document.getElementById('executionTime').textContent =
            (data && data.execution_time != null) ? data.execution_time + ' ms' : '—';

        if (state === 'error') {
            document.getElementById('rowCount').textContent = '—';
            document.getElementById('errorState').classList.remove('d-none');

            const label = document.getElementById('errorLabel');
            label.textContent = data.blocked ? 'Blocked Query' : 'Query Error';

            const label2 = label.querySelector ? null : null;
            document.getElementById('errorMessage').textContent = data.error || 'Unknown error.';
            return;
        }

        if (state === 'results') {
            const count = data.row_count;
            document.getElementById('rowCount').textContent =
                count + ' row' + (count !== 1 ? 's' : '');

            document.getElementById('resultsTableWrap').classList.remove('d-none');
            document.getElementById('truncatedNotice').classList.toggle('d-none', !data.truncated);

            buildTable(data.columns, data.rows);

            if (count > 0) {
                exportBtn.classList.remove('d-none');
            }
        }
    }

    /* ── Table builder ───────────────────────────────── */
    function buildTable(columns, rows) {
        const head  = document.getElementById('resultsHead');
        const body  = document.getElementById('resultsBody2');
        head.innerHTML = '';
        body.innerHTML = '';

        // Header row
        const tr = document.createElement('tr');
        columns.forEach(function (col) {
            const th = document.createElement('th');
            th.textContent = col;
            tr.appendChild(th);
        });
        head.appendChild(tr);

        if (rows.length === 0) {
            const emptyRow = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = columns.length;
            td.className = 'text-muted text-center py-4 small';
            td.textContent = 'Query returned 0 rows.';
            emptyRow.appendChild(td);
            body.appendChild(emptyRow);
            return;
        }

        // Data rows
        rows.forEach(function (row) {
            const tr2 = document.createElement('tr');
            columns.forEach(function (col) {
                const td = document.createElement('td');
                const val = row[col];

                if (val === null || val === undefined) {
                    td.innerHTML = '<span class="null-badge">NULL</span>';
                } else {
                    const str = String(val);
                    if (str.length > 120) {
                        td.title = str;
                        td.textContent = str.substring(0, 120) + '…';
                        td.classList.add('truncated-cell');
                    } else {
                        td.textContent = str;
                    }
                }
                tr2.appendChild(td);
            });
            body.appendChild(tr2);
        });
    }

    /* ── Run Query ───────────────────────────────────── */
    function runQuery() {
        const query = sqlEditor.getValue().trim();
        if (!query) {
            setResultsState('error', { error: 'Please write a SQL query first.' });
            return;
        }

        setResultsState('loading');

        fetch(BASE_URL + '/query/execute', {
            method  : 'POST',
            headers : { 'Content-Type': 'application/x-www-form-urlencoded' },
            body    : new URLSearchParams({ query }),
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            lastResult = data.success ? data : null;
            if (data.success) {
                setResultsState('results', data);
            } else {
                setResultsState('error', data);
            }
        })
        .catch(function (err) {
            setResultsState('error', { error: 'Network error: ' + err.message });
        });
    }

    /* ── CSV Export ──────────────────────────────────── */
    function exportCsv() {
        if (!lastResult || !lastResult.columns) return;

        const cols = lastResult.columns;
        const rows = lastResult.rows;

        const escape = function (v) {
            if (v === null || v === undefined) return '';
            const s = String(v);
            return s.includes(',') || s.includes('"') || s.includes('\n')
                ? '"' + s.replace(/"/g, '""') + '"'
                : s;
        };

        let csv = cols.map(escape).join(',') + '\r\n';
        rows.forEach(function (row) {
            csv += cols.map(function (c) { return escape(row[c]); }).join(',') + '\r\n';
        });

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url  = URL.createObjectURL(blob);
        const a    = document.createElement('a');
        a.href     = url;
        a.download = 'query_result.csv';
        a.click();
        URL.revokeObjectURL(url);
    }

})();
</script>
<?= $this->endSection() ?>
