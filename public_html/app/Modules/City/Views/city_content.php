<?php
$htmlcontent = '';
$htmlcontent1 = '';
$htmlcontent2 = '';
$htmlcontent3 = '';
$htmlcontent4 = '';
$htmlcontent5='';
$htmlcontent6='';
$htmlcontent7='';
$htmlcontent8='';
$htmlcontent9='';

if (strtolower($city) == 'navi mumbai' || strtolower($city) == 'mumbai') {
    $htmlcontent = "
        <span class='cp-eyebrow mb-2'>$city Head Office Operations</span>
        <h2 class='cp-display-h2 mb-3'>Home, Office &amp; Vehicle Shifting <strong class='fw-bold d-block'>Across $city</strong></h2>
        <p class='text-muted lh-lg mb-3'>
            Relocating from a high-rise tower in Kharghar, Seawoods, or Powai or moving out of compact lanes in Bandra, Dadar, or Vashi requires trucks matched to gate clearance and strict society loading slots. Our $company3 head office in Kharghar dispatches trained packing crews daily across $city, Thane, and Panvel.
        </p>
        <p class='text-muted lh-lg mb-3'>
            Coastal humidity and heavy Mumbai monsoons can ruin cardboard boxes and wooden wardrobes if wrapped poorly. Every household move starts with a quick WhatsApp video walkthrough so we pack appliances with EPE foam, corrugated sheets, and extra waterproof stretch film before loading.
        </p>
        <p class='text-muted lh-lg mb-4'>
            Whether you need local <a href='" . site_url('home-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>house shifting across Mumbai &amp; Navi Mumbai</a>, an <a href='" . site_url('car-transportation-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>enclosed car carrier</a> to Pune or Bengaluru, or an itemized GST invoice and Bilty (LR) for corporate transfer claims, everything is listed upfront in writing.
        </p>
        <div class='row g-2'>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-building-check cp-text-blue'></i>
                    <span>Kharghar HQ Hub</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-droplet-half cp-text-blue'></i>
                    <span>Monsoon-Sealed Wrap</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-file-earmark-text-fill cp-text-blue'></i>
                    <span>GST &amp; Bilty (LR)</span>
                </div>
            </div>
        </div>
    ";

    $htmlcontent1 = "
        <div class='cp-legal-callout mb-4'>
            <div class='small fw-bold mb-1'>Same-Day Video Survey From Our Kharghar Desk</div>
            <p class='small text-dark mb-0 lh-lg'>
                Share a short room video on WhatsApp or schedule a home visit anywhere in Vashi, Nerul, Belapur, Kharghar, Panvel, or Mumbai suburbs for an itemized estimate before move day.
            </p>
        </div>
        <h3 class='h6 fw-bold text-dark mb-3'>Included in $city Relocation Bookings</h3>
        <div class='row g-2 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Local Kharghar &amp; Mumbai crew</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Monsoon-grade 5-layer wrap</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Feeder tempo + closed container</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>GST bill &amp; Bilty (LR) copy</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Carpenter bed dismantling</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Mumbai-Pune &amp; pan-India links</span></div>
            </div>
        </div>
        <div class='d-flex flex-wrap gap-2'>
            <a href='$phonehtml' class='btn cp-btn-pill-navy'>
                <span>Call $phone</span>
                <span class='cp-arrow-badge cp-arrow-badge-blue'><i class='bi bi-telephone-fill'></i></span>
            </a>
            <a href='$whatsapphtml' target='_blank' rel='noopener' class='btn cp-btn-pill-white'>
                <i class='bi bi-whatsapp text-success'></i>
                <span>WhatsApp</span>
            </a>
        </div>
    ";

    $htmlcontent2 = "
        <span class='cp-eyebrow mb-2'>Local Area Coverage</span>
        <h3 class='h5 fw-bold text-dark mb-2'>Navigating CIDCO Towers, Traffic Peaks &amp; Coastal Moves in $city</h3>
        <p class='small text-muted lh-lg mb-3'>
            High-rise complexes in Kharghar, Seawoods, Nerul, Airoli, and Powai typically restrict heavy loading to daytime service-lift slots, while older buildings around Dadar, Chembur, and Andheri often restrict entry for 17ft trucks. Our team stages smaller pickup tempos when required so furniture and appliances never sit exposed on the street.
        </p>
        <div class='d-flex flex-wrap gap-2'>
            <span class='cp-mini-city-pill'>Kharghar</span>
            <span class='cp-mini-city-pill'>Vashi</span>
            <span class='cp-mini-city-pill'>Nerul</span>
            <span class='cp-mini-city-pill'>Seawoods</span>
            <span class='cp-mini-city-pill'>CBD Belapur</span>
            <span class='cp-mini-city-pill'>Panvel</span>
            <span class='cp-mini-city-pill'>Airoli</span>
            <span class='cp-mini-city-pill'>Thane</span>
            <span class='cp-mini-city-pill'>Powai</span>
            <span class='cp-mini-city-pill'>Andheri</span>
            <span class='cp-mini-city-pill'>Bandra</span>
        </div>
    ";

    $htmlcontent3 = "
        <span class='cp-eyebrow mb-2'>$city Dispatch Desk</span>
        <h2 class='cp-display-h2 mb-3'>Same-Day Shifting Inside $city <strong class='fw-bold d-block'>and Intercity Containers</strong></h2>
        <p class='cp-lead-copy mb-4'>
            Local node-to-node moves across Navi Mumbai, Thane, and Mumbai suburbs finish within the day, while outstation containers depart via the Mumbai-Pune Expressway and NH-48 toward Hyderabad, Delhi NCR, and Bengaluru.
        </p>
        <div class='row g-3 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-white p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box mb-3'><i class='bi bi-house-check-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Local Node Shifts</h3>
                    <p class='small text-muted mb-3'>
                        Morning packing crew arrives ahead of society gate restrictions so loading, unloading, and bed reassembly wrap up cleanly before evening.
                    </p>
                    <ul class='list-unstyled small d-grid gap-1 mb-0 text-dark'>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Mini-tempo &amp; 14ft container options</li>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Double-wrapped kitchenware &amp; TVs</li>
                    </ul>
                </div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-ice p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box bg-white mb-3'><i class='bi bi-truck-front-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Expressway &amp; Hub Dispatches</h3>
                    <p class='small text-muted mb-3'>
                        Scheduled container trucks and air/rail cargo out of Mumbai toward major destinations. <a href='" . site_url('tracking') . "' class='cp-text-blue fw-semibold text-decoration-none'>Track consignment status</a> online anytime.
                    </p>
                    <div class='d-flex flex-wrap gap-1'>
                        <a href='" . site_url('pune-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Pune</a>
                        <a href='" . site_url('delhi-packers-movers-delhi') . "' class='cp-mini-city-pill'>Delhi</a>
                        <a href='" . site_url('noida-packers-movers-uttar-pradesh') . "' class='cp-mini-city-pill'>Noida</a>
                        <a href='" . site_url('hyderabad-packers-movers-telangana') . "' class='cp-mini-city-pill'>Hyderabad</a>
                        <a href='" . site_url('gurgaon-packers-movers-haryana') . "' class='cp-mini-city-pill'>Gurugram</a>
                    </div>
                </div>
            </div>
        </div>
    ";

    $htmlcontent4 = "
        <span class='cp-eyebrow mb-2'>$city Move Checklist</span>
        <h2 class='h4 fw-bold text-dark mb-2'>4 Things to Confirm Before Moving in $city</h2>
        <p class='small text-muted lh-lg mb-3'>
            A quick check with your housing society and building security prevents gate holds on move morning:
        </p>
        <ul class='list-unstyled d-grid gap-2 mb-0 mt-auto'>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>1</span>
                <div>
                    <div class='small fw-bold text-dark'>Book your society service lift &amp; NOC</div>
                    <div class='small text-muted'>CIDCO and gated towers in Kharghar, Vashi, and Powai usually require an advance move-out NOC and fixed lift timing.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>2</span>
                <div>
                    <div class='small fw-bold text-dark'>Confirm lane width for truck parking</div>
                    <div class='small text-muted'>Share building gate clearance on our video survey so we send a pickup tempo shuttle if large trucks cannot park inside.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>3</span>
                <div>
                    <div class='small fw-bold text-dark'>Keep jewellery, keys &amp; documents separate</div>
                    <div class='small text-muted'>Carry passports, society deposit receipts, laptops, and medicines with you rather than packing them inside cargo cartons.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>4</span>
                <div>
                    <div class='small fw-bold text-dark'>Verify GST, toll &amp; insurance breakdown</div>
                    <div class='small text-muted'>Review freight charges, GST, Mumbai-Pune or highway tolls, and optional <a href='" . site_url('transit-insurance-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>transit insurance</a> on your written estimate.</div>
                </div>
            </li>
        </ul>
    ";
}elseif(strtolower($city) == 'dwarka') {
 $htmlcontent = "
        <span class='cp-eyebrow mb-2'>$city NCR Branches</span>
        <h2 class='cp-display-h2 mb-3'>Certified Packers and Movers in Dwarka</strong></h2>
        <p class='text-muted lh-lg mb-3'>
          Dwarka is a planned sub-city in south-west Delhi, laid out in Sectors <a href='https://en.wikipedia.org/wiki/Dwarka,_Delhi' target='_blank' class='cp-text-blue fw-semibold text-decoration-none'>1 to 29</a>. Many residents here live in group-housing societies. That shapes every move. Your society has its own gate, guard and lift rules, and the roads outside can jam or flood. Good packers and movers in Dwarka plan around all of that, not just the truck.
        </p>
     
       <h3>About Certified Packers and Movers</h3>
   <p class='text-muted lh-lg mb-3'>We are a relocation company with 15+ years of experience and <a href='https://certifiedpackermover.com/our-network' class='cp-text-blue fw-semibold text-decoration-none'>8 regional hubs</a>. Our Delhi NCR hub is in Sector 11, Dwarka, so a Dwarka move is handled by a team that works nearby. We do <a href='https://certifiedpackermover.com/home-shifting-services' class='cp-text-blue fw-semibold text-decoration-none'>home shifting</a>, <a href='https://certifiedpackermover.com/office-shifting-services' class='cp-text-blue fw-semibold text-decoration-none'>office shifting</a>, <a href='https://certifiedpackermover.com/car-transportation-services' class='cp-text-blue fw-semibold text-decoration-none'>car and bike transport</a>, <a href='https://certifiedpackermover.com/packing-unpacking-services' class='cp-text-blue fw-semibold text-decoration-none'>packing</a>, <a href='https://certifiedpackermover.com/loading-unloading-services' class='cp-text-blue fw-semibold text-decoration-none'>loading and storage</a>. Our head office is in Navi Mumbai.</p>

      
        <p class='text-muted lh-lg mb-4'>
            Whether you need <a href='" . site_url('home-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>household shifting in Delhi NCR</a>, weekend <a href='" . site_url('office-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>office relocation</a>, or enclosed vehicle transport nationwide, you get an itemized written estimate and Bilty (LR) upfront.
        </p>
        <div class='row g-2'>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-geo-alt-fill cp-text-blue'></i>
                    <span>Dwarka &amp; West Delhi</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-clock-history cp-text-blue'></i>
                    <span>No-Entry Timed Fleet</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-airplane-fill cp-text-blue'></i>
                    <span>IGI Air &amp; Rail Links</span>
                </div>
            </div>
        </div>
    ";

    $htmlcontent1 = "
        <div class='cp-legal-callout mb-4'>
            <div class='small fw-bold mb-1'>Direct Dispatch From Dwarka Sector 11 &amp; Paschim Vihar</div>
            <p class='small text-dark mb-0 lh-lg'>
                Show us your flat or office rooms on WhatsApp video for a rapid estimate covering stair carries, parking walk distance, and exact truck match across Delhi NCR.
            </p>
        </div>
        <h3 class='h6 fw-bold text-dark mb-3'>What Goes Into Every $city Booking</h3>
        <div class='row g-2 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Dwarka &amp; Paschim Vihar teams</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Dust &amp; rain 5-layer packing</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Daytime tempo shuttle support</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>GST bill &amp; Bilty (LR) paperwork</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Furniture dismantling &amp; setup</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Noida &amp; Gurugram NCR links</span></div>
            </div>
        </div>
        <div class='d-flex flex-wrap gap-2'>
            <a href='$phonehtml' class='btn cp-btn-pill-navy'>
                <span>Call $phone</span>
                <span class='cp-arrow-badge cp-arrow-badge-blue'><i class='bi bi-telephone-fill'></i></span>
            </a>
            <a href='$whatsapphtml' target='_blank' rel='noopener' class='btn cp-btn-pill-white'>
                <i class='bi bi-whatsapp text-success'></i>
                <span>WhatsApp</span>
            </a>
        </div>
    ";

    $htmlcontent2 = "
        <span class='cp-eyebrow mb-2'>Delhi NCR Logistics</span>
        <h3 class='h5 fw-bold text-dark mb-2'>Managing RWA Hours, Staircase Carries &amp; Express Cargo in $city</h3>
        <p class='small text-muted lh-lg mb-3'>
            Three-storey builder floors in Janakpuri, Lajpat Nagar, and Rohini often lack service lifts, while commercial complexes around Connaught Place and Dwarka restrict large trucks during office rush hours. Our crew brings extra lifting hands for stair moves and times highway containers around Delhi no-entry windows.
        </p>
        <h3>Why Choose Us for Your Dwarka Move</h3>
<ul>
<li>15+ years of experience</li>
<li>8 regional hubs</li>
<li>Road, Rajdhani Rail & Air Cargo available</li>
<li>Hub in Sector 11, Dwarka, close to where you live</li>
<li>Free video or home survey, then a written quote that lists GST, tolls and stair work</li>
<li>Five-layer packing: corrugated rolls, bubble wrap, stretch film, foam sheets, and wooden crates for TVs, glass and heavy appliances</li>
<li>Closed container trucks with GPS tracking and a consignment reference</li>
<li>Inventory list, GST invoice and Bilty (LR) given with the move</li>
<li>Optional transit insurance on declared value, not added by default</li>
<li>Warehouse storage with CCTV and palletised bays</li>
</ul>

        <div class='d-flex flex-wrap gap-2'>
           
            <span class='cp-mini-city-pill'>Paschim Vihar</span>
            <span class='cp-mini-city-pill'>Rohini</span>
            <span class='cp-mini-city-pill'>Janakpuri</span>
            <span class='cp-mini-city-pill'>Pitampura</span>
            <span class='cp-mini-city-pill'>South Delhi</span>
            <span class='cp-mini-city-pill'>Saket</span>
            <span class='cp-mini-city-pill'>Vasant Kunj</span>
            <span class='cp-mini-city-pill'>Mayur Vihar</span>
            <span class='cp-mini-city-pill'>Noida &amp; Gurugram</span>
        </div>
    ";
 $htmlcontent5 = "
        <span class='cp-eyebrow mb-2'>Delhi NCR Logistics</span>
     <h3>Moving Around Dwarka's Traffic, Rain and Heat</h3>
<p>On paper, Dwarka is easy. On moving day it can be slow. Residents told <a href='https://theprint.in/ground-reports/dwarka-delhis-middle-class-dream-fighting-traffic-expressway-garbage-water-crisis/3032851/' target='_blank' class='text-dark fw-semibold text-decoration-none'>The Print</a> in September 2026 that getting between sectors can take hours. The Delhi section of the Dwarka Expressway was <a href='https://www.pib.gov.in/PressReleasePage.aspx?PRID=2157088&reg=48&lang=2' target='_blank' rel='noopener noreferrer'class='text-dark fw-semibold text-decoration-none'>inaugurated on 17 August 2025</a>, yet residents say roads leading to it still jam at peak hours. In January 2026, a Union minister <a href='https://newsonair.gov.in/mos-harsh-malhotra-reviews-delhi-road-infrastructure-urges-decongestion-of-dwarka-sub-city/' target='_blank' class='text-dark fw-semibold text-decoration-none'>asked DDA, MCD and PWD to look at ways to decongest Dwarka.</a></p>
<p>Rain is the bigger risk. On 20 August 2026, <a href='https://news.webindia123.com/news/Articles/India/20260820/4488700.html' target='_blank' class='text-dark fw-semibold text-decoration-none'>Airport Road</a> and the Dwarka underpass went under water. In August 2025, a road near National <a href='a.com/news/delhi/dwarka-road-cave-in-sparks-public-anger-over-fragile-infra/amp' target='_blank' class='text-dark fw-semibold text-decoration-none'>Law University caved in after heavy rain</a>. Summer is hard too: on one May 2026 day, Palam recorded 43.5°C. So we load early.</p>
<p>We ask for your society's gate-pass and lift timings before booking, since loading is often limited to daytime.</p>

  <h3>Where We Provide Services in Dwarka</h3>
<p>Dwarka Sector 1 to Sector 29, Dwarka Mor, Nawada, Palam, Kakrola, Bijwasan, Najafgarh Road, nearby Delhi colonies.</p>


     ";
    $htmlcontent3 = "
        <span class='cp-eyebrow mb-2'>$city Dispatch Options</span>
        <h2 class='cp-display-h2 mb-3'>Local NCR Moves <strong class='fw-bold d-block'>plus Express Rail &amp; Air Cargo</strong></h2>
        <p class='cp-lead-copy mb-4'>
            We run same-day local moves across Delhi, Noida, and Gurugram, alongside overnight closed containers and urgent Rajdhani Express or IGI Air Cargo links nationwide.
        </p>
        <div class='row g-3 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-white p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box mb-3'><i class='bi bi-house-check-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Across Delhi NCR</h3>
                    <p class='small text-muted mb-3'>
                        Fast pickups connecting Dwarka, West Delhi, South Delhi, Noida, and Gurugram using compliant CNG/pickup tempos and enclosed vans.
                    </p>
                    <ul class='list-unstyled small d-grid gap-1 mb-0 text-dark'>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Morning packing, same-day setup</li>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Trained stair-handling crew</li>
                    </ul>
                </div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-ice p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box bg-white mb-3'><i class='bi bi-truck-front-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Outstation &amp; Rajdhani Rail</h3>
                    <p class='small text-muted mb-3'>
                        Daily long-distance container trucks, IGI domestic/international air freight, and Rajdhani rail parcel dispatch. <a href='" . site_url('tracking') . "' class='cp-text-blue fw-semibold text-decoration-none'>Track shipment status</a> live.
                    </p>
                    <div class='d-flex flex-wrap gap-1'>
                        <a href='" . site_url('navi-mumbai-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Navi Mumbai</a>
                        <a href='" . site_url('noida-packers-movers-uttar-pradesh') . "' class='cp-mini-city-pill'>Noida</a>
                        <a href='" . site_url('gurgaon-packers-movers-haryana') . "' class='cp-mini-city-pill'>Gurugram</a>
                        <a href='" . site_url('hyderabad-packers-movers-telangana') . "' class='cp-mini-city-pill'>Hyderabad</a>
                        <a href='" . site_url('pune-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Pune</a>
                    </div>
                </div>
            </div>
        </div>
    ";

    $htmlcontent4 = "
        <span class='cp-eyebrow mb-2'>$city Move Checklist</span>
        <h2 class='h4 fw-bold text-dark mb-2'>Preparing for Move Day in $city</h2>
        <p class='small text-muted lh-lg mb-3'>
            Keep these Delhi-specific checks ready a few days before loading so your truck clears society gates smoothly:
        </p>
        <ul class='list-unstyled d-grid gap-2 mb-0 mt-auto'>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>1</span>
                <div>
                    <div class='small fw-bold text-dark'>Obtain RWA gate pass &amp; parking space</div>
                    <div class='small text-muted'>Colonies in Dwarka, Rohini, and South Delhi often require security-desk approval and designated tempo parking near your block.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>2</span>
                <div>
                    <div class='small fw-bold text-dark'>Share exact floor number during survey</div>
                    <div class='small text-muted'>Builder floors without lifts require planned stair-carry labor; mentioning floor height upfront keeps your written quote exact.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>3</span>
                <div>
                    <div class='small fw-bold text-dark'>Separate IDs, jewellery &amp; valuables</div>
                    <div class='small text-muted'>Keep Aadhaar, vehicle RC copies, laptops, cash, and daily medicines in your personal hand luggage.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>4</span>
                <div>
                    <div class='small fw-bold text-dark'>Confirm GST bill, Bilty (LR) &amp; cover</div>
                    <div class='small text-muted'>Verify itemized freight charges, tolls, and optional <a href='" . site_url('transit-insurance-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>declared-value transit insurance</a> before dispatch.</div>
                </div>
            </li>
        </ul>
    ";

$htmlcontent6="<h3>Local Moving Experience in Dwarka</h3>
<p class='fw-bold'>Sectors 1 to 10</p>
<p>Water is a worry in some societies. Sector 6 residents say piped supply has dropped to minutes a day and tankers fill the gap. If your new flat is in one of them, plan your unpacking day around it.</p>
<p class='fw-bold'>Sectors 11 to 20</p>
<p>Our hub is here. Tell us your society's name and we will tell you early which gate passes or NOC it may ask for.</p>
<p class='fw-bold'>Sectors 21 to 29</p>
<p>Sector 21 is where the Airport Express line <a href='https://en.wikipedia.org/wiki/Dwarka,_Delhi' class='cp-text-blue fw-semibold text-decoration-none'>meets the Blue Line</a>, and the Expressway's road underbridge is here. It is handy for the airport, but expect traffic at peak hours.</p>
<p class='fw-bold'>Dwarka Mor and Nawada</p>
<p>Tell us your lane and a nearby landmark, and we pick the right truck size for it.</p>
<p class='fw-bold'>Palam, Kakrola and Najafgarh Road</p>
<p>These are the edges of Dwarka. We plan the truck's route in advance for them.</p>
";

$htmlcontent7="<h4>Short-Distance Routes</h4>
<p><b>Within Delhi:</b> Dwarka to Janakpuri, Vikaspuri, Rohini, Saket</p>
<p><b>Nearby:</b> Noida, Gurugram</p>
<p><b>Far-Away Routes</b></p>
<p>West India: Mumbai, Pune</p>
<p>South India: Bengaluru, Hyderabad</p>
<p>East India: Kolkata</p>
";

$htmlcontent8="<h5>Get a Quote: Packers and Movers Near You in Dwarka</h5>
<p>Call +91 8882753090 or email info@certifiedpackermover.com for a free video survey. Visit us at Plot no 22 A, Pocket 4, Sector 11, Dwarka, New Delhi 110075.</p>
";

}elseif(strtolower($city) == 'lajpat nagar') {
 $htmlcontent = "
        <span class='cp-eyebrow mb-2'>$city NCR Branches</span>
        <h2 class='cp-display-h2 mb-3'>Packers and Movers in Lajpat Nagar: Home and Office Shifting in South Delhi</strong></h2>
        <p class='text-muted lh-lg mb-3'>

<a href='https://www.hindustantimes.com/cities/others/the-mass-migration-and-integration-how-partition-transformed-delhi-into-a-refugee-hub-and-modern-city-101692119932763.html' target='_blank' class='cp-text-blue fw-semibold text-decoration-none'>Lajpat Nagar</a> was named after Lala Lajpat Rai and built up in the 1950s for families displaced by Partition. A 1958 Lok Sabha reply records that families from the Purana Qila camps were offered small plots of about 100 square yards here. Many of those homes have since been extended upwards. That history still shows in the lanes, stairs and crowded markets, and it is why a Lajpat Nagar move needs a local plan.</a>

        </p>
     
  <h3>About Certified Packers and Movers</h3>
<p>We are a relocation company with 15+ years of experience and <a href='https://certifiedpackermover.com/our-network' class='text-dark fw-semibold text-decoration-none'>8 regional hubs</a>. For Lajpat Nagar, we work through our Delhi NCR branches, including our hub in Sector 11, Dwarka, and our West Delhi branch in Paschim Vihar. We do not have a branch in Lajpat Nagar itself. Our head office is in Navi Mumbai.
</p>

      
        <p class='text-muted lh-lg mb-4'>
            Whether you need <a href='" . site_url('home-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>household shifting in Delhi NCR</a>, weekend <a href='" . site_url('office-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>office relocation</a>, or enclosed vehicle transport nationwide, you get an itemized written estimate and Bilty (LR) upfront.
        </p>
        <div class='row g-2'>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-geo-alt-fill cp-text-blue'></i>
                    <span>Dwarka &amp; West Delhi</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-clock-history cp-text-blue'></i>
                    <span>No-Entry Timed Fleet</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-airplane-fill cp-text-blue'></i>
                    <span>IGI Air &amp; Rail Links</span>
                </div>
            </div>
        </div>
    ";

    $htmlcontent1 = "
        <div class='cp-legal-callout mb-4'>
            <div class='small fw-bold mb-1'>Direct Dispatch From Dwarka Sector 11 &amp; Paschim Vihar</div>
            <p class='small text-dark mb-0 lh-lg'>
                Show us your flat or office rooms on WhatsApp video for a rapid estimate covering stair carries, parking walk distance, and exact truck match across Delhi NCR.
            </p>
        </div>
        <h3 class='h6 fw-bold text-dark mb-3'>What Goes Into Every $city Booking</h3>
        <div class='row g-2 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Dwarka &amp; Paschim Vihar teams</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Dust &amp; rain 5-layer packing</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Daytime tempo shuttle support</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>GST bill &amp; Bilty (LR) paperwork</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Furniture dismantling &amp; setup</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Noida &amp; Gurugram NCR links</span></div>
            </div>
        </div>
        <div class='d-flex flex-wrap gap-2'>
            <a href='$phonehtml' class='btn cp-btn-pill-navy'>
                <span>Call $phone</span>
                <span class='cp-arrow-badge cp-arrow-badge-blue'><i class='bi bi-telephone-fill'></i></span>
            </a>
            <a href='$whatsapphtml' target='_blank' rel='noopener' class='btn cp-btn-pill-white'>
                <i class='bi bi-whatsapp text-success'></i>
                <span>WhatsApp</span>
            </a>
        </div>
    ";

    $htmlcontent2 = "
   
 <h3>  Why Lajpat Nagar Families Pick Us</h3>
 <ul>
<li>15+ years of experience</li>
<li>8 regional hubs</li>
<li>Road, Rajdhani Rail & Air Cargo available</li>
<li>Free video or home survey, then a written quote that lists GST, tolls and stair work</li>
<li>Five-layer packing: corrugated rolls, bubble wrap, stretch film, foam sheets, and wooden crates for TVs, glass and heavy appliances</li>
<li>Closed container trucks with GPS tracking and a consignment reference</li>
<li>Inventory list, GST invoice and Bilty (LR) given with the move</li>
<li>Optional transit insurance on declared value, not added by default</li>
<li>Warehouse storage with CCTV and palletised bays</li>
</ul>
<h3>Our Moving Areas Around Lajpat Nagar</h3>
<p>Lajpat Nagar I, II, III and IV, Amar Colony, Dayanand Colony, Double Storey, National Park, Vikram Vihar, Central Market, Defence Colony, Jangpura, Moolchand, South Extension, Kalkaji.</p>

        <div class='d-flex flex-wrap gap-2'>
           
            <span class='cp-mini-city-pill'>Paschim Vihar</span>
            <span class='cp-mini-city-pill'>Rohini</span>
            <span class='cp-mini-city-pill'>Janakpuri</span>
            <span class='cp-mini-city-pill'>Pitampura</span>
            <span class='cp-mini-city-pill'>South Delhi</span>
            <span class='cp-mini-city-pill'>Saket</span>
            <span class='cp-mini-city-pill'>Vasant Kunj</span>
            <span class='cp-mini-city-pill'>Mayur Vihar</span>
            <span class='cp-mini-city-pill'>Noida &amp; Gurugram</span>
        </div>
    ";
 $htmlcontent5 = "
        <span class='cp-eyebrow mb-2'>Delhi NCR Logistics</span>
<h3>Moving Through Lajpat Nagar I, II, III and IV</h3>
<p>Lajpat Nagar I, II and III lie north of the Ring Road, and Lajpat Nagar IV lies south of it.</p>
<span class='fw-bold'>Amar Colony</span>
<p>Upper-floor homes without lifts may require stair carrying, which we include in the written quote.</p>
<span class='fw-bold'>Central Market side</span>
<p>Central Market is a major retail area known for clothing and festive shopping. Parking and pedestrian congestion increase during weekends and <a href='https://www.newindianexpress.com/amp/story/cities/delhi/2025/Oct/18/pre-diwali-buzz-grips-delhi-markets' target='_blank' rel='noopener noreferrer'class='text-dark fw-semibold text-decoration-none'><strong>festive periods</strong></a>. Tell us your building and a nearby shop so we can plan loading around the rush.</p>
<span class='fw-bold'>Dayanand Colony and Lajpat Nagar IV</span>
<p>Dayanand Colony is part of Lajpat Nagar IV. If your lane is tight, tell us early so we pick the right truck size.</p>
<span class='fw-bold'>Double Storey (Nirmal Puri) and Vikram Vihar</span>
<p>Upper-floor homes with no lift need stair carrying. We list stair work in the written quote, so you see it before booking.</p>
<span class='fw-bold'>National Park and the Ring Road edge</span>
<p>Plan for Ring Road traffic. We share your loading time in advance, so the driver does not wait on the road.</p>



     ";
    $htmlcontent3 = "
        <span class='cp-eyebrow mb-2'>$city Dispatch Options</span>
        <h2 class='cp-display-h2 mb-3'>Local NCR Moves <strong class='fw-bold d-block'>plus Express Rail &amp; Air Cargo</strong></h2>
        <p class='cp-lead-copy mb-4'>
            We run same-day local moves across Delhi, Noida, and Gurugram, alongside overnight closed containers and urgent Rajdhani Express or IGI Air Cargo links nationwide.
        </p>
        <div class='row g-3 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-white p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box mb-3'><i class='bi bi-house-check-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Across Delhi NCR</h3>
                    <p class='small text-muted mb-3'>
                        Fast pickups connecting Dwarka, West Delhi, South Delhi, Noida, and Gurugram using compliant CNG/pickup tempos and enclosed vans.
                    </p>
                    <ul class='list-unstyled small d-grid gap-1 mb-0 text-dark'>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Morning packing, same-day setup</li>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Trained stair-handling crew</li>
                    </ul>
                </div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-ice p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box bg-white mb-3'><i class='bi bi-truck-front-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Outstation &amp; Rajdhani Rail</h3>
                    <p class='small text-muted mb-3'>
                        Daily long-distance container trucks, IGI domestic/international air freight, and Rajdhani rail parcel dispatch. <a href='" . site_url('tracking') . "' class='cp-text-blue fw-semibold text-decoration-none'>Track shipment status</a> live.
                    </p>
                    <div class='d-flex flex-wrap gap-1'>
                        <a href='" . site_url('navi-mumbai-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Navi Mumbai</a>
                        <a href='" . site_url('noida-packers-movers-uttar-pradesh') . "' class='cp-mini-city-pill'>Noida</a>
                        <a href='" . site_url('gurgaon-packers-movers-haryana') . "' class='cp-mini-city-pill'>Gurugram</a>
                        <a href='" . site_url('hyderabad-packers-movers-telangana') . "' class='cp-mini-city-pill'>Hyderabad</a>
                        <a href='" . site_url('pune-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Pune</a>
                    </div>
                </div>
            </div>
        </div>
    ";

    $htmlcontent4 = "
        <span class='cp-eyebrow mb-2'>$city Move Checklist</span>
        <h2 class='h4 fw-bold text-dark mb-2'>Preparing for Move Day in $city</h2>
        <p class='small text-muted lh-lg mb-3'>
            Keep these Delhi-specific checks ready a few days before loading so your truck clears society gates smoothly:
        </p>
        <ul class='list-unstyled d-grid gap-2 mb-0 mt-auto'>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>1</span>
                <div>
                    <div class='small fw-bold text-dark'>Obtain RWA gate pass &amp; parking space</div>
                    <div class='small text-muted'>Colonies in Dwarka, Rohini, and South Delhi often require security-desk approval and designated tempo parking near your block.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>2</span>
                <div>
                    <div class='small fw-bold text-dark'>Share exact floor number during survey</div>
                    <div class='small text-muted'>Builder floors without lifts require planned stair-carry labor; mentioning floor height upfront keeps your written quote exact.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>3</span>
                <div>
                    <div class='small fw-bold text-dark'>Separate IDs, jewellery &amp; valuables</div>
                    <div class='small text-muted'>Keep Aadhaar, vehicle RC copies, laptops, cash, and daily medicines in your personal hand luggage.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>4</span>
                <div>
                    <div class='small fw-bold text-dark'>Confirm GST bill, Bilty (LR) &amp; cover</div>
                    <div class='small text-muted'>Verify itemized freight charges, tolls, and optional <a href='" . site_url('transit-insurance-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>declared-value transit insurance</a> before dispatch.</div>
                </div>
            </li>
        </ul>
    ";

$htmlcontent6="<h3>Rain, Heat and Metro: What Affects a Lajpat Nagar Move</h3>
<p>Rain can make the market approaches and Ring Road hard to use. On 14 August 2025, a <a href= 'https://www.tribuneindia.com/news/delhi/downpour-brings-delhi-to-a-crawl' target='_blank' class='text-dark  fw-semibold text-decoration-none'>morning downpour</a> waterlogged Lajpat Nagar and slowed traffic on Ring Road. On 8 July 2026, heavy rain again <a href='https://dailypioneer.com/news/slug-lite/heavy-rain-floods-roads-triggers-massive-traffic-jams-across-capital?year=2026' target='_blank' class='text-dark  fw-semibold text-decoration-none'>disrupted traffic</a>on stretches including Lajpat Nagar and Moolchand. In 2023, <a href='https://thepatriot.in/market/top-markets-in-a-tizzy-40318' target='_blank' class='text-dark  fw-semibold text-decoration-none'>shopkeepers told the Patriot</a> that the bus stand subway turns into a stepwell in the rains. Tell us your pickup and delivery lanes, and book a dry-weather date if you can.</p>
<p>Summer is hot. In May 2026, <a href='https://www.business-standard.com/india-news/delhi-sizzles-44-6-degrees-celcisu-imd-warns-prolonged-heatwave-spell-126052301229_1.html' target='_blank' class='text-dark  fw-semibold text-decoration-none'>Safdarjung hit 43.4°C and Lodhi Road 43.8°C, so we load early.</p>
<p>The metro helps your own travel on moving day. Lajpat Nagar station joins the Violet Line (opened 3 October 2010) and the Pink Line (6 August 2018), and you <a href='https://en.wikipedia.org/wiki/Lajpat_Nagar_metro_station' target='_blank' class='text-dark  fw-semibold text-decoration-none'>can change lines inside the paid area</a>. A road <a href='https://revenue.delhi.gov.in/sites/default/files/revenue/important-news/part_1_1.pdf#page=52' target='_blank' class='text-dark  fw-semibold text-decoration-none'>underpass</a> near the Defence Colony flyover links Lajpat Nagar and Jangpura. We also suggest Tuesday to Thursday slots, as our <a href='https://certifiedpackermover.com/delhi-packers-movers-delhi' target='_blank' class='text-dark  fw-semibold text-decoration-none'>Delhi page explains</a>, and we ask your society or RWA about gate passes early.</p>

";

$htmlcontent7="<h4>Where Our Lajpat Nagar Customers Move To</h4>
<p><strong>Within Delhi:</strong> Defence Colony, Jangpura, South Extension, Kalkaji, Saket</p>
<p><strong>Nearby:</strong> Noida, Gurugram</p>
<p><strong>West India:</strong> Mumbai, Pune</p>
<p><strong>South India:</strong> Bengaluru, Hyderabad</p>
<p><strong>East India:</strong> Kolkata</p>

";

$htmlcontent8="<h5>Get a Quote: Packers and Movers Near You in Lajpat Nagar</h5>
<p>
Call +91 8882753090 or email info@certifiedpackermover.com  for a free video survey. Visit our Delhi NCR hub at Plot no 22 A, Pocket 4, Sector 11, Dwarka, New Delhi 110075.
</p>
";
}elseif(strtolower($state) == 'delhi') {
 $htmlcontent = "
        <span class='cp-eyebrow mb-2'>$city NCR Branches</span>
        <h2 class='fw-bold mb-3'>Top Packers and Movers in $city, Delhi</h2>
        <p class='text-muted lh-lg mb-3'>
Delhi, officially the <a href='https://revenue.delhi.gov.in/revenue/notification-no-f223sdm-iihqland2025285-dated-25122025-creation-39-sub-divisions-13-areas' target='_blank' class='text-dark fw-semibold text-decoration-none'>National Capital Territory (NCT)</a>, has 13 districts and sits alongside the Yamuna and Delhi Ridge. Haryana borders it on three sides, while Uttar Pradesh lies to the east. Old-city lanes, gated societies and busy arterial roads create very different moving conditions across the capital. If you are looking for packers and movers in $city, Delhi, you need a team that plans for that mix. We are Certified Packers and Movers, with 15+ years of experience, <a href='https://certifiedpackermover.com/our-network'target='_blank' class='text-dark fw-semibold text-decoration-none'>8 regional hubs</a> and two branches in Delhi. We do <a href='https://certifiedpackermover.com/home-shifting-services' target='_blank' class='text-dark fw-semibold text-decoration-none'>home shifting</a>, <a href='https://certifiedpackermover.com/office-shifting-services' target='_blank' class='text-dark fw-semibold text-decoration-none'>office shifting</a>, <a href='https://certifiedpackermover.com/car-bike-transport' target='_blank' class='text-dark fw-semibold text-decoration-none'>car and bike transport</a>, <a href='https://certifiedpackermover.com/packing-services' target='_blank' class='text-dark fw-semibold text-decoration-none'>packing</a>, <a href='https://certifiedpackermover.com/loading-storage' target='_blank' class='text-dark fw-semibold text-decoration-none'>loading and storage</a>.


        </p>
<h3>Local, Intercity and Interstate Moves from $city</h3>
<p><strong>Local moves:</strong> A flat or office within Delhi. We start with a free video survey and send a written quote.</p>
<p><strong>Intercity moves:</strong> Moves to nearby cities such as Noida and Gurugram go in closed container trucks.</p>
<p><strong>Interstate moves:</strong> Longer hauls to other states, with GPS tracking and a consignment reference.</p>

</p>

      
        <p class='text-muted lh-lg mb-4'>
            Whether you need <a href='" . site_url('home-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>household shifting in Delhi NCR</a>, weekend <a href='" . site_url('office-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>office relocation</a>, or enclosed vehicle transport nationwide, you get an itemized written estimate and Bilty (LR) upfront.
        </p>
        <div class='row g-2'>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-geo-alt-fill cp-text-blue'></i>
                    <span>Dwarka &amp; West Delhi</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-clock-history cp-text-blue'></i>
                    <span>No-Entry Timed Fleet</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-airplane-fill cp-text-blue'></i>
                    <span>IGI Air &amp; Rail Links</span>
                </div>
            </div>
        </div>
    ";

    $htmlcontent1 = "
        <div class='cp-legal-callout mb-4'>
            <div class='small fw-bold mb-1'>Direct Dispatch From Dwarka Sector 11 &amp; Paschim Vihar</div>
            <p class='small text-dark mb-0 lh-lg'>
                Show us your flat or office rooms on WhatsApp video for a rapid estimate covering stair carries, parking walk distance, and exact truck match across Delhi NCR.
            </p>
        </div>
        <h3 class='h6 fw-bold text-dark mb-3'>What Goes Into Every $city Booking</h3>
        <div class='row g-2 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Dwarka &amp; Paschim Vihar teams</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Dust &amp; rain 5-layer packing</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Daytime tempo shuttle support</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>GST bill &amp; Bilty (LR) paperwork</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Furniture dismantling &amp; setup</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Noida &amp; Gurugram NCR links</span></div>
            </div>
        </div>
        <div class='d-flex flex-wrap gap-2'>
            <a href='$phonehtml' class='btn cp-btn-pill-navy'>
                <span>Call $phone</span>
                <span class='cp-arrow-badge cp-arrow-badge-blue'><i class='bi bi-telephone-fill'></i></span>
            </a>
            <a href='$whatsapphtml' target='_blank' rel='noopener' class='btn cp-btn-pill-white'>
                <i class='bi bi-whatsapp text-success'></i>
                <span>WhatsApp</span>
            </a>
        </div>
    ";

    $htmlcontent2 = "
   
<h3 class='fw-bold>Why Choose Certified Packers and Movers in $city?</h3>
<ul>
<li>15+ years of experience</li>
<li>8 regional hubs</li>
<li>Road, Rajdhani Rail & Air Cargo available</li>
<li>Free video or home survey, then a written quote that lists GST, tolls and stair work</li>
<li>Five-layer packing: corrugated rolls, bubble wrap, stretch film, foam sheets, and wooden crates for TVs, glass and heavy appliances</li>
<li>Closed container trucks with GPS tracking and a consignment reference</li>
<li>Inventory list, GST invoice and Bilty (LR) given with the move</li>
<li>Optional transit insurance on declared value, not added by default</li>
<li>Warehouse storage with CCTV and palletised bays</li>
</ul>

        <div class='d-flex flex-wrap gap-2'>
           
            <span class='cp-mini-city-pill'>Paschim Vihar</span>
            <span class='cp-mini-city-pill'>Rohini</span>
            <span class='cp-mini-city-pill'>Janakpuri</span>
            <span class='cp-mini-city-pill'>Pitampura</span>
            <span class='cp-mini-city-pill'>South Delhi</span>
            <span class='cp-mini-city-pill'>Saket</span>
            <span class='cp-mini-city-pill'>Vasant Kunj</span>
            <span class='cp-mini-city-pill'>Mayur Vihar</span>
            <span class='cp-mini-city-pill'>Noida &amp; Gurugram</span>
        </div>
    ";
 $htmlcontent5 = "
<h3>Moving Within Delhi from $city</h3>
<p>Delhi homes range from walled-city lanes to gated societies and outer-area apartments. Narrow gates matter. A 17 ft truck may not fit, so we use smaller feeder tempos where needed. We move flats from 1 RK to 4 BHK, offices, and cars and bikes in enclosed carriers. Our <a href='https://certifiedpackermover.com/door-to-door-shifting-services' target='_blank' rel='noopener noreferrer' class='text-dark fw-semibold text-decoration-none'>door-to-door service</a> covers loading and unloading at both ends.</p>

<h4>Moving From Delhi to Other States</h4>
<p>Haryana: Gurugram</p>
<p>Uttar Pradesh: Noida</p>
<p>Rajasthan: Jaipur</p>
<p>Maharashtra: Mumbai, Navi Mumbai, Pune</p>
<p>Telangana: Hyderabad</p>
<p>Karnataka: Bengaluru</p>
<p>West Bengal: Kolkata</p>


     ";
    $htmlcontent3 = "
        <span class='cp-eyebrow mb-2'>$city Dispatch Options</span>
        <h2 class='cp-display-h2 mb-3'>Local NCR Moves <strong class='fw-bold d-block'>plus Express Rail &amp; Air Cargo</strong></h2>
        <p class='cp-lead-copy mb-4'>
            We run same-day local moves across Delhi, Noida, and Gurugram, alongside overnight closed containers and urgent Rajdhani Express or IGI Air Cargo links nationwide.
        </p>
        <div class='row g-3 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-white p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box mb-3'><i class='bi bi-house-check-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Across Delhi NCR</h3>
                    <p class='small text-muted mb-3'>
                        Fast pickups connecting Dwarka, West Delhi, South Delhi, Noida, and Gurugram using compliant CNG/pickup tempos and enclosed vans.
                    </p>
                    <ul class='list-unstyled small d-grid gap-1 mb-0 text-dark'>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Morning packing, same-day setup</li>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Trained stair-handling crew</li>
                    </ul>
                </div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-ice p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box bg-white mb-3'><i class='bi bi-truck-front-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Outstation &amp; Rajdhani Rail</h3>
                    <p class='small text-muted mb-3'>
                        Daily long-distance container trucks, IGI domestic/international air freight, and Rajdhani rail parcel dispatch. <a href='" . site_url('tracking') . "' class='cp-text-blue fw-semibold text-decoration-none'>Track shipment status</a> live.
                    </p>
                    <div class='d-flex flex-wrap gap-1'>
                        <a href='" . site_url('navi-mumbai-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Navi Mumbai</a>
                        <a href='" . site_url('noida-packers-movers-uttar-pradesh') . "' class='cp-mini-city-pill'>Noida</a>
                        <a href='" . site_url('gurgaon-packers-movers-haryana') . "' class='cp-mini-city-pill'>Gurugram</a>
                        <a href='" . site_url('hyderabad-packers-movers-telangana') . "' class='cp-mini-city-pill'>Hyderabad</a>
                        <a href='" . site_url('pune-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Pune</a>
                    </div>
                </div>
            </div>
        </div>
    ";

    $htmlcontent4 = "
        <span class='cp-eyebrow mb-2'>$city Move Checklist</span>
        <h2 class='h4 fw-bold text-dark mb-2'>Preparing for Move Day in $city</h2>
        <p class='small text-muted lh-lg mb-3'>
            Keep these Delhi-specific checks ready a few days before loading so your truck clears society gates smoothly:
        </p>
        <ul class='list-unstyled d-grid gap-2 mb-0 mt-auto'>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>1</span>
                <div>
                    <div class='small fw-bold text-dark'>Obtain RWA gate pass &amp; parking space</div>
                    <div class='small text-muted'>Colonies in Dwarka, Rohini, and South Delhi often require security-desk approval and designated tempo parking near your block.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>2</span>
                <div>
                    <div class='small fw-bold text-dark'>Share exact floor number during survey</div>
                    <div class='small text-muted'>Builder floors without lifts require planned stair-carry labor; mentioning floor height upfront keeps your written quote exact.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>3</span>
                <div>
                    <div class='small fw-bold text-dark'>Separate IDs, jewellery &amp; valuables</div>
                    <div class='small text-muted'>Keep Aadhaar, vehicle RC copies, laptops, cash, and daily medicines in your personal hand luggage.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>4</span>
                <div>
                    <div class='small fw-bold text-dark'>Confirm GST bill, Bilty (LR) &amp; cover</div>
                    <div class='small text-muted'>Verify itemized freight charges, tolls, and optional <a href='" . site_url('transit-insurance-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>declared-value transit insurance</a> before dispatch.</div>
                </div>
            </li>
        </ul>
    ";

$htmlcontent6="<h3>What Can Slow a Move Out of $city: Traffic Curbs, Floods, Heat and Society Rules</h3>
<span class='fw-bold'>Winter vehicle curbs</span>
<p>From 1 November 2026 to 31 January 2027, vehicles registered outside Delhi and below BS-VI emission standards are barred from plying in the city. Exemptions include CNG and electric vehicles, emergency and sovereign-duty vehicles such as ambulances, fire tenders and police vehicles, and other categories specifically exempted by Delhi's Environment Department. A separate CAQM restriction applies to commercial goods vehicles (LGVs, MGVs and HGVs): non-Delhi-registered vehicles must be <a href='https://www.downtoearth.org.in/air/delhis-winter-2026-traffic-restrictions-two-days-in-the-data-tells-a-familiar-story#google_vignette' target='_blank' class='cp-text-blue fw-semibold text-decoration-none'>BS-VI, CNG, LNG or electric</a>. The temporary allowance for BS-IV commercial goods vehicles ended on 31 October 2026. Confirm the assigned truck's registration, fuel type and emission standard before dispatch.</p>
<span class='fw-bold'>Monsoon waterlogging</span>
<p>Heavy rain on Wednesday, 8 July 2026 hit Delhi among the <a href='https://sundayguardianlive.com/india/delhi-monsoon-tracker-july-8-severe-waterlogging-hits-sarai-kale-khan-several-parts-of-delhi-gurugram-also-choked-check-top-weather-highlights-230968/' target='_blank' class='cp-text-blue fw-semibold text-decoration-none'>worst affected places</a>. On 20 August 2026, <a href='https://news.webindia123.com/news/Articles/India/20260820/4488700.html' target='_blank' class='cp-text-blue fw-semibold text-decoration-none'>Airport Road and an underpass were submerged.</a></p>
<span class='fw-bold'>Yamuna floods</span>
<p>On 2 September 2025, the <a href='https://newsonair.gov.in/yamuna-likely-to-cross-danger-mark-in-delhi-after-heavy-rains-evacuations-begin/' target='_blank' class='cp-text-blue fw-semibold text-decoration-none'>Yamuna</a> was set to cross its danger mark and families were moved from low-lying areas. By 7 September, it was still at 205.42 metres, against a 205.33 metre danger mark.</p>
<span class='fw-bold'>Summer heat</span>
<p>On one May 2026 day, <a href='https://www.business-standard.com/india-news/delhi-sizzles-44-6-degrees-celcisu-imd-warns-prolonged-heatwave-spell-126052301229_1.html' target='_blank' class='cp-text-blue fw-semibold text-decoration-none'>Safdarjung</a> recorded 43.4°C and Lodhi Road 43.8°C. Early loading helps.</p>
<span class='fw-bold'>Society gate passes</span>
<p>Most RWAs and gated apartments ask for an advance gate pass or NOC and allow heavy loading in daytime only. Ask early.</p>


";

$htmlcontent7="<h3>Packers and Movers Charges in $city</h3>
<p>We list no fixed rates. Your quote depends on:</p>
<ul>
    <li>Truck size: a small tempo for a 1 RK, a 14, 17 or 19 ft closed container for a 2 or 3 BHK</li>
    <li>Route and tolls</li>
    <li>Shared or dedicated truck</li>
    <li>Floors and stairs without a service lift</li>
    <li>Packing, since crating costs more than wrapping</li>
    <li>Timing, since month-end weekends are busiest</li>
</ul>
<h4>How We Plan Your Move</h4>
<p>Free video or home survey. Written quote. Packing and loading. Closed truck with GPS. Delivery and unpacking.</p>
<h4>Insurance for Moving from $city</h4>
<p>Transit insurance is optional and based on declared value. Ask for terms in writing, declare costly items, keep invoices and photos, and note damage on the delivery receipt.</p>
<h4>What to Check Before Hiring</h4>
<ul>
    <li>A written quote with GST, tolls and stair work</li>
    <li>A free survey</li>
    <li>Which truck will arrive, and whether it meets Delhi's curbs</li>
    <li>Gate pass help for your society</li>
    <li>Insurance terms in writing</li>
    <li>Inventory list, GST invoice and Bilty (LR)</li>
</ul>

";

$htmlcontent8="<h5>Get a Quote: Packers and Movers Near You in $city</h5>
<p>
Call +91 8882753090 or email info@certifiedpackermover.com  for a free video survey. Visit our Delhi NCR hub at Plot no 22 A, Pocket 4, Sector 11, Dwarka, New Delhi 110075.
</p>
";



} elseif (strtolower($city) == 'delhi' || strtolower($city) == 'new delhi' || strtolower($city) == 'central delhi') {
    $htmlcontent = "
        <span class='cp-eyebrow mb-2'>$city NCR Branches</span>
        <h2 class='cp-display-h2 mb-3'>Structured Shifting &amp; Cargo <strong class='fw-bold d-block'>Across $city</strong></h2>
        <p class='text-muted lh-lg mb-3'>
            Moving between DDA apartments in Dwarka, builder floors in Paschim Vihar and Rohini, or gated colonies in South Delhi means planning around RWA gate passes, narrow service lanes, and strict heavy-vehicle no-entry hours. Operating out of our Sector 11 Dwarka and Paschim Vihar branches, $company3 schedules crew arrivals and vehicle sizes to fit Delhi rules cleanly.
        </p>
        <p class='text-muted lh-lg mb-3'>
            For intercity moves out of $city, our team uses feeder pickup vehicles to bring packed goods safely out of restricted lanes before sealing them inside GPS-equipped containers, or dispatches urgent parcels via IGI Airport air cargo and New Delhi Rajdhani Express rail links.
        </p>
        <p class='text-muted lh-lg mb-4'>
            Whether you need <a href='" . site_url('home-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>household shifting in Delhi NCR</a>, weekend <a href='" . site_url('office-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>office relocation</a>, or enclosed vehicle transport nationwide, you get an itemized written estimate and Bilty (LR) upfront.
        </p>
        <div class='row g-2'>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-geo-alt-fill cp-text-blue'></i>
                    <span>Dwarka &amp; West Delhi</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-clock-history cp-text-blue'></i>
                    <span>No-Entry Timed Fleet</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-airplane-fill cp-text-blue'></i>
                    <span>IGI Air &amp; Rail Links</span>
                </div>
            </div>
        </div>
    ";

    $htmlcontent1 = "
        <div class='cp-legal-callout mb-4'>
            <div class='small fw-bold mb-1'>Direct Dispatch From Dwarka Sector 11 &amp; Paschim Vihar</div>
            <p class='small text-dark mb-0 lh-lg'>
                Show us your flat or office rooms on WhatsApp video for a rapid estimate covering stair carries, parking walk distance, and exact truck match across Delhi NCR.
            </p>
        </div>
        <h3 class='h6 fw-bold text-dark mb-3'>What Goes Into Every $city Booking</h3>
        <div class='row g-2 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Dwarka &amp; Paschim Vihar teams</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Dust &amp; rain 5-layer packing</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Daytime tempo shuttle support</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>GST bill &amp; Bilty (LR) paperwork</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Furniture dismantling &amp; setup</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Noida &amp; Gurugram NCR links</span></div>
            </div>
        </div>
        <div class='d-flex flex-wrap gap-2'>
            <a href='$phonehtml' class='btn cp-btn-pill-navy'>
                <span>Call $phone</span>
                <span class='cp-arrow-badge cp-arrow-badge-blue'><i class='bi bi-telephone-fill'></i></span>
            </a>
            <a href='$whatsapphtml' target='_blank' rel='noopener' class='btn cp-btn-pill-white'>
                <i class='bi bi-whatsapp text-success'></i>
                <span>WhatsApp</span>
            </a>
        </div>
    ";

    $htmlcontent2 = "
        <span class='cp-eyebrow mb-2'>Delhi NCR Logistics</span>
        <h3 class='h5 fw-bold text-dark mb-2'>Managing RWA Hours, Staircase Carries &amp; Express Cargo in $city</h3>
        <p class='small text-muted lh-lg mb-3'>
            Three-storey builder floors in Janakpuri, Lajpat Nagar, and Rohini often lack service lifts, while commercial complexes around Connaught Place and Dwarka restrict large trucks during office rush hours. Our crew brings extra lifting hands for stair moves and times highway containers around Delhi no-entry windows.
        </p>
        <div class='d-flex flex-wrap gap-2'>
            <span class='cp-mini-city-pill'>Dwarka</span>
            <span class='cp-mini-city-pill'>Paschim Vihar</span>
            <span class='cp-mini-city-pill'>Rohini</span>
            <span class='cp-mini-city-pill'>Janakpuri</span>
            <span class='cp-mini-city-pill'>Pitampura</span>
            <span class='cp-mini-city-pill'>South Delhi</span>
            <span class='cp-mini-city-pill'>Saket</span>
            <span class='cp-mini-city-pill'>Vasant Kunj</span>
            <span class='cp-mini-city-pill'>Mayur Vihar</span>
            <span class='cp-mini-city-pill'>Noida &amp; Gurugram</span>
        </div>
    ";


    $htmlcontent3 = "
        <span class='cp-eyebrow mb-2'>$city Dispatch Options</span>
        <h2 class='cp-display-h2 mb-3'>Local NCR Moves <strong class='fw-bold d-block'>plus Express Rail &amp; Air Cargo</strong></h2>
        <p class='cp-lead-copy mb-4'>
            We run same-day local moves across Delhi, Noida, and Gurugram, alongside overnight closed containers and urgent Rajdhani Express or IGI Air Cargo links nationwide.
        </p>
        <div class='row g-3 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-white p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box mb-3'><i class='bi bi-house-check-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Across Delhi NCR</h3>
                    <p class='small text-muted mb-3'>
                        Fast pickups connecting Dwarka, West Delhi, South Delhi, Noida, and Gurugram using compliant CNG/pickup tempos and enclosed vans.
                    </p>
                    <ul class='list-unstyled small d-grid gap-1 mb-0 text-dark'>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Morning packing, same-day setup</li>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Trained stair-handling crew</li>
                    </ul>
                </div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-ice p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box bg-white mb-3'><i class='bi bi-truck-front-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Outstation &amp; Rajdhani Rail</h3>
                    <p class='small text-muted mb-3'>
                        Daily long-distance container trucks, IGI domestic/international air freight, and Rajdhani rail parcel dispatch. <a href='" . site_url('tracking') . "' class='cp-text-blue fw-semibold text-decoration-none'>Track shipment status</a> live.
                    </p>
                    <div class='d-flex flex-wrap gap-1'>
                        <a href='" . site_url('navi-mumbai-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Navi Mumbai</a>
                        <a href='" . site_url('noida-packers-movers-uttar-pradesh') . "' class='cp-mini-city-pill'>Noida</a>
                        <a href='" . site_url('gurgaon-packers-movers-haryana') . "' class='cp-mini-city-pill'>Gurugram</a>
                        <a href='" . site_url('hyderabad-packers-movers-telangana') . "' class='cp-mini-city-pill'>Hyderabad</a>
                        <a href='" . site_url('pune-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Pune</a>
                    </div>
                </div>
            </div>
        </div>
    ";

    $htmlcontent4 = "
        <span class='cp-eyebrow mb-2'>$city Move Checklist</span>
        <h2 class='h4 fw-bold text-dark mb-2'>Preparing for Move Day in $city</h2>
        <p class='small text-muted lh-lg mb-3'>
            Keep these Delhi-specific checks ready a few days before loading so your truck clears society gates smoothly:
        </p>
        <ul class='list-unstyled d-grid gap-2 mb-0 mt-auto'>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>1</span>
                <div>
                    <div class='small fw-bold text-dark'>Obtain RWA gate pass &amp; parking space</div>
                    <div class='small text-muted'>Colonies in Dwarka, Rohini, and South Delhi often require security-desk approval and designated tempo parking near your block.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>2</span>
                <div>
                    <div class='small fw-bold text-dark'>Share exact floor number during survey</div>
                    <div class='small text-muted'>Builder floors without lifts require planned stair-carry labor; mentioning floor height upfront keeps your written quote exact.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>3</span>
                <div>
                    <div class='small fw-bold text-dark'>Separate IDs, jewellery &amp; valuables</div>
                    <div class='small text-muted'>Keep Aadhaar, vehicle RC copies, laptops, cash, and daily medicines in your personal hand luggage.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>4</span>
                <div>
                    <div class='small fw-bold text-dark'>Confirm GST bill, Bilty (LR) &amp; cover</div>
                    <div class='small text-muted'>Verify itemized freight charges, tolls, and optional <a href='" . site_url('transit-insurance-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>declared-value transit insurance</a> before dispatch.</div>
                </div>
            </li>
        </ul>
    ";
} else {
    $htmlcontent = "
        <span class='cp-eyebrow mb-2'>$city Moving Guide</span>
        <h2 class='cp-display-h2 mb-3'>Moving Homes, Offices, and Vehicles <strong class='fw-bold d-block'>in $city, $state</strong></h2>
        <p class='text-muted lh-lg mb-3'>
            Shifting a 2BHK flat across $city or relocating to another state on a job transfer involves more than loading boxes onto a tempo. You need clear answers upfront: which truck fits near your apartment gate, whether a carpenter dismantles and reassembles beds cleanly, and whether you receive a proper GST invoice and Bilty / Lorry Receipt (LR).
        </p>
        <p class='text-muted lh-lg mb-3'>
            At $company3, we handle local moves inside $city alongside outstation household shifting, corporate office moves, and vehicle transportation across India through our 8 regional branches. Every job starts with a phone or WhatsApp video survey so our coordinator checks your items, floor access, and parking distance before quoting.
        </p>
        <p class='text-muted lh-lg mb-4'>
            Explore our <a href='" . site_url('home-shifting-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>house shifting process</a> or book an <a href='" . site_url('car-transportation-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>enclosed car and bike carrier</a> from $city with full billing clarity.
        </p>
        <div class='row g-2'>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-geo-alt-fill cp-text-blue'></i>
                    <span>GPS Tracked</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-file-earmark-text-fill cp-text-blue'></i>
                    <span>GST &amp; Bilty (LR)</span>
                </div>
            </div>
            <div class='col-sm-4'>
                <div class='cp-seo-stat-chip'>
                    <i class='bi bi-headset cp-text-blue'></i>
                    <span>Single Coordinator</span>
                </div>
            </div>
        </div>
    ";

    $htmlcontent1 = "
        <div class='cp-legal-callout mb-4'>
            <div class='small fw-bold mb-1'>Start With a Free Pre-Move Survey in $city</div>
            <p class='small text-dark mb-0 lh-lg'>
                Show us your rooms on a short WhatsApp video call or book an in-person check in $city. Once we note your items and floor access, we send a written itemized quote.
            </p>
        </div>
        <h3 class='h6 fw-bold text-dark mb-3'>What Goes Into Every Standard Booking</h3>
        <div class='row g-2 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Crew &amp; supervisor in $city</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>5-layer packing supplies</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Closed-body container or tempo</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>GST bill &amp; Bilty (LR) copy</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>Bed dismantling &amp; reassembly</span></div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-seo-list-item small text-dark'><i class='bi bi-check-circle-fill cp-text-blue'></i> <span>GPS updates &amp; helpline support</span></div>
            </div>
        </div>
        <div class='d-flex flex-wrap gap-2'>
            <a href='$phonehtml' class='btn cp-btn-pill-navy'>
                <span>Call $phone</span>
                <span class='cp-arrow-badge cp-arrow-badge-blue'><i class='bi bi-telephone-fill'></i></span>
            </a>
            <a href='$whatsapphtml' target='_blank' rel='noopener' class='btn cp-btn-pill-white'>
                <i class='bi bi-whatsapp text-success'></i>
                <span>WhatsApp</span>
            </a>
        </div>
    ";

    $htmlcontent2 = "
        <span class='cp-eyebrow mb-2'>How We Operate</span>
        <h3 class='h5 fw-bold text-dark mb-2'>Coordinated Packing, Safe Transport &amp; Clean Billing in $city</h3>
        <p class='small text-muted lh-lg mb-0'>
            Our in-house packers and furniture carpenters wrap glassware, electronics, and wooden beds using 5-layer protection, match feeder tempos to narrow residential streets in $city, and dispatch intercity shipments in lockable GPS-tracked containers backed by GST invoices and optional declared-value transit insurance.
        </p>
    ";

    $htmlcontent3 = "
        <span class='cp-eyebrow mb-2'>$city Dispatch Options</span>
        <h2 class='cp-display-h2 mb-3'>Local Shifting in $city <strong class='fw-bold d-block'>and Intercity Dispatch</strong></h2>
        <p class='cp-lead-copy mb-4'>
            In most cases, moving within $city takes one working day, while intercity routes need planned highway, rail, or air scheduling. Here is how we organize both.
        </p>
        <div class='row g-3 mb-4'>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-white p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box mb-3'><i class='bi bi-house-check-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>Within $city</h3>
                    <p class='small text-muted mb-3'>
                        Pickup and delivery inside $city neighborhoods in mini-tempos or closed trucks matched to your road width and lift slots.
                    </p>
                    <ul class='list-unstyled small d-grid gap-1 mb-0 text-dark'>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Morning packing, same-day drop</li>
                        <li><i class='bi bi-check2-circle cp-text-blue me-1'></i> Bed dismantling &amp; placement</li>
                    </ul>
                </div>
            </div>
            <div class='col-sm-6'>
                <div class='cp-corridor-card cp-corridor-ice p-3 p-lg-4 h-100'>
                    <span class='cp-bento-icon-box bg-white mb-3'><i class='bi bi-truck-front-fill'></i></span>
                    <h3 class='h6 fw-bold text-dark mb-2'>From $city to Other Cities</h3>
                    <p class='small text-muted mb-3'>
                        Shared or dedicated closed-body road trucks, Rajdhani Express rail parcel, and domestic air cargo out of $city. You can <a href='" . site_url('tracking') . "' class='cp-text-blue fw-semibold text-decoration-none'>track consignment status</a> anytime.
                    </p>
                    <div class='d-flex flex-wrap gap-1'>
                        <a href='" . site_url('navi-mumbai-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Navi Mumbai</a>
                        <a href='" . site_url('delhi-packers-movers-delhi') . "' class='cp-mini-city-pill'>Delhi</a>
                        <a href='" . site_url('noida-packers-movers-uttar-pradesh') . "' class='cp-mini-city-pill'>Noida</a>
                        <a href='" . site_url('gurgaon-packers-movers-haryana') . "' class='cp-mini-city-pill'>Gurugram</a>
                        <a href='" . site_url('hyderabad-packers-movers-telangana') . "' class='cp-mini-city-pill'>Hyderabad</a>
                        <a href='" . site_url('pune-packers-movers-maharashtra') . "' class='cp-mini-city-pill'>Pune</a>
                    </div>
                </div>
            </div>
        </div>
    ";

    $htmlcontent4 = "
        <span class='cp-eyebrow mb-2'>Customer Checklist</span>
        <h2 class='h4 fw-bold text-dark mb-2'>What to Check Before Moving Day in $city</h2>
        <p class='small text-muted lh-lg mb-3'>
            A few small checks a week ahead prevent apartment gate holds and payment confusion in $city:
        </p>
        <ul class='list-unstyled d-grid gap-2 mb-0 mt-auto'>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>1</span>
                <div>
                    <div class='small fw-bold text-dark'>Tell us your exact floor &amp; lift access</div>
                    <div class='small text-muted'>A 4th-floor flat without a service lift or a 100-meter walk to the truck changes labor hours. Mention it on the video call so the written quote covers it cleanly.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>2</span>
                <div>
                    <div class='small fw-bold text-dark'>Collect society NOC &amp; lift booking in $city</div>
                    <div class='small text-muted'>Most RWAs and apartment gates allow heavy loading only during specific daytime hours and ask for a gate pass before the tempo enters.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>3</span>
                <div>
                    <div class='small fw-bold text-dark'>Keep cash, jewelry &amp; IDs with yourself</div>
                    <div class='small text-muted'>Pack passports, bank folders, laptops, house keys, and daily medicines in a bag that travels with you, not in the cargo truck.</div>
                </div>
            </li>
            <li class='cp-seo-check-row'>
                <span class='cp-legal-num'>4</span>
                <div>
                    <div class='small fw-bold text-dark'>Check GST, tolls &amp; insurance before confirming</div>
                    <div class='small text-muted'>Confirm base freight, GST charges, highway tolls, unpacking scope, and optional <a href='" . site_url('transit-insurance-services') . "' class='cp-text-blue fw-semibold text-decoration-none'>declared-value transit insurance</a> on the final sheet.</div>
                </div>
            </li>
        </ul>
    ";
}
