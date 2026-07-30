<?php

namespace App\Controllers;

use App\Models\HistoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class QueryController extends BaseController
{
    private const MAX_ROWS = 500;

    // Only these SQL verbs are allowed as the first token
    private const ALLOWED_FIRST_TOKENS = ['SELECT', 'SHOW', 'DESCRIBE', 'DESC', 'EXPLAIN', 'WITH'];

    // These patterns are blocked anywhere in the query
    private const BLOCKED_PATTERNS = [
        '/\bDROP\b/i',
        '/\bTRUNCATE\b/i',
        '/\bDELETE\b/i',
        '/\bINSERT\b/i',
        '/\bUPDATE\b/i',
        '/\bALTER\b/i',
        '/\bGRANT\b/i',
        '/\bREVOKE\b/i',
        '/\bFLUSH\b/i',
        '/\bSHUTDOWN\b/i',
        '/\bCREATE\s+USER\b/i',
        '/\bLOAD\s+DATA\b/i',
        '/\bINTO\s+OUTFILE\b/i',
        '/\bINTO\s+DUMPFILE\b/i',
    ];

    public function execute(): ResponseInterface
    {
        $rawQuery = $this->request->getPost('query') ?? '';
        $query    = trim($rawQuery);

        if ($query === '') {
            return $this->jsonError('Query cannot be empty.');
        }

        $blocked = $this->getBlockedReason($query);
        if ($blocked !== false) {
            return $this->jsonError($blocked, true);
        }

        $model = new HistoryModel();
        $start = microtime(true);
        $db    = \Config\Database::connect();

        try {
            $result  = $db->query($query);
            $elapsed = round((microtime(true) - $start) * 1000, 2);

            $rows       = $result->getResultArray();
            $totalRows  = count($rows);
            $truncated  = false;

            if ($totalRows > self::MAX_ROWS) {
                $rows      = array_slice($rows, 0, self::MAX_ROWS);
                $truncated = true;
            }

            $columns = $totalRows > 0 ? array_keys($result->getResultArray()[0] ?? []) : [];
            if ($totalRows > 0 && empty($columns)) {
                $columns = array_keys($rows[0]);
            }

            $model->insert([
                'sql_query'      => $query,
                'row_count'      => $totalRows,
                'execution_time' => $elapsed,
                'status'         => 'success',
                'error_message'  => null,
            ]);

            return $this->response->setJSON([
                'success'        => true,
                'columns'        => $columns,
                'rows'           => $rows,
                'row_count'      => $totalRows,
                'execution_time' => $elapsed,
                'truncated'      => $truncated,
            ]);

        } catch (\Throwable $e) {
            $elapsed = round((microtime(true) - $start) * 1000, 2);

            $model->insert([
                'sql_query'      => $query,
                'row_count'      => 0,
                'execution_time' => $elapsed,
                'status'         => 'error',
                'error_message'  => $e->getMessage(),
            ]);

            return $this->response->setJSON([
                'success'        => false,
                'error'          => $e->getMessage(),
                'execution_time' => $elapsed,
            ]);
        }
    }

    public function history(): string
    {
        $model   = new HistoryModel();
        $history = $model->orderBy('id', 'DESC')->findAll(100);

        return view('history', [
            'pageTitle' => 'Query History',
            'history'   => $history,
        ]);
    }

    private function getBlockedReason(string $query): string|false
    {
        $tokens     = preg_split('/\s+/', ltrim($query));
        $firstToken = strtoupper($tokens[0] ?? '');

        if (! in_array($firstToken, self::ALLOWED_FIRST_TOKENS, true)) {
            return "Only SELECT, SHOW, DESCRIBE, EXPLAIN, and WITH queries are allowed. '{$firstToken}' is not permitted.";
        }

        foreach (self::BLOCKED_PATTERNS as $pattern) {
            if (preg_match($pattern, $query)) {
                return 'This query contains a blocked keyword and cannot be executed for security reasons.';
            }
        }

        return false;
    }

    private function jsonError(string $message, bool $blocked = false): ResponseInterface
    {
        return $this->response->setJSON([
            'success' => false,
            'blocked' => $blocked,
            'error'   => $message,
        ]);
    }
}
