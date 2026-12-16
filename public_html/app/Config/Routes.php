<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->set404Override('\Modules\Home\Controllers\Home::error');

$routes->get('/', '\Modules\Home\Controllers\Home::index');
$routes->get('home', '\Modules\Home\Controllers\Home::index');
$routes->get('error', '\Modules\Home\Controllers\Home::error');
$routes->get('home/error', '\Modules\Home\Controllers\Home::error');

$routes->get('about', '\Modules\About\Controllers\About::index');
$routes->get('about-us', '\Modules\About\Controllers\About::index');
$routes->get('why-choose-us', '\Modules\About\Controllers\About::choose');
$routes->get('testimonials', '\Modules\About\Controllers\About::testimonials');
$routes->get('clients', '\Modules\About\Controllers\About::clients');
$routes->get('faqs', '\Modules\About\Controllers\About::faqs');
$routes->get('privacy-policy', '\Modules\About\Controllers\About::privacy');
$routes->get('privacy', '\Modules\About\Controllers\About::privacy');
$routes->get('terms-and-conditions', '\Modules\About\Controllers\About::terms');
$routes->get('terms', '\Modules\About\Controllers\About::terms');

$routes->get('contacts', '\Modules\Contacts\Controllers\Contacts::index');
$routes->get('contact-us', '\Modules\Contacts\Controllers\Contacts::index');
$routes->get('contact', '\Modules\Contacts\Controllers\Contacts::index');
$routes->match(['GET', 'POST'], 'contacts/booking', '\Modules\Contacts\Controllers\Contacts::booking');
$routes->match(['GET', 'POST'], 'contacts/contact', '\Modules\Contacts\Controllers\Contacts::contact');
$routes->match(['GET', 'POST'], 'contacts/faq', '\Modules\Contacts\Controllers\Contacts::faq');
$routes->match(['GET', 'POST'], 'contacts/newsletter', '\Modules\Contacts\Controllers\Contacts::newsletter');
$routes->post('contact/send', '\Modules\Contacts\Controllers\Contacts::send');
$routes->get('contacts/quoteform', '\Modules\Contacts\Controllers\Contacts::quoteform');
$routes->get('contacts/quotemodal', '\Modules\Contacts\Controllers\Contacts::quotemodal');
$routes->get('contacts/review_modal', '\Modules\Contacts\Controllers\Contacts::review_modal');

$routes->get('services', '\Modules\Services\Controllers\Services::servicesPage');
$routes->get('our-services', '\Modules\Services\Controllers\Services::servicesPage');
$routes->get('home-shifting-services', '\Modules\Services\Controllers\Services::homeRelocation');
$routes->get('office-shifting-services', '\Modules\Services\Controllers\Services::office');
$routes->get('packing-unpacking-services', '\Modules\Services\Controllers\Services::packing');
$routes->get('loading-unloading-services', '\Modules\Services\Controllers\Services::loading');
$routes->get('car-transportation-services', '\Modules\Services\Controllers\Services::car');
$routes->get('warehousing-services', '\Modules\Services\Controllers\Services::warehousing');
$routes->get('transit-insurance-services', '\Modules\Services\Controllers\Services::insurance');
$routes->get('door-to-door-shifting-services', '\Modules\Services\Controllers\Services::door');
$routes->get('air-cargo-services', '\Modules\Services\Controllers\Services::airCargo');
$routes->get('rail-cargo-services', '\Modules\Services\Controllers\Services::railCargo');
$routes->get('same-day-cargo-services', '\Modules\Services\Controllers\Services::sameDayCargo');
$routes->get('transport-cargo-services', '\Modules\Services\Controllers\Services::transportCargo');
$routes->get('plants-pets-transport-services', '\Modules\Services\Controllers\Services::plantsPets');
$routes->get('services/(:segment)', '\Modules\Services\Controllers\Services::detail/$1');

$routes->get('photo-gallery', '\Modules\Gallery\Controllers\Gallery::photo_gallery');
$routes->get('video-gallery', '\Modules\Gallery\Controllers\Gallery::video_gallery');
$routes->get('gallery/photo_gallery', '\Modules\Gallery\Controllers\Gallery::photo_gallery');
$routes->get('gallery/video_gallery', '\Modules\Gallery\Controllers\Gallery::video_gallery');

$routes->get('our-network', '\Modules\City\Controllers\City::index');
$routes->get('city', '\Modules\City\Controllers\City::index');
$routes->get('packers-movers-(:segment)-india', '\Modules\City\Controllers\City::state/$1');
$routes->get('(:segment)-packers-movers-(:segment)', '\Modules\City\Controllers\City::cityDetail/$2/$1');
$routes->get('city/(:segment)', '\Modules\City\Controllers\City::state/$1');
$routes->get('city/(:segment)/(:segment)', '\Modules\City\Controllers\City::cityDetail/$1/$2');

$states = [
    'bihar',
    'delhi',
    'west-bengal',
    'gujarat',
    'punjab',
    'maharashtra',
    'haryana',
    'rajasthan',
    'uttar-pradesh',
    'jharkhand',
    'assam',
    'karnataka',
    'bangalore',
    'tamil-nadu',
    'telangana',
];
foreach ($states as $st) {
    $routes->get($st, '\Modules\City\Controllers\City::state/' . $st);
}

$routes->get('tracking', '\Modules\Tracking\Controllers\Tracking::index');
$routes->post('tracking/track', '\Modules\Tracking\Controllers\Tracking::track');

$routes->get('blog', '\Modules\Blog\Controllers\Blog::index');
$routes->get('blog/view', '\Modules\Blog\Controllers\Blog::view');
$routes->get('blog/view/(:num)', '\Modules\Blog\Controllers\Blog::view/$1');
$routes->get('blog/(:segment)', '\Modules\Blog\Controllers\Blog::read/$1');

$routes->get('reviews', '\Modules\Reviews\Controllers\Reviews::index');
$routes->post('reviews/submit', '\Modules\Reviews\Controllers\Reviews::submit');
$routes->get('reviews/single/(:num)', '\Modules\Reviews\Controllers\Reviews::single/$1');

$routes->get('login/logout', '\Modules\Admin\Controllers\AuthController::logout');
$routes->get('logout', '\Modules\Admin\Controllers\AuthController::logout');

if (is_file(ROOTPATH . 'admin/routes.php')) {
    require ROOTPATH . 'admin/routes.php';
}
