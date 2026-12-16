<?php
/**
 * PHP 8.0 / XAMPP runtime bridge for Admin Panel (/admin*), Consignment Tracking,
 * Reviews submission, and Blog pages using the exact shared SQLite database & views.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function cpEnsurePdoSchema(PDO $db): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA journal_mode = WAL');
    $db->exec('PRAGMA busy_timeout = 3000');
    $db->exec('PRAGMA foreign_keys = ON');

    $alters = [
        'admin_profile' => ['role' => "ALTER TABLE admin_profile ADD COLUMN role TEXT DEFAULT 'admin'", 'last_login' => 'ALTER TABLE admin_profile ADD COLUMN last_login TEXT DEFAULT NULL'],
        'bookings'      => ['source_page' => "ALTER TABLE bookings ADD COLUMN source_page TEXT DEFAULT ''", 'notes' => "ALTER TABLE bookings ADD COLUMN notes TEXT DEFAULT ''"],
        'contacts'      => ['status' => "ALTER TABLE contacts ADD COLUMN status TEXT DEFAULT 'new'", 'notes' => "ALTER TABLE contacts ADD COLUMN notes TEXT DEFAULT ''", 'source_page' => "ALTER TABLE contacts ADD COLUMN source_page TEXT DEFAULT ''"],
    ];

    foreach ($alters as $table => $cols) {
        $existing = [];
        $rows = $db->query('PRAGMA table_info("' . $table . '")')->fetchAll();
        foreach ($rows as $r) {
            $existing[] = strtolower((string) ($r['name'] ?? ''));
        }
        foreach ($cols as $col => $sql) {
            if (!in_array(strtolower($col), $existing, true)) {
                $db->exec($sql);
            }
        }
    }
    $done = true;
}

if (!function_exists('cpBridgeSession')) {
    function cpBridgeSession()
    {
        static $obj = null;
        if ($obj === null) {
            $obj = new class {
                public function get(string $key)
                {
                    return $_SESSION[$key] ?? null;
                }
                public function set($key, $val = null): void
                {
                    if (is_array($key)) {
                        foreach ($key as $k => $v) {
                            $_SESSION[$k] = $v;
                        }
                    } else {
                        $_SESSION[$key] = $val;
                    }
                }
                public function remove($keys): void
                {
                    foreach ((array) $keys as $k) {
                        unset($_SESSION[$k]);
                    }
                }
                public function setFlashdata(string $key, string $val): void
                {
                    $_SESSION['__flash'][$key] = $val;
                }
                public function getFlashdata(string $key)
                {
                    if (!isset($_SESSION['__flash'][$key])) {
                        return null;
                    }
                    $val = $_SESSION['__flash'][$key];
                    if (!isset($_SESSION['__flash_read'])) {
                        $_SESSION['__flash_read'] = [];
                    }
                    $_SESSION['__flash_read'][] = $key;
                    return $val;
                }
                public function regenerate(bool $destroy = false): void
                {
                    @session_regenerate_id($destroy);
                }
                public function destroy(): void
                {
                    @session_destroy();
                    $_SESSION = [];
                }
            };
        }
        return $obj;
    }
}

if (!function_exists('session')) {
    function session()
    {
        return cpBridgeSession();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        if (empty($_SESSION['__cp_csrf'])) {
            $_SESSION['__cp_csrf'] = bin2hex(random_bytes(16));
        }
        return '<input type="hidden" name="csrf_test_name" value="' . esc($_SESSION['__cp_csrf']) . '">';
    }
}

function cpVerifyBridgeCsrf(): void
{
    $token = (string) ($_POST['csrf_test_name'] ?? '');
    if (empty($_SESSION['__cp_csrf']) || !hash_equals((string) $_SESSION['__cp_csrf'], $token)) {
        cpBridgeSession()->setFlashdata('error', 'Security token mismatch. Please try again.');
        header('Location: ' . admin_url());
        exit;
    }
}

function cpFlushFlash(): void
{
    if (!empty($_SESSION['__flash_read'])) {
        foreach (array_unique($_SESSION['__flash_read']) as $k) {
            unset($_SESSION['__flash'][$k]);
        }
        unset($_SESSION['__flash_read']);
    }
}

function cpBridgeWriteLog(PDO $db, string $title, $payload): void
{
    $stmt = $db->prepare('INSERT INTO logs (user, date, time, data_title, data, timestamp) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        (string) ($_SESSION['admin_username'] ?? 'admin'),
        date('Y-m-d'),
        date('H:i:s'),
        $title,
        is_string($payload) ? $payload : json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        date('Y-m-d H:i:s'),
    ]);
}

function cpRequireAdminAuth(): void
{
    if (empty($_SESSION['admin_logged_in']) || empty($_SESSION['admin_username'])) {
        header('Location: ' . admin_url());
        exit;
    }
}

function cpRenderAdminPage(PDO $db, array $comp, string $viewName, array $data = []): void
{
    $countWhere = static function (string $table, string $where = '') use ($db): int {
        $sql = 'SELECT COUNT(*) FROM "' . $table . '"' . ($where !== '' ? ' WHERE ' . $where : '');
        return (int) $db->query($sql)->fetchColumn();
    };

    $badges = [
        'newBookings' => $countWhere('bookings', "status = 'not_converted'"),
        'newContacts' => $countWhere('contacts', "status = 'new'"),
    ];

    $GLOBALS['__cp_view_data'] = array_merge($GLOBALS['__cp_view_data'], $comp, [
        'comp'          => $comp,
        'adminName'     => (string) ($_SESSION['admin_name'] ?? 'Administrator'),
        'adminUsername' => (string) ($_SESSION['admin_username'] ?? 'admin'),
        'badges'        => $badges,
        'activeNav'     => $data['activeNav'] ?? 'dashboard',
        'pageTitle'     => $data['pageTitle'] ?? 'Admin Panel',
        'contentView'   => 'Modules\Admin\Views\\' . $viewName,
    ], $data);

    echo view('Modules\Admin\Views\layout');
    cpFlushFlash();
    exit;
}

function cpHandleAdminRoute(string $relPath, array $comp): void
{
    $db = cpBridgeDb();
    if (!$db) {
        http_response_code(500);
        echo 'Database unavailable.';
        exit;
    }
    cpEnsurePdoSchema($db);

    $adminSub = trim((string) preg_replace('#^admin(?:\.php)?/?#i', '', $relPath), '/');
    $parts = $adminSub !== '' ? explode('/', $adminSub) : [];
    $seg1 = strtolower($parts[0] ?? 'login');
    $seg2 = strtolower($parts[1] ?? '');
    $seg3 = $parts[2] ?? '';
    $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($seg1 === 'logout' || ($seg1 === 'login' && $seg2 === 'logout')) {
        cpBridgeSession()->destroy();
        header('Location: ' . admin_url());
        exit;
    }

    if ($seg1 === '' || ($seg1 === 'login' && $seg2 === '')) {
        if (!empty($_SESSION['admin_logged_in']) && !empty($_SESSION['admin_username'])) {
            $seg1 = 'dashboard';
        } else {
            $GLOBALS['__cp_view_data'] = array_merge($GLOBALS['__cp_view_data'], [
                'comp'      => $comp,
                'company3'  => $comp['company3'] ?? 'Certified Packers and Movers',
                'pageTitle' => 'Admin Sign In',
            ]);
            echo view('Modules\Admin\Views\login');
            cpFlushFlash();
            exit;
        }
    }

    if ($seg1 === 'login' && $seg2 === 'check' && $method === 'POST') {
        cpVerifyBridgeCsrf();
        $username = trim((string) ($_POST['username'] ?? ($_POST['user'] ?? '')));
        $password = (string) ($_POST['password'] ?? ($_POST['pass'] ?? ''));

        $stmt = $db->prepare('SELECT * FROM admin_profile WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        $ok = false;
        $rehash = false;
        if ($user) {
            $hash = (string) ($user['password'] ?? '');
            if (password_verify($password, $hash)) {
                $ok = true;
                $rehash = password_needs_rehash($hash, PASSWORD_DEFAULT);
            } elseif (strlen($hash) === 32 && ctype_xdigit($hash) && hash_equals(strtolower($hash), md5($password))) {
                $ok = true;
                $rehash = true;
            }
        }
        if (!$ok) {
            cpBridgeSession()->setFlashdata('error', 'Invalid username or password.');
            header('Location: ' . admin_url());
            exit;
        }
        if ($rehash) {
            $uStmt = $db->prepare('UPDATE admin_profile SET password = ?, last_login = ? WHERE id = ?');
            $uStmt->execute([password_hash($password, PASSWORD_DEFAULT), date('Y-m-d H:i:s'), $user['id']]);
        } else {
            $uStmt = $db->prepare('UPDATE admin_profile SET last_login = ? WHERE id = ?');
            $uStmt->execute([date('Y-m-d H:i:s'), $user['id']]);
        }
        cpBridgeSession()->regenerate(true);
        cpBridgeSession()->set([
            'admin_logged_in' => true,
            'admin_user_id'   => (int) $user['id'],
            'admin_name'      => (string) ($user['name'] ?: 'Administrator'),
            'admin_username'  => (string) $user['username'],
            'username'        => (string) $user['username'],
        ]);
        header('Location: ' . admin_url());
        exit;
    }

    cpRequireAdminAuth();

    if ($seg1 === 'dashboard' || $seg1 === 'app') {
        $stats = [
            'bookings_total'     => (int) $db->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
            'bookings_new'       => (int) $db->query("SELECT COUNT(*) FROM bookings WHERE status = 'not_converted'")->fetchColumn(),
            'bookings_converted' => (int) $db->query("SELECT COUNT(*) FROM bookings WHERE status = 'converted'")->fetchColumn(),
            'contacts_total'     => (int) $db->query('SELECT COUNT(*) FROM contacts')->fetchColumn(),
            'contacts_new'       => (int) $db->query("SELECT COUNT(*) FROM contacts WHERE status = 'new'")->fetchColumn(),
            'shipments_total'    => (int) $db->query('SELECT COUNT(*) FROM ship_main')->fetchColumn(),
        ];
        cpRenderAdminPage($db, $comp, 'dashboard', [
            'activeNav'      => 'dashboard',
            'pageTitle'      => 'Dashboard Overview',
            'stats'          => $stats,
            'recentBookings' => $db->query('SELECT * FROM bookings ORDER BY timestamp DESC, id DESC LIMIT 6')->fetchAll(),
        ]);
    }

    if ($seg1 === 'bookings') {
        if ($seg2 === 'update' && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $id = (int) ($_POST['id'] ?? 0);
            $status = trim((string) ($_POST['status'] ?? 'not_converted'));
            if ($id > 0 && in_array($status, ['not_converted', 'contacted', 'converted', 'dropped'], true)) {
                $stmt = $db->prepare('UPDATE bookings SET status = ?, drop_reason = ?, notes = ? WHERE id = ?');
                $stmt->execute([$status, trim((string) ($_POST['drop_reason'] ?? '')), trim((string) ($_POST['notes'] ?? '')), $id]);
                cpBridgeWriteLog($db, 'Booking Updated', ['id' => $id, 'status' => $status]);
                cpBridgeSession()->setFlashdata('success', "Booking #{$id} updated.");
            }
            header('Location: ' . admin_url('bookings'));
            exit;
        }
        if ($seg2 === 'convert' && (int) $seg3 > 0 && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $id = (int) $seg3;
            $stmt = $db->prepare('SELECT * FROM bookings WHERE id = ?');
            $stmt->execute([$id]);
            $b = $stmt->fetch();
            if ($b) {
                $code = 'CPM-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(md5((string) time()), 0, 3));
                $lr = 'LR-' . date('ym') . '-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
                $ins = $db->prepare('INSERT INTO ship_main (gr_no, tracking_id, lr_no, c_name, ship_from, ship_to, ship_type, date, ex_del_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $ins->execute([
                    $code, $code, $lr, $b['name'] ?? '', $b['mfrom'] ?? '', $b['mto'] ?? '',
                    !empty($b['category']) ? $b['category'] : 'Household Shifting',
                    !empty($b['date']) ? $b['date'] : date('Y-m-d'),
                    date('Y-m-d', strtotime('+4 days')),
                ]);
                $shipId = (int) $db->lastInsertId();
                $tr = $db->prepare('INSERT INTO ship_tracking (sh_id, type, date, time, place, remarks) VALUES (?, ?, ?, ?, ?, ?)');
                $tr->execute([$shipId, '1', date('Y-m-d'), date('h:i A'), !empty($b['mfrom']) ? $b['mfrom'] : 'Origin Branch', 'Booking confirmed and scheduled for packing & pickup.']);
                $db->prepare("UPDATE bookings SET status = 'converted' WHERE id = ?")->execute([$id]);
                cpBridgeWriteLog($db, 'Booking Converted to Shipment', ['booking_id' => $id, 'ship_id' => $shipId, 'tracking_id' => $code]);
                cpBridgeSession()->setFlashdata('success', "Converted booking #{$id} to shipment {$code}.");
            }
            header('Location: ' . admin_url('shipments'));
            exit;
        }
        if ($seg2 === 'delete' && (int) $seg3 > 0 && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $db->prepare('DELETE FROM bookings WHERE id = ?')->execute([(int) $seg3]);
            cpBridgeWriteLog($db, 'Booking Deleted', ['id' => (int) $seg3]);
            cpBridgeSession()->setFlashdata('success', 'Booking deleted.');
            header('Location: ' . admin_url('bookings'));
            exit;
        }
        if ($seg2 === 'export') {
            $rows = $db->query('SELECT * FROM bookings ORDER BY id DESC')->fetchAll();
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="bookings-' . date('Ymd') . '.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Date Created', 'Name', 'Phone', 'Email', 'From', 'To', 'Service', 'Moving Date', 'Status', 'Notes']);
            foreach ($rows as $r) {
                fputcsv($out, [$r['id'], $r['timestamp'] ?? '', $r['name'] ?? '', $r['phone'] ?? '', $r['email'] ?? '', $r['mfrom'] ?? '', $r['mto'] ?? '', $r['category'] ?? '', $r['date'] ?? '', $r['status'] ?? '', $r['msg'] ?? '']);
            }
            fclose($out);
            exit;
        }

        $q = trim((string) ($_GET['q'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $range = trim((string) ($_GET['range'] ?? ''));
        $where = [];
        $params = [];
        if ($status !== '') {
            $where[] = 'status = ?';
            $params[] = $status;
        }
        if ($range === 'today') {
            $where[] = 'substr(timestamp, 1, 10) = ?';
            $params[] = date('Y-m-d');
        } elseif ($range === 'month') {
            $where[] = 'substr(timestamp, 1, 7) = ?';
            $params[] = date('Y-m');
        }
        if ($q !== '') {
            $where[] = '(name LIKE ? OR phone LIKE ? OR email LIKE ? OR mfrom LIKE ? OR mto LIKE ? OR category LIKE ?)';
            $like = '%' . $q . '%';
            array_push($params, $like, $like, $like, $like, $like, $like);
        }
        $sql = 'SELECT * FROM bookings' . (!empty($where) ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY timestamp DESC, id DESC LIMIT 200';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        cpRenderAdminPage($db, $comp, 'bookings', [
            'activeNav' => 'bookings',
            'pageTitle' => 'Bookings & Quote Leads',
            'bookings'  => $stmt->fetchAll(),
            'q'         => $q,
            'status'    => $status,
            'range'     => $range,
        ]);
    }

    if ($seg1 === 'contacts') {
        if ($seg2 === 'update' && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $id = (int) ($_POST['id'] ?? 0);
            $st = trim((string) ($_POST['status'] ?? 'new'));
            if ($id > 0 && in_array($st, ['new', 'replied', 'closed'], true)) {
                $db->prepare('UPDATE contacts SET status = ?, notes = ? WHERE id = ?')->execute([$st, trim((string) ($_POST['notes'] ?? '')), $id]);
                cpBridgeWriteLog($db, 'Contact Updated', ['id' => $id, 'status' => $st]);
                cpBridgeSession()->setFlashdata('success', "Contact enquiry #{$id} updated.");
            }
            header('Location: ' . admin_url('contacts'));
            exit;
        }
        if ($seg2 === 'delete' && (int) $seg3 > 0 && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $db->prepare('DELETE FROM contacts WHERE id = ?')->execute([(int) $seg3]);
            cpBridgeWriteLog($db, 'Contact Deleted', ['id' => (int) $seg3]);
            cpBridgeSession()->setFlashdata('success', "Contact #" . (int) $seg3 . " removed.");
            header('Location: ' . admin_url('contacts'));
            exit;
        }
        cpRenderAdminPage($db, $comp, 'contacts', [
            'activeNav' => 'contacts',
            'pageTitle' => 'Contact Enquiries',
            'contacts'  => $db->query('SELECT * FROM contacts ORDER BY timestamp DESC, id DESC LIMIT 200')->fetchAll(),
        ]);
    }

    if ($seg1 === 'shipments') {
        if ($seg2 === 'save' && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $trId = trim((string) ($_POST['tracking_id'] ?? ''));
            $lr = trim((string) ($_POST['lr_no'] ?? ''));
            $gr = trim((string) ($_POST['gr_no'] ?? ''));
            $stmt = $db->prepare('INSERT INTO ship_main (tracking_id, lr_no, gr_no, c_name, ship_from, ship_to, ship_type, driver_no, date, ex_del_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([
                $trId ?: ($lr ?: $gr), $lr ?: $trId, $gr ?: $trId,
                trim((string) ($_POST['c_name'] ?? '')), trim((string) ($_POST['ship_from'] ?? '')), trim((string) ($_POST['ship_to'] ?? '')),
                trim((string) ($_POST['ship_type'] ?? 'Household Shifting')), trim((string) ($_POST['driver_no'] ?? '')),
                trim((string) ($_POST['date'] ?? date('Y-m-d'))), trim((string) ($_POST['ex_del_date'] ?? '')),
            ]);
            cpBridgeSession()->setFlashdata('success', 'Shipment saved.');
            header('Location: ' . admin_url('shipments'));
            exit;
        }
        if ($seg2 === 'delete' && (int) $seg3 > 0 && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $db->prepare('DELETE FROM ship_tracking WHERE sh_id = ?')->execute([(int) $seg3]);
            $db->prepare('DELETE FROM ship_main WHERE id = ?')->execute([(int) $seg3]);
            cpBridgeSession()->setFlashdata('success', 'Shipment deleted.');
            header('Location: ' . admin_url('shipments'));
            exit;
        }
        if ($seg2 === 'checkpoint-add' && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $shId = (int) ($_POST['sh_id'] ?? 0);
            if ($shId > 0) {
                $cStmt = $db->prepare('SELECT COUNT(*) FROM ship_tracking WHERE sh_id = ?');
                $cStmt->execute([$shId]);
                $cnt = (int) $cStmt->fetchColumn();
                $db->prepare('INSERT INTO ship_tracking (sh_id, type, date, time, place, remarks) VALUES (?, ?, ?, ?, ?, ?)')->execute([
                    $shId, (string) ($cnt + 1), trim((string) ($_POST['date'] ?? date('Y-m-d'))),
                    trim((string) ($_POST['time'] ?? date('h:i A'))), trim((string) ($_POST['place'] ?? '')), trim((string) ($_POST['remarks'] ?? '')),
                ]);
                cpBridgeSession()->setFlashdata('success', 'Tracking update added.');
            }
            header('Location: ' . admin_url('shipments'));
            exit;
        }
        if ($seg2 === 'checkpoint-delete' && (int) $seg3 > 0 && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $db->prepare('DELETE FROM ship_tracking WHERE id = ?')->execute([(int) $seg3]);
            header('Location: ' . admin_url('shipments'));
            exit;
        }
        $shipments = $db->query('SELECT * FROM ship_main ORDER BY id DESC LIMIT 100')->fetchAll();
        $checkpoints = [];
        foreach ($db->query('SELECT * FROM ship_tracking ORDER BY id ASC')->fetchAll() as $cp) {
            $checkpoints[(int) $cp['sh_id']][] = $cp;
        }
        cpRenderAdminPage($db, $comp, 'shipments', [
            'activeNav'   => 'shipments',
            'pageTitle'   => 'Shipments & Tracking',
            'shipments'   => $shipments,
            'checkpoints' => $checkpoints,
        ]);
    }

    if ($seg1 === 'settings') {
        if ($seg2 === 'profile' && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $uid = (int) ($_SESSION['admin_user_id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $uname = trim((string) ($_POST['username'] ?? ''));
            if ($uid > 0 && $name !== '' && $uname !== '') {
                $db->prepare('UPDATE admin_profile SET name = ?, username = ? WHERE id = ?')->execute([$name, $uname, $uid]);
                $_SESSION['admin_name'] = $name;
                $_SESSION['admin_username'] = $uname;
                $_SESSION['username'] = $uname;
                cpBridgeSession()->setFlashdata('success', 'Profile updated.');
            }
            header('Location: ' . admin_url('settings'));
            exit;
        }
        if ($seg2 === 'password' && $method === 'POST') {
            cpVerifyBridgeCsrf();
            $uid = (int) ($_SESSION['admin_user_id'] ?? 0);
            $curr = (string) ($_POST['current_password'] ?? '');
            $next = (string) ($_POST['new_password'] ?? '');
            $conf = (string) ($_POST['confirm_password'] ?? '');
            $stmt = $db->prepare('SELECT * FROM admin_profile WHERE id = ?');
            $stmt->execute([$uid]);
            $u = $stmt->fetch();
            $ok = $u && (password_verify($curr, $u['password']) || (strlen($u['password']) === 32 && hash_equals(strtolower($u['password']), md5($curr))));
            if (!$ok || strlen($next) < 6 || $next !== $conf) {
                cpBridgeSession()->setFlashdata('error', 'Check your current password and make sure new passwords match (min 6 chars).');
            } else {
                $db->prepare('UPDATE admin_profile SET password = ? WHERE id = ?')->execute([password_hash($next, PASSWORD_DEFAULT), $uid]);
                cpBridgeSession()->setFlashdata('success', 'Password updated securely.');
            }
            header('Location: ' . admin_url('settings'));
            exit;
        }
        cpRenderAdminPage($db, $comp, 'settings', [
            'activeNav' => 'settings',
            'pageTitle' => 'Account Settings',
        ]);
    }

    if ($seg1 === 'logs') {
        cpRenderAdminPage($db, $comp, 'logs', [
            'activeNav' => 'logs',
            'pageTitle' => 'Activity Audit Logs',
            'logs'      => $db->query('SELECT * FROM logs ORDER BY auto_id DESC LIMIT 150')->fetchAll(),
        ]);
    }

    header('Location: ' . admin_url());
    exit;
}
