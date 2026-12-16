<?php

namespace Modules\Admin\Controllers;

class BookingsController extends AdminBaseController
{
    public function index(): string
    {
        $q      = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $range  = trim((string) $this->request->getGet('range'));

        $bookings = [];
        if ($this->db !== null) {
            $builder = $this->db->table('bookings');
            if ($status !== '') {
                $builder->where('status', $status);
            }
            if ($range === 'today') {
                $builder->where('substr(timestamp, 1, 10)', date('Y-m-d'));
            } elseif ($range === 'month') {
                $builder->where('substr(timestamp, 1, 7)', date('Y-m'));
            }
            if ($q !== '') {
                $builder->groupStart()
                    ->like('name', $q)
                    ->orLike('phone', $q)
                    ->orLike('email', $q)
                    ->orLike('mfrom', $q)
                    ->orLike('mto', $q)
                    ->orLike('category', $q)
                    ->groupEnd();
            }
            $bookings = $builder->orderBy('timestamp', 'DESC')->orderBy('id', 'DESC')->limit(200)->get()->getResultArray();
        }

        return $this->renderAdmin('bookings', [
            'activeNav' => 'bookings',
            'pageTitle' => 'Bookings & Quote Leads',
            'bookings'  => $bookings,
            'q'         => $q,
            'status'    => $status,
            'range'     => $range,
        ]);
    }

    public function update()
    {
        $id         = (int) $this->request->getPost('id');
        $status     = trim((string) $this->request->getPost('status'));
        $dropReason = trim((string) $this->request->getPost('drop_reason'));
        $notes      = trim((string) $this->request->getPost('notes'));

        $allowed = ['not_converted', 'contacted', 'converted', 'dropped'];
        if ($id <= 0 || !in_array($status, $allowed, true)) {
            session()->setFlashdata('error', 'Invalid booking update payload.');
            return redirect()->back();
        }

        $this->db->table('bookings')->where('id', $id)->update([
            'status'      => $status,
            'drop_reason' => $dropReason,
            'notes'       => $notes,
        ]);

        $this->writeLog('Booking Updated', ['id' => $id, 'status' => $status]);
        session()->setFlashdata('success', "Booking #{$id} updated.");
        return redirect()->to(admin_url('bookings'));
    }

    public function convert(int $id)
    {
        $booking = $this->db->table('bookings')->where('id', $id)->get()->getRowArray();
        if (!$booking) {
            session()->setFlashdata('error', 'Booking not found.');
            return redirect()->to(admin_url('bookings'));
        }

        $code = 'CPM-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(substr(md5((string) time()), 0, 3));
        $shipInsert = [
            'gr_no'       => $code,
            'tracking_id' => $code,
            'lr_no'       => 'LR-' . date('ym') . '-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT),
            'c_name'      => (string) ($booking['name'] ?? ''),
            'ship_from'   => (string) ($booking['mfrom'] ?? ''),
            'ship_to'     => (string) ($booking['mto'] ?? ''),
            'ship_type'   => !empty($booking['category']) ? (string) $booking['category'] : 'Household Shifting',
            'date'        => !empty($booking['date']) ? (string) $booking['date'] : date('Y-m-d'),
            'ex_del_date' => date('Y-m-d', strtotime('+4 days')),
        ];

        $this->db->table('ship_main')->insert($shipInsert);
        $shipId = (int) $this->db->insertID();

        if ($shipId > 0) {
            $this->db->table('ship_tracking')->insert([
                'sh_id'   => $shipId,
                'type'    => '1',
                'date'    => date('Y-m-d'),
                'time'    => date('h:i A'),
                'place'   => !empty($booking['mfrom']) ? (string) $booking['mfrom'] : 'Origin Branch',
                'remarks' => 'Booking confirmed and scheduled for packing & pickup.',
            ]);
        }

        $this->db->table('bookings')->where('id', $id)->update(['status' => 'converted']);
        $this->writeLog('Booking Converted to Shipment', ['booking_id' => $id, 'ship_id' => $shipId, 'tracking_id' => $code]);

        session()->setFlashdata('success', "Converted booking #{$id} to shipment {$code}.");
        return redirect()->to(admin_url('shipments'));
    }

    public function delete(int $id)
    {
        $row = $this->db->table('bookings')->where('id', $id)->get()->getRowArray();
        if ($row) {
            $this->db->table('bookings')->where('id', $id)->delete();
            $this->writeLog('Booking Deleted', $row);
            session()->setFlashdata('success', "Deleted booking #{$id}.");
        }
        return redirect()->to(admin_url('bookings'));
    }

    public function export()
    {
        $rows = $this->db->table('bookings')->orderBy('id', 'DESC')->get()->getResultArray();
        $out = fopen('php://temp', 'r+');
        fputcsv($out, ['ID', 'Date Created', 'Name', 'Phone', 'Email', 'From', 'To', 'Service', 'Moving Date', 'Status', 'Notes']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'],
                $r['timestamp'] ?? '',
                $r['name'] ?? '',
                $r['phone'] ?? '',
                $r['email'] ?? '',
                $r['mfrom'] ?? '',
                $r['mto'] ?? '',
                $r['category'] ?? '',
                $r['date'] ?? '',
                $r['status'] ?? '',
                $r['msg'] ?? '',
            ]);
        }
        rewind($out);
        $csv = stream_get_contents($out);
        fclose($out);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="bookings-' . date('Ymd') . '.csv"')
            ->setBody((string) $csv);
    }
}
