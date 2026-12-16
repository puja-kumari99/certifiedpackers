
<?php
$cityName = strtolower(trim($city));

if ($cityName == 'dwarka'):

    $testimonials = [
        [
            'type' => 'Car Move',
            'review' => 'The enclosed car carrier worked well. My vehicle reached Dwarka in clean condition with phone updates throughout the trip.',
            'initials' => 'AP',
            'name' => 'Amit Patel',
            'location' => 'Navi Mumbai to Delhi
'
        ],
        [
            'type' => 'Household move',
            'review' => 'The crew packed crockery and furniture cleanly and delivered on the promised date.',
            'initials' => 'PS',
            'name' => 'Priya Sharma',
            'location' => 'Delhi to Bengaluru'
        ],
        [
            'type' => 'office and air cargo,',
            'review' => 'Clear paperwork and timely dispatch saved us hours of follow-up.',
            'initials' => 'RK',
            'name' => 'Rajesh Kumar',
            'location' => 'Mumbai to Hyderabad'
        ]
    ];
    elseif($cityName=='lajpat nagar'):

    $testimonials = [
        [
            'type' => 'Household move',
            'review' => 'The crew worked patiently while sorting, bubble-wrapping, and unpacking our wooden furniture, glass tables, and kitchen boxes.',
            'initials' => 'MD',
            'name' => 'Meera Desai',
            'location' => 'Noida to Pune'
        ],
        [
            'type' => 'Household move',
            'review' => 'Their team reached on time, wrapped everything in corrugated sheets and waterproof film, and unloaded every room without scrapes.',
            'initials' => 'SM',
            'name' => 'Suresh Menon',
            'location' => 'Gurugram to Kolkata'
        ],
        [
            'type' => 'Office move',
            'review' => 'Our office relocation in Kondapur was scheduled over the weekend so our workstations were ready before Monday morning.',
            'initials' => 'AS',
            'name' => 'Ananya Reddy',
            'location' => 'Hyderabad'
        ]
    ];

elseif ($cityName == 'mumbai' || $cityName == 'navi mumbai'):

    $testimonials = [
        [
            'type' => 'Household',
            'review' => 'The crew handled our furniture and kitchen glassware carefully during packing. The pickup and delivery schedule was properly coordinated.',
            'initials' => 'SM',
            'name' => 'Suresh Menon',
            'location' => 'Navi Mumbai to Kolkata'
        ],
        [
            'type' => 'Corporate',
            'review' => 'Our office relocation was planned around our working schedule. Furniture and workstations were packed and shifted in an organized manner.',
            'initials' => 'AP',
            'name' => 'Anita Patel',
            'location' => 'Mumbai Office Move'
        ],
        [
            'type' => 'Home + Car',
            'review' => 'The team coordinated our household and car transportation from Navi Mumbai. We received updates during the relocation.',
            'initials' => 'VK',
            'name' => 'Vivek Kulkarni',
            'location' => 'Navi Mumbai to Pune'
        ]
    ];

elseif (
    $cityName == 'delhi' ||
    $cityName == 'new delhi' ||
    $cityName == 'central delhi'
):

    $testimonials = [
        [
            'type' => 'Household',
            'review' => 'The packing team organized our household shifting and handled furniture, appliances, and fragile items with care.',
            'initials' => 'AS',
            'name' => 'Amit Sharma',
            'location' => 'Delhi to Chandigarh'
        ],
        [
            'type' => 'Corporate',
            'review' => 'Our office relocation was completed according to the planned schedule. The team handled office furniture and equipment systematically.',
            'initials' => 'NG',
            'name' => 'Neha Gupta',
            'location' => 'Delhi Office Move'
        ],
        [
            'type' => 'Home + Car',
            'review' => 'The household goods and vehicle shifting arrangements were coordinated properly. The team kept us informed about the delivery.',
            'initials' => 'RS',
            'name' => 'Rohit Singh',
            'location' => 'Delhi to Jaipur'
        ]
    ];

else:

    $testimonials = [
        [
            'type' => 'Household',
            'review' => 'The team helped us with household packing, furniture protection, and transportation. The relocation was handled in an organized manner.',
            'initials' => 'SM',
            'name' => 'Suresh Mehta',
            'location' => $city . ' Household Move'
        ],
        [
            'type' => 'Corporate',
            'review' => 'Our office shifting was planned around our schedule. The team coordinated packing, loading, and delivery of office furniture.',
            'initials' => 'AR',
            'name' => 'Ananya Rao',
            'location' => $city . ' Office Move'
        ],
        [
            'type' => 'Home + Car',
            'review' => 'The team coordinated our household goods and car transportation. We received regular updates throughout the relocation.',
            'initials' => 'VJ',
            'name' => 'Vikram Joshi',
            'location' => $city . ' Relocation'
        ]
    ];

endif;
?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">

        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4"
             data-animate="bottom" data-delay="1">

            <div>
                <span class="cp-eyebrow mb-2">Customer Stories</span>

                <h2 class="cp-display-h2 mb-1">
                    What Our <strong class="fw-bold">Customers Say</strong>
                </h2>

                <p class="small text-muted mb-0">
                    Relocation experiences from families and corporate teams who moved with <?= esc($company3) ?>.
                </p>
            </div>

            <a href="<?= site_url('testimonials') ?>" class="btn cp-btn-pill-navy">
                <span>Read all reviews</span>
                <span class="cp-arrow-badge cp-arrow-badge-white">
                    <i class="bi bi-arrow-up-right"></i>
                </span>
            </a>
        </div>

        <div class="row g-3">

            <?php foreach ($testimonials as $index => $testimonial): ?>

            <div class="col-md-6 col-lg-3"
                 data-animate="bottom"
                 data-delay="<?= $index + 1 ?>">

                <div class="cp-story-card d-flex flex-column">

                    <div class="d-flex align-items-center justify-content-between mb-3">

                        <span class="cp-story-stars" aria-label="5 out of 5 stars">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </span>

                        <span class="cp-branch-pill-badge">
                            <?= esc($testimonial['type']) ?>
                        </span>

                    </div>

                    <p class="small text-dark lh-lg flex-grow-1 mb-4">
                        "<?= esc($testimonial['review']) ?>"
                    </p>

                    <div class="d-flex align-items-center gap-2 pt-3 border-top">

                        <span class="cp-story-initials">
                            <?= esc($testimonial['initials']) ?>
                        </span>

                        <div>
                            <div class="small fw-bold text-dark">
                                <?= esc($testimonial['name']) ?>
                            </div>

                            <div class="small text-muted">
                                <?= esc($testimonial['location']) ?>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <?php if ($index == 0): ?>

            <div class="col-md-6 col-lg-3"
                 data-animate="bottom" data-delay="2">

                <div class="cp-story-photo-card d-flex flex-column justify-content-end p-4 text-white">

                    <img src="<?= base_url('assets/images/home/customer-story.webp') ?>"
                         alt="Family unpacking boxes at home"
                         loading="lazy">

                    <div class="cp-bento-overlay"></div>

                    <div class="position-relative">
                        <span class="cp-hero-pill-badge mb-2">
                            Customer Moves
                        </span>

                        <p class="h5 fw-bold mb-1">
                            Packed cleanly. Delivered on schedule.
                        </p>

                        <p class="small opacity-75 mb-0">
                            Handled door-to-door by our regional crew.
                        </p>
                    </div>

                </div>
            </div>

            <?php endif; ?>

            <?php endforeach; ?>

        </div>
    </div>
</section>
