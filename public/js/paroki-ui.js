(function () {
    'use strict';

    function initMobileNavbar() {
        var menuBtn = document.getElementById('mobileMenuBtn');
        var mainNav = document.getElementById('mainNav');
        var menuIcon = menuBtn ? menuBtn.querySelector('i') : null;
        var quickDropdown = document.getElementById('quickAccessDropdown');
        var quickBtn = document.getElementById('quickAccessBtn');

        if (!menuBtn || !mainNav) return;

        function setMenuState(open) {
            mainNav.classList.toggle('mobile-active', open);
            menuBtn.classList.toggle('active', open);
            menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (menuIcon) {
                menuIcon.classList.toggle('fa-bars', !open);
                menuIcon.classList.toggle('fa-xmark', open);
            }
            if (!open && quickDropdown && quickBtn) {
                quickDropdown.classList.remove('is-open');
                quickBtn.setAttribute('aria-expanded', 'false');
            }
        }

        menuBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            setMenuState(!mainNav.classList.contains('mobile-active'));
        });

        document.addEventListener('click', function (e) {
            if (mainNav.classList.contains('mobile-active') && !mainNav.contains(e.target) && !menuBtn.contains(e.target)) {
                setMenuState(false);
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 992 && mainNav.classList.contains('mobile-active')) {
                setMenuState(false);
            }
        });
    }

    function initQuickDropdown() {
        var quickDropdown = document.getElementById('quickAccessDropdown');
        var quickBtn = document.getElementById('quickAccessBtn');

        if (!quickBtn || !quickDropdown) return;

        quickBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            var isOpen = quickDropdown.classList.toggle('is-open');
            quickBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function (e) {
            if (!quickDropdown.contains(e.target)) {
                quickDropdown.classList.remove('is-open');
                quickBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function initDashboardSidebar() {
        var sidebarToggle = document.getElementById('sidebarToggleBtn');
        var sidebar = document.querySelector('.dashboard-sidebar');

        if (!sidebarToggle || !sidebar) return;

        sidebarToggle.addEventListener('click', function () {
            var isOpen = sidebar.classList.toggle('is-open');
            sidebarToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 992) {
                sidebar.classList.remove('is-open');
                sidebarToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    function initModals() {
        function openModal(modal) {
            if (!modal) return;
            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
        }

        function closeModal(modal) {
            if (!modal) return;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
        }

        document.querySelectorAll('[data-modal-open]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-modal-open'));
                openModal(target);
            });
        });

        document.querySelectorAll('[data-modal-close]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-modal-close'));
                closeModal(target);
            });
        });

        document.querySelectorAll('.modal-backdrop-paroki').forEach(function (backdrop) {
            backdrop.addEventListener('click', function (e) {
                if (e.target === backdrop) {
                    closeModal(backdrop);
                }
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal-backdrop-paroki.is-open').forEach(function (modal) {
                    closeModal(modal);
                });
            }
        });

        // Generic Edit Modal Population (Jadwal, Petugas, Agenda, Warta, Users, Sejarah)
        document.querySelectorAll('.js-edit-modal-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var modalId = btn.dataset.modalTarget;
                var formId = btn.dataset.formId;
                var modal = modalId ? document.getElementById(modalId) : null;
                var form = formId ? document.getElementById(formId) : null;

                if (!modal || !form) return;

                form.action = btn.dataset.action || '#';

                var payload = {};
                if (btn.dataset.payload) {
                    try {
                        payload = JSON.parse(btn.dataset.payload);
                    } catch (err) {
                        payload = {};
                    }
                }

                Object.keys(payload).forEach(function (key) {
                    var value = payload[key];
                    var field = form.querySelector('[name="' + key + '"]');
                    if (field) {
                        if (field.type === 'checkbox') {
                            field.checked = Boolean(value);
                        } else if (field.type === 'file') {
                            field.value = '';
                        } else {
                            field.value = value !== null && value !== undefined ? String(value) : '';
                        }
                    }

                    modal.querySelectorAll('[data-edit-text="' + key + '"]').forEach(function (el) {
                        el.textContent = value !== null && value !== undefined && value !== '' ? String(value) : '-';
                    });
                });

                var selfNotice = modal.querySelector('[data-self-protected-notice]');
                if (selfNotice) {
                    selfNotice.style.display = payload.is_self ? 'block' : 'none';
                }

                openModal(modal);
            });
        });

        // Edit Pastor Modal Population
        var editForm = document.getElementById('formEditPastor');
        var editModal = document.getElementById('modalEditPastor');

        if (editForm && editModal) {
            document.querySelectorAll('.js-edit-pastor-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    editForm.action = btn.dataset.action || '#';
                    var namaInput = document.getElementById('edit_nama_lengkap');
                    var gelarInput = document.getElementById('edit_gelar_sebutan');
                    var mulaiInput = document.getElementById('edit_tahun_mulai');
                    var selesaiInput = document.getElementById('edit_tahun_selesai');
                    var ketInput = document.getElementById('edit_keterangan');

                    if (namaInput) namaInput.value = btn.dataset.nama || '';
                    if (gelarInput) gelarInput.value = btn.dataset.gelar || '';
                    if (mulaiInput) mulaiInput.value = btn.dataset.tahunMulai || '';
                    if (selesaiInput) selesaiInput.value = btn.dataset.tahunSelesai || '';
                    if (ketInput) ketInput.value = btn.dataset.keterangan || '';

                    openModal(editModal);
                });
            });
        }
    }

    function initConfirmForms() {
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var msg = form.getAttribute('data-confirm') || 'Lanjutkan tindakan ini?';
                if (!window.confirm(msg)) {
                    e.preventDefault();
                }
            });
        });
    }

    function initAutoSubmitSelects() {
        document.querySelectorAll('select[data-auto-submit]').forEach(function (sel) {
            sel.addEventListener('change', function () {
                if (sel.form) {
                    sel.form.submit();
                }
            });
        });
    }

    function initPublicTabs() {
        var tabButtons = document.querySelectorAll('[data-tab-target]');
        if (!tabButtons.length) return;

        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var group = btn.getAttribute('data-tab-group') || 'default';
                var targetId = btn.getAttribute('data-tab-target');

                document.querySelectorAll('[data-tab-group="' + group + '"][data-tab-target]').forEach(function (b) {
                    b.classList.remove('btn-primary');
                    b.classList.add('btn-secondary');
                    b.setAttribute('aria-selected', 'false');
                });

                btn.classList.remove('btn-secondary');
                btn.classList.add('btn-primary');
                btn.setAttribute('aria-selected', 'true');

                document.querySelectorAll('[data-tab-panel="' + group + '"]').forEach(function (panel) {
                    panel.style.display = panel.id === targetId ? 'block' : 'none';
                });
            });
        });
    }

    function initLightbox() {
        var modal = document.getElementById('galeriLightbox');
        if (!modal) return;

        var img = document.getElementById('lightboxImage');
        var cap = document.getElementById('lightboxCaption');
        var closeBtn = document.getElementById('galeriLightboxClose');

        function openLightbox(src, caption) {
            if (img) img.src = src || '';
            if (cap) cap.textContent = caption || '';
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.js-lightbox-trigger').forEach(function (el) {
            el.addEventListener('click', function () {
                openLightbox(el.dataset.src, el.dataset.caption);
            });
            el.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    openLightbox(el.dataset.src, el.dataset.caption);
                }
            });
        });

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeLightbox();
            }
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', closeLightbox);
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && modal.classList.contains('active')) {
                closeLightbox();
            }
        });
    }

    function buildMapPopupHtml() {
        return (
            '<div style="text-align:center; max-width: 240px;">' +
            '<strong style="color:#890022;">Gereja Katolik Santo Paulus Wonosobo</strong><br>' +
            '<small style="font-weight:600; color:#241B1D;">(Joglo Pangrawit Ceblokan)</small><br>' +
            '<span style="font-size:0.75rem; color:#625659;">Jl. Pemuda No.10, RW.04, Wonosobo Timur, Kec. Wonosobo, Kabupaten Wonosobo, Jawa Tengah 56311</span>' +
            '</div>'
        );
    }

    function initSingleMap(mapEl, openPopupImmediately) {
        if (!mapEl) return;

        var lat = parseFloat(mapEl.getAttribute('data-lat') || '-7.35649');
        var lng = parseFloat(mapEl.getAttribute('data-lng') || '109.90331');
        var provider = mapEl.getAttribute('data-provider') || 'leaflet';
        var popupHtml = buildMapPopupHtml();

        if (provider === 'google') {
            var renderGoogle = function () {
                if (typeof window.google === 'undefined' || !window.google.maps) return;
                var pos = { lat: lat, lng: lng };
                var map = new window.google.maps.Map(mapEl, {
                    center: pos,
                    zoom: 17,
                    mapTypeControl: false,
                    streetViewControl: false
                });
                var marker = new window.google.maps.Marker({
                    position: pos,
                    map: map,
                    title: 'Gereja Katolik Santo Paulus Wonosobo'
                });
                var infoWindow = new window.google.maps.InfoWindow({ content: popupHtml });
                if (openPopupImmediately) {
                    infoWindow.open(map, marker);
                }
                marker.addListener('click', function () {
                    infoWindow.open(map, marker);
                });
            };

            if (typeof window.google !== 'undefined' && window.google.maps) {
                renderGoogle();
            } else {
                window._parokiGoogleMapCallbacks = window._parokiGoogleMapCallbacks || [];
                window._parokiGoogleMapCallbacks.push(renderGoogle);
            }
            return;
        }

        if (typeof window.L !== 'undefined') {
            try {
                var leafletMap = window.L.map(mapEl, {
                    scrollWheelZoom: false,
                    attributionControl: false
                }).setView([lat, lng], 17);

                window.L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19
                }).addTo(leafletMap);

                var leafletMarker = window.L.marker([lat, lng]).addTo(leafletMap);
                leafletMarker.bindPopup(popupHtml);

                setTimeout(function () {
                    leafletMap.invalidateSize();
                }, 400);
            } catch (err) {
                console.warn('Leaflet map initialization warning:', err);
            }
        }
    }

    window.initParokiMaps = function () {
        var callbacks = window._parokiGoogleMapCallbacks || [];
        callbacks.forEach(function (fn) {
            if (typeof fn === 'function') fn();
        });
    };

    function initMaps() {
        initSingleMap(document.getElementById('footerMap'), false);
        initSingleMap(document.getElementById('profilMap'), true);
    }

    function initPasswordToggles() {
        document.querySelectorAll('[data-password-toggle]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = btn.getAttribute('data-target');
                var input = targetId ? document.getElementById(targetId) : null;
                if (!input) return;

                var isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';

                var icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye', !isHidden);
                    icon.classList.toggle('fa-eye-slash', isHidden);
                }

                btn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                btn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initMobileNavbar();
        initQuickDropdown();
        initDashboardSidebar();
        initModals();
        initPasswordToggles();
        initConfirmForms();
        initAutoSubmitSelects();
        initPublicTabs();
        initLightbox();
        initMaps();
    });
})();
