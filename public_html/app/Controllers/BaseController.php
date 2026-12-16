<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * Site company configuration accessible in all controllers ($this->comp['company3'], etc.)
     *
     * @var array<string, mixed>
     */
    public $comp = [];

    /**
     * Database connection instance accessible in all controllers ($this->db)
     * Configured once in app/Config/Database.php
     *
     * @var \CodeIgniter\Database\BaseConnection|null
     */
    public $db = null;

    /**
     * Helpers loaded automatically for all controllers.
     *
     * @var list<string>
     */
    protected $helpers = ['url', 'html', 'form'];

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload company details ($this->comp) exactly like CI3
        $site = config('Site');
        if ($site && method_exists($site, 'getComp')) {
            $this->comp = $site->getComp();
        } else {
            $this->comp = [
                'company3'      => 'Certified Packers and Movers',
                'companydomain' => 'certifiedpackermover.com',
                'phone'         => '+91 8882753090',
                'phonehtml'     => 'tel:+918882753090',
                'phone1'        => '+91 8744808027',
                'phonehtml1'    => 'tel:+918744808027',
                'mail'          => 'info@certifiedpackermover.com',
                'mailhtml'      => 'mailto:info@certifiedpackermover.com',
                'supportmail'   => 'info@certifiedpackermover.com',
                'replyToMail'   => 'info@certifiedpackermover.com',
                'whatsapphtml'  => 'https://api.whatsapp.com/send/?phone=918882753090&text&type=phone_number&app_absent=0',
                'address'       => 'Plot-E, Shop No 04, Anmol Darashan CHS, 101, Sector 3, Sector 4, Kharghar, Navi Mumbai, Maharashtra 410210',
                'address1'      => 'Plot-E, Shop No 04, Anmol Darashan CHS, 101, Sector 3, Sector 4, Kharghar',
                'address2'      => 'Kharghar, Navi Mumbai',
                'addressRegion' => 'Maharashtra',
                'postalCode'    => '410210',
                'companystate'  => 'Maharashtra',
                'themeColor'    => '#385CBB',
                'facebookhtml'  => '',
                'twitterhtml'   => '',
                'instagramhtml' => '',
                'linkedinhtml'  => '',
                'youtubehtml'   => '',
            ];
        }

        // Single database connection point - configured in app/Config/Database.php
        try {
            $this->db = \Config\Database::connect();
            if ($this->db !== null) {
                \App\Libraries\SqliteSchema::ensure($this->db);
            }
        } catch (\Throwable $e) {
            $this->db = null;
        }
    }
}
