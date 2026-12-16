<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<?php
$testimonialsList = array(
    array('name' => 'Priya Sharma', 'initials' => 'PS', 'route' => 'Delhi to Bengaluru', 'tag' => 'Household', 'rating' => 5, 'text' => 'Moving a 2BHK household from Delhi to Bengaluru looked daunting at first, but the crew packed crockery and furniture cleanly and delivered on the date promised.'),
    array('name' => 'Rajesh Kumar', 'initials' => 'RK', 'route' => 'Mumbai to Hyderabad', 'tag' => 'Office + Air', 'rating' => 5, 'text' => 'Booked door-to-door office shifting and air cargo for urgent work equipment. Clear paperwork and timely dispatch saved us hours of follow-up.'),
    array('name' => 'Amit Patel', 'initials' => 'AP', 'route' => 'Navi Mumbai to Delhi', 'tag' => 'Car Carrier', 'rating' => 4.5, 'text' => 'The enclosed car carrier worked well. My vehicle reached Dwarka in clean condition with phone updates throughout the trip.'),
    array('name' => 'Meera Desai', 'initials' => 'MD', 'route' => 'Noida to Pune', 'tag' => 'Household', 'rating' => 5, 'text' => 'The crew worked patiently while sorting, bubble-wrapping, and unpacking our wooden furniture, glass tables, and kitchen boxes.'),
    array('name' => 'Suresh Menon', 'initials' => 'SM', 'route' => 'Gurugram to Kolkata', 'tag' => 'Household', 'rating' => 5, 'text' => 'Their team reached on time, wrapped everything in corrugated sheets and waterproof film, and unloaded every room without scrapes.'),
    array('name' => 'Ananya Reddy', 'initials' => 'AR', 'route' => 'Hyderabad Office Move', 'tag' => 'Corporate', 'rating' => 5, 'text' => 'Our office relocation in Kondapur was scheduled over the weekend so our workstations were ready before Monday morning.')
);
?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4" data-animate="bottom" data-delay="1">
            <div>
                <span class="cp-eyebrow mb-2">Customer Stories</span>
                <h2 class="cp-display-h2 mb-1">Client <strong class="fw-bold">Testimonials</strong></h2>
                <p class="cp-lead-copy mb-0">
                    Move feedback shared by families and corporate teams who relocated with <?= esc($company3) ?>.
                </p>
            </div>
            <button type="button" class="btn cp-btn-pill-blue" data-bs-toggle="modal" data-bs-target="#qteModal">
                <span>Book Your Move</span>
                <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-arrow-up-right"></i></span>
            </button>
        </div>

        <div class="row g-3">
            <?php foreach ($testimonialsList as $idx => $item): ?>
                <div class="col-lg-4 col-md-6" data-animate="bottom" data-delay="<?= ($idx % 3) + 1 ?>">
                    <div class="cp-story-card d-flex flex-column">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="cp-story-stars" aria-label="<?= esc($item['rating']) ?> out of 5 stars">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi <?= $item['rating'] == 5 ? 'bi-star-fill' : 'bi-star-half' ?>"></i>
                            </span>
                            <span class="cp-branch-pill-badge"><?= esc($item['tag']) ?></span>
                        </div>
                        <p class="small text-dark lh-lg flex-grow-1 mb-4">"<?= esc($item['text']) ?>"</p>
                        <div class="d-flex align-items-center gap-2 border-top pt-3">
                            <span class="cp-story-initials"><?= esc($item['initials']) ?></span>
                            <div>
                                <div class="small fw-bold text-dark"><?= esc($item['name']) ?></div>
                                <div class="small text-muted"><?= esc($item['route']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
