<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
foreach (['admin.php', 'admin'] as $adminPrefix) {
    $routes->group($adminPrefix, static function ($routes) {
        // Public auth routes & entry point
        $routes->get('/', '\Modules\Admin\Controllers\AuthController::login');
        $routes->get('login', '\Modules\Admin\Controllers\AuthController::login');
        $routes->post('login/check', '\Modules\Admin\Controllers\AuthController::check', ['filter' => 'csrf']);
        $routes->get('login/logout', '\Modules\Admin\Controllers\AuthController::logout');
        $routes->get('logout', '\Modules\Admin\Controllers\AuthController::logout');

        // Protected Admin Panel routes
        $routes->get('dashboard', '\Modules\Admin\Controllers\DashboardController::index', ['filter' => 'adminAuth']);
        $routes->get('app', '\Modules\Admin\Controllers\DashboardController::index', ['filter' => 'adminAuth']);

        // Bookings & Quotes
        $routes->get('bookings', '\Modules\Admin\Controllers\BookingsController::index', ['filter' => 'adminAuth']);
        $routes->post('bookings/update', '\Modules\Admin\Controllers\BookingsController::update', ['filter' => ['adminAuth', 'csrf']]);
        $routes->post('bookings/convert/(:num)', '\Modules\Admin\Controllers\BookingsController::convert/$1', ['filter' => ['adminAuth', 'csrf']]);
        $routes->post('bookings/delete/(:num)', '\Modules\Admin\Controllers\BookingsController::delete/$1', ['filter' => ['adminAuth', 'csrf']]);
        $routes->get('bookings/export', '\Modules\Admin\Controllers\BookingsController::export', ['filter' => 'adminAuth']);

        // Contact Enquiries
        $routes->get('contacts', '\Modules\Admin\Controllers\ContactsController::index', ['filter' => 'adminAuth']);
        $routes->post('contacts/update', '\Modules\Admin\Controllers\ContactsController::updateContact', ['filter' => ['adminAuth', 'csrf']]);
        $routes->post('contacts/delete/(:num)', '\Modules\Admin\Controllers\ContactsController::deleteContact/$1', ['filter' => ['adminAuth', 'csrf']]);

        // Shipments & Tracking
        $routes->get('shipments', '\Modules\Admin\Controllers\ShipmentsController::index', ['filter' => 'adminAuth']);
        $routes->post('shipments/save', '\Modules\Admin\Controllers\ShipmentsController::save', ['filter' => ['adminAuth', 'csrf']]);
        $routes->post('shipments/delete/(:num)', '\Modules\Admin\Controllers\ShipmentsController::delete/$1', ['filter' => ['adminAuth', 'csrf']]);
        $routes->post('shipments/checkpoint-add', '\Modules\Admin\Controllers\ShipmentsController::addCheckpoint', ['filter' => ['adminAuth', 'csrf']]);
        $routes->post('shipments/checkpoint-delete/(:num)', '\Modules\Admin\Controllers\ShipmentsController::deleteCheckpoint/$1', ['filter' => ['adminAuth', 'csrf']]);

        // Settings & Audit Logs
        $routes->get('settings', '\Modules\Admin\Controllers\SettingsController::index', ['filter' => 'adminAuth']);
        $routes->post('settings/profile', '\Modules\Admin\Controllers\SettingsController::updateProfile', ['filter' => ['adminAuth', 'csrf']]);
        $routes->post('settings/password', '\Modules\Admin\Controllers\SettingsController::updatePassword', ['filter' => ['adminAuth', 'csrf']]);
        $routes->get('logs', '\Modules\Admin\Controllers\SettingsController::logs', ['filter' => 'adminAuth']);
    });
}
