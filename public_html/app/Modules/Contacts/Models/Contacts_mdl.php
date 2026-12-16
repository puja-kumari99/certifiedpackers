<?php

namespace Modules\Contacts\Models;

use App\Libraries\SqliteSchema;
use CodeIgniter\Model;

class Contacts_mdl extends Model
{
    private array $comp;

    public function __construct()
    {
        parent::__construct();
        $site = config('Site');
        $this->comp = ($site && method_exists($site, 'getComp')) ? $site->getComp() : [];
    }

    private function recipientEmail(): string
    {
        return !empty($this->comp['mail']) ? (string) $this->comp['mail'] : 'info@certifiedpackermover.com';
    }

    private function supportEmail(): string
    {
        return !empty($this->comp['supportmail']) ? (string) $this->comp['supportmail'] : 'info@certifiedpackermover.com';
    }

    private function companyDomain(): string
    {
        return !empty($this->comp['companydomain']) ? (string) $this->comp['companydomain'] : 'certifiedpackermover.com';
    }

    private function companyName(): string
    {
        return !empty($this->comp['company3']) ? (string) $this->comp['company3'] : 'Certified Packers and Movers';
    }

    private function sendMailSafe(string $to, string $subject, string $body, string $replyTo = '', string $fromName = ''): void
    {
        try {
            $email = service('email');
            $email->clear();
            $email->setMailType('html');
            $email->setTo($to);
            $email->setFrom($this->supportEmail(), $fromName !== '' ? $fromName : $this->companyName());
            if ($replyTo !== '') {
                $email->setReplyTo($replyTo);
            }
            $email->setSubject($subject);
            $email->setMessage($body);
            @$email->send();
        } catch (\Throwable $e) {
            log_message('debug', 'Email send skipped: ' . $e->getMessage());
        }
    }

    private function insertRecord(string $table, array $row): bool
    {
        try {
            if ($this->db === null) {
                $this->db = \Config\Database::connect();
            }
            SqliteSchema::ensure($this->db);
            return (bool) $this->db->table($table)->insert($row);
        } catch (\Throwable $e) {
            log_message('error', "Insert failed for {$table}: " . $e->getMessage());
            return false;
        }
    }

    public function bookings(): bool
    {
        $request = service('request');
        $name        = trim((string) $request->getPost('name'));
        $email       = trim((string) $request->getPost('email'));
        $phone       = trim((string) $request->getPost('phone'));
        $mfrom       = trim((string) $request->getPost('mfrom'));
        $mto         = trim((string) $request->getPost('mto'));
        $movingDate  = trim((string) $request->getPost('moving_date'));
        $serviceType = trim((string) $request->getPost('service_type'));
        $sourcePage  = trim((string) ($request->getPost('source_page') ?: $request->getHeaderLine('Referer')));
        $msg         = trim((string) $request->getPost('message'));
        if ($msg === '') {
            $msg = trim((string) $request->getPost('msg'));
        }

        $saved = $this->insertRecord('bookings', [
            'name'        => $name,
            'email'       => $email,
            'phone'       => $phone,
            'mfrom'       => $mfrom,
            'mto'         => $mto,
            'date'        => $movingDate,
            'category'    => $serviceType,
            'msg'         => $msg,
            'status'      => 'not_converted',
            'source_page' => substr($sourcePage, 0, 200),
            'timestamp'   => date('Y-m-d H:i:s'),
        ]);

        if (!$saved) {
            return false;
        }

        $adminMessage = '<div><h3>New Booking Enquiry</h3>'
            . '<p><strong>Name:</strong> ' . esc($name) . '</p>'
            . '<p><strong>From:</strong> ' . esc($mfrom) . '</p>'
            . '<p><strong>To:</strong> ' . esc($mto) . '</p>'
            . '<p><strong>Service:</strong> ' . esc($serviceType) . '</p>'
            . '<p><strong>Date:</strong> ' . esc($movingDate) . '</p>'
            . '<p><strong>Phone:</strong> <a href="tel:' . esc($phone) . '">' . esc($phone) . '</a></p>'
            . '<p><strong>Email:</strong> ' . esc($email) . '</p>'
            . '<p><strong>Details:</strong> ' . esc($msg) . '</p></div>';

        $this->sendMailSafe(
            $this->recipientEmail(),
            'New Booking Enquiry Received - ' . $this->companyDomain(),
            $adminMessage,
            $email
        );

        if ($email !== '') {
            $company     = $this->companyName();
            $phoneText   = (string) ($this->comp['phone'] ?? '+91 8882753090');
            $phoneHref   = (string) ($this->comp['phonehtml'] ?? 'tel:+918882753090');
            $supportMail = $this->supportEmail();
            $clientMessage = '<div><p>Dear <strong>' . esc($name) . '</strong>,</p>'
                . '<p>Thank you for reaching out to ' . esc($company) . ' regarding your relocation from <strong>' . esc($mfrom) . '</strong> to <strong>' . esc($mto) . '</strong>. We have received your inquiry and our team will contact you shortly.</p>'
                . '<p>Best regards,<br>' . esc($company) . '</p>'
                . '<p><strong>Email:</strong> ' . esc($supportMail) . '<br><strong>Phone:</strong> <a href="' . esc($phoneHref) . '">' . esc($phoneText) . '</a></p></div>';

            $this->sendMailSafe(
                $email,
                'Thank You for Your Booking Inquiry - ' . $company,
                $clientMessage,
                '',
                $company
            );
        }

        return true;
    }

