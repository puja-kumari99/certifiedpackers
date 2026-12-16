<?php

if (!defined('FCPATH')) {
    define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
}
if (!defined('ROOTPATH')) {
    define('ROOTPATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
}
if (!defined('APPPATH')) {
    define('APPPATH', ROOTPATH . 'app' . DIRECTORY_SEPARATOR);
}
if (!defined('WRITEPATH')) {
    define('WRITEPATH', ROOTPATH . 'writable' . DIRECTORY_SEPARATOR);
}

if (!class_exists('CodeIgniter\Config\BaseConfig')) {
    eval('namespace CodeIgniter\Config; class BaseConfig {}');
}
require_once APPPATH . 'Config/Site.php';

$siteConfig = new \Config\Site();
$comp = $siteConfig->getComp();

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$scriptDir = rtrim(dirname($scriptName), '/');
$appBasePath = preg_replace('#/public$#i', '', $scriptDir);
$fullBaseUrl = $scheme . '://' . $host . ($appBasePath !== '' ? $appBasePath . '/' : '/');

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$relPath = $requestPath;
if ($appBasePath !== '' && strpos($relPath, $appBasePath) === 0) {
    $relPath = substr($relPath, strlen($appBasePath));
}
$relPath = preg_replace('#^/(public/)?(index\.php(?:/|$))?#i', '', $relPath);
$relPath = trim((string) $relPath, '/');

$GLOBALS['__cp_base_url'] = $fullBaseUrl;
$GLOBALS['__cp_segments'] = $relPath !== '' ? explode('/', $relPath) : [];
$GLOBALS['__cp_view_data'] = array_merge($comp, ['site' => $siteConfig, 'comp' => $comp]);

if (!function_exists('esc')) {
    function esc($data, string $context = 'html'): string
    {
        return htmlspecialchars((string) $data, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('base_url')) {
    function base_url(string $path = ''): string
    {
        return $GLOBALS['__cp_base_url'] . ltrim($path, '/');
    }
}

if (!function_exists('site_url')) {
    function site_url(string $path = ''): string
    {
        $clean = ltrim($path, '/');
        if ($clean === '' || $clean === 'home') {
            return $GLOBALS['__cp_base_url'];
        }
        return $GLOBALS['__cp_base_url'] . $clean;
    }
}

if (!function_exists('admin_url')) {
    function admin_url(string $sub = ''): string
    {
        $clean = ltrim($sub, '/');
        return site_url('admin.php' . ($clean !== '' ? '/' . $clean : ''));
    }
}

if (!function_exists('service')) {
    function service(string $name)
    {
        if ($name === 'uri') {
            return new class {
                public function getSegments(): array
                {
                    return $GLOBALS['__cp_segments'];
                }
            };
        }
        if ($name === 'request') {
            return new class {
                public function getPost(?string $key = null)
                {
                    if ($key === null) {
                        return $_POST;
                    }
                    return $_POST[$key] ?? null;
                }
            };
        }
        return null;
    }
}

if (!function_exists('view')) {
    function view(string $viewName, array $data = []): string
    {
        if (!empty($data)) {
            $GLOBALS['__cp_view_data'] = array_merge($GLOBALS['__cp_view_data'], $data);
        }
        $clean = str_replace(['Modules\\', '\\Views\\', '\\'], ['', '/Views/', '/'], $viewName);
        $file = APPPATH . 'Modules/' . $clean . '.php';
        if (!is_file($file)) {
            $file = APPPATH . str_replace('\\', '/', $viewName) . '.php';
        }
        if (!is_file($file)) {
            return '';
        }
        $render = static function (string $__file, array $__vars): string {
            extract($__vars, EXTR_SKIP);
            ob_start();
            include $__file;
            return (string) ob_get_clean();
        };
        return $render($file, $GLOBALS['__cp_view_data']);
    }
}

function cpBridgeDb(): ?PDO
{
    $dbPath = WRITEPATH . 'database.sqlite';
    if (!is_file($dbPath) || !class_exists('PDO')) {
        return null;
    }
    try {
        return new PDO('sqlite:' . $dbPath);
    } catch (Throwable $e) {
        return null;
    }
}

if ($relPath === 'admin' || $relPath === 'admin.php' || strpos($relPath, 'admin/') === 0 || strpos($relPath, 'admin.php/') === 0) {
    require_once FCPATH . 'preview_admin.php';
    cpHandleAdminRoute($relPath, $comp);
}

if ($relPath === 'reviews/submit') {
    header('Content-Type: application/json; charset=UTF-8');
    $db = cpBridgeDb();
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $city = trim((string) ($_POST['city'] ?? ''));
    $desc = trim((string) ($_POST['review'] ?? ($_POST['desc'] ?? '')));
    $stars = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
    if ($name === '' || $email === '' || $desc === '' || !$db) {
        echo json_encode(['status' => 'error', 'message' => 'Name, email, and review experience are required.']);
        exit;
    }
    $chk = $db->prepare('SELECT COUNT(*) FROM reviews WHERE email = ?');
    $chk->execute([$email]);
    if ((int) $chk->fetchColumn() > 0) {
        echo json_encode(['status' => 'error', 'message' => 'You have already submitted a review with this email address.']);
        exit;
    }
    $stmt = $db->prepare("INSERT INTO reviews (b_id, name, email, r_title, r_desc, r_img, stars, views, status, posted_date, city) VALUES (0, ?, ?, ?, ?, '', ?, 0, 0, ?, ?)");
    $stmt->execute([$name, $email, $city !== '' ? $city : 'Customer Review', $desc, $stars, date('Y-m-d H:i:s'), $city]);
    echo json_encode(['status' => 'success', 'message' => 'Thank you! Your review has been submitted for approval.']);
    exit;
}

if ($relPath === 'tracking/track') {
    header('Content-Type: application/json; charset=UTF-8');
    $num = trim((string) ($_POST['trackingNumber'] ?? ''));
    $db = cpBridgeDb();
    if ($num === '' || !$db) {
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid Tracking ID, LR No, or GR No.']);
        exit;
    }
    $stmt = $db->prepare('SELECT * FROM ship_main WHERE gr_no = ? OR tracking_id = ? OR lr_no = ? LIMIT 1');
    $stmt->execute([$num, $num, $num]);
    $main = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$main) {
        echo json_encode(['status' => 'error', 'message' => 'No tracking records found for: ' . esc($num)]);
        exit;
    }
    $tStmt = $db->prepare('SELECT * FROM ship_tracking WHERE sh_id = ? ORDER BY id ASC');
    $tStmt->execute([$main['id']]);
    echo json_encode([
        'status'   => 'success',
        'main'     => [
            'tracking_id' => $main['tracking_id'] ?: ($main['lr_no'] ?: $main['gr_no']),
            'lr_no'       => $main['lr_no'] ?: $main['gr_no'],
            'c_name'      => $main['c_name'] ?? '',
            'ship_from'   => $main['ship_from'] ?? '',
            'ship_to'     => $main['ship_to'] ?? '',
            'ship_type'   => $main['ship_type'] ?? 'Household Shifting',
            'ex_del_date' => $main['ex_del_date'] ?? '',
        ],
        'timeline' => $tStmt->fetchAll(PDO::FETCH_ASSOC),
    ]);
    exit;
}

if ($relPath === 'contacts/booking' || $relPath === 'contacts/contact' || $relPath === 'contact/send' || $relPath === 'contacts/faq' || $relPath === 'contacts/newsletter') {
    if ($relPath === 'contacts/newsletter') {
        $email = trim((string) ($_POST['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<div class='alert alert-danger'><ul class='mb-0 ps-3'><li>Please enter a valid Email address.</li></ul></div>";
            exit;
        }
        if ($db = cpBridgeDb()) {
            $stmt = $db->prepare('INSERT INTO newsletter (email) VALUES (:email)');
            $stmt->execute([':email' => $email]);
        }
        echo '1';
        exit;
    }

    $name = trim((string) ($_POST['name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $errors = [];
    if ($name === '') {
        $errors[] = 'The Name field is required.';
    }
    if ($phone === '' || !preg_match('/^\d{10}$/', $phone)) {
        $errors[] = 'The Mobile field must be a 10-digit number.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'The Email field must contain a valid email address.';
    }
    if (!empty($errors)) {
        echo "<div class='alert alert-danger'><ul class='mb-0 ps-3'>";
        foreach ($errors as $err) {
            echo '<li>' . esc($err) . '</li>';
        }
        echo '</ul></div>';
        exit;
    }

    if ($db = cpBridgeDb()) {
        $db->exec('PRAGMA journal_mode = WAL');
        $db->exec('PRAGMA busy_timeout = 3000');
        if ($relPath === 'contacts/booking') {
            $msg = trim((string) ($_POST['message'] ?? ($_POST['msg'] ?? '')));
            $movingDate = trim((string) ($_POST['moving_date'] ?? ''));
            $serviceType = trim((string) ($_POST['service_type'] ?? ''));
            $sourcePage = substr(trim((string) ($_POST['source_page'] ?? ($_SERVER['HTTP_REFERER'] ?? ''))), 0, 200);
            $stmt = $db->prepare('INSERT INTO bookings (name, email, phone, mfrom, mto, date, category, msg, status, source_page, timestamp) VALUES (:name, :email, :phone, :mfrom, :mto, :date, :category, :msg, :status, :source_page, :ts)');
            $stmt->execute([
                ':name'        => $name,
                ':email'       => $email,
                ':phone'       => $phone,
                ':mfrom'       => trim((string) ($_POST['mfrom'] ?? '')),
                ':mto'         => trim((string) ($_POST['mto'] ?? '')),
                ':date'        => $movingDate,
                ':category'    => $serviceType,
                ':msg'         => $msg,
                ':status'      => 'not_converted',
                ':source_page' => $sourcePage,
                ':ts'          => date('Y-m-d H:i:s'),
            ]);
        } elseif ($relPath === 'contacts/faq') {
            $stmt = $db->prepare('INSERT INTO faq (name, phone, question, status, timestamp) VALUES (:name, :phone, :question, :status, :ts)');
            $stmt->execute([
                ':name'     => $name,
                ':phone'    => $phone,
                ':question' => trim((string) ($_POST['question'] ?? '')),
                ':status'   => 'new',
                ':ts'       => date('Y-m-d H:i:s'),
            ]);
        } else {
            $stmt = $db->prepare('INSERT INTO contacts (name, phone, message, email, status, timestamp) VALUES (:name, :phone, :message, :email, :status, :ts)');
            $stmt->execute([
                ':name'    => $name,
                ':phone'   => $phone,
                ':message' => trim((string) ($_POST['message'] ?? '')),
                ':email'   => $email,
                ':status'  => 'new',
                ':ts'      => date('Y-m-d H:i:s'),
            ]);
        }
    }
    echo '1';
    exit;
}

$layout = 'layout2';
$routeData = [];

$serviceRouteMap = [
    'services'                        => ['services_page', 'Our Services | ' . $comp['company3']],
    'our-services'                    => ['services_page', 'Our Services | ' . $comp['company3']],
    'home-shifting-services'          => ['home_relocation', 'Home Shifting Services | ' . $comp['company3']],
    'office-shifting-services'        => ['office', 'Office Relocation Services | ' . $comp['company3']],
    'packing-unpacking-services'      => ['packing', 'Packing and Unpacking Services | ' . $comp['company3']],
    'loading-unloading-services'      => ['loading', 'Loading and Unloading Services | ' . $comp['company3']],
    'car-transportation-services'     => ['car', 'Car & Bike Transportation Services | ' . $comp['company3']],
    'warehousing-services'            => ['warehousing', 'Warehousing & Storage Services | ' . $comp['company3']],
    'transit-insurance-services'      => ['insurance', 'Transit Insurance Services | ' . $comp['company3']],
    'door-to-door-shifting-services'  => ['door', 'Door to Door Shifting Services | ' . $comp['company3']],
    'air-cargo-services'              => ['air_cargo', 'Domestic & International Air Cargo Services | ' . $comp['company3']],
    'rail-cargo-services'             => ['rail_cargo', 'Rail & Rajdhani Train Cargo Services | ' . $comp['company3']],
    'same-day-cargo-services'         => ['same_day_cargo', 'Same Day & Urgent Cargo Courier Services | ' . $comp['company3']],
    'transport-cargo-services'        => ['transport_cargo', 'Road Transport & Container Cargo Services | ' . $comp['company3']],
    'plants-pets-transport-services'  => ['plants_pets', 'Plants & Pets Transport Services | ' . $comp['company3']],
];

$directStates = [
    'bihar', 'delhi', 'west-bengal', 'gujarat', 'punjab', 'maharashtra', 'haryana',
    'rajasthan', 'uttar-pradesh', 'jharkhand', 'assam', 'karnataka', 'bangalore', 'tamil-nadu', 'telangana',
];

$legacyRedirects = [
    'about.php'                                 => 'about',
    'contact.php'                               => 'contacts',
    'testimonial.php'                           => 'testimonials',
    'home-office-relocation.php'                => 'home-shifting-services',
    'bike-car-transport.php'                    => 'car-transportation-services',
    'domestic-air-cargo.php'                    => 'air-cargo-services',
    'international-air-cargo.php'               => 'air-cargo-services',
    'rail-cargo.php'                            => 'rail-cargo-services',
    'rajdhani-train-cargo.php'                  => 'rail-cargo-services',
    'same-day-cargo.php'                        => 'same-day-cargo-services',
    'transport-cargo.php'                       => 'transport-cargo-services',
    'plant-pets-transport.php'                  => 'plants-pets-transport-services',
    'pickup-drop-courier-services-in-delhi.php' => 'door-to-door-shifting-services',
    'cargo-logistics-company-in-delhi.php'      => 'transport-cargo-services',
    'cargo-services-in-delhi-ncr.php'           => 'air-cargo-services',
];
$relKey = strtolower($relPath);
if (isset($legacyRedirects[$relKey])) {
    header('Location: ' . site_url($legacyRedirects[$relKey]), true, 301);
    exit;
}

if ($relPath === '' || $relPath === 'home') {
    $layout = 'layout1';
    $routeData = [
        'title'       => 'Certified Packers and Movers | Trusted Relocation, Air & Rail Cargo Services in India',
        'description' => 'Certified Packers and Movers offers safe, affordable home shifting, office relocation, car & bike transport, domestic & international air cargo, rail cargo, and warehousing services across India.',
        'module'      => 'Home',
        'view_file'   => 'Modules\Home\Views\home',
    ];
} elseif ($relPath === 'about' || $relPath === 'about-us') {
    $routeData = ['title' => 'About Us | ' . $comp['company3'], 'module' => 'About', 'view_file' => 'Modules\About\Views\about'];
} elseif ($relPath === 'why-choose-us') {
    $routeData = ['title' => 'Why Choose ' . $comp['company3'], 'module' => 'About', 'view_file' => 'Modules\About\Views\choose'];
} elseif ($relPath === 'testimonials') {
    $routeData = ['title' => 'Client Testimonials | ' . $comp['company3'], 'module' => 'About', 'view_file' => 'Modules\About\Views\testimonials'];
} elseif ($relPath === 'clients') {
    $routeData = ['title' => 'Our Clients | ' . $comp['company3'], 'module' => 'About', 'view_file' => 'Modules\About\Views\clients'];
} elseif ($relPath === 'faqs') {
    $routeData = ['title' => 'Frequently Asked Questions | ' . $comp['company3'], 'module' => 'About', 'view_file' => 'Modules\About\Views\faqs'];
} elseif ($relPath === 'privacy' || $relPath === 'privacy-policy') {
    $routeData = ['title' => 'Privacy Policy | ' . $comp['company3'], 'module' => 'About', 'view_file' => 'Modules\About\Views\privacy'];
} elseif ($relPath === 'terms' || $relPath === 'terms-and-conditions') {
    $routeData = ['title' => 'Terms & Conditions | ' . $comp['company3'], 'module' => 'About', 'view_file' => 'Modules\About\Views\terms'];
} elseif ($relPath === 'contacts' || $relPath === 'contact-us' || $relPath === 'contact') {
    $routeData = ['title' => 'Contact Us & Branch Locations | ' . $comp['company3'], 'module' => 'Contacts', 'view_file' => 'Modules\Contacts\Views\contacts'];
} elseif ($relPath === 'photo-gallery' || $relPath === 'gallery/photo_gallery') {
    $routeData = ['title' => 'Photo Gallery | ' . $comp['company3'], 'module' => 'Gallery', 'view_file' => 'Modules\Gallery\Views\photo_gallery'];
} elseif ($relPath === 'tracking') {
    $routeData = ['title' => 'Track Your Shipment | ' . $comp['company3'], 'page' => 'tracking', 'module' => 'Tracking', 'view_file' => 'Modules\Tracking\Views\tracking'];
} elseif ($relPath === 'reviews') {
    $db = cpBridgeDb();
    $reviewsRows = $db ? $db->query('SELECT * FROM reviews WHERE status = 1 ORDER BY r_id DESC')->fetchAll(PDO::FETCH_OBJ) : [];
    $routeData = ['title' => 'Customer Reviews | ' . $comp['company3'], 'page' => 'reviews', 'module' => 'Reviews', 'reviews' => $reviewsRows, 'total_rows' => count($reviewsRows), 'per_page' => 9, 'offset' => 0, 'star_filter' => null, 'view_file' => 'Modules\Reviews\Views\reviews'];
} elseif ($relPath === 'blog' || $relPath === 'blog/view') {
    $db = cpBridgeDb();
    $blogs = $db ? $db->query('SELECT * FROM blog ORDER BY b_id DESC LIMIT 12')->fetchAll(PDO::FETCH_OBJ) : [];
    $routeData = ['title' => 'Relocation Blog | ' . $comp['company3'], 'page' => 'blog', 'module' => 'Blog', 'blogs' => $blogs, 'recent_posts' => array_slice($blogs, 0, 5), 'total' => count($blogs), 'per_page' => 12, 'offset' => 0, 'view_file' => 'Modules\Blog\Views\blog'];
} elseif ($relPath === 'our-network' || $relPath === 'city') {
    $routeData = ['title' => 'All India Service Network | ' . $comp['company3'], 'module' => 'City', 'view_file' => 'Modules\City\Views\states'];
} elseif (isset($serviceRouteMap[$relPath])) {
    $routeData = ['title' => $serviceRouteMap[$relPath][1], 'module' => 'Services', 'view_file' => 'Modules\Services\Views\\' . $serviceRouteMap[$relPath][0]];
} elseif (preg_match('#^packers-movers-([a-z0-9-]+)-india$#i', $relPath, $m) || in_array(strtolower($relPath), $directStates, true)) {
    $stSlug = $m[1] ?? strtolower($relPath);
    $stName = ucwords(str_replace('-', ' ', $stSlug));
    $routeData = ['state' => $stName, 'stateName' => $stName, 'stateSlug' => $stSlug, 'title' => $comp['company3'] . ' in ' . $stName, 'module' => 'City', 'view_file' => 'Modules\City\Views\city_list'];
} elseif (preg_match('#^([a-z0-9-]+)-packers-movers-([a-z0-9-]+)$#i', $relPath, $m)) {
    $ctName = urldecode(ucwords(str_replace('-', ' ', $m[1])));
    $stName = ucwords(str_replace('-', ' ', $m[2]));
    $routeData = ['city' => $ctName, 'cityName' => $ctName, 'state' => $stName, 'stateName' => $stName, 'stateSlug' => strtolower($m[2]), 'title' => 'Best Packers and Movers in ' . $ctName . ' | ' . $comp['company3'], 'module' => 'City', 'view_file' => 'Modules\City\Views\view_service'];
} elseif (preg_match('#^city/([a-z0-9-]+)/([a-z0-9-]+)$#i', $relPath, $m)) {
    $stName = ucwords(str_replace('-', ' ', $m[1]));
    $ctName = urldecode(ucwords(str_replace('-', ' ', $m[2])));
    $routeData = ['city' => $ctName, 'cityName' => $ctName, 'state' => $stName, 'stateName' => $stName, 'stateSlug' => strtolower($m[1]), 'title' => 'Best Packers and Movers in ' . $ctName . ' | ' . $comp['company3'], 'module' => 'City', 'view_file' => 'Modules\City\Views\view_service'];
} elseif (preg_match('#^city/([a-z0-9-]+)$#i', $relPath, $m)) {
    $stSlug = strtolower($m[1]);
    $stName = ucwords(str_replace('-', ' ', $stSlug));
    $routeData = ['state' => $stName, 'stateName' => $stName, 'stateSlug' => $stSlug, 'title' => $comp['company3'] . ' in ' . $stName, 'module' => 'City', 'view_file' => 'Modules\City\Views\city_list'];
} else {
    http_response_code(404);
    $routeData = ['title' => 'Page Not Found | ' . $comp['company3'], 'module' => 'Home', 'view_file' => 'Modules\Home\Views\error'];
}

$GLOBALS['__cp_view_data'] = array_merge($GLOBALS['__cp_view_data'], $routeData);
$GLOBALS['__cp_view_data']['data'] = $GLOBALS['__cp_view_data'];

echo view('Modules\Template\Views\header');
echo view('Modules\Template\Views\navigation');
if ($layout === 'layout1') {
    echo view('Modules\Template\Views\slider');
}
echo view('Modules\Template\Views\body');
echo view('Modules\Template\Views\footer');
