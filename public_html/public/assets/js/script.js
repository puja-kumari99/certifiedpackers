document.addEventListener("DOMContentLoaded", () => {
    let e = document.querySelectorAll("[data-animate]"),
        n = new IntersectionObserver(e => {
            e.forEach(e => {
                e.isIntersecting && (e.target.classList.add("show"), n.unobserve(e.target))
            })
        });
    e.forEach(e => n.observe(e))
});

document.addEventListener('DOMContentLoaded', function () {
    initAjaxForms();
    initReviewForm();
    initTrackingForm();
    initClearButtons();
    initGalleryModal();
    initShareLinks();
    initActiveNavLinks();
    initCounters();
    initHeroStepPreview();
    initServicesCarousel();
    initProcessSteps();
    initNavbarScroll();
    initNavHoverIntent();
    initBranchFilters();
});

function initAjaxForms() {
    var forms = document.querySelectorAll('form[data-ajax-form="true"], form.ajax-form');
    forms.forEach(function (form) {
        if (form.dataset.cpAjaxBound === '1') {
            return;
        }
        form.dataset.cpAjaxBound = '1';
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            submitAjaxForm(form);
        });
        var triggerBtn = form.querySelector('[data-ajax-submit="true"]');
        if (triggerBtn) {
            triggerBtn.addEventListener('click', function () {
                submitAjaxForm(form);
            });
        }
    });
}

function submitAjaxForm(form) {
    var endpoint = form.getAttribute('data-endpoint') || form.getAttribute('data-url');
    var resultSelector = form.getAttribute('data-result') || '';
    var resultDiv = null;
    if (resultSelector) {
        resultDiv = resultSelector.charAt(0) === '#' || resultSelector.charAt(0) === '.'
            ? document.querySelector(resultSelector)
            : document.getElementById(resultSelector);
    }
    if (!endpoint || !resultDiv) {
        return;
    }

    var submitBtn = form.querySelector('[data-ajax-submit="true"], button[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = true;
    }

    resultDiv.classList.remove('cp-fade-out');
    resultDiv.innerHTML = '<div class="alert alert-info py-2 mb-0">Submitting your request, please wait...</div>';

    var isMultipart = form.getAttribute('data-multipart') === 'true';
    var fetchOptions = {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    };

    if (isMultipart) {
        fetchOptions.body = new FormData(form);
    } else {
        fetchOptions.headers['Content-Type'] = 'application/x-www-form-urlencoded';
        var formData = new FormData(form);
        if (!formData.has('source_page')) {
            formData.append('source_page', window.location.pathname || '/');
        }
        fetchOptions.body = new URLSearchParams(formData).toString();
    }

    fetch(endpoint, fetchOptions)
        .then(function (response) {
            var contentType = response.headers.get('content-type') || '';
            if (contentType.indexOf('application/json') !== -1) {
                return response.json();
            }
            return response.text();
        })
        .then(function (data) {
            if (typeof data === 'object' && data !== null) {
                if (data.err === 0) {
                    resultDiv.innerHTML = '<div class="alert alert-success py-2 mb-0">Thank you! Your review has been submitted successfully.</div>';
                    form.reset();
                } else {
                    resultDiv.innerHTML = '<div class="alert alert-danger py-2 mb-0">' + (data.msg || 'Please check your input and try again.') + '</div>';
                }
            } else if (String(data).trim() === '1') {
                resultDiv.innerHTML = '<div class="alert alert-success py-2 mb-0"><strong>Success!</strong> Your request has been submitted. Our team will contact you shortly.</div>';
                form.reset();
            } else {
                resultDiv.innerHTML = data;
            }
            scheduleResultClear(resultDiv);
        })
        .catch(function () {
            resultDiv.innerHTML = '<div class="alert alert-danger py-2 mb-0">Unable to submit right now. Please call us directly or try again.</div>';
            scheduleResultClear(resultDiv);
        })
        .finally(function () {
            if (submitBtn) {
                submitBtn.disabled = false;
            }
        });
}

    function scheduleResultClear(resultDiv) {
    setTimeout(function () {
        resultDiv.classList.add('cp-fade-out');
        setTimeout(function () {
            resultDiv.innerHTML = '';
            resultDiv.classList.remove('cp-fade-out');
        }, 600);
    }, 4500);
}

