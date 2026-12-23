// Admin panel helpers (no libraries needed)
document.addEventListener('DOMContentLoaded', function () {

    // draw the Lucide icons
    if (window.lucide) {
        lucide.createIcons();
    }

    // "Are you sure?" before delete forms are submitted
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });

    // dropdowns that submit their form as soon as they change (filters, role select)
    document.querySelectorAll('select[data-autosubmit]').forEach(function (select) {
        select.addEventListener('change', function () {
            var form = select.form;
            if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
                // cancelled -> put the old value back
                Array.from(select.options).forEach(function (opt) {
                    opt.selected = opt.defaultSelected;
                });
                return;
            }
            form.submit();   // submit() skips the submit event, so no second confirm
        });
    });

    // live preview of a chosen image
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var img = document.getElementById(input.dataset.preview);
            if (img && input.files && input.files[0]) {
                img.src = URL.createObjectURL(input.files[0]);
                img.hidden = false;
            }
        });
    });

    // close buttons on flash messages
    document.querySelectorAll('.admin-alert-close').forEach(function (button) {
        button.addEventListener('click', function () {
            button.closest('.admin-alert').remove();
        });
    });

    // mobile sidebar
    var menuBtn = document.getElementById('adminMenuBtn');
    var overlay = document.getElementById('adminOverlay');

    if (menuBtn) {
        menuBtn.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-open');
        });
    }
    if (overlay) {
        overlay.addEventListener('click', function () {
            document.body.classList.remove('sidebar-open');
        });
    }
});
