<?php

namespace Modules\Contacts\Controllers;

use App\Controllers\BaseController;
use Modules\Contacts\Models\Contacts_mdl;
use Modules\Template\Controllers\Template;

class Contacts extends BaseController
{
    protected Contacts_mdl $contacts_mdl;

    public function __construct()
    {
        $this->contacts_mdl = new Contacts_mdl();
    }

    public function index(): string
    {
        $data = [
            'title'       => 'Contact Us & Branch Locations | ' . $this->comp['company3'],
            'description' => 'Contact ' . $this->comp['company3'] . ' across Navi Mumbai, Delhi, Noida, Gurugram, and Hyderabad. Call ' . $this->comp['phone'] . ' or request a free relocation quote online.',
            'page'        => 'contact',
            'module'      => 'Contacts',
            'view_file'   => 'Modules\Contacts\Views\contacts',
        ];

        return Template::layout2($data);
    }

    private function formatErrors(array $errors): string
    {
        $html = "<div class='alert alert-danger'><ul class='mb-0 ps-3'>";
        foreach ($errors as $err) {
            $html .= '<li>' . esc($err) . '</li>';
        }
        $html .= '</ul></div>';
        return $html;
    }

    public function booking()
    {
        $rules = [
            'name'    => ['label' => 'Name', 'rules' => 'required|trim'],
            'phone'   => ['label' => 'Mobile', 'rules' => 'required|trim|numeric|exact_length[10]'],
            'email'   => ['label' => 'Email', 'rules' => 'permit_empty|trim|valid_email'],
            'message' => ['label' => 'Message', 'rules' => 'permit_empty|trim'],
        ];

        if (!$this->validate($rules)) {
            return $this->response->setBody($this->formatErrors($this->validator->getErrors()));
        }

        $check = $this->contacts_mdl->bookings();
        if ($check) {
            return $this->response->setBody('1');
        }

        return $this->response->setBody("<div class='alert alert-danger'>Failed to submit booking enquiry. Please try again.</div>");
    }

    public function faq()
    {
        $rules = [
            'name'  => ['label' => 'Name', 'rules' => 'required|trim'],
            'phone' => ['label' => 'Mobile', 'rules' => 'required|trim|numeric|exact_length[10]'],
        ];

        if (!$this->validate($rules)) {
            return $this->response->setBody($this->formatErrors($this->validator->getErrors()));
        }

        $check = $this->contacts_mdl->faq();
        if ($check) {
            return $this->response->setBody('1');
        }

        return $this->response->setBody("<div class='alert alert-danger'>Failed to submit question. Please try again.</div>");
    }

    public function contact()
    {
        $rules = [
            'name'  => ['label' => 'Name', 'rules' => 'required|trim'],
            'phone' => ['label' => 'Mobile', 'rules' => 'required|trim|numeric|exact_length[10]'],
            'email' => ['label' => 'Email', 'rules' => 'permit_empty|trim|valid_email'],
        ];

        if (!$this->validate($rules)) {
            return $this->response->setBody($this->formatErrors($this->validator->getErrors()));
        }

        $check = $this->contacts_mdl->contact();
        if ($check) {
            return $this->response->setBody('1');
        }

        return $this->response->setBody("<div class='alert alert-danger'>Failed to submit enquiry. Please try again.</div>");
    }

    public function newsletter()
    {
        $rules = [
            'email' => ['label' => 'Email', 'rules' => 'required|trim|valid_email'],
        ];

        if (!$this->validate($rules)) {
            return $this->response->setBody($this->formatErrors($this->validator->getErrors()));
        }

        $check = $this->contacts_mdl->newsletter();
        if ($check) {
            return $this->response->setBody('1');
        }

        return $this->response->setBody("<div class='alert alert-danger'>Failed to subscribe. Please try again.</div>");
    }

    public function send()
    {
        return $this->contact();
    }

    public function quoteform(array $data = []): string
    {
        $data = array_merge($this->comp, $data, ['comp' => $this->comp]);
        return view('Modules\Contacts\Views\quoteform', $data);
    }

    public function quotemodal(array $data = []): string
    {
        $data = array_merge($this->comp, $data, ['comp' => $this->comp]);
        return view('Modules\Contacts\Views\quotemodal', $data);
    }

    public function review_modal(array $data = []): string
    {
        $data = array_merge($this->comp, $data, ['comp' => $this->comp]);
        return view('Modules\Reviews\Views\reviewmodal', $data);
    }
}
