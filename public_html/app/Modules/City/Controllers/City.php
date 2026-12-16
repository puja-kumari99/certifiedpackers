<?php

namespace Modules\City\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class City extends BaseController
{
    public function index(): string
    {
        return $this->stateIndex();
    }

    public function stateIndex(): string
    {
        $data = [
            'title'       => 'All India Service Network | ' . $this->comp['company3'],
            'description' => $this->comp['company3'] . ' offers reliable packers and movers, home shifting, and cargo transport services across major states and cities in India.',
            'page'        => 'city',
            'module'      => 'City',
            'view_file'   => 'Modules\City\Views\states',
        ];

        return Template::layout2($data);
    }

    public function state(string $stateSlug): string
    {
        $stateClean = ucwords(str_replace(['_', '-'], ' ', trim($stateSlug)));
        $data = [
            'state'       => $stateClean,
            'stateName'   => $stateClean,
            'stateSlug'   => strtolower(str_replace(' ', '-', $stateClean)),
            'title'       => $this->comp['company3'] . ' in ' . $stateClean,
            'description' => $this->comp['company3'] . ' in ' . $stateClean . ' offers reliable and affordable packers and movers services for home, office, and vehicle relocation with safe delivery.',
            'keywords'    => 'packers and movers in ' . $stateClean . ', ' . $this->comp['company3'] . ' in ' . $stateClean . ', home shifting ' . $stateClean . ', office relocation ' . $stateClean,
            'page'        => 'city',
            'module'      => 'City',
            'view_file'   => 'Modules\City\Views\city_list',
        ];

        return Template::layout2($data);
    }

    public function cityDetail(string $stateSlug = 'Maharashtra', string $citySlug = 'Navi Mumbai'): string
    {
        $stateClean = ucwords(str_replace(['_', '-'], ' ', trim($stateSlug)));
        $cityClean = urldecode(ucwords(str_replace(['_', '-'], ' ', trim($citySlug))));
        $stateLink = trim(preg_replace('/-+/', '-', preg_replace('/[^a-z0-9]+/i', '-', strtolower($stateClean))), '-');

        $keywords = implode(', ', [
            'packers and movers in ' . $cityClean,
            'movers and packers ' . $cityClean,
            'home shifting in ' . $cityClean,
            'office relocation ' . $cityClean,
            'car transportation ' . $cityClean,
            'household shifting ' . $cityClean,
            'relocation services ' . $cityClean,
            $this->comp['company3'] . ' ' . $cityClean,
        ]);

        $cityFaqItems = [
            [
                'q' => 'How do I get an accurate moving quote in ' . $cityClean . '?',
                'a' => 'Call or message us on WhatsApp to arrange a free video walkthrough or a home visit in ' . $cityClean . '. Once our coordinator notes your furniture, carton count, floor access, and destination, you receive an itemized written estimate before move day.',
            ],
            [
                'q' => 'How are my LED TV, refrigerator, and wooden furniture packed?',
                'a' => 'Fragile screens and glass tops are wrapped in EPE foam sheets and bubble wrap before going into corrugated boxes or wooden crates. Wooden beds and dining tables are dismantled by a carpenter, padded with corrugated rolls, wrapped in stretch film against rain, and reassembled at delivery.',
            ],
            [
                'q' => 'What if my flat in ' . $cityClean . ' is on the 3rd or 4th floor without a service lift?',
                'a' => 'Tell us the floor number and truck parking distance during the survey. Carrying heavy appliances down stairs takes more crew effort, so stating this early lets us include any stair-handling or long-carry work clearly in the written quote.',
            ],
            [
                'q' => 'Are GST, highway tolls, and transit insurance included in the initial quote?',
                'a' => 'No quote should leave you guessing on delivery day. Your itemized estimate clearly lists the base shifting charge alongside applicable GST, highway tolls, and optional declared-value transit insurance so you know the exact payable total upfront.',
            ],
            [
                'q' => 'Do I get a GST invoice and Bilty / Lorry Receipt (LR) for transfer claims?',
                'a' => 'Yes. When you book a move from ' . $cityClean . ', we issue an itemized GST invoice, packing inventory list, and Bilty / Lorry Receipt (LR) so bank, PSU, or corporate transferees can submit reimbursement paperwork cleanly.',
            ],
            [
                'q' => 'Do I need RWA or society permission before shifting in ' . $cityClean . '?',
                'a' => 'In most gated apartments across ' . $cityClean . ', the society office asks for an advance gate pass or NOC and limits heavy loading or service-lift usage to daytime hours. Checking those rules a couple of days early prevents pickup delays.',
            ],
            [
                'q' => 'What documents are required for car or bike transport from ' . $cityClean . '?',
                'a' => 'You need a photocopy of the vehicle Registration Certificate (RC), valid motor insurance, PUC certificate, and an ID proof such as Aadhaar or driving licence. We also prepare a pickup inspection sheet noting fuel level and existing body marks.',
            ],
            [
                'q' => 'Can I track my consignment or send urgent parcels via air or rail cargo from ' . $cityClean . '?',
                'a' => 'Yes. Our closed-body trucks carry GPS tracking, and you can check updates anytime on our consignment tracking page or helpline. For urgent boxes, we arrange domestic air cargo and Rajdhani Express rail parcel bookings from ' . $cityClean . '.',
            ],
        ];

        $data = [
            'city'         => $cityClean,
            'cityName'     => $cityClean,
            'state'        => $stateClean,
            'stateName'    => $stateClean,
            'stateSlug'    => $stateLink,
            'img'          => base_url('assets/images/slider/city-hero-bg.webp'),
            'title'        => 'Packers and Movers in ' . $cityClean . ' | ' . $this->comp['company3'],
            'description'  => 'Moving within ' . $cityClean . ' or out of ' . $stateClean . '? ' . $this->comp['company3'] . ' handles 5-layer packing, closed container trucks, car & bike transport, GST billing, and Bilty docs.',
            'keywords'     => $keywords,
            'cityFaqItems' => $cityFaqItems,
            'page'         => 'city',
            'module'       => 'City',
            'view_file'    => 'Modules\City\Views\view_service',
        ];

        return Template::layout2($data);
    }
}
