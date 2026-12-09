document.addEventListener('DOMContentLoaded', function () {
    console.log('Fresh Consultant theme berhasil dimuat.');
});


document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('registration-form');

    if (!form) return;

    const steps = form.querySelectorAll('.form-step');
    const progressSegments = document.querySelectorAll('.progress-segment');
    const progressLabels = document.querySelectorAll('.progress-label');
    const visualSteps = document.querySelectorAll('.registration-steps li');
    const stepCounter = document.getElementById('step-counter');

    let currentStep = 0;

    function showStep(index) {
        steps.forEach((step, i) => {
            step.classList.toggle('active', i === index);
        });

        progressSegments.forEach((segment, i) => {
            segment.classList.toggle('is-active', i <= index);
        });

        progressLabels.forEach((label, i) => {
            label.classList.toggle('is-active', i === index);
        });

        visualSteps.forEach((step, i) => {
            step.classList.toggle('is-active', i === index);
        });

        if (stepCounter) {
            stepCounter.textContent = 'Langkah ' + (index + 1) + ' dari ' + steps.length;
        }

        currentStep = index;
    }

    function validateCurrentStep() {
        const fields = steps[currentStep].querySelectorAll(
            'input, select, textarea'
        );

        for (const field of fields) {
            if (!field.checkValidity()) {
                field.reportValidity();
                return false;
            }
        }

        return true;
    }

    function updateSummary() {
        const training = document.querySelector('#training');
        const selectedTraining =
            training.options[training.selectedIndex];

        document.querySelector('#summary-training').textContent =
            selectedTraining.text;

        document.querySelector('#summary-count').textContent =
            document.querySelector('#participant-count').value;

        document.querySelector('#summary-company').textContent =
            document.querySelector('#company').value;

        document.querySelector('#summary-name').textContent =
            document.querySelector('#contact-name').value;

        document.querySelector('#summary-email').textContent =
            document.querySelector('#contact-email').value;

        document.querySelector('#summary-phone').textContent =
            document.querySelector('#contact-phone').value;
    }

    form.querySelectorAll('.next-step').forEach(button => {
        button.addEventListener('click', function () {
            if (!validateCurrentStep()) return;

            if (currentStep < steps.length - 1) {
                if (currentStep === 1) {
                    updateSummary();
                }

                showStep(currentStep + 1);
            }
        });
    });

    form.querySelectorAll('.prev-step').forEach(button => {
        button.addEventListener('click', function () {
            if (currentStep > 0) {
                showStep(currentStep - 1);
            }
        });
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        
        if (!validateCurrentStep()) return;
        
        const submitButton = form.querySelector('button[type="submit"]');
        const message = document.getElementById('registration-message');
        
        const formData = new FormData(form);
        
        formData.append('action', 'fresh_consultant_save_registration');
        formData.append('nonce', freshConsultantAjax.nonce);
        
        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
        message.textContent = '';
        
        try {
            const response = await fetch(freshConsultantAjax.ajaxUrl, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            });
        
            const result = await response.json();
        
            if (!result.success) {
                throw new Error(
                    result.data?.message || 'Pendaftaran gagal disimpan.'
                );
            }
        
            message.textContent = result.data.message;
            message.style.color = '#16803c';
        
            submitButton.textContent = 'Berhasil Dikirim';
        
        } catch (error) {
            message.textContent = error.message || 'Terjadi kesalahan. Silakan coba kembali.';
            message.style.color = '#dc2626';
        
            submitButton.disabled = false;
            submitButton.textContent = 'Konfirmasi';
        }
    });

    showStep(0);
});

