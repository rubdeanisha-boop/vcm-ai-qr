<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;

class QrInventoryController
{
    public const MAX_CAPACITY = 50;
    private const ALLOWED_MIMES = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
    ];
    private const MAX_FILE_BYTES = 4 * 1024 * 1024; // 4 MB

    private function storageDir(): string
    {
        $dir = BASE_PATH . '/storage/qr-inventory';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        return $dir;
    }

    private function logHistory(
        array $qr,
        string $action,
        ?array $fromBiz = null,
        ?array $toBiz = null,
        string $notes = ''
    ): void {
        $actor = Auth::user();
        Database::insert('qr_assignment_history', [
            'qr_id' => (int) $qr['id'],
            'qr_code' => $qr['qr_code'],
            'action' => $action,
            'from_business_id' => $fromBiz ? (int) $fromBiz['id'] : null,
            'from_business_name' => $fromBiz['name'] ?? null,
            'to_business_id' => $toBiz ? (int) $toBiz['id'] : null,
            'to_business_name' => $toBiz['name'] ?? null,
            'to_user_id' => $toBiz ? (int) $toBiz['user_id'] : null,
            'performed_by_user_id' => $actor ? (int) $actor['id'] : null,
            'performed_by_name' => $actor['name'] ?? 'System',
            'notes' => trim($notes),
            'created_at' => now(),
        ]);
    }

    public function index(): void
    {
        $q = trim((string) Request::input('q', ''));
        $status = strtolower(trim((string) Request::input('status', '')));
        $imageFilter = strtolower(trim((string) Request::input('image', '')));
        $perPage = (int) Request::input('per_page', 25);
        if (!in_array($perPage, [10, 25, 50], true)) {
            $perPage = 25;
        }
        $page = max(1, (int) Request::input('page', 1));

        // Summary KPIs across ALL 50 slots
        $stats = [
            'capacity' => self::MAX_CAPACITY,
            'total' => (int) Database::scalar('SELECT COUNT(*) FROM qr_inventory'),
            'uploaded' => (int) Database::scalar("SELECT COUNT(*) FROM qr_inventory WHERE image_path IS NOT NULL AND image_path != ''"),
            'available' => (int) Database::scalar("SELECT COUNT(*) FROM qr_inventory WHERE status = 'available'"),
            'assigned' => (int) Database::scalar("SELECT COUNT(*) FROM qr_inventory WHERE status = 'assigned'"),
            'disabled' => (int) Database::scalar("SELECT COUNT(*) FROM qr_inventory WHERE status = 'disabled'"),
            'total_scans' => (int) Database::scalar('SELECT COALESCE(SUM(scan_count), 0) FROM qr_inventory'),
        ];

        $where = ['1=1'];
        $params = [];

        if (in_array($status, ['available', 'assigned', 'disabled'], true)) {
            $where[] = 'q.status = :st';
            $params['st'] = $status;
        }
        if ($imageFilter === 'uploaded') {
            $where[] = "q.image_path IS NOT NULL AND q.image_path != ''";
        } elseif ($imageFilter === 'missing') {
            $where[] = "(q.image_path IS NULL OR q.image_path = '')";
        }
        if ($q !== '') {
            $where[] = '(LOWER(q.qr_code) LIKE :q OR LOWER(COALESCE(q.label, \'\')) LIKE :q OR LOWER(COALESCE(b.name, \'\')) LIKE :q OR LOWER(COALESCE(u.name, \'\')) LIKE :q)';
            $params['q'] = '%' . strtolower($q) . '%';
        }

        $whereSql = implode(' AND ', $where);
        $countSql = "SELECT COUNT(*) FROM qr_inventory q
                     LEFT JOIN businesses b ON b.id = q.assigned_business_id
                     LEFT JOIN users u ON u.id = q.assigned_user_id
                     WHERE {$whereSql}";
        $filteredTotal = (int) Database::scalar($countSql, $params);
        $totalPages = max(1, (int) ceil($filteredTotal / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT q.*, b.name AS business_name, b.slug AS business_slug, b.category AS business_category,
                       u.name AS company_name, u.email AS company_email
                FROM qr_inventory q
                LEFT JOIN businesses b ON b.id = q.assigned_business_id
                LEFT JOIN users u ON u.id = q.assigned_user_id
                WHERE {$whereSql}
                ORDER BY q.qr_code ASC
                LIMIT {$perPage} OFFSET {$offset}";
        $items = Database::fetchAll($sql, $params);

        $businesses = Database::fetchAll(
            'SELECT b.id, b.name, b.slug, b.user_id, u.name AS company_name
             FROM businesses b JOIN users u ON u.id = b.user_id
             ORDER BY b.name ASC'
        );

        $recentHistory = Database::fetchAll(
            'SELECT * FROM qr_assignment_history ORDER BY id DESC LIMIT 12'
        );

        Response::view('panel.qr_inventory.index', compact(
            'stats', 'items', 'businesses', 'recentHistory',
            'q', 'status', 'imageFilter', 'perPage', 'page', 'totalPages', 'filteredTotal'
        ), 'panel');
    }

    public function uploadSingle(array $params): void
    {
        $id = (int) $params['id'];
        $qr = Database::fetch('SELECT * FROM qr_inventory WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$qr) {
            Response::abort(404, 'QR code slot not found.');
        }

        if (!isset($_FILES['qr_image']) || $_FILES['qr_image']['error'] !== UPLOAD_ERR_OK) {
            flash('error', 'Please select a valid PNG, JPG, or WEBP QR image file.');
            Response::redirect('/panel/qr-inventory');
        }

        try {
            $saved = $this->storeImageFile(
                $_FILES['qr_image']['tmp_name'],
                (string) $_FILES['qr_image']['name'],
                (int) $_FILES['qr_image']['size'],
                $qr['qr_code']
            );
            // Delete old replaced image cleanly if different
            if (!empty($qr['image_path']) && $qr['image_path'] !== $saved['filename']) {
                $oldFull = $this->storageDir() . '/' . basename($qr['image_path']);
                if (is_file($oldFull)) {
                    @unlink($oldFull);
                }
            }
            Database::update('qr_inventory', [
                'image_path' => $saved['filename'],
                'original_filename' => $saved['original'],
                'mime_type' => $saved['mime'],
                'updated_at' => now(),
            ], 'id = :id', ['id' => $id]);

            $this->logHistory($qr, 'image_uploaded', null, null, 'Uploaded file: ' . $saved['original']);
            flash('success', "Real QR image uploaded for {$qr['qr_code']}.");
        } catch (\Throwable $e) {
            flash('error', $e->getMessage());
        }

        Response::redirect('/panel/qr-inventory');
    }

    public function uploadBulk(): void
    {
        if (!isset($_FILES['qr_images']) || !is_array($_FILES['qr_images']['name'] ?? null)) {
            flash('error', 'Please select one or more QR image files.');
            Response::redirect('/panel/qr-inventory');
        }

        $files = $_FILES['qr_images'];
        $count = count($files['name']);
        if ($count > self::MAX_CAPACITY) {
            flash('error', 'Maximum inventory capacity is 50 QR codes. Select up to 50 files.');
            Response::redirect('/panel/qr-inventory');
        }

        $allSlots = Database::fetchAll('SELECT * FROM qr_inventory ORDER BY qr_code ASC');
        $byCode = [];
        $emptySlots = [];
        foreach ($allSlots as $s) {
            $byCode[strtoupper($s['qr_code'])] = $s;
            if (empty($s['image_path'])) {
                $emptySlots[] = $s;
            }
        }

        $uploaded = 0;
        $errors = [];

        for ($i = 0; $i < $count; $i++) {
            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                continue;
            }
            $origName = (string) $files['name'][$i];
            $tmpName = (string) $files['tmp_name'][$i];
            $size = (int) $files['size'][$i];

            // Match explicit QR001..QR050 in filename first; otherwise pick next empty slot
            $target = null;
            if (preg_match('/QR\s*0*(\d{1,2})/i', $origName, $m)) {
                $num = (int) $m[1];
                if ($num >= 1 && $num <= self::MAX_CAPACITY) {
                    $code = sprintf('QR%03d', $num);
                    $target = $byCode[$code] ?? null;
                }
            }
            if ($target === null) {
                $target = array_shift($emptySlots);
            }
            if ($target === null) {
                $errors[] = "{$origName}: All 50 QR slots already have images.";
                continue;
            }

            try {
                $saved = $this->storeImageFile($tmpName, $origName, $size, $target['qr_code']);
                if (!empty($target['image_path']) && $target['image_path'] !== $saved['filename']) {
                    $oldFull = $this->storageDir() . '/' . basename($target['image_path']);
                    if (is_file($oldFull)) {
                        @unlink($oldFull);
                    }
                }
                Database::update('qr_inventory', [
                    'image_path' => $saved['filename'],
                    'original_filename' => $saved['original'],
                    'mime_type' => $saved['mime'],
                    'updated_at' => now(),
                ], 'id = :id', ['id' => $target['id']]);
                $this->logHistory($target, 'image_uploaded', null, null, "Bulk uploaded: {$saved['original']}");
                $uploaded++;
            } catch (\Throwable $e) {
                $errors[] = "{$origName}: {$e->getMessage()}";
            }
        }

        if ($uploaded > 0) {
            $msg = "Uploaded {$uploaded} QR image(s) into secure inventory storage.";
            if (!empty($errors)) {
                $msg .= ' (' . count($errors) . ' skipped)';
            }
            flash('success', $msg);
        } else {
            flash('error', !empty($errors) ? implode(' | ', array_slice($errors, 0, 3)) : 'No images were uploaded.');
        }

        Response::redirect('/panel/qr-inventory');
    }

    private function storeImageFile(string $tmpName, string $origName, int $size, string $qrCode): array
    {
        if ($size <= 0 || $size > self::MAX_FILE_BYTES) {
            throw new \RuntimeException('File must be under 4 MB.');
        }
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = (string) $finfo->file($tmpName);
        if (!isset(self::ALLOWED_MIMES[$mime])) {
            throw new \RuntimeException('Only real PNG, JPG, or WEBP images are allowed.');
        }
        $ext = self::ALLOWED_MIMES[$mime];
        $safeCode = preg_replace('/[^A-Z0-9]/', '', strtoupper($qrCode));
        $filename = strtolower($safeCode) . '-' . bin2hex(random_bytes(5)) . '.' . $ext;
        $dest = $this->storageDir() . '/' . $filename;
        if (!move_uploaded_file($tmpName, $dest)) {
            throw new \RuntimeException('Failed to move uploaded QR image into secure storage.');
        }
        return [
            'filename' => $filename,
            'original' => substr(basename($origName), 0, 180),
            'mime' => $mime,
        ];
    }

    public function assign(array $params): void
    {
        $id = (int) $params['id'];
        $qr = Database::fetch('SELECT * FROM qr_inventory WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$qr) {
            Response::abort(404, 'QR code slot not found.');
        }

        $bizId = (int) Request::input('business_id', 0);
        $label = trim((string) Request::input('label', $qr['label'] ?? ''));
        $notes = trim((string) Request::input('notes', ''));

        $toBiz = Database::fetch('SELECT * FROM businesses WHERE id = :id LIMIT 1', ['id' => $bizId]);
        if (!$toBiz) {
            flash('error', 'Please select a valid business to assign.');
            Response::redirect('/panel/qr-inventory');
        }

        $fromBiz = !empty($qr['assigned_business_id'])
            ? Database::fetch('SELECT * FROM businesses WHERE id = :id LIMIT 1', ['id' => (int) $qr['assigned_business_id']])
            : null;

        $action = $fromBiz ? 'reassigned' : 'assigned';

        Database::update('qr_inventory', [
            'status' => 'assigned',
            'assigned_user_id' => (int) $toBiz['user_id'],
            'assigned_business_id' => (int) $toBiz['id'],
            'destination_slug' => $toBiz['slug'],
            'label' => $label !== '' ? $label : null,
            'assigned_at' => now(),
            'updated_at' => now(),
        ], 'id = :id', ['id' => $id]);

        $this->logHistory($qr, $action, $fromBiz, $toBiz, $notes);
        flash('success', "{$qr['qr_code']} " . ($action === 'reassigned' ? 'reassigned' : 'assigned') . " to {$toBiz['name']}.");
        Response::redirect('/panel/qr-inventory');
    }

    public function unassign(array $params): void
    {
        $id = (int) $params['id'];
        $qr = Database::fetch('SELECT * FROM qr_inventory WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$qr) {
            Response::abort(404, 'QR code slot not found.');
        }

        $fromBiz = !empty($qr['assigned_business_id'])
            ? Database::fetch('SELECT * FROM businesses WHERE id = :id LIMIT 1', ['id' => (int) $qr['assigned_business_id']])
            : null;

        Database::update('qr_inventory', [
            'status' => 'available',
            'assigned_user_id' => null,
            'assigned_business_id' => null,
            'destination_slug' => null,
            'assigned_at' => null,
            'updated_at' => now(),
        ], 'id = :id', ['id' => $id]);

        $this->logHistory($qr, 'unassigned', $fromBiz, null, 'Safely unassigned back to available pool (QR image preserved).');
        flash('success', "{$qr['qr_code']} unassigned and returned to Available pool.");
        Response::redirect('/panel/qr-inventory');
    }

    public function toggleStatus(array $params): void
    {
        $id = (int) $params['id'];
        $qr = Database::fetch('SELECT * FROM qr_inventory WHERE id = :id LIMIT 1', ['id' => $id]);
        if (!$qr) {
            Response::abort(404, 'QR code slot not found.');
        }

        if ($qr['status'] === 'disabled') {
            $newStatus = !empty($qr['assigned_business_id']) ? 'assigned' : 'available';
            $action = 'enabled';
        } else {
            $newStatus = 'disabled';
            $action = 'disabled';
        }

        Database::update('qr_inventory', [
            'status' => $newStatus,
            'updated_at' => now(),
        ], 'id = :id', ['id' => $id]);

        $this->logHistory($qr, $action, null, null, "Status changed to {$newStatus}.");
        flash('success', "{$qr['qr_code']} is now " . ucfirst($newStatus) . '.');
        Response::redirect('/panel/qr-inventory');
    }

    public function history(): void
    {
        $filterCode = strtoupper(trim((string) Request::input('qr', '')));
        if ($filterCode !== '') {
            $logs = Database::fetchAll(
                'SELECT * FROM qr_assignment_history WHERE UPPER(qr_code) = :c ORDER BY id DESC LIMIT 200',
                ['c' => $filterCode]
            );
        } else {
            $logs = Database::fetchAll('SELECT * FROM qr_assignment_history ORDER BY id DESC LIMIT 200');
        }
        Response::view('panel.qr_inventory.history', compact('logs', 'filterCode'), 'panel');
    }

    /**
     * Securely serves uploaded QR image from storage/qr-inventory/ (outside web root).
     */
    public function serveImage(array $params): void
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($params['code'] ?? '')));
        $qr = Database::fetch('SELECT image_path, mime_type FROM qr_inventory WHERE UPPER(qr_code) = :c LIMIT 1', ['c' => $code]);
        if (!$qr || empty($qr['image_path'])) {
            http_response_code(404);
            exit;
        }
        $fullPath = $this->storageDir() . '/' . basename($qr['image_path']);
        if (!is_file($fullPath)) {
            http_response_code(404);
            exit;
        }
        header('Content-Type: ' . ($qr['mime_type'] ?: 'image/png'));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, max-age=3600');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    /**
     * Permanent dynamic destination URL (/q/QR001) — redirects live to assigned business review page.
     */
    public function redirectDynamic(array $params): void
    {
        $code = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) ($params['code'] ?? '')));
        $qr = Database::fetch('SELECT * FROM qr_inventory WHERE UPPER(qr_code) = :c LIMIT 1', ['c' => $code]);
        if (!$qr) {
            Response::abort(404, "QR code {$code} was not found in the inventory.");
        }
        if ($qr['status'] === 'disabled') {
            Response::abort(403, "QR code {$qr['qr_code']} is currently disabled.");
        }
        if ($qr['status'] !== 'assigned' || empty($qr['assigned_business_id'])) {
            Response::abort(404, "QR code {$qr['qr_code']} has not been assigned to a business yet.");
        }

        $biz = Database::fetch('SELECT slug FROM businesses WHERE id = :id LIMIT 1', ['id' => (int) $qr['assigned_business_id']]);
        if (!$biz) {
            Response::abort(404, 'The business linked to this QR code no longer exists.');
        }

        Database::update('qr_inventory', [
            'scan_count' => ((int) $qr['scan_count']) + 1,
            'destination_slug' => $biz['slug'],
            'updated_at' => now(),
        ], 'id = :id', ['id' => $qr['id']]);

        Response::redirect('/r/' . $biz['slug'] . '?qr=' . urlencode($qr['qr_code']), 302);
    }
}
