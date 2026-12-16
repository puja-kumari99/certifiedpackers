
<?php
$cityName = strtolower(trim($city));
$stateName = strtolower(trim($state));

$faqId = preg_replace('/[^a-z0-9]+/', '', $cityName);
$stateId = preg_replace('/[^a-z0-9]+/', '', $stateName);


// Mumbai FAQs
if ($cityName == 'mumbai' || $cityName == 'navi mumbai'):

    $faqHeading = 'cityFaqAccordionMumbai';
    $faqs = [
        [
            'How fast can your Kharghar team inspect and quote my move in ' . $city . '?',
            'Our Kharghar head office arranges same-day WhatsApp video surveys or on-site checks across Vashi, Nerul, Seawoods, Kharghar, Panvel, Thane, and Mumbai suburbs so you receive an itemized written estimate before move day.'
        ],
        [
            'How do you protect furniture and electronics during Mumbai rains and coastal humidity?',
            'We wrap appliances, wardrobes, mattresses, and cartons in 5 layers using corrugated rolls, EPE foam sheets, high-density bubble wrap, heavy cartons, and an outer waterproof stretch-film seal inside lockable closed-body containers.'
        ],
        [
            'What if large container trucks cannot enter my society lane in ' . $city . '?',
            'For narrow lanes around Dadar, Chembur, Bandra, or older housing societies, we stage small feeder pickup tempos from your building gate to the main container truck so goods are never left exposed roadside.'
        ],
        [
            'Do CIDCO nodes and high-rise societies require a shifting NOC or lift slot?',
            'Yes. Most gated towers in Kharghar, Seawoods, Nerul, Powai, and Thane require an advance move-out NOC and reserved daytime service-lift hours. Share your society rules during booking so our crew arrives right in your permitted window.'
        ],
        [
            'Do you provide GST invoices, Bilty (LR), and car carriers from ' . $city . '?',
            'Yes. Every move includes itemized GST billing, Bilty / Lorry Receipt (LR) documentation for corporate/PSU transfers, optional transit insurance, and enclosed car or two-wheeler carrier transport to Pune, Bengaluru, Hyderabad, or Delhi.'
        ],
        [
            'Can I store household goods temporarily near ' . $city . ' before getting flat keys?',
            'Yes. We offer short-term and monthly 24/7 CCTV-monitored palletized warehousing near Navi Mumbai when your possession date is delayed, then deliver directly to your new home once ready.'
        ]
    ];

// Delhi FAQs
elseif (
    $cityName == 'delhi' ||
    $cityName == 'new delhi' ||
    $cityName == 'central delhi'
):

    $faqHeading = 'cityFaqAccordionDelhi';
    $faqs = [
        [
            'Which areas do your Dwarka and Paschim Vihar teams cover in ' . $city . '?',
            'Operating from Sector 11 Dwarka and Paschim Vihar, we cover West Delhi, Rohini, Janakpuri, Pitampura, South Delhi, Saket, Vasant Kunj, Mayur Vihar, and all NCR corridors into Noida and Gurugram.'
        ],
        [
            'How do you handle Delhi heavy-vehicle no-entry hours during daytime pickups?',
            'We schedule compliant CNG and small pickup tempos for daytime residential loading and coordinate highway container dispatches outside restricted peak hours so your pickup finishes on time without traffic fines or delays.'
        ],
        [
            'What if my DDA flat or builder floor in ' . $city . ' does not have a lift?',
            'Just tell our coordinator the floor level and parking walk distance during your video survey. We allocate additional trained helpers for 2nd, 3rd, or 4th-floor stair carries and include that cleanly in your written quote.'
        ],
        [
            'Do residential colonies and RWAs in ' . $city . ' ask for an advance gate pass?',
            'Yes. Most Dwarka CGHS societies and gated colonies in South and West Delhi require a security NOC or RWA gate pass along with fixed loading hours. Confirming this a day prior ensures smooth tempo entry.'
        ],
        [
            'Can I send urgent boxes via IGI Air Cargo or Rajdhani Express rail from ' . $city . '?',
            'Yes. Beyond closed container road trucks, we handle domestic/international air freight out of IGI Airport and Rajdhani Express rail parcel bookings from New Delhi, with live consignment status on our tracking page.'
        ],
        [
            'Do you issue GST bills, Bilty (LR), and handle car/bike documents?',
            'Yes. You receive an itemized GST invoice, packing inventory, and Bilty (LR) for employer reimbursement. For car or bike transport, keep RC, valid insurance, PUC, and ID photocopies ready alongside our pickup inspection sheet.'
        ]
    ];

