<?php

namespace Modules\Admin\Controllers;

class ShipmentsController extends AdminBaseController
{
    public function index(): string
    {
        $shipments = $this->db ? $this->db->table('ship_main')->orderBy('id', 'DESC')->limit(100)->get()->getResultArray() : [];
        $checkpoints = [];
        if ($this->db && !empty($shipments)) {
            $all = $this->db->table('ship_tracking')->orderBy('id', 'ASC')->get()->getResultArray();
            foreach ($all as $cp) {
                $checkpoints[(int) ($cp['sh_id'] ?? 0)][] = $cp;
            }
        }

        return $this->renderAdmin('shipments', [
            'activeNav'   => 'shipments',
            'pageTitle'   => 'Shipments & Tracking',
            'shipments'   => $shipments,
            'checkpoints' => $checkpoints,
        ]);
    }

    public function save()
    {
        $id         = (int) $this->request->getPost('id');
        $trackingId = trim((string) $this->request->getPost('tracking_id'));
        $lrNo       = trim((string) $this->request->getPost('lr_no'));
        $grNo       = trim((string) $this->request->getPost('gr_no'));
        $cName      = trim((string) $this->request->getPost('c_name'));
        $shipFrom   = trim((string) $this->request->getPost('ship_from'));
        $shipTo     = trim((string) $this->request->getPost('ship_to'));
        $shipType   = trim((string) $this->request->getPost('ship_type'));
        $driverNo   = trim((string) $this->request->getPost('driver_no'));
        $date       = trim((string) $this->request->getPost('date'));
        $exDelDate  = trim((string) $this->request->getPost('ex_del_date'));

        if ($trackingId === '' && $lrNo === '' && $grNo === '') {
            session()->setFlashdata('error', 'Enter at least a Tracking ID, LR No., or GR No.');
            return redirect()->to(admin_url('shipments'));
        }

        $row = [
            'tracking_id' => $trackingId !== '' ? $trackingId : ($lrNo !== '' ? $lrNo : $grNo),
            'lr_no'       => $lrNo !== '' ? $lrNo : $trackingId,
            'gr_no'       => $grNo !== '' ? $grNo : $trackingId,
            'c_name'      => $cName,
            'ship_from'   => $shipFrom,
            'ship_to'     => $shipTo,
            'ship_type'   => $shipType !== '' ? $shipType : 'Household Shifting',
            'driver_no'   => $driverNo,
            'date'        => $date !== '' ? $date : date('Y-m-d'),
            'ex_del_date' => $exDelDate,
        ];

        if ($id > 0) {
            $this->db->table('ship_main')->where('id', $id)->update($row);
            $this->writeLog('Shipment Updated', array_merge(['id' => $id], $row));
            session()->setFlashdata('success', "Shipment #{$id} updated.");
        } else {
            $this->db->table('ship_main')->insert($row);
            $newId = (int) $this->db->insertID();
            $this->writeLog('Shipment Created', array_merge(['id' => $newId], $row));
            session()->setFlashdata('success', "Created shipment {$row['tracking_id']}.");
        }

        return redirect()->to(admin_url('shipments'));
    }

    public function delete(int $id)
    {
        $row = $this->db->table('ship_main')->where('id', $id)->get()->getRowArray();
        if ($row) {
            $this->db->table('ship_tracking')->where('sh_id', $id)->delete();
            $this->db->table('ship_main')->where('id', $id)->delete();
            $this->writeLog('Shipment Deleted', $row);
            session()->setFlashdata('success', "Deleted shipment #{$id} and its tracking timeline.");
        }
        return redirect()->to(admin_url('shipments'));
    }

    public function addCheckpoint()
    {
        $shId    = (int) $this->request->getPost('sh_id');
        $type    = trim((string) $this->request->getPost('type'));
        $place   = trim((string) $this->request->getPost('place'));
        $date    = trim((string) $this->request->getPost('date'));
        $time    = trim((string) $this->request->getPost('time'));
        $remarks = trim((string) $this->request->getPost('remarks'));

        if ($shId <= 0 || ($place === '' && $remarks === '')) {
            session()->setFlashdata('error', 'Select a shipment and enter location or update remarks.');
            return redirect()->to(admin_url('shipments'));
        }

        $count = $this->countWhere('ship_tracking', ['sh_id' => $shId]);
        $this->db->table('ship_tracking')->insert([
            'sh_id'   => $shId,
            'type'    => $type !== '' ? $type : (string) ($count + 1),
            'date'    => $date !== '' ? $date : date('Y-m-d'),
            'time'    => $time !== '' ? $time : date('h:i A'),
            'place'   => $place,
            'remarks' => $remarks,
        ]);

        $this->writeLog('Tracking Checkpoint Added', ['sh_id' => $shId, 'place' => $place]);
        session()->setFlashdata('success', 'Added tracking update.');
        return redirect()->to(admin_url('shipments'));
    }

    public function deleteCheckpoint(int $id)
    {
        $this->db->table('ship_tracking')->where('id', $id)->delete();
        $this->writeLog('Tracking Checkpoint Deleted', ['id' => $id]);
        session()->setFlashdata('success', 'Removed tracking update.');
        return redirect()->to(admin_url('shipments'));
    }
}
