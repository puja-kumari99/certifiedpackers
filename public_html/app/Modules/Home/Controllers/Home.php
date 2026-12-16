<?php

namespace Modules\Home\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'       => 'Certified Packers and Movers | Home Shifting, Office, Car & Cargo India',
            'description' => 'Certified Packers and Movers handles household shifting, office relocation, car and bike transport, domestic and international air cargo, Rajdhani rail cargo, and warehousing across India.',
            'keywords'    => 'Certified Packers and Movers, Packers and Movers in India, Home Shifting Services, Office Relocation Services, Car and Bike Transportation, Air Cargo Services, Rail Cargo Services, Same Day Cargo, Warehousing Services, Transit Insurance',
            'page'        => 'home',
            'module'      => 'Home',
            'view_file'   => 'Modules\Home\Views\home',
        ];

        return Template::layout1($data);
    }

    public function error()
    {
        $this->oldurl_to_newurl();
        $data = [
            'title'       => 'Page Not Found | ' . $this->comp['company3'],
            'description' => 'The requested page could not be found on ' . $this->comp['company3'] . '.',
            'page'        => 'error',
            'module'      => 'Home',
            'view_file'   => 'Modules\Home\Views\error',
        ];

        return $this->response->setStatusCode(404)->setBody(Template::layout2($data));
    }

    public function oldurl_to_newurl(): void
    {
        $segments = service('uri')->getSegments();
        $current = strtolower(trim((string) ($segments[0] ?? '')));
        $redirects = [
            'index.php'                              => '',
            'about.php'                              => 'about',
            'contact.php'                            => 'contacts',
            'testimonial.php'                        => 'testimonials',
            'home-office-relocation.php'             => 'home-shifting-services',
            'bike-car-transport.php'                 => 'car-transportation-services',
            'domestic-air-cargo.php'                 => 'air-cargo-services',
            'international-air-cargo.php'            => 'air-cargo-services',
            'rail-cargo.php'                         => 'rail-cargo-services',
            'rajdhani-train-cargo.php'               => 'rail-cargo-services',
            'same-day-cargo.php'                     => 'same-day-cargo-services',
            'transport-cargo.php'                    => 'transport-cargo-services',
            'plant-pets-transport.php'               => 'plants-pets-transport-services',
            'pickup-drop-courier-services-in-delhi.php' => 'door-to-door-shifting-services',
            'cargo-logistics-company-in-delhi.php'   => 'transport-cargo-services',
            'cargo-services-in-delhi-ncr.php'        => 'air-cargo-services',
        ];

        // "index.php/about" style URLs must not be redirected; only bare "index.php"
        if ($current === 'index.php' && count($segments) > 1) {
            return;
        }

        if ($current !== '' && array_key_exists($current, $redirects)) {
            $target = $redirects[$current];
            // site_url('') returns ".../index.php" (indexPage), which loops for index.php
            header('Location: ' . ($target === '' ? base_url() : site_url($target)), true, 301);
            exit;
        }
    }
}