function initReviewForm() {
    var form = document.getElementById('reviewForm');
    if (!form) {
        return;
    }
    var endpoint = form.getAttribute('data-endpoint') || '/reviews/submit';
    var resultBox = document.getElementById('reviewModalResult');
    var submitBtn = document.getElementById('reviewSubmitBtn');
    var originalHtml = submitBtn ? submitBtn.innerHTML : 'Submit Review';

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var name = (form.querySelector('[name="name"]') || {}).value ? form.querySelector('[name="name"]').value.trim() : '';
        var email = (form.querySelector('[name="email"]') || {}).value ? form.querySelector('[name="email"]').value.trim() : '';
        var review = (form.querySelector('[name="review"]') || {}).value ? form.querySelector('[name="review"]').value.trim() : '';

        if (!name || !email || !review) {
            if (resultBox) {
                resultBox.innerHTML = '<div class="alert alert-danger py-2 small mb-3">Please fill in Name, Email, and Review.</div>';
            }
            return;
        }

        var formData = new FormData(form);
        formData.append('ajax', '1');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Submitting...';
        }
        if (resultBox) {
            resultBox.innerHTML = '<p class="text-muted small mb-2">Submitting your feedback...</p>';
        }

        fetch(endpoint, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data.status === 'success') {
                    if (resultBox) {
                        resultBox.innerHTML = '<div class="alert alert-success py-2 small mb-3">' + (data.message || 'Review submitted for approval.') + '</div>';
                    }
                    form.reset();
                } else if (resultBox) {
                    resultBox.innerHTML = '<div class="alert alert-danger py-2 small mb-3">' + (data.message || 'Unable to save review.') + '</div>';
                }
            })
            .catch(function () {
                if (resultBox) {
                    resultBox.innerHTML = '<div class="alert alert-danger py-2 small mb-3">Unable to submit right now. Please try again.</div>';
                }
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
            });
    });
}

function initTrackingForm() {
    var form = document.getElementById('trackingForm');
    if (!form) {
        return;
    }
    var endpoint = form.getAttribute('data-endpoint') || '/tracking/track';
    var input = document.getElementById('trackingInput');
    var loader = document.getElementById('trackingLoader');
    var errorBox = document.getElementById('trackingError');
    var resultBox = document.getElementById('trackingResult');
    var btn = document.getElementById('trackBtn');

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var val = input ? input.value.trim() : '';
        if (!val) {
            return;
        }
        if (loader) { loader.classList.remove('d-none'); }
        if (errorBox) { errorBox.classList.add('d-none'); }
        if (resultBox) { resultBox.classList.add('d-none'); }
        if (btn) { btn.disabled = true; }

        var formData = new FormData();
        formData.append('trackingNumber', val);

        fetch(endpoint, {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (loader) { loader.classList.add('d-none'); }
                if (btn) { btn.disabled = false; }

                if (data.status === 'success' && data.main) {
                    document.getElementById('resLrNo').innerText = data.main.lr_no || data.main.tracking_id || val;
                    document.getElementById('resCustomer').innerText = data.main.c_name || '-';
                    document.getElementById('resFrom').innerText = data.main.ship_from || '-';
                    document.getElementById('resTo').innerText = data.main.ship_to || '-';
                    document.getElementById('resDeliveryDate').innerText = data.main.ex_del_date || '-';

                    var timeline = document.getElementById('timelineList');
                    if (timeline) {
                        timeline.innerHTML = '';
                        if (data.timeline && data.timeline.length > 0) {
                            data.timeline.forEach(function (step, idx) {
                                var isLast = idx === data.timeline.length - 1;
                                var item = document.createElement('div');
                                item.className = 'timeline-item mb-4 position-relative';

                                var dot = document.createElement('div');
                                dot.className = 'timeline-dot ' + (isLast ? 'bg-success' : 'bg-primary');
                                item.appendChild(dot);

                                var head = document.createElement('div');
                                head.className = 'd-flex justify-content-between align-items-center flex-wrap gap-2';
                                var h6 = document.createElement('h6');
                                h6.className = 'fw-bold mb-1 text-dark';
                                h6.textContent = step.place || 'Update';
                                var badge = document.createElement('span');
                                badge.className = 'badge bg-light text-muted border';
                                badge.textContent = ((step.date || '') + ' ' + (step.time || '')).trim();
                                head.appendChild(h6);
                                head.appendChild(badge);
                                item.appendChild(head);

                                var p = document.createElement('p');
                                p.className = 'text-muted small mb-0';
                                p.textContent = step.remarks || 'Status updated.';
                                item.appendChild(p);

                                timeline.appendChild(item);
                            });
                        } else {
                            timeline.innerHTML = '<p class="text-muted small">Record found. Updates will be posted soon.</p>';
                        }
                    }
                    if (resultBox) { resultBox.classList.remove('d-none'); }
                } else {
                    if (errorBox) {
                        errorBox.textContent = data.message || 'Tracking number not found.';
                        errorBox.classList.remove('d-none');
                    }
                }
            })
            .catch(function () {
                if (loader) { loader.classList.add('d-none'); }
                if (btn) { btn.disabled = false; }
                if (errorBox) {
                    errorBox.textContent = 'Unable to fetch tracking details. Please try again.';
                    errorBox.classList.remove('d-none');
                }
            });
    });
}

