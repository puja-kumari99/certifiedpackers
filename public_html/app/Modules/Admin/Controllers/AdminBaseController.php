<?php

namespace Modules\Admin\Controllers;

use App\Controllers\BaseController;
use App\Libraries\SqliteSchema;

abstract class AdminBaseController extends BaseController
{
    protected function renderAdmin(string $viewName, array $data = []): string
    {
        if ($this->db !== null) {
            SqliteSchema::ensure($this->db);
        }

        $session = session();
        $badges = [
            'newBookings' => $this->countWhere('bookings', ['status' => 'not_converted']),
            'newContacts' => $this->countWhere('contacts', ['status' => 'new']),
        ];

        $shared = array_merge($this->comp, [
            'comp'          => $this->comp,
            'adminName'     => (string) ($session->get('admin_name') ?: 'Administrator'),
            'adminUsername' => (string) ($session->get('admin_username') ?: 'admin'),
            'badges'        => $badges,
            'activeNav'     => $data['activeNav'] ?? 'dashboard',
            'pageTitle'     => $data['pageTitle'] ?? 'Admin Panel',
        ], $data);

        $shared['contentView'] = 'Modules\Admin\Views\\' . $viewName;
        return view('Modules\Admin\Views\layout', $shared);
    }

    protected function countWhere(string $table, array $where = []): int
    {
        if ($this->db === null) {
            return 0;
        }
        try {
            $builder = $this->db->table($table);
            if (!empty($where)) {
                $builder->where($where);
            }
            return (int) $builder->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected function writeLog(string $title, $payload): void
    {
        if ($this->db === null) {
            return;
        }
        try {
            $session = session();
            $this->db->table('logs')->insert([
                'user'       => (string) ($session->get('admin_username') ?: 'system'),
                'date'       => date('Y-m-d'),
                'time'       => date('H:i:s'),
                'data_title' => $title,
                'data'       => is_string($payload) ? $payload : json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'timestamp'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Admin writeLog failed: ' . $e->getMessage());
        }
    }
}
