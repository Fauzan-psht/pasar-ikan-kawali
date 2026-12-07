import $ from 'jquery';
import DataTable from 'datatables.net-bs5';
import select2 from 'select2';

window.$ = window.jQuery = $;
window.DataTable = DataTable;
// Gunakan pagination ringkas: hanya Sebelumnya, nomor halaman, dan Berikutnya.
DataTable.defaults.pagingType = 'simple_numbers';
select2(window, $);

document.addEventListener('DOMContentLoaded', () => {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const layout = document.body;
    const isMobile = () => window.matchMedia('(max-width: 991px)').matches;
    if (localStorage.getItem('dashboard-sidebar-collapsed') === '1' && !isMobile()) {
        layout.classList.add('sidebar-collapsed');
    }
    sidebarToggle?.addEventListener('click', () => {
        if (isMobile()) {
            sidebar?.classList.toggle('show');
            return;
        }
        layout.classList.toggle('sidebar-collapsed');
        localStorage.setItem('dashboard-sidebar-collapsed', layout.classList.contains('sidebar-collapsed') ? '1' : '0');
    });
    sidebar?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
        if (isMobile()) sidebar.classList.remove('show');
    }));
    const themeToggle = document.getElementById('themeToggle');
    const loadingOverlay = document.getElementById('dashboardLoadingOverlay');
    const confirmedForms = new WeakSet();
    const dashboardDate = document.getElementById('dashboardDate');
    const dashboardTime = document.getElementById('dashboardTime');

    const updateDashboardClock = () => {
        const now = new Date();
        if (dashboardDate) {
            dashboardDate.textContent = now.toLocaleDateString('id-ID', {
                weekday: 'long', day: '2-digit', month: 'long', year: 'numeric',
            });
        }
        if (dashboardTime) {
            dashboardTime.textContent = now.toLocaleTimeString('id-ID', {
                hour: '2-digit', minute: '2-digit', second: '2-digit',
            });
        }
    };

    if (dashboardDate || dashboardTime) {
        updateDashboardClock();
        window.setInterval(updateDashboardClock, 1000);
    }

    const updateThemeButton = () => {
        const isDark = document.documentElement.dataset.theme === 'dark';

        themeToggle.setAttribute('aria-pressed', String(isDark));
        themeToggle.innerHTML = isDark
            ? '<i class="bi bi-sun theme-icon-sun" aria-hidden="true"></i>'
            : '<i class="bi bi-moon-stars theme-icon-moon" aria-hidden="true"></i>';
        themeToggle.setAttribute('aria-label', isDark ? 'Gunakan tema terang' : 'Gunakan tema gelap');
    };

    if (themeToggle) {
        updateThemeButton();
        themeToggle.addEventListener('click', () => {
            const theme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';

            document.documentElement.dataset.theme = theme;
            localStorage.setItem('dashboard-theme', theme);
            updateThemeButton();
        });
    }

    const sanitizeDigitsOnlyInput = input => {
        const digits = input.value.replace(/\D/g, '');
        input.value = input.maxLength > 0 ? digits.slice(0, input.maxLength) : digits;
    };

    document.querySelectorAll('input[data-digits-only]').forEach(sanitizeDigitsOnlyInput);

    document.addEventListener('input', event => {
        const input = event.target;

        if (input instanceof HTMLInputElement && input.hasAttribute('data-digits-only')) {
            sanitizeDigitsOnlyInput(input);
        }

        if (input instanceof HTMLInputElement && input.hasAttribute('data-currency-input')) {
            const digits = input.value.replace(/\D/g, '');
            input.value = digits ? new Intl.NumberFormat('id-ID').format(Number(digits)) : '';
            input.dispatchEvent(new Event('currencychange', { bubbles: true }));
        }
    });

    document.addEventListener('currencychange', event => {
        const input = event.target;
        if (!(input instanceof HTMLInputElement) || input.dataset.priceRole !== 'jual') return;

        const form = input.form;
        const modalPrice = form?.querySelector('input[data-price-role="modal"]');
        const error = form?.querySelector('[data-price-error]');
        if (!modalPrice || rawCurrencyValue(input) >= rawCurrencyValue(modalPrice)) {
            input.classList.remove('is-invalid');
            error?.remove();
        }
    });

    const currencyInputs = document.querySelectorAll('input[data-currency-input]');
    const rawCurrencyValue = input => Number(input.value.replace(/\D/g, '') || 0);
    const formatInitialCurrency = value => {
        const rawValue = String(value ?? '').trim();
        if (!rawValue) return '';

        // Nilai decimal dari database (contoh 25000.00) bukan pemisah ribuan.
        const numericValue = /^\d+\.\d{1,2}$/.test(rawValue)
            ? Number(rawValue)
            : Number(rawValue.replace(/\D/g, ''));

        return Number.isFinite(numericValue)
            ? new Intl.NumberFormat('id-ID').format(Math.round(numericValue))
            : '';
    };

    currencyInputs.forEach(input => {
        input.value = formatInitialCurrency(input.value);
    });

    document.querySelectorAll('input[data-quantity-input]').forEach(input => {
        if (input.value !== '') {
            input.value = String(Number(input.value));
        }
    });

    document.addEventListener('wheel', event => {
        if (event.target instanceof HTMLInputElement && event.target.type === 'number') {
            event.preventDefault();
            event.target.blur();
        }
    }, { passive: false });

    document.addEventListener('submit', event => {
        const form = event.target;

        if (!(form instanceof HTMLFormElement)) {
            return;
        }

        if (form.dataset.submitting === 'true') {
            event.preventDefault();
            return;
        }

        const submitter = event.submitter || form.querySelector('button[type="submit"], input[type="submit"]');

        if (form.dataset.confirm && !confirmedForms.has(form)) {
            event.preventDefault();

            const submitConfirmedForm = () => {
                confirmedForms.add(form);

                if (submitter instanceof HTMLElement && submitter.form === form) {
                    form.requestSubmit(submitter);
                } else {
                    form.requestSubmit();
                }

                confirmedForms.delete(form);
            };

            if (window.Swal) {
                window.Swal.fire({
                    title: form.dataset.confirmTitle || 'Konfirmasi',
                    text: form.dataset.confirm,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: form.dataset.confirmButton || 'Ya, lanjutkan',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'rounded-4' },
                }).then(result => {
                    if (result.isConfirmed) {
                        submitConfirmedForm();
                    }
                });
            } else if (window.confirm(form.dataset.confirm)) {
                submitConfirmedForm();
            }

            return;
        }

        if (confirmedForms.has(form)) {
            confirmedForms.delete(form);
        }

        const modalPrice = form.querySelector('input[data-price-role="modal"]');
        const sellingPrice = form.querySelector('input[data-price-role="jual"]');
        if (modalPrice && sellingPrice && rawCurrencyValue(sellingPrice) < rawCurrencyValue(modalPrice)) {
            event.preventDefault();
            event.stopImmediatePropagation();
            sellingPrice.classList.add('is-invalid');
            let error = form.querySelector('[data-price-error]');
            if (!error) {
                error = document.createElement('div');
                error.dataset.priceError = 'true';
                error.className = 'invalid-feedback d-block';
                sellingPrice.after(error);
            }
            error.textContent = 'Harga jual tidak boleh lebih kecil dari harga modal agar tidak rugi.';
            sellingPrice.focus();
            return;
        }

        form.querySelectorAll('input[data-currency-input]').forEach(input => {
            input.value = input.value.replace(/\D/g, '');
        });

        if (form.dataset.skipLoading === 'true' || (submitter && submitter.dataset.skipLoading === 'true')) {
            return;
        }

        if (submitter && submitter.disabled) {
            return;
        }

        form.dataset.submitting = 'true';

        if (submitter) {
            submitter.disabled = true;
            const loadingText = submitter.dataset.loadingText || 'Memproses...';

            if (submitter instanceof HTMLButtonElement) {
                submitter.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${loadingText}`;
            } else {
                submitter.value = loadingText;
            }
        }

        if (form.method.toUpperCase() === 'POST') {
            loadingOverlay.classList.add('is-visible');
            loadingOverlay.setAttribute('aria-hidden', 'false');
        }
    }, true);

    document.querySelectorAll('.content-area .alert-dismissible').forEach(alert => {
        window.setTimeout(() => {
            window.bootstrap.Alert.getOrCreateInstance(alert).close();
        }, 3000);
    });

    // Tambahkan nomor urut pada tabel daftar utama sebelum DataTables diinisialisasi.
    document.querySelectorAll('table.table-custom[id]:not([data-no-row-number])').forEach(table => {
        table.dataset.rowNumber = 'true';
        const headerRow = table.tHead?.rows[0];

        const refreshRowNumbers = () => {
            if (!window.DataTable?.Api || !table.tBodies[0]) return;

            const api = new window.DataTable.Api(table);
            const pageInfo = api.page.info();

            api.rows({ page: 'current' }).nodes().each((row, rowIndex) => {
                row.querySelector('.row-number')?.replaceChildren(String(pageInfo.start + rowIndex + 1));
            });
        };

        if (window.jQuery && window.DataTable?.Api) {
            window.jQuery(table).on('draw.dt.rowNumbers', refreshRowNumbers);
        }

        if (!headerRow || headerRow.querySelector('.row-number-heading')) return;

        const numberHeader = document.createElement('th');
        numberHeader.className = 'row-number-heading text-center';
        numberHeader.textContent = 'No.';
        numberHeader.style.setProperty('width', '42px', 'important');
        numberHeader.style.setProperty('min-width', '42px', 'important');
        numberHeader.style.setProperty('max-width', '42px', 'important');
        headerRow.insertBefore(numberHeader, headerRow.firstElementChild);

        [...(table.tBodies[0]?.rows || [])].forEach((row, index) => {
            const firstCell = row.cells[0];
            if (!firstCell) return;
            if (firstCell.colSpan > 1) {
                firstCell.colSpan += 1;
                return;
            }
            const numberCell = document.createElement('td');
            numberCell.className = 'row-number text-center';
            numberCell.textContent = String(index + 1);
            numberCell.style.setProperty('width', '42px', 'important');
            numberCell.style.setProperty('min-width', '42px', 'important');
            numberCell.style.setProperty('max-width', '42px', 'important');
            row.insertBefore(numberCell, firstCell);
        });
    });

    window.initializeDashboardSelects = root => {
        $(root).find('.js-select2').addBack('.js-select2').each(function () {
            const $select = $(this);

            if ($select.hasClass('select2-hidden-accessible')) {
                return;
            }

            const $modal = $select.closest('.modal');
            const isCategorySearch = $select.hasClass('js-category-search');

            $select.select2({
                width: '100%',
                dropdownParent: $modal.length ? $modal : $(document.body),
                minimumInputLength: isCategorySearch ? 1 : 0,
                minimumResultsForSearch: $select.hasClass('js-select2-always-search') ? 0 : 10,
                placeholder: $select.data('placeholder') || undefined,
                language: {
                    noResults: () => 'Data tidak ditemukan',
                    searching: () => 'Mencari...',
                    inputTooShort: () => 'Ketik minimal 1 karakter untuk mencari kategori',
                },
            });
        });
    };

    window.initializeDashboardSelects(document);

    window.initializeDashboardCategorySearch = root => {
        $(root).find('.js-category-search-wrapper').addBack('.js-category-search-wrapper').each(function () {
            const wrapper = this;
            if (wrapper.dataset.initialized === 'true') return;

            const input = wrapper.querySelector('.js-category-search-input');
            const hidden = wrapper.querySelector('.js-category-search-value');
            const results = wrapper.querySelector('.js-category-search-results');
            const options = [...(wrapper.parentElement.querySelectorAll('.js-category-search-options .category-search-option') || [])];
            if (!input || !hidden || !results) return;
            wrapper.dataset.initialized = 'true';

            const render = query => {
                const term = query.trim().toLowerCase();
                results.innerHTML = '';
                if (!term) { results.classList.remove('is-visible'); return; }
                const matches = options.filter(option => option.dataset.categoryLabel.toLowerCase().includes(term));
                if (!matches.length) {
                    results.innerHTML = '<div class="category-search-empty">Kategori tidak ditemukan.</div>';
                } else {
                    matches.forEach(option => {
                        const button = option.cloneNode(true);
                        button.addEventListener('click', () => {
                            input.value = button.dataset.categoryLabel;
                            hidden.value = button.dataset.categoryId;
                            input.classList.remove('is-invalid');
                            results.classList.remove('is-visible');
                        });
                        results.appendChild(button);
                    });
                }
                results.classList.add('is-visible');
            };

            input.addEventListener('input', () => { hidden.value = ''; render(input.value); });
            input.addEventListener('focus', () => render(input.value));
        });
    };

    window.initializeDashboardCategorySearch(document);
});
