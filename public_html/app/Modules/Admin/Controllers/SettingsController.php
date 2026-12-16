<?php

namespace Modules\Admin\Controllers;

class SettingsController extends AdminBaseController
{
    public function index(): string
    {
        return $this->renderAdmin('settings', [
            'activeNav' => 'settings',
            'pageTitle' => 'Account Settings',
        ]);
    }

    public function updateProfile()
    {
        $userId   = (int) session()->get('admin_user_id');
        $name     = trim((string) $this->request->getPost('name'));
        $username = trim((string) $this->request->getPost('username'));

        if ($name === '' || $username === '') {
            session()->setFlashdata('error', 'Name and username cannot be empty.');
            return redirect()->to(admin_url('settings'));
        }

        $conflict = $this->db->table('admin_profile')
            ->where('username', $username)
            ->where('id !=', $userId)
            ->countAllResults();

        if ($conflict > 0) {
            session()->setFlashdata('error', 'Username already in use.');
            return redirect()->to(admin_url('settings'));
        }

        $this->db->table('admin_profile')->where('id', $userId)->update([
            'name'     => $name,
            'username' => $username,
        ]);

        session()->set([
            'admin_name'     => $name,
            'admin_username' => $username,
            'username'       => $username,
        ]);

        $this->writeLog('Admin Profile Updated', ['user_id' => $userId, 'username' => $username]);
        session()->setFlashdata('success', 'Profile updated.');
        return redirect()->to(admin_url('settings'));
    }

    public function updatePassword()
    {
        $userId  = (int) session()->get('admin_user_id');
        $current = (string) $this->request->getPost('current_password');
        $next    = (string) $this->request->getPost('new_password');
        $confirm = (string) $this->request->getPost('confirm_password');

        if (strlen($next) < 6 || $next !== $confirm) {
            session()->setFlashdata('error', 'New password must be at least 6 characters and match confirmation.');
            return redirect()->to(admin_url('settings'));
        }

        $user = $this->db->table('admin_profile')->where('id', $userId)->get()->getRowArray();
        if (!$user) {
            session()->setFlashdata('error', 'Account record not found.');
            return redirect()->to(admin_url('settings'));
        }

        $stored = (string) ($user['password'] ?? '');
        $valid = password_verify($current, $stored)
            || (strlen($stored) === 32 && ctype_xdigit($stored) && hash_equals(strtolower($stored), md5($current)));

        if (!$valid) {
            session()->setFlashdata('error', 'Current password is incorrect.');
            return redirect()->to(admin_url('settings'));
        }

        $this->db->table('admin_profile')->where('id', $userId)->update([
            'password' => password_hash($next, PASSWORD_DEFAULT),
        ]);

        $this->writeLog('Admin Password Changed', ['user_id' => $userId]);
        session()->setFlashdata('success', 'Password changed securely.');
        return redirect()->to(admin_url('settings'));
    }

    public function logs(): string
    {
        $logs = $this->db ? $this->db->table('logs')->orderBy('auto_id', 'DESC')->limit(150)->get()->getResultArray() : [];
        return $this->renderAdmin('logs', [
            'activeNav' => 'logs',
            'pageTitle' => 'Activity Audit Logs',
            'logs'      => $logs,
        ]);
    }
}