function initClearButtons() {
    var clearButtons = document.querySelectorAll('[data-clear-target]');
    clearButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var target = document.querySelector(btn.getAttribute('data-clear-target'));
            if (target) {
                target.innerHTML = '';
                target.classList.remove('cp-fade-out');
            }
            var form = btn.closest('form');
            if (form) {
                form.querySelectorAll('.input-error-highlight').forEach(function (el) {
                    el.classList.remove('input-error-highlight');
                });
                form.querySelectorAll('.field-error-msg').forEach(function (el) {
                    el.remove();
                });
            }
        });
    });
}

function initGalleryModal() {
    var galleryModal = document.getElementById('galleryModal');
    if (!galleryModal) {
        return;
    }
    galleryModal.addEventListener('show.bs.modal', function (event) {
        var trigger = event.relatedTarget;
        var modalImg = document.getElementById('galleryModalImage');
        if (trigger && modalImg) {
            var imgSrc = trigger.getAttribute('data-img');
            if (imgSrc) {
                modalImg.src = imgSrc;
            }
        }
    });
}

function initShareLinks() {
    var shareButtons = document.querySelectorAll('.cp-share-btn');
    if (!shareButtons.length) {
        return;
    }
    var currentUrl = encodeURIComponent(window.location.href);
    shareButtons.forEach(function (btn) {
        var href = btn.getAttribute('href');
        if (href && href.indexOf('YOUR_URL') !== -1) {
            btn.setAttribute('href', href.replace('YOUR_URL', currentUrl));
        }
    });
}

function initActiveNavLinks() {
    var currentPath = window.location.pathname.replace(/\/+$/, '');
    var navLinks = document.querySelectorAll('.cp-nav-link, .cp-mobile-link');
    navLinks.forEach(function (link) {
        var href = link.getAttribute('href');
        if (!href || href === '#') {
            return;
        }
        try {
            var linkPath = new URL(href, window.location.origin).pathname.replace(/\/+$/, '');
            if (linkPath === currentPath) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        } catch (e) {
            return;
        }
    });
}

function initCounters() {
    var counters = document.querySelectorAll('.cp-counter[data-count-target]');
    if (!counters.length) {
        return;
    }

    function formatCounterValue(val, decimals) {
        if (decimals > 0) {
            return val.toFixed(decimals);
        }
        return Math.round(val).toLocaleString('en-US');
    }

    function animateCounter(el) {
        if (el.getAttribute('data-counted') === 'true') {
            return;
        }
        el.setAttribute('data-counted', 'true');

        var target = parseFloat(el.getAttribute('data-count-target')) || 0;
        var decimals = parseInt(el.getAttribute('data-count-decimals'), 10) || 0;
        var suffix = el.getAttribute('data-count-suffix') || '';
        var duration = 1400;
        var startTime = null;

        function step(timestamp) {
            if (!startTime) {
                startTime = timestamp;
            }
            var elapsed = timestamp - startTime;
            var progress = Math.min(elapsed / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            var current = target * eased;

            el.textContent = formatCounterValue(current, decimals) + suffix;

            if (progress < 1) {
                window.requestAnimationFrame(step);
            } else {
                el.textContent = formatCounterValue(target, decimals) + suffix;
            }
        }

        el.textContent = formatCounterValue(0, decimals) + suffix;
        window.requestAnimationFrame(step);
    }

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.25 });

        counters.forEach(function (counter) {
            observer.observe(counter);
        });
    } else {
        counters.forEach(function (counter) {
            animateCounter(counter);
        });
    }
}

