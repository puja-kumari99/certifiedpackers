<?= view('Modules\Template\Views\dynamic_breadcrumb') ?>

<section class="py-5 bg-white">
    <div class="container py-lg-2">
        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-lg-6" data-animate="bottom" data-delay="1">
                <span class="cp-eyebrow mb-2">24/7 Support Desk</span>
                <h2 class="cp-display-h2 mb-3">Reach Out to <strong class="fw-bold"><?= esc($company3) ?></strong></h2>
                <p class="cp-lead-copy mb-4">
                    Planning a house shift, office relocation, car transport, or urgent air and rail parcel move? Call our central helpline or send a message below to connect with your nearest branch.
                </p>

                <div class="d-grid gap-3">
                    <div class="cp-inner-card p-3 p-sm-4 d-flex align-items-center gap-3">
                        <span class="cp-bento-icon-box flex-shrink-0"><i class="bi bi-telephone-fill"></i></span>
                        <div>
                            <p class="cp-quote-label mb-1">Central Helpline</p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="<?= $phonehtml ?>" class="fw-bold text-dark text-decoration-none"><?= esc($phone) ?></a>
                                <a href="<?= $phonehtml1 ?>" class="fw-bold text-dark text-decoration-none"><?= esc($phone1) ?></a>
                            </div>
                        </div>
                    </div>

                    <div class="cp-inner-card p-3 p-sm-4 d-flex align-items-center gap-3">
                        <span class="cp-bento-icon-box flex-shrink-0"><i class="bi bi-envelope-fill"></i></span>
                        <div>
                            <p class="cp-quote-label mb-1">Official Email</p>
                            <a href="<?= $mailhtml ?>" class="fw-bold text-dark text-decoration-none"><?= esc($mail) ?></a>
                        </div>
                    </div>

                    <div class="cp-inner-card p-3 p-sm-4 d-flex align-items-start gap-3">
                        <span class="cp-bento-icon-box flex-shrink-0"><i class="bi bi-geo-alt-fill"></i></span>
                        <div>
                            <p class="cp-quote-label mb-1">Head Office (Kharghar, Navi Mumbai)</p>
                            <address class="mb-0 small text-muted lh-base"><?= esc($address) ?></address>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6" data-animate="bottom" data-delay="2">
                <div class="cp-quote-frame">
                    <div class="cp-quote-banner">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="cp-dot-pulse"></span>
                                <span class="small fw-semibold text-white">Direct Branch Support</span>
                            </div>
                            <span class="cp-hero-quote-badge">
                                <i class="bi bi-clock-fill me-1"></i> Quick Callback
                            </span>
                        </div>
                    </div>

                    <div class="cp-quote-inner">
                        <div class="mb-3 pb-2 border-bottom">
                            <h2 class="h5 fw-bold text-dark mb-1">Send Us a Message</h2>
                            <p class="small text-muted mb-0">Share your moving route or query and our coordinator will call back promptly.</p>
                        </div>

                        <form method="post" id="getintouchform" class="row g-3 ajax-form" data-url="<?= site_url('contacts/contact') ?>" data-result="resulttouch">
                            <div class="col-12 field-wrap">
                                <label for="contactname" class="cp-quote-label">Full Name</label>
                                <input type="text" name="name" id="contactname" placeholder="Enter your full name" class="form-control cp-quote-input">
                            </div>
                            <div class="col-sm-6 field-wrap">
                                <label for="contactemail" class="cp-quote-label">Email Address</label>
                                <input type="email" name="email" id="contactemail" placeholder="Enter your email" class="form-control cp-quote-input">
                            </div>
                            <div class="col-sm-6 field-wrap">
                                <label for="contactphone" class="cp-quote-label">Phone Number</label>
                                <input type="tel" name="phone" id="contactphone" placeholder="10-digit mobile number" minlength="10" maxlength="10" class="form-control cp-quote-input">
                            </div>
                            <div class="col-12 field-wrap">
                                <label for="contactmsg" class="cp-quote-label">Message</label>
                                <textarea class="form-control cp-quote-input" name="message" id="contactmsg" placeholder="Tell us about your moving route, items, or cargo requirement" rows="4"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" id="submitcontactbtn" class="btn cp-btn-pill-blue w-100 justify-content-between py-2 ps-4 pe-2">
                                    <span>Send Message</span>
                                    <span class="cp-arrow-badge cp-arrow-badge-white"><i class="bi bi-send-fill"></i></span>
                                </button>
                            </div>
                            <div class="col-12" id="resulttouch"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="row align-items-end g-3 mb-4">
            <div class="col-lg-6">
                <span class="cp-eyebrow mb-2">Branch Directory</span>
                <h2 class="cp-display-h2 mb-0">All <strong class="fw-bold"><?= esc($company3) ?> Offices</strong></h2>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <p class="cp-lead-copy mb-0">
                    Visit or call our nearest regional hub in Navi Mumbai, Delhi, Noida, Gurugram, or Hyderabad.
                </p>
            </div>
        </div>

        <?= view('Modules\Contacts\Views\_branch_grid') ?>
    </div>
</section>

<section class="py-5 bg-white">
    <div class="container">
        <div class="row align-items-end g-3 mb-4">
            <div class="col-lg-7">
                <span class="cp-eyebrow mb-2">Head Office Map</span>
                <h2 class="cp-display-h2 mb-0">Kharghar, <strong class="fw-bold">Navi Mumbai HQ</strong></h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <p class="small text-muted mb-0"><?= esc($address) ?></p>
            </div>
        </div>
        <iframe src="https://maps.google.com/maps?q=Sector%203%20Kharghar%20Navi%20Mumbai%20Maharashtra%20410210&t=&z=14&ie=UTF8&iwloc=&output=embed" class="cp-map-frame shadow-sm border" allowfullscreen loading="lazy" title="Certified Packers and Movers Head Office Location Map"></iframe>
    </div>
</section>
