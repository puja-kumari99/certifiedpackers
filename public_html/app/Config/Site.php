<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Site extends BaseConfig
{
    public array $comp = [
        'phone'         => '+91 8882753090',
        'phonehtml'     => 'tel:+918882753090',
        'phone1'        => '+91 8744808027',
        'phonehtml1'    => 'tel:+918744808027',
        'phone2'        => '+91 8929033599',
        'phonehtml2'    => 'tel:+918929033599',
        'phone3'        => '+91 9821998027',
        'phonehtml3'    => 'tel:+919821998027',
        'supportmail'   => 'info@certifiedpackermover.com',
        'replyToMail'   => 'info@certifiedpackermover.com',
        'mail'          => 'info@certifiedpackermover.com',
        'mailhtml'      => 'mailto:info@certifiedpackermover.com',
        'company3'      => 'Certified Packers and Movers',
        'companydomain' => 'certifiedpackermover.com',

        'facebookhtml'  => '',
        'youtubehtml'   => '',
        'instagramhtml' => '',
        'twitterhtml'   => '',
        'linkedinhtml'  => '',
        'whatsapphtml'  => 'https://api.whatsapp.com/send/?phone=918882753090&text&type=phone_number&app_absent=0',

        'address'       => 'Plot-E, Shop No 04, Anmol Darashan CHS, 101, Sector 3, Sector 4, Kharghar, Navi Mumbai, Maharashtra 410210',
        'address1'      => 'Plot-E, Shop No 04, Anmol Darashan CHS, 101, Sector 3, Sector 4, Kharghar',
        'address2'      => 'Kharghar, Navi Mumbai',
        'addressRegion' => 'Maharashtra',
        'postalCode'    => '410210',
        'companystate'  => 'Maharashtra',
        'themeColor'    => '#385CBB',

        'sku'           => 'CPM49957',
        'mpn'           => 'CPM49957',
        'ratingValue'   => '4.9',
        'ratingCount'   => '1949',
        'datePublished' => '10 January, 2026',
        'reviewBody'    => 'Certified Packers and Movers provided excellent service with safe packing, timely delivery, and transparent pricing. My items were securely moved, affordable, and stress-free.',
        'reviewperson'  => 'Akash Singh',

        'tagline'       => 'Safe, Fast & Insured Relocation Services Across India',
        'workingHours'  => '24/7 Moving Helpline',

        'branches'      => [
            [
                'name'      => 'Kharghar, Navi Mumbai',
                'badge'     => 'Head Office',
                'is_head'   => true,
                'address'   => 'Plot-E, Shop No 04, Anmol Darashan CHS, 101, Sector 3, Sector 4, Kharghar, Navi Mumbai, Maharashtra 410210',
                'city'      => 'Navi Mumbai',
                'state'     => 'Maharashtra',
                'postal'    => '410210',
                'phone'     => '+91 8744808027',
                'phonehtml' => 'tel:+918744808027',
                'email'     => 'info@certifiedpackermover.com',
            ],
            [
                'name'      => 'Dwarka, Delhi',
                'badge'     => 'Delhi NCR Hub',
                'is_head'   => false,
                'address'   => 'Plot no 22 A, pocket no 4, Sector 11 Dwarka, New Delhi, Delhi 110075',
                'city'      => 'New Delhi',
                'state'     => 'Delhi',
                'postal'    => '110075',
                'phone'     => '+91 8882753090',
                'phonehtml' => 'tel:+918882753090',
                'email'     => 'info@certifiedpackermover.com',
            ],
            [
                'name'      => 'Paschim Vihar, Delhi',
                'badge'     => 'West Delhi',
                'is_head'   => false,
                'address'   => 'WZ-94/4, Jwala Heri, Jwalaheri Village, Paschim Vihar, New Delhi, Delhi 110063',
                'city'      => 'New Delhi',
                'state'     => 'Delhi',
                'postal'    => '110063',
                'phone'     => '+91 9971908642',
                'phonehtml' => 'tel:+919971908642',
                'email'     => 'info@certifiedpackermover.com',
            ],
            [
                'name'      => 'Noida',
                'badge'     => 'Uttar Pradesh',
                'is_head'   => false,
                'address'   => 'Shop no 32, C Block, Sector 8, Noida, Uttar Pradesh 201301',
                'city'      => 'Noida',
                'state'     => 'Uttar Pradesh',
                'postal'    => '201301',
                'phone'     => '+91 8929033599',
                'phonehtml' => 'tel:+918929033599',
                'email'     => 'info@certifiedpackermover.com',
            ],
            [
                'name'      => 'Gurugram, DLF Phase 3',
                'badge'     => 'Haryana',
                'is_head'   => false,
                'address'   => 'Plot No 2/143, Street No. 12, U Block, DLF Phase 3, Sector 24, Gurugram, Haryana 122001',
                'city'      => 'Gurugram',
                'state'     => 'Haryana',
                'postal'    => '122001',
                'phone'     => '+91 9205068698',
                'phonehtml' => 'tel:+919205068698',
                'email'     => 'info@certifiedpackermover.com',
            ],
            [
                'name'      => 'Gurugram Sector 14',
                'badge'     => 'Haryana',
                'is_head'   => false,
                'address'   => 'Shop No, 3/52, Mahaveer Apartment, Mehrauli Rd, Sector 14, Gurugram, Haryana 122001',
                'city'      => 'Gurugram',
                'state'     => 'Haryana',
                'postal'    => '122001',
                'phone'     => '+91 8929033737',
                'phonehtml' => 'tel:+918929033737',
                'email'     => 'info@certifiedpackermover.com',
            ],
            [
                'name'      => 'Gurugram Sector 63',
                'badge'     => 'Haryana',
                'is_head'   => false,
                'address'   => 'Shop No-8, near Paras Trinity Mall, Sector 63, Gurugram, Haryana 122001',
                'city'      => 'Gurugram',
                'state'     => 'Haryana',
                'postal'    => '122001',
                'phone'     => '+91 9667872668',
                'phonehtml' => 'tel:+919667872668',
                'email'     => 'info@certifiedpackermover.com',
            ],
            [
                'name'      => 'Kondapur, Hyderabad',
                'badge'     => 'Telangana',
                'is_head'   => false,
                'address'   => 'Shop no 3, Plot No 1, 57/2, A Block, Sri Ram Nagar, Kondapur, Telangana 500084',
                'city'      => 'Hyderabad',
                'state'     => 'Telangana',
                'postal'    => '500084',
                'phone'     => '+91 9821998027',
                'phonehtml' => 'tel:+919821998027',
                'email'     => 'info@certifiedpackermover.com',
            ],
        ],
    ];

    public function getComp(): array
    {
        return $this->comp;
    }

    public function __get($key)
    {
        if ($key === 'name') {
            return $this->comp['company3'] ?? '';
        }
        if ($key === 'email') {
            return $this->comp['mail'] ?? '';
        }
        return $this->comp[$key] ?? null;
    }

    public function __isset($key)
    {
        if ($key === 'name') {
            return isset($this->comp['company3']);
        }
        if ($key === 'email') {
            return isset($this->comp['mail']);
        }
        return isset($this->comp[$key]);
    }
}
