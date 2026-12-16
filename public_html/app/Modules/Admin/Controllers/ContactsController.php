<?php

namespace Modules\Admin\Controllers;

class ContactsController extends AdminBaseController
{
    public function index(): string
    {
        $contacts = $this->db ? $this->db->table('contacts')->orderBy('timestamp', 'DESC')->orderBy('id', 'DESC')->limit(200)->get()->getResultArray() : [];

        return $this->renderAdmin('contacts', [
            'activeNav' => 'contacts',
            'pageTitle' => 'Contact Enquiries',
            'contacts'  => $contacts,
        ]);
    }

    public function updateContact()
    {
        $id     = (int) $this->request->getPost('id');
        $status = trim((string) $this->request->getPost('status'));
        $notes  = trim((string) $this->request->getPost('notes'));

        if ($id > 0 && in_array($status, ['new', 'replied', 'closed'], true)) {
            $this->db->table('contacts')->where('id', $id)->update([
                'status' => $status,
                'notes'  => $notes,
            ]);
            $this->writeLog('Contact Updated', ['id' => $id, 'status' => $status]);
            session()->setFlashdata('success', "Contact enquiry #{$id} updated.");
        }
        return redirect()->to(admin_url('contacts'));
    }

    public function deleteContact(int $id)
    {
        $row = $this->db->table('contacts')->where('id', $id)->get()->getRowArray();
        if ($row) {
            $this->db->table('contacts')->where('id', $id)->delete();
            $this->writeLog('Contact Deleted', $row);
            session()->setFlashdata('success', "Contact #{$id} removed.");
        }
        return redirect()->to(admin_url('contacts'));
    }
}
