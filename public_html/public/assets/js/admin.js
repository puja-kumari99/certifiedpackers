document.addEventListener('DOMContentLoaded', function () {
    initAdminSidebar();
    initConfirmForms();
    initEditFillers();
});

function initAdminSidebar() {
    var toggle = document.getElementById('cpAdminSidebarToggle');
    var sidebar = document.getElementById('cpAdminSidebar');
    var backdrop = document.getElementById('cpAdminBackdrop');
    if (!toggle || !sidebar) {
        return;
    }

    function setOpen(open) {
        sidebar.classList.toggle('is-open', open);
        if (backdrop) {
            backdrop.classList.toggle('is-open', open);
        }
    }

    toggle.addEventListener('click', function () {
        setOpen(!sidebar.classList.contains('is-open'));
    });

    if (backdrop) {
        backdrop.addEventListener('click', function () {
            setOpen(false);
        });
    }
}

function initConfirmForms() {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var message = form.getAttribute('data-confirm') || 'Confirm this action?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

function initEditFillers() {
    document.querySelectorAll('[data-fill-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var targetId = btn.getAttribute('data-fill-modal');
            var modalEl = document.getElementById(targetId);
            if (!modalEl) {
                return;
            }
            var rawJson = btn.getAttribute('data-payload') || '{}';
            var payload = {};
            try {
                payload = JSON.parse(rawJson);
            } catch (e) {
                payload = {};
            }
            Object.keys(payload).forEach(function (key) {
                var input = modalEl.querySelector('[name="' + key + '"]');
                if (input) {
                    input.value = payload[key] !== null && payload[key] !== undefined ? String(payload[key]) : '';
                }
            });
        });
    });
}
