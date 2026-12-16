<?php

namespace App\Commands;

use App\Libraries\SqliteSchema;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Ensures the SQLite schema is initialized and sets/updates an admin password hash.
 */
class AdminReset extends BaseCommand
{
    protected $group       = 'Admin';
    protected $name        = 'admin:reset';
    protected $description = 'Ensure SQLite schema and create or reset an admin login account.';
    protected $usage       = 'admin:reset [username] [password] [name]';

    public function run(array $params)
    {
        $username = trim((string) ($params[0] ?? 'admin'));
        $password = (string) ($params[1] ?? '');
        $name     = trim((string) ($params[2] ?? 'Administrator'));

        if ($password === '' || strlen($password) < 6) {
            CLI::error('Provide a password of at least 6 characters: php spark admin:reset admin MyStrongPass123');
            return;
        }

        $db = \Config\Database::connect();
        SqliteSchema::ensure($db, true);

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $existing = $db->table('admin_profile')->where('username', $username)->get()->getRowArray();

        if ($existing) {
            $db->table('admin_profile')->where('id', $existing['id'])->update([
                'name'     => $name !== '' ? $name : $existing['name'],
                'password' => $hash,
            ]);
            CLI::write("Updated password for admin user '{$username}' in writable/database.sqlite.", 'green');
            return;
        }

        $db->table('admin_profile')->insert([
            'name'     => $name,
            'username' => $username,
            'password' => $hash,
            'role'     => 'admin',
        ]);
        CLI::write("Created admin user '{$username}' in writable/database.sqlite.", 'green');
    }
}