    public function contact(): bool
    {
        $request    = service('request');
        $name       = trim((string) $request->getPost('name'));
        $email      = trim((string) $request->getPost('email'));
        $phone      = trim((string) $request->getPost('phone'));
        $msg        = trim((string) $request->getPost('message'));
        $sourcePage = trim((string) ($request->getPost('source_page') ?: $request->getHeaderLine('Referer')));

        $saved = $this->insertRecord('contacts', [
            'name'        => $name,
            'phone'       => $phone,
            'message'     => $msg,
            'email'       => $email,
            'status'      => 'new',
            'source_page' => substr($sourcePage, 0, 200),
            'timestamp'   => date('Y-m-d H:i:s'),
        ]);

        if (!$saved) {
            return false;
        }

        $adminMessage = '<div><h3>New Contact Enquiry</h3>'
            . '<p><strong>Name:</strong> ' . esc($name) . '</p>'
            . '<p><strong>Phone:</strong> <a href="tel:' . esc($phone) . '">' . esc($phone) . '</a></p>'
            . '<p><strong>Email:</strong> ' . esc($email) . '</p>'
            . '<p><strong>Query:</strong> ' . esc($msg) . '</p></div>';

        $this->sendMailSafe(
            $this->recipientEmail(),
            'New Contacts Enquiry Received - ' . $this->companyDomain(),
            $adminMessage,
            $email
        );

        return true;
    }

    public function faq(): bool
    {
        $request  = service('request');
        $name     = trim((string) $request->getPost('name'));
        $phone    = trim((string) $request->getPost('phone'));
        $email    = trim((string) $request->getPost('email'));
        $question = trim((string) $request->getPost('question'));

        return $this->insertRecord('faq', [
            'name'      => $name,
            'phone'     => $phone,
            'email'     => $email,
            'question'  => $question,
            'status'    => 'new',
            'timestamp' => date('Y-m-d H:i:s'),
        ]);
    }

    public function newsletter(): bool
    {
        $request = service('request');
        $email   = strtolower(trim((string) $request->getPost('email')));

        try {
            if ($this->db === null) {
                $this->db = \Config\Database::connect();
            }
            SqliteSchema::ensure($this->db);
            $exists = $this->db->table('newsletter')->where('email', $email)->countAllResults();
            if ($exists > 0) {
                return true;
            }
            return (bool) $this->db->table('newsletter')->insert([
                'email'     => $email,
                'timestamp' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Newsletter insert failed: ' . $e->getMessage());
            return false;
        }
    }
}
