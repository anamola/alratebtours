document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('.menu-toggle');
    var nav = document.querySelector('.main-nav');

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            toggle.innerHTML = isOpen ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });
    }

    document.querySelectorAll('.nav-item.has-dropdown').forEach(function (item) {
        var trigger = item.querySelector('.dropdown-toggle, .nav-link');
        if (!trigger) return;

        trigger.addEventListener('click', function (e) {
            if (window.innerWidth > 768) return;
            if (trigger.tagName === 'A' && !item.classList.contains('open') && trigger.getAttribute('href')) {
                e.preventDefault();
            }
            if (trigger.classList.contains('dropdown-toggle')) {
                e.preventDefault();
            }
            item.classList.toggle('open');
        });
    });

    var header = document.getElementById('siteHeader');
    if (header && !document.getElementById('heroSlider')) {
        header.classList.add('scrolled');
    }
});
