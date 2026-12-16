<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title><?= htmlspecialchars($title ?? $company3) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php
  if (empty($description)) {
      $description = 'Certified Packers and Movers offers reliable home shifting, office relocation, car and bike transport, air and rail cargo, and warehousing services across India.';
  }
  $geoCity = !empty($city) ? $city : $addressRegion;
  $geoState = !empty($state) ? $state : $companystate;
  if (empty($img)) {
      $img = base_url('assets/images/logo/logo.png');
  }
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $reqUri = $_SERVER['REQUEST_URI'] ?? '/';
  $url = rtrim($scheme . '://' . $host . $reqUri, '/');
  $stateCodes = [
      'Andhra Pradesh' => 'AP', 'Arunachal Pradesh' => 'AR', 'Assam' => 'AS', 'Bihar' => 'BR',
      'Chhattisgarh' => 'CG', 'Goa' => 'GA', 'Gujarat' => 'GJ', 'Haryana' => 'HR',
      'Himachal Pradesh' => 'HP', 'Jharkhand' => 'JH', 'Karnataka' => 'KA', 'Kerala' => 'KL',
      'Madhya Pradesh' => 'MP', 'Maharashtra' => 'MH', 'Manipur' => 'MN', 'Meghalaya' => 'ML',
      'Mizoram' => 'MZ', 'Nagaland' => 'NL', 'Odisha' => 'OR', 'Punjab' => 'PB',
      'Rajasthan' => 'RJ', 'Sikkim' => 'SK', 'Tamil Nadu' => 'TN', 'Telangana' => 'TG',
      'Tripura' => 'TR', 'Uttar Pradesh' => 'UP', 'Uttarakhand' => 'UK', 'West Bengal' => 'WB',
      'Delhi' => 'DL', 'Jammu and Kashmir' => 'JK', 'Ladakh' => 'LA', 'Puducherry' => 'PY',
      'Chandigarh' => 'CH', 'Andaman and Nicobar Islands' => 'AN', 'Lakshadweep' => 'LD',
      'Dadra and Nagar Haveli and Daman and Diu' => 'DN',
  ];
  $stateShortCode = $stateCodes[$geoState] ?? 'MH';
  ?>
  <meta name="description" content="<?= htmlspecialchars($description) ?>">
  <meta name="keywords" content="<?= htmlspecialchars($keywords ?? 'Certified Packers and Movers, Home Shifting, Office Relocation, Air Cargo, Rail Cargo, Car Transport') ?>">
  <link rel="canonical" href="<?= htmlspecialchars($url) ?>">
  <link rel="alternate" hreflang="en-in" href="<?= htmlspecialchars($url) ?>">
  <meta name="author" content="<?= htmlspecialchars($company3) ?>">
  <meta name="copyright" content="<?= htmlspecialchars($company3) ?>">
  <meta name="reply-to" content="<?= htmlspecialchars($replyToMail) ?>">
  <meta property="og:title" content="<?= htmlspecialchars($title ?? $company3) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= htmlspecialchars($company3) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($img) ?>">
  <meta property="og:url" content="<?= htmlspecialchars($url) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
  <meta name="coverage" content="Worldwide">
  <meta name="robots" content="index, follow">
  <meta name="theme-color" content="<?= htmlspecialchars($themeColor) ?>">
  <meta name="HandheldFriendly" content="True">
  <meta name="mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="<?= htmlspecialchars($themeColor) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= htmlspecialchars($title ?? $company3) ?>">
  <meta name="twitter:description" content="<?= htmlspecialchars($description) ?>">
  <meta name="twitter:image" content="<?= htmlspecialchars($img) ?>">
  <meta name="geo.region" content="IN-<?= htmlspecialchars($stateShortCode) ?>">
  <meta name="geo.placename" content="<?= htmlspecialchars($geoCity) ?>">
  <meta name="distribution" content="global">
  <meta name="language" content="en">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/images/icon/favicon-32x32.png') ?>?v=<?= @filemtime(FCPATH . 'assets/images/icon/favicon-32x32.png') ?>">
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/images/icon/favicon-16x16.png') ?>?v=<?= @filemtime(FCPATH . 'assets/images/icon/favicon-16x16.png') ?>">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('assets/images/icon/apple-touch-icon.png') ?>?v=<?= @filemtime(FCPATH . 'assets/images/icon/apple-touch-icon.png') ?>">
  <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/icon/favicon-32x32.png') ?>?v=<?= @filemtime(FCPATH . 'assets/images/icon/favicon-32x32.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/style.css') ?>">

  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "<?= $company3 ?>",
    "url": "<?= $url ?>",
    "logo": "<?= base_url('assets/images/logo/logo.png') ?>"
  }
  </script>
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "LocalBusiness",
    "name": "<?= $company3 ?>",
    "url": "<?= $url ?>",
    "image": ["<?= base_url('assets/images/logo/logo.png') ?>"],
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "<?= $address1 ?>",
      "addressLocality": "<?= $address2 ?>",
      "postalCode": "<?= $postalCode ?>",
      "addressRegion": "<?= $addressRegion ?>",
      "addressCountry": "IN"
    },
    "paymentAccepted": ["Cash", "Master Card", "Visa Card", "Debit Cards", "Cheques", "Credit Card", "UPI"],
    "telephone": "<?= htmlspecialchars($phone, ENT_QUOTES) ?>",
    "email": "<?= htmlspecialchars($mail, ENT_QUOTES) ?>"
  }
  </script>
<?php
$serviceSchemaName = !empty($city) ? ('Packers and Movers in ' . $city) : ($title ?? $company3);
$areaServedName = !empty($city) ? ($city . ', ' . $geoState . ', India') : 'India';
$serviceSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'Service',
    'name' => $serviceSchemaName,
    'serviceType' => 'Packers and Movers, Household Shifting, Office Relocation, Vehicle Transport & Cargo',
    'description' => $description,
    'url' => $url,
    'provider' => [
        '@type' => 'Organization',
        'name' => $company3,
        'url' => site_url(),
    ],
    'areaServed' => [
        '@type' => !empty($city) ? 'City' : 'Country',
        'name' => $areaServedName,
    ],
];
?>
  <script type="application/ld+json">
  <?= json_encode($serviceSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  </script>
<?php if (!empty($city)):
    $cityBreadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => site_url(),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => $geoState,
                'item' => site_url('city/' . (!empty($stateSlug) ? $stateSlug : strtolower(str_replace(' ', '-', $geoState)))),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => 'Packers and Movers in ' . $city,
                'item' => $url,
            ],
        ],
    ];
?>
  <script type="application/ld+json">
  <?= json_encode($cityBreadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  </script>
<?php endif; ?>
<?php if (!empty($cityFaqItems) && is_array($cityFaqItems)):
    $faqMainEntity = [];
    foreach ($cityFaqItems as $fItem) {
        if (!empty($fItem['q']) && !empty($fItem['a'])) {
            $faqMainEntity[] = [
                '@type' => 'Question',
                'name' => $fItem['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $fItem['a'],
                ],
            ];
        }
    }
    if (!empty($faqMainEntity)):
        $faqPageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqMainEntity,
        ];
?>
  <script type="application/ld+json">
  <?= json_encode($faqPageSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  </script>
<?php endif; endif; ?>
</head>
<body>
