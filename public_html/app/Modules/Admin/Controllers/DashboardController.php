<?php

namespace Modules\Admin\Controllers;

class DashboardController extends AdminBaseController
{
    public function index(): string
    {
        $stats = [
            'bookings_total'     => $this->countWhere('bookings'),
            'bookings_new'       => $this->countWhere('bookings', ['status' => 'not_converted']),
            'bookings_converted' => $this->countWhere('bookings', ['status' => 'converted']),
            'contacts_total'     => $this->countWhere('contacts'),
            'contacts_new'       => $this->countWhere('contacts', ['status' => 'new']),
            'shipments_total'    => $this->countWhere('ship_main'),
        ];

        $recentBookings = $this->db ? $this->db->table('bookings')->orderBy('timestamp', 'DESC')->orderBy('id', 'DESC')->limit(6)->get()->getResultArray() : [];

        return $this->renderAdmin('dashboard', [
            'activeNav'      => 'dashboard',
            'pageTitle'      => 'Dashboard Overview',
            'stats'          => $stats,
            'recentBookings' => $recentBookings,
        ]);
    }
}