/* Filter & Pagination Katalog */
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.querySelector('.catalog-filter-form');
    if (!filterForm) return;

    const sections = document.querySelectorAll('[data-catalog-section]');
    if (!sections.length) return;

    const sectionConfig = [
        {
            pagedKey     : 'paged_sertifikasi',
            certification: 'Sertifikasi',
            anchor       : 'sertifikasi',
        },
        {
            pagedKey     : 'paged_non_sertifikasi',
            certification: 'Non Sertifikasi',
            anchor       : 'non-sertifikasi',
        },
    ];

    const pagedState = {
        paged_sertifikasi     : 1,
        paged_non_sertifikasi : 1,
    };

    // Utilitas transisi
    function prefersReducedMotion() {
        return window.matchMedia &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    }

    // Geser halaman ke awal section
    function scrollToSection(sectionEl) {
        if (!sectionEl) return;

        var header = document.querySelector('.site-header');
        var offset = (header ? header.offsetHeight : 80) + 16;
        var top    = sectionEl.getBoundingClientRect().top + window.pageYOffset - offset;

        window.scrollTo({
            top      : Math.max(0, top),
            behavior : prefersReducedMotion() ? 'auto' : 'smooth'
        });
    }

    // Animasi muncul untuk kartu yang baru dimuat
    function revealResults(el) {
        if (!el || prefersReducedMotion()) return;

        el.classList.remove('is-revealing');
        void el.offsetWidth; // paksa reflow agar animasi bisa diulang
        el.classList.add('is-revealing');
    }

    // Ambil semua nilai filter dari form
    function getFilters() {
        const data = {};
        Array.prototype.forEach.call(filterForm.elements, function (el) {
            if (!el.name || el.disabled) return;
            if ((el.type === 'checkbox' || el.type === 'radio') && !el.checked) return;
            data[el.name] = el.value;
        });
        return data;
    }

    // Kirim AJAX untuk satu section
    function fetchSection(config, filters) {
        var resultsEl = document.querySelector(
            '[data-paged-key="' + config.pagedKey + '"]'
        );
        if (!resultsEl) return;

        resultsEl.style.opacity       = '0.45';
        resultsEl.style.pointerEvents = 'none';

        var body = new FormData();
        body.append('action',        'fresh_consultant_ajax_catalog');
        body.append('nonce',         freshConsultantAjax.catalogNonce);
        body.append('certification', config.certification);
        body.append('paged_key',     config.pagedKey);
        body.append('anchor',        config.anchor);
        body.append('paged',         pagedState[config.pagedKey]);

        Object.keys(filters).forEach(function (key) {
            body.append(key, filters[key]);
        });

        fetch(freshConsultantAjax.ajaxUrl, { method: 'POST', body: body })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success) {
                    resultsEl.innerHTML = data.data.html;
                    bindPaginationLinks(resultsEl, config);
                    revealResults(resultsEl);

                    // Section kosong yang disembunyikan di awal dimunculkan
                    // kembali setelah ada hasil filter.
                    var sectionEl = document.getElementById(config.anchor);
                    if (sectionEl) {
                        sectionEl.classList.remove('is-empty');
                    }
                }
            })
            .catch(function () { /* biarkan konten lama */ })
            .finally(function () {
                resultsEl.style.opacity       = '';
                resultsEl.style.pointerEvents = '';
            });
    }

    // Bind klik pagination di dalam satu section
    function bindPaginationLinks(container, config) {
        container.querySelectorAll('.catalog-pagination a').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();

                var url     = new URL(link.href);
                var pageNum = parseInt(url.searchParams.get(config.pagedKey) || '1', 10);
                pagedState[config.pagedKey] = pageNum;

                var filters = getFilters();
                fetchSection(config, filters);

                // Geser hero ke atas dan bawa section katalog ke bawah header.
                scrollToSection(document.getElementById(config.anchor));
            });
        });
    }

    // Jalankan filter: reset halaman, fetch semua section
    function runFilter(e) {
        // Cegah reload halaman dalam segala kondisi
        if (e) e.preventDefault();

        Object.keys(pagedState).forEach(function (k) { pagedState[k] = 1; });

        var filters = getFilters();
        sectionConfig.forEach(function (config) {
            fetchSection(config, filters);
        });
    }

    // Cegah submit native — sumber utama reload di mobile
    filterForm.addEventListener('submit', runFilter);

    // Dropdown berubah → langsung filter
    // Gunakan 'change' DAN 'input' agar mobile picker terdeteksi
    filterForm.querySelectorAll('select').forEach(function (select) {
        select.addEventListener('change', runFilter);
        // 'input' sebagai cadangan untuk browser mobile tertentu
        select.addEventListener('input', function () {
            // Tunda sedikit agar nilai select sudah final
            setTimeout(runFilter, 0);
        });
    });

    // Bind pagination dari render awal server
    sectionConfig.forEach(function (config) {
        var resultsEl = document.querySelector(
            '[data-paged-key="' + config.pagedKey + '"]'
        );
        if (resultsEl) {
            bindPaginationLinks(resultsEl, config);
        }
    });
});

