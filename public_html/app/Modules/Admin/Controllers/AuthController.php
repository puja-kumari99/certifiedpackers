<?php

namespace Modules\Admin\Controllers;

use App\Controllers\BaseController;
use App\Libraries\SqliteSchema;

class AuthController extends BaseController
{
    public function login()
    {
        $session = session();
        if ($session->get('admin_logged_in') && $session->get('admin_username')) {
            $dash = new DashboardController();
            $dash->initController($this->request, $this->response, $this->logger);
            return $dash->index();
        }

        if ($this->db !== null) {
            SqliteSchema::ensure($this->db);
        }

        return view('Modules\Admin\Views\login', [
            'comp'      => $this->comp,
            'company3'  => $this->comp['company3'] ?? 'Certified Packers and Movers',
            'pageTitle' => 'Admin Sign In',
        ]);
    }

    public function check()
    {
        if ($this->db !== null) {
            SqliteSchema::ensure($this->db);
        }

        $username = trim((string) $this->request->getPost('username'));
        if ($username === '') {
            $username = trim((string) $this->request->getPost('user'));
        }
        $password = (string) ($this->request->getPost('password') ?: $this->request->getPost('pass'));

        if ($username === '' || $password === '') {
            session()->setFlashdata('error', 'Enter both username and password.');
            return redirect()->to(admin_url());
        }

        if ($this->db === null) {
            session()->setFlashdata('error', 'Database connection unavailable.');
            return redirect()->to(admin_url());
        }

        $user = $this->db->table('admin_profile')
            ->where('username', $username)
            ->get()
            ->getRowArray();

        $authenticated = false;
        $needsRehash   = false;

        if ($user) {
            $storedHash = (string) ($user['password'] ?? '');
            if (password_verify($password, $storedHash)) {
                $authenticated = true;
                $needsRehash   = password_needs_rehash($storedHash, PASSWORD_DEFAULT);
            } elseif (strlen($storedHash) === 32 && ctype_xdigit($storedHash) && hash_equals(strtolower($storedHash), md5($password))) {
                $authenticated = true;
                $needsRehash   = true;
            }
        }

        if (!$authenticated) {
            session()->setFlashdata('error', 'Invalid username or password.');
            return redirect()->to(admin_url());
        }

        $updates = ['last_login' => date('Y-m-d H:i:s')];
        if ($needsRehash) {
            $updates['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        $this->db->table('admin_profile')->where('id', $user['id'])->update($updates);

        $session = session();
        $session->regenerate(true);
        $session->set([
            'admin_logged_in' => true,
            'admin_user_id'   => (int) $user['id'],
            'admin_name'      => (string) ($user['name'] ?: 'Administrator'),
            'admin_username'  => (string) $user['username'],
            'username'        => (string) $user['username'],
        ]);

        return redirect()->to(admin_url());
    }

    public function logout()
    {
        $session = session();
        $session->remove(['admin_logged_in', 'admin_user_id', 'admin_name', 'admin_username', 'username']);
        $session->destroy();
        return redirect()->to(admin_url());
    }
}
