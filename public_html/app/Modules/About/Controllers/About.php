<?php

namespace Modules\About\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class About extends BaseController
{
    public function index(): string
    {
        $data = [
            'title'       => 'About Us | ' . $this->comp['company3'],
            'description' => 'Learn how ' . $this->comp['company3'] . ' handles household shifting, office relocation, car transport, air freight, and rail cargo across 8 regional Indian branches.',
            'page'        => 'about',
            'module'      => 'About',
            'view_file'   => 'Modules\About\Views\about',
        ];

        return Template::layout2($data);
    }

    public function choose(): string
    {
        $data = [
            'title'       => 'Why Choose ' . $this->comp['company3'] . ' | How We Pack & Move',
            'description' => 'How ' . $this->comp['company3'] . ' organizes home shifting, office relocation, enclosed vehicle carriers, Bilty (LR) paperwork, and GST billing across India.',
            'page'        => 'why-choose-us',
            'module'      => 'About',
            'view_file'   => 'Modules\About\Views\choose',
        ];

        return Template::layout2($data);
    }

    public function testimonials(): string
    {
        $data = [
            'title'       => 'Client Testimonials | ' . $this->comp['company3'],
            'description' => 'Customer stories shared with ' . $this->comp['company3'] . ' across household shifting, office moves, car transport, and intercity cargo.',
            'page'        => 'testimonials',
            'module'      => 'About',
            'view_file'   => 'Modules\About\Views\testimonials',
        ];

        return Template::layout2($data);
    }

    public function clients(): string
    {
        $data = [
            'title'       => 'Our Clients | ' . $this->comp['company3'],
            'description' => 'Banks, IT companies, corporate offices, and families who move employees and offices with ' . $this->comp['company3'] . ' across India.',
            'page'        => 'clients',
            'module'      => 'About',
            'view_file'   => 'Modules\About\Views\clients',
        ];

        return Template::layout2($data);
    }

    public function faqs(): string
    {
        $data = [
            'title'       => 'Frequently Asked Questions | ' . $this->comp['company3'],
            'description' => 'Plain answers about moving quotes, GST bills, Bilty (LR), stair charges, 5-layer packing materials, vehicle documents, and tracking at ' . $this->comp['company3'] . '.',
            'page'        => 'faqs',
            'module'      => 'About',
            'view_file'   => 'Modules\About\Views\faqs',
        ];

        return Template::layout2($data);
    }

    public function privacy(): string
    {
        $data = [
            'title'       => 'Privacy Policy | ' . $this->comp['company3'],
            'description' => 'How ' . $this->comp['company3'] . ' handles and protects your personal data during your relocation.',
            'page'        => 'privacy',
            'module'      => 'About',
            'view_file'   => 'Modules\About\Views\privacy',
        ];

        return Template::layout2($data);
    }

    public function terms(): string
    {
        $data = [
            'title'       => 'Terms & Conditions | ' . $this->comp['company3'],
            'description' => 'Terms and conditions governing relocation and cargo services at ' . $this->comp['company3'] . '.',
            'page'        => 'terms',
            'module'      => 'About',
            'view_file'   => 'Modules\About\Views\terms',
        ];

        return Template::layout2($data);
    }
}