/* Header: menu mobile dan panel pencarian. */
document.addEventListener('DOMContentLoaded', function () {
    const header = document.querySelector('.site-header');

    if (!header) return;

    const navToggle = header.querySelector('.nav-toggle');
    const nav = header.querySelector('.site-nav');
    const searchToggle = header.querySelector('.header-search-toggle');
    const searchPanel = header.querySelector('.header-search-panel');

    if (navToggle && nav) {
        navToggle.addEventListener('click', function () {
            const isOpen = nav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        nav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                nav.classList.remove('is-open');
                navToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    if (searchToggle && searchPanel) {
        searchToggle.addEventListener('click', function () {
            const isOpen = searchPanel.classList.toggle('is-open');
            searchToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            if (isOpen) {
                const input = searchPanel.querySelector('input');

                if (input) {
                    input.focus();
                }
            }
        });
    }

    document.addEventListener('keydown', function (event) {
        if (event.key !== 'Escape') return;

        if (nav && nav.classList.contains('is-open')) {
            nav.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
        }

        if (searchPanel && searchPanel.classList.contains('is-open')) {
            searchPanel.classList.remove('is-open');
            searchToggle.setAttribute('aria-expanded', 'false');
        }
    });
});

/* Smooth scroll untuk semua anchor link */
document.addEventListener('DOMContentLoaded', function () {

    // Hitung tinggi header yang sticky agar section tidak tertutup
    function getHeaderHeight() {
        var header = document.querySelector('.site-header');
        return header ? header.offsetHeight + 16 : 80;
    }

    // Scroll halus ke sebuah elemen
    function scrollToTarget(target) {
        var top = target.getBoundingClientRect().top + window.pageYOffset - getHeaderHeight();
        window.scrollTo({ top: top, behavior: 'smooth' });
    }

    // Tangani semua link yang href-nya mengandung '#namaAnchor'
    document.querySelectorAll('a[href*="#"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            // Pagination katalog sudah punya transisinya sendiri.
            if (link.closest('.catalog-pagination')) return;

            var href = link.getAttribute('href');

            // Pisahkan bagian hash
            var hashIndex = href.indexOf('#');
            if (hashIndex === -1) return;

            var hash    = href.slice(hashIndex + 1);
            var pagePart = href.slice(0, hashIndex);  // kosong atau path

            if (!hash) return;

            // Periksa apakah link menuju halaman yang sama
            var currentPath = window.location.pathname.replace(/\/$/, '');
            var linkPath    = pagePart
                ? new URL(href, window.location.href).pathname.replace(/\/$/, '')
                : currentPath;

            if (linkPath !== currentPath) return; // halaman berbeda — biarkan browser

            var target = document.getElementById(hash);
            if (!target) return;

            e.preventDefault();
            scrollToTarget(target);

            // Tutup menu mobile jika terbuka
            var nav = document.querySelector('.site-nav');
            var navToggle = document.querySelector('.nav-toggle');
            if (nav && nav.classList.contains('is-open')) {
                nav.classList.remove('is-open');
                if (navToggle) navToggle.setAttribute('aria-expanded', 'false');
            }

            // Update URL tanpa reload
            if (history.pushState) {
                history.pushState(null, '', '#' + hash);
            }
        });
    });

    // Kalau halaman dibuka dengan hash di URL (misal dari halaman lain),
    // scroll ke anchor setelah semua elemen selesai dirender
    if (window.location.hash) {
        var hash   = window.location.hash.slice(1);
        var target = document.getElementById(hash);
        if (target) {
            // Tunda agar layout sudah final
            setTimeout(function () {
                scrollToTarget(target);
            }, 100);
        }
    }
});

/* Halaman detail: tandai tab aktif sesuai posisi scroll. */
document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.single-tabs a');
    const sections = document.querySelectorAll('.single-section[id]');

    if (!tabs.length || !sections.length) return;

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (item) {
                item.classList.remove('is-active');
            });

            tab.classList.add('is-active');
        });
    });

    if (!('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (!entry.isIntersecting) return;

            tabs.forEach(function (tab) {
                tab.classList.toggle(
                    'is-active',
                    tab.getAttribute('href') === '#' + entry.target.id
                );
            });
        });
    }, {
        rootMargin: '-150px 0px -55% 0px',
        threshold: 0
    });

    sections.forEach(function (section) {
        observer.observe(section);
    });
});