// Dwarka FAQs
elseif ($cityName == 'dwarka'):

    $faqHeading = 'cityFaqAccordionDwarka';
    $faqs = [
        [
            'How much notice do you need for a Dwarka move?',
            'Local moves usually need 4 to 7 days of notice, and interstate moves 7 to 12 days.
'
        ],
        [
            'Can you move us from one Dwarka sector to another?',
            'Yes. Tell us both societies so we can plan gate passes and lift times at each end.'
        ],
        [
            'Do you move cars from Dwarka?',
            'Yes, in enclosed car carriers. Keep the RC, insurance, PUC and your ID ready.
'
        ],
        [
            'Do you pack fragile things like TVs and glass?',
            'Yes. They go in wooden crates with foam and wrap.'
        ],
        [
            'Is insurance included?
',
            'It is optional and based on declared value. Ask us to add it when you get your quote.
'
        ],
    [
        'What is the typical timeline for a Dwarka move?',
        'Local moves usually take 4 to 7 days, and interstate moves can take 7 to 12 days.'
    ],
    [
        'Do you provide packing materials?',
        'Yes, we provide all necessary packing materials including boxes, bubble wrap, and tape.'
    ],
    [
        'Can you handle moves during peak traffic hours in Dwarka?',
        'Yes, we plan our moves to avoid peak traffic hours and ensure timely delivery.'
    ]
    ];
    elseif ($cityName == 'lajpat nagar'):
          $faqHeading = 'cityFaqAccordionDwarka';
    $faqs = [
        [
            'Can you move us from a narrow lane in Amar Colony or Dayanand Colony?
',
            'Yes. Share your lane and a nearby landmark, and we choose the truck size before moving day.
'        ],
        [
            'My Lajpat Nagar flat is upstairs with no lift. Can you still move it?',
            'Yes. Stair work is listed in your written quote, so there are no surprises.'
        ],
        [
            'When should I move if I live near Central Market?',
            'Avoid weekends and festival days, when the market is busiest. We suggest Tuesday to Thursday, with an early start.

'        ],
        [
            '
Can you shift my shop or office in Lajpat Nagar?

',
            'Yes. Our office shifting can be planned for a weekend, as in Ananya Reddy\'s move above.'
        ],
        [
            'How early should I book a move from Lajpat Nagar to Jangpura or Defence Colony?
',
            'Local moves usually need 4 to 7 days of notice. Book a dry-weather date if you can.

'        ],
    [
        'What is the typical timeline for a Lajpat Nagar move?',
        'Local moves usually take 4 to 7 days, and interstate moves can take 7 to 12 days.'
    ],
    [
        'Do you provide packing materials?',
        'Yes, we provide all necessary packing materials including boxes, bubble wrap, and tape.'
    ],
    [
        'Can you handle moves during peak traffic hours in Lajpat Nagar?',
        'Yes, we plan our moves to avoid peak traffic hours and ensure timely delivery.'
    ]
    ];
elseif ($stateName == 'delhi'):
    
    $faqHeading = 'cityFaqAccordionGujarat';
    $faqs = [
        [
            'How early should I book a move from ' . $city . '?',
            'Local moves usually need 4 to 7 days, and interstate moves 7 to 12 days.
'
        ],
        [
            'Will my society allow movers?',
            'Many ask for a gate pass or NOC and allow loading only in daytime. Tell us early.
'
        ],
        [
            'My lane is narrow. Can a big truck come in?',
            'Maybe not. A 17 ft truck may not fit, so we send a smaller feeder tempo.
'
        ],
        [
            'Which days are best for moving?',
            'Tuesday to Thursday keeps vehicle scheduling simpler. Month-end weekends are the busiest.'
        ],
        [
            'What do I need to send my car to Mumbai or Bengaluru?',
            'A photocopy of the RC, valid insurance, PUC certificate, ID proof and a pickup condition sheet.'
        ],
        [
            'Do you give papers for a transfer claim?
',
            'Yes, a GST invoice, an inventory list and a Bilty (LR). More answers are in our FAQs.
'
        ],
        [
            'Do the winter curbs affect my move from ' . $city . ' to Jaipur or Noida?',
            'They can, if the truck is registered outside Delhi and is not BS-VI. Ask which truck is coming.
'
        ],
        [
            'Can I track my goods on the way to Kolkata or Hyderabad?',
            'Our closed container trucks have GPS tracking with a consignment reference. See what customers say.'
        ]
    ];
// Default FAQs for all remaining cities
else:

    $faqHeading = 'cityFaqAccordionDefault';
    $faqs = [
        [
            'How do I get an accurate moving quote in ' . $city . '?',
            'Call or message us on WhatsApp to arrange a free video walkthrough or a home visit in ' . $city . '. Once our coordinator notes your furniture, carton count, floor access, and destination, you receive an itemized written estimate before move day.'
        ],
        [
            'How are my LED TV, refrigerator, and wooden furniture packed?',
            'Fragile screens and glass tops are wrapped in EPE foam sheets and bubble wrap before going into corrugated boxes or wooden crates. Wooden beds and dining tables are dismantled, padded with corrugated rolls, wrapped in stretch film against rain, and reassembled at delivery.'
        ],
        [
            'What if my flat in ' . $city . ' is on the 3rd or 4th floor without a service lift?',
            'Tell us the floor number and truck parking distance during the survey so any stair-handling or long-carry work is included clearly in the written quote.'
        ],
        [
            'Are GST, highway tolls, and transit insurance included in the initial quote?',
            'Your itemized estimate clearly lists the base shifting charge alongside applicable GST, highway tolls, and optional declared-value transit insurance so you know the exact total upfront.'
        ],
        [
            'Do I get a GST invoice and Bilty / Lorry Receipt (LR) for transfer claims?',
            'Yes. When you book a move from ' . $city . ', we issue an itemized GST invoice, packing inventory list, and Bilty / Lorry Receipt (LR) for transfer reimbursement claims.'
        ],
        [
            'Do I need RWA or society permission before shifting in ' . $city . '?',
            'In most gated apartments across ' . $city . ', the society office asks for an advance gate pass or NOC and limits heavy loading to daytime hours. Checking early avoids pickup delays.'
        ],
        [
            'What documents are required for car or bike transport from ' . $city . '?',
            'You need a photocopy of the vehicle RC, valid motor insurance, PUC certificate, and an ID proof, along with a pickup condition sheet.'
        ],
        [
            'Can I track my consignment or send urgent parcels via air or rail cargo from ' . $city . '?',
            'Yes. Our closed-body trucks carry GPS tracking, and we also arrange domestic air cargo and Rajdhani Express rail parcel bookings from ' . $city . '.'
        ]
    ];

endif;
?>

<section class="cp-surface-band py-5">
    <div class="container py-lg-2">
        <div class="row g-4 g-lg-5">

            <div class="col-lg-5">
                <div class="cp-faq-sticky" data-animate="bottom" data-delay="1">
                    <?= view('Modules\Contacts\Views\_faq_sidebar', array('faqCity' => $city)) ?>
                </div>
            </div>

            <div class="col-lg-7" data-animate="bottom" data-delay="2">

                <div class="cp-faq-card-group accordion" id="<?= $faqHeading ?>">

                    <?php foreach ($faqs as $index => $faq): 
                        $itemId = 'cityFaq' . $faqId . ($index + 1);
                        $isFirst = ($index === 0);
                    ?>

                    <div class="accordion-item">
                        <h3 class="m-0">
                            <button
                                class="cp-faq-row-btn"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?= $itemId ?>"
                                aria-expanded="<?= $isFirst ? 'true' : 'false' ?>"
                                aria-controls="<?= $itemId ?>">

                                <span><?= $faq[0] ?></span>

                                <span class="cp-faq-plus">
                                    <i class="bi bi-plus-lg"></i>
                                </span>

                            </button>
                        </h3>

                        <div
                            id="<?= $itemId ?>"
                            class="accordion-collapse collapse <?= $isFirst ? 'show' : '' ?>"
                            data-bs-parent="#<?= $faqHeading ?>">

                            <div class="pb-3 small text-muted lh-lg">
                                <?= $faq[1] ?>
                            </div>

                        </div>
                    </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>
    </div>
</section>