function initHeroStepPreview() {
    var preview = document.getElementById('cpHeroStepPreview');
    if (!preview) {
        return;
    }
    var numEl = document.getElementById('cpHeroStepNum');
    var tagEl = document.getElementById('cpHeroStepTag');
    var descEl = document.getElementById('cpHeroStepDesc');
    var imgEl = document.getElementById('cpHeroStepImg');
    var dots = preview.querySelectorAll('.cp-hero-step-dot');
    if (!numEl || !tagEl || !descEl || !imgEl || !dots.length) {
        return;
    }

    var imgBase = imgEl.getAttribute('src').replace(/[^/]+$/, '');
    var stepItems = [
        { num: '/01', tag: 'Free Pre-Move Survey', desc: 'Quick home or video assessment with a written, itemized quote and zero hidden fees.', img: 'gallery2.webp' },
        { num: '/02', tag: '5-Layer Safe Packing', desc: 'Bubble wrap, corrugated rolls, foam corners, and wooden crates tailored for fragile goods.', img: 'gallery4.webp' },
        { num: '/03', tag: 'Road, Rail & Air Transit', desc: 'Closed carriers, Rajdhani parcel cargo, and air freight with live WhatsApp status updates.', img: 'gallery6.webp' },
        { num: '/04', tag: 'Doorstep Setup & Care', desc: 'Careful unloading, furniture assembly, and room-by-room placement across India.', img: 'gallery1.webp' }
    ];

    function setActiveStep(idx) {
        var item = stepItems[idx] || stepItems[0];
        numEl.textContent = item.num;
        tagEl.textContent = item.tag;
        descEl.textContent = item.desc;
        imgEl.src = imgBase + item.img;
        dots.forEach(function (dot, i) {
            dot.classList.toggle('active', i === idx);
        });
    }

    dots.forEach(function (dot) {
        dot.addEventListener('click', function () {
            var idx = parseInt(dot.getAttribute('data-step-idx'), 10) || 0;
            setActiveStep(idx);
        });
    });

    var current = 0;
    window.setInterval(function () {
        current = (current + 1) % stepItems.length;
        setActiveStep(current);
    }, 4500);
}

function initServicesCarousel() {
    var track = document.getElementById('cpServicesTrack');
    var prevBtn = document.getElementById('cpServicesPrev');
    var nextBtn = document.getElementById('cpServicesNext');
    if (!track || !prevBtn || !nextBtn) {
        return;
    }

    function updateButtons() {
        prevBtn.disabled = track.scrollLeft <= 4;
        nextBtn.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    }

    prevBtn.addEventListener('click', function () {
        track.scrollBy({ left: -310, behavior: 'smooth' });
    });

    nextBtn.addEventListener('click', function () {
        track.scrollBy({ left: 310, behavior: 'smooth' });
    });

    track.addEventListener('scroll', updateButtons, { passive: true });
    window.addEventListener('resize', updateButtons);
    updateButtons();
}

function initProcessSteps() {
    var container = document.getElementById('cpProcessStepList');
    var calloutTag = document.getElementById('cpCalloutTag');
    var calloutTitle = document.getElementById('cpCalloutTitle');
    var calloutDesc = document.getElementById('cpCalloutDesc');
    if (!container || !calloutTag || !calloutTitle || !calloutDesc) {
        return;
    }

    var buttons = container.querySelectorAll('.cp-step-btn');
    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            buttons.forEach(function (b) {
                b.classList.remove('active');
            });
            btn.classList.add('active');
            calloutTag.textContent = btn.getAttribute('data-step-tag') || '';
            calloutTitle.textContent = btn.getAttribute('data-step-title') || '';
            calloutDesc.textContent = btn.getAttribute('data-step-desc') || '';
        });
    });
}

function initNavbarScroll() {
    function onScroll() {
        document.body.classList.toggle('cp-nav-scrolled', window.scrollY > 60);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
}

function initNavHoverIntent() {
    var dropdowns = document.querySelectorAll('.cp-nav-dropdown');
    if (!dropdowns.length) {
        return;
    }

    dropdowns.forEach(function (dd) {
        var closeTimer = null;

        dd.addEventListener('mouseenter', function () {
            if (window.innerWidth < 992) {
                return;
            }
            if (closeTimer) {
                window.clearTimeout(closeTimer);
                closeTimer = null;
            }
            dropdowns.forEach(function (other) {
                if (other !== dd) {
                    other.classList.remove('cp-hover-open');
                }
            });
            dd.classList.add('cp-hover-open');
        });

        dd.addEventListener('mouseleave', function () {
            if (window.innerWidth < 992) {
                return;
            }
            closeTimer = window.setTimeout(function () {
                dd.classList.remove('cp-hover-open');
            }, 180);
        });
    });
}

function initBranchFilters() {
    var filterBar = document.getElementById('cpBranchFilters');
    var grid = document.getElementById('cpRegionalBranchGrid');
    if (!filterBar || !grid) {
        return;
    }
    var buttons = filterBar.querySelectorAll('.cp-branch-filter');
    var items = grid.querySelectorAll('.cp-branch-item');

    buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var region = btn.getAttribute('data-region') || 'all';
            buttons.forEach(function (b) {
                b.classList.remove('active');
            });
            btn.classList.add('active');
            items.forEach(function (item) {
                var itemRegion = item.getAttribute('data-region');
                item.classList.toggle('d-none', region !== 'all' && itemRegion !== region);
            });
        });
    });
}
