<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;

/**
 * Ensures writable/database.sqlite has WAL enabled, missing operational tables/columns
 * created idempotently, and helpful indexes for forms and the Admin Panel.
 */
class SqliteSchema
{
    private static bool $ensured = false;

    public static function ensure(?BaseConnection $db = null, bool $force = false): void
    {
        if (self::$ensured && !$force) {
            return;
        }

        if ($db === null) {
            try {
                $db = \Config\Database::connect();
            } catch (\Throwable $e) {
                return;
            }
        }

        if ($db->DBDriver !== 'SQLite3') {
            self::$ensured = true;
            return;
        }

        try {
            $db->query('PRAGMA journal_mode = WAL');
            $db->query('PRAGMA busy_timeout = 3000');
            $db->query('PRAGMA foreign_keys = ON');

            self::createMissingTables($db);
            self::ensureColumns($db);
            self::ensureIndexes($db);
            self::$ensured = true;
        } catch (\Throwable $e) {
            log_message('error', 'SqliteSchema::ensure failed: ' . $e->getMessage());
        }
    }

    private static function createMissingTables(BaseConnection $db): void
    {
        $statements = [
            "CREATE TABLE IF NOT EXISTS admin_profile (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                username TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                adwords TEXT DEFAULT NULL,
                role TEXT DEFAULT 'admin',
                last_login TEXT DEFAULT NULL,
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS bookings (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT DEFAULT '',
                phone TEXT NOT NULL,
                msg TEXT DEFAULT '',
                status TEXT NOT NULL DEFAULT 'not_converted',
                drop_reason TEXT DEFAULT '',
                mfrom TEXT DEFAULT '',
                mto TEXT DEFAULT '',
                category TEXT DEFAULT '',
                date TEXT DEFAULT '',
                transportation TEXT DEFAULT '',
                configuration TEXT DEFAULT '',
                mtype TEXT DEFAULT '',
                item_type TEXT DEFAULT '',
                country_name TEXT DEFAULT '',
                source_page TEXT DEFAULT '',
                notes TEXT DEFAULT '',
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS contacts (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT DEFAULT '',
                phone TEXT NOT NULL,
                message TEXT DEFAULT '',
                country_name TEXT DEFAULT '',
                status TEXT NOT NULL DEFAULT 'new',
                notes TEXT DEFAULT '',
                source_page TEXT DEFAULT '',
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS faq (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT DEFAULT '',
                phone TEXT DEFAULT '',
                email TEXT DEFAULT '',
                question TEXT DEFAULT '',
                answer TEXT DEFAULT '',
                status TEXT NOT NULL DEFAULT 'new',
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS newsletter (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                email TEXT NOT NULL,
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS reviews (
                r_id INTEGER PRIMARY KEY AUTOINCREMENT,
                b_id INTEGER DEFAULT 0,
                name TEXT NOT NULL,
                email TEXT NOT NULL,
                r_title TEXT DEFAULT '',
                r_desc TEXT NOT NULL,
                r_img TEXT DEFAULT '',
                stars INTEGER NOT NULL DEFAULT 5,
                views INTEGER NOT NULL DEFAULT 0,
                status INTEGER NOT NULL DEFAULT 0,
                posted_date DATETIME DEFAULT CURRENT_TIMESTAMP,
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
                r_type TEXT DEFAULT 'Customer',
                admin_reply TEXT DEFAULT NULL,
                city TEXT DEFAULT NULL
            )",
            "CREATE TABLE IF NOT EXISTS ship_main (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                gr_no TEXT NOT NULL,
                c_name TEXT DEFAULT '',
                ship_from TEXT DEFAULT '',
                ship_to TEXT DEFAULT '',
                driver_no TEXT DEFAULT '',
                vendor_no TEXT DEFAULT '',
                date TEXT DEFAULT '',
                tracking_id TEXT DEFAULT '',
                lr_no TEXT DEFAULT '',
                ship_type TEXT DEFAULT 'Household Shifting',
                ex_del_date TEXT DEFAULT ''
            )",
            "CREATE TABLE IF NOT EXISTS ship_tracking (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                sh_id INTEGER NOT NULL,
                type TEXT DEFAULT '',
                date TEXT DEFAULT '',
                time TEXT DEFAULT '',
                place TEXT DEFAULT '',
                remarks TEXT DEFAULT ''
            )",
            "CREATE TABLE IF NOT EXISTS blog (
                b_id INTEGER PRIMARY KEY AUTOINCREMENT,
                views INTEGER NOT NULL DEFAULT 0,
                author TEXT DEFAULT 'Admin',
                main_title TEXT DEFAULT '',
                title TEXT NOT NULL,
                slug TEXT DEFAULT NULL,
                meta_title TEXT DEFAULT NULL,
                meta_desc TEXT DEFAULT NULL,
                time TEXT DEFAULT '',
                description TEXT NOT NULL,
                date TEXT DEFAULT '',
                tags TEXT DEFAULT '',
                image TEXT DEFAULT '',
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS city (
                b_id INTEGER PRIMARY KEY AUTOINCREMENT,
                state TEXT DEFAULT '',
                city TEXT NOT NULL,
                title TEXT DEFAULT '',
                content TEXT DEFAULT '',
                url TEXT DEFAULT '',
                seo_title TEXT DEFAULT '',
                seo_desc TEXT DEFAULT '',
                phone TEXT DEFAULT '',
                phone2 TEXT DEFAULT '',
                whatsapp TEXT DEFAULT '',
                name TEXT DEFAULT '',
                address TEXT DEFAULT '',
                image TEXT DEFAULT '',
                status INTEGER NOT NULL DEFAULT 1
            )",
            "CREATE TABLE IF NOT EXISTS album (
                album_id INTEGER PRIMARY KEY AUTOINCREMENT,
                title TEXT NOT NULL,
                status INTEGER NOT NULL DEFAULT 1,
                image TEXT DEFAULT NULL
            )",
            "CREATE TABLE IF NOT EXISTS gallery (
                auto_id INTEGER PRIMARY KEY AUTOINCREMENT,
                com_id INTEGER DEFAULT 0,
                title TEXT DEFAULT '',
                image TEXT DEFAULT '',
                album_id INTEGER DEFAULT 0,
                album_name TEXT DEFAULT '',
                status INTEGER DEFAULT 1
            )",
            "CREATE TABLE IF NOT EXISTS video_gallery (
                auto_id INTEGER PRIMARY KEY AUTOINCREMENT,
                com_id INTEGER DEFAULT 0,
                title TEXT DEFAULT '',
                video_url TEXT DEFAULT '',
                status INTEGER DEFAULT 1,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            )",
            "CREATE TABLE IF NOT EXISTS logs (
                auto_id INTEGER PRIMARY KEY AUTOINCREMENT,
                user TEXT NOT NULL,
                date TEXT NOT NULL,
                time TEXT NOT NULL,
                data_title TEXT NOT NULL,
                data TEXT NOT NULL,
                timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
            )",
        ];

        foreach ($statements as $sql) {
            $db->query($sql);
        }
    }

    private static function ensureColumns(BaseConnection $db): void
    {
        $migrations = [
            'admin_profile' => [
                'role'       => "ALTER TABLE admin_profile ADD COLUMN role TEXT DEFAULT 'admin'",
                'last_login' => "ALTER TABLE admin_profile ADD COLUMN last_login TEXT DEFAULT NULL",
            ],
            'bookings' => [
                'source_page' => "ALTER TABLE bookings ADD COLUMN source_page TEXT DEFAULT ''",
                'notes'       => "ALTER TABLE bookings ADD COLUMN notes TEXT DEFAULT ''",
            ],
            'contacts' => [
                'status'      => "ALTER TABLE contacts ADD COLUMN status TEXT DEFAULT 'new'",
                'notes'       => "ALTER TABLE contacts ADD COLUMN notes TEXT DEFAULT ''",
                'source_page' => "ALTER TABLE contacts ADD COLUMN source_page TEXT DEFAULT ''",
            ],
            'faq' => [
                'status'    => "ALTER TABLE faq ADD COLUMN status TEXT DEFAULT 'new'",
                'answer'    => "ALTER TABLE faq ADD COLUMN answer TEXT DEFAULT ''",
                'timestamp' => "ALTER TABLE faq ADD COLUMN timestamp DATETIME DEFAULT NULL",
            ],
        ];

        foreach ($migrations as $table => $cols) {
            $existing = [];
            $rows = $db->query('PRAGMA table_info("' . $table . '")')->getResultArray();
            foreach ($rows as $row) {
                $existing[] = strtolower((string) ($row['name'] ?? ''));
            }
            foreach ($cols as $colName => $alterSql) {
                if (!in_array(strtolower($colName), $existing, true)) {
                    $db->query($alterSql);
                }
            }
        }
    }

    private static function ensureIndexes(BaseConnection $db): void
    {
        $indexes = [
            'CREATE INDEX IF NOT EXISTS idx_bookings_status_ts ON bookings (status, timestamp)',
            'CREATE INDEX IF NOT EXISTS idx_contacts_status_ts ON contacts (status, timestamp)',
            'CREATE INDEX IF NOT EXISTS idx_ship_tracking_sh_id ON ship_tracking (sh_id)',
            'CREATE INDEX IF NOT EXISTS idx_ship_main_refs ON ship_main (tracking_id, lr_no, gr_no)',
            'CREATE INDEX IF NOT EXISTS idx_reviews_status ON reviews (status, posted_date)',
        ];

        foreach ($indexes as $sql) {
            $db->query($sql);
        }
    }
}
