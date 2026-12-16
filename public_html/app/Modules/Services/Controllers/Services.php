<?php

namespace Modules\Services\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Services extends BaseController
{
    private function renderService(string $viewName, string $title, string $description): string
    {
        $data = [
            'title'       => $title,
            'description' => $description,
            'page'        => 'services',
            'module'      => 'Services',
            'view_file'   => 'Modules\Services\Views\\' . $viewName,
        ];

        return Template::layout2($data);
    }

    public function index(): string
    {
        return $this->servicesPage();
    }

    public function servicesPage(): string
    {
        return $this->renderService(
            'services_page',
            'Our Services | ' . $this->comp['company3'],
            'Household shifting, office relocation, car and bike transport, air freight, Rajdhani rail cargo, warehousing, and transit insurance across India by ' . $this->comp['company3'] . '.'
        );
    }

    public function homeRelocation(): string
    {
        return $this->renderService(
            'home_relocation',
            'Home Shifting Services | ' . $this->comp['company3'],
            'Household shifting across India by ' . $this->comp['company3'] . '. 5-layer packing materials, closed container trucks, Bilty (LR), GST billing, and GPS tracking.'
        );
    }

    public function office(): string
    {
        return $this->renderService(
            'office',
            'Office Relocation Services | ' . $this->comp['company3'],
            'Office and commercial relocation by ' . $this->comp['company3'] . '. Weekend workstation, monitor, and server rack shifting with labeled packing and GST invoicing.'
        );
    }

    public function car(): string
    {
        return $this->renderService(
            'car',
            'Car & Bike Transportation Services | ' . $this->comp['company3'],
            'Car and two-wheeler transportation by ' . $this->comp['company3'] . ' using enclosed carriers with wheel stoppers, foam wrapping, and pickup inspection sheets.'
        );
    }

    public function door(): string
    {
        return $this->renderService(
            'door',
            'Door-to-Door Shifting Services | ' . $this->comp['company3'],
            'Door-to-door shifting by ' . $this->comp['company3'] . ' covering video survey, 5-layer packing, closed container transit, unloading, and bed reassembly.'
        );
    }

    public function warehousing(): string
    {
        return $this->renderService(
            'warehousing',
            'Warehousing & Storage Services | ' . $this->comp['company3'],
            'Short-term and extended household and commercial storage by ' . $this->comp['company3'] . ' with 24/7 CCTV monitoring and palletized storage bays.'
        );
    }

    public function insurance(): string
    {
        return $this->renderService(
            'insurance',
            'Transit Insurance Services | ' . $this->comp['company3'],
            'Optional declared-value transit insurance with itemized inventory, GST invoices, and Bilty / Lorry Receipt (LR) documentation by ' . $this->comp['company3'] . '.'
        );
    }

    public function packing(): string
    {
        return $this->renderService(
            'packing',
            'Packing and Unpacking Services | ' . $this->comp['company3'],
            'Packing and unpacking by ' . $this->comp['company3'] . ' using corrugated roll sheets, bubble wrap, EPE foam, stretch film, and wooden crating.'
        );
    }

    public function loading(): string
    {
        return $this->renderService(
            'loading',
            'Loading and Unloading Services | ' . $this->comp['company3'],
            'Supervised loading and unloading by ' . $this->comp['company3'] . ' using trolleys, ramps, and cargo lashing belts for appliances and heavy furniture.'
        );
    }

    public function airCargo(): string
    {
        return $this->renderService(
            'air_cargo',
            'Domestic & International Air Cargo Services | ' . $this->comp['company3'],
            'Domestic and international air cargo forwarding by ' . $this->comp['company3'] . ' with airway billing and airport-to-door parcel delivery.'
        );
    }

    public function railCargo(): string
    {
        return $this->renderService(
            'rail_cargo',
            'Rail & Rajdhani Train Cargo Services | ' . $this->comp['company3'],
            'Railway parcel and Rajdhani Express train cargo services by ' . $this->comp['company3'] . ' with waterproof strapping and station-to-door delivery.'
        );
    }

    public function sameDayCargo(): string
    {
        return $this->renderService(
            'same_day_cargo',
            'Same Day & Urgent Cargo Courier Services | ' . $this->comp['company3'],
            'Priority same-day parcel pickup and drop across Delhi NCR, Mumbai, Noida, Gurugram, and Hyderabad by ' . $this->comp['company3'] . '.'
        );
    }

    public function transportCargo(): string
    {
        return $this->renderService(
            'transport_cargo',
            'Road Transport & Container Cargo Services | ' . $this->comp['company3'],
            'Full-load and part-load closed container truck transport across India by ' . $this->comp['company3'] . ' with GPS tracking and Bilty (LR) docs.'
        );
    }

    public function plantsPets(): string
    {
        return $this->renderService(
            'plants_pets',
            'Plants & Pets Transport Services | ' . $this->comp['company3'],
            'Ventilated road and air relocation for household pets and indoor plants by ' . $this->comp['company3'] . ' with hydration and crate prep.'
        );
    }

    public function detail(string $slug): string
    {
        $slugMap = [
            'household-moving'       => 'homeRelocation',
            'office-relocation'      => 'office',
            'vehicle-transportation' => 'car',
            'packing-moving'         => 'packing',
            'loading-unloading'      => 'loading',
            'warehouse-storage'      => 'warehousing',
            'air-cargo'              => 'airCargo',
            'rail-cargo'             => 'railCargo',
            'same-day-cargo'         => 'sameDayCargo',
            'transport-cargo'        => 'transportCargo',
            'plants-pets'            => 'plantsPets',
            'transit-insurance'      => 'insurance',
            'door-to-door'           => 'door',
        ];

        $method = $slugMap[strtolower($slug)] ?? 'servicesPage';
        return $this->{$method}();
    }
}
