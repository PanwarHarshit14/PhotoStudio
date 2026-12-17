import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';

gsap.registerPlugin(ScrollTrigger);

let currentLightboxIndex = 0;

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function animateModalPanel(selector) {
    if (prefersReducedMotion()) return;
    const panel = document.querySelector(selector);
    if (!panel) return;

    gsap.fromTo(
        panel,
        { opacity: 0, scale: 0.97, y: 12 },
        { opacity: 1, scale: 1, y: 0, duration: 0.34, ease: 'power3.out', clearProps: 'transform,opacity', overwrite: true }
    );
}

function refreshLucideIcons() {
    if (window.lucide) {
        window.lucide.createIcons();
    }
}

// Mobile Menu Toggle
function setupMobileMenu() {
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    if (!btn || !menu) return;

    const links = document.querySelectorAll('.mobile-nav-link');
    btn.addEventListener('click', () => menu.classList.toggle('hidden'));
    links.forEach((link) => link.addEventListener('click', () => menu.classList.add('hidden')));
}

function getVisibleGalleryItems() {
    return Array.from(document.querySelectorAll('#gallery-grid .gallery-item'))
        .filter((card) => !card.classList.contains('hidden-card'));
}

// Category Filter Tabs
function setupGalleryFilters() {
    const filterBtns = document.querySelectorAll('#gallery-filters .filter-btn');
    const items = document.querySelectorAll('#gallery-grid .gallery-item');
    const emptyState = document.getElementById('gallery-empty-state');
    if (!filterBtns.length) return;

    const activeFilterClass = 'filter-btn active px-5 py-2 rounded-full text-[11px] uppercase tracking-[0.18em] font-medium transition-all duration-300 bg-ink text-white border border-ink hover:text-white whitespace-nowrap';
    const inactiveFilterClass = 'filter-btn px-5 py-2 rounded-full text-[11px] uppercase tracking-[0.18em] font-medium transition-all duration-300 bg-stone text-graphite border border-sand hover:border-bronze hover:text-ink whitespace-nowrap';

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const selected = btn.getAttribute('data-filter');

            filterBtns.forEach((b) => {
                b.className = b === btn ? activeFilterClass : inactiveFilterClass;
            });

            let visibleCount = 0;
            items.forEach((card) => {
                const serviceId = card.getAttribute('data-service-id');
                if (selected === 'all' || serviceId === selected) {
                    card.classList.remove('hidden-card');
                    visibleCount += 1;
                } else {
                    card.classList.add('hidden-card');
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleCount > 0);
            }

            if (!prefersReducedMotion() && visibleCount > 0) {
                const visibleCards = getVisibleGalleryItems();
                gsap.fromTo(
                    visibleCards,
                    { opacity: 0, y: 14 },
                    { opacity: 1, y: 0, duration: 0.42, stagger: 0.04, ease: 'power2.out', clearProps: 'transform,opacity', overwrite: true }
                );
            }

            ScrollTrigger.refresh();
        });
    });
}

// Lightbox Controls
function updateLightboxContent() {
    const visibleItems = getVisibleGalleryItems();
    if (!visibleItems.length) return;

    const safeIndex = ((currentLightboxIndex % visibleItems.length) + visibleItems.length) % visibleItems.length;
    currentLightboxIndex = safeIndex;

    const card = visibleItems[safeIndex];
    const image = card.getAttribute('data-image') || '';
    const category = card.getAttribute('data-category') || '';
    const title = card.getAttribute('data-title') || '';
    const camera = card.getAttribute('data-camera') || '';
    const lens = card.getAttribute('data-lens') || '';
    const lighting = card.getAttribute('data-lighting') || '';

    const imgEl = document.getElementById('lightbox-img');
    if (imgEl) {
        imgEl.src = image;
        imgEl.alt = title;
    }

    const catEl = document.getElementById('lightbox-category');
    const idxEl = document.getElementById('lightbox-index');
    const titleEl = document.getElementById('lightbox-title');
    if (catEl) catEl.textContent = category;
    if (idxEl) idxEl.textContent = `${String(safeIndex + 1).padStart(2, '0')} / ${String(visibleItems.length).padStart(2, '0')}`;
    if (titleEl) titleEl.textContent = title;

    const specsWrap = document.getElementById('lightbox-specs');
    const fields = [
        { wrap: 'lightbox-camera-wrap', el: 'lightbox-camera', value: camera },
        { wrap: 'lightbox-lens-wrap', el: 'lightbox-lens', value: lens },
        { wrap: 'lightbox-lighting-wrap', el: 'lightbox-lighting', value: lighting },
    ];

    let hasAnySpec = false;
    fields.forEach(({ wrap, el, value }) => {
        const wrapEl = document.getElementById(wrap);
        const textEl = document.getElementById(el);
        if (textEl) textEl.textContent = value;
        if (wrapEl) wrapEl.classList.toggle('hidden', !value);
        if (value) hasAnySpec = true;
    });

    if (specsWrap) {
        specsWrap.classList.toggle('hidden', !hasAnySpec);
    }
}

function openLightbox(trigger) {
    const modal = document.getElementById('lightbox-modal');
    if (!modal) return;

    const visibleItems = getVisibleGalleryItems();
    if (!visibleItems.length) return;

    if (typeof trigger === 'number') {
        currentLightboxIndex = trigger;
    } else if (trigger) {
        const foundIndex = visibleItems.indexOf(trigger);
        currentLightboxIndex = foundIndex >= 0 ? foundIndex : 0;
    } else {
        currentLightboxIndex = 0;
    }

    updateLightboxContent();
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    animateModalPanel('#lightbox-modal [data-gsap="lightbox-panel"]');
    refreshLucideIcons();
}

function closeLightbox() {
    const modal = document.getElementById('lightbox-modal');
    if (!modal) return;

    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function navigateLightbox(step) {
    const visibleItems = getVisibleGalleryItems();
    if (!visibleItems.length) return;

    currentLightboxIndex = (currentLightboxIndex + step + visibleItems.length) % visibleItems.length;
    updateLightboxContent();
}

// Service Card -> Scroll to Contact & Pre-Select Pill
function setActiveServicePill(serviceName, serviceId = null) {
    const input = document.getElementById('selected-service-input');
    const pills = document.querySelectorAll('.service-pill');
    const normalizedId = serviceId !== null && serviceId !== undefined && String(serviceId) !== ''
        ? String(serviceId)
        : null;

    let matchedPill = null;
    pills.forEach((pill) => {
        const pillId = pill.getAttribute('data-service-id');
        const pillTitle = pill.getAttribute('data-service');
        const isMatch = normalizedId
            ? pillId === normalizedId
            : pillTitle === serviceName;

        if (isMatch) {
            matchedPill = pill;
            pill.className = 'service-pill py-2.5 px-3 rounded-full text-[11px] font-medium uppercase tracking-wider border transition-all duration-200 bg-ink text-white border-ink hover:text-white';
        } else {
            pill.className = 'service-pill py-2.5 px-3 rounded-full text-[11px] font-medium uppercase tracking-wider border transition-all duration-200 bg-white text-graphite border-sand hover:border-ink hover:text-ink';
        }
    });

    if (input) {
        input.value = matchedPill?.getAttribute('data-service-id') || normalizedId || '';
    }
}

let activeServiceModalTitle = '';
let activeServiceModalId = null;

function openServiceModal(trigger) {
    const modal = document.getElementById('service-detail-modal');
    if (!modal || !trigger) return;

    const serviceId = trigger.getAttribute('data-service-id') || null;
    const title = trigger.getAttribute('data-service-title') || '';
    const subtitle = trigger.getAttribute('data-service-subtitle') || '';
    const number = trigger.getAttribute('data-service-number') || '';
    const image = trigger.getAttribute('data-service-image') || '';
    const details = trigger.getAttribute('data-service-details') || '';
    let features = [];

    try {
        features = JSON.parse(trigger.getAttribute('data-service-features') || '[]');
    } catch {
        features = [];
    }

    activeServiceModalTitle = title;
    activeServiceModalId = serviceId;

    document.getElementById('service-modal-title').textContent = title;
    document.getElementById('service-modal-number').textContent = number;
    const subtitleEl = document.getElementById('service-modal-subtitle');
    const dotEl = document.getElementById('service-modal-dot');
    if (subtitleEl) subtitleEl.textContent = subtitle;
    if (dotEl) dotEl.classList.toggle('hidden', !subtitle);

    const imgEl = document.getElementById('service-modal-image');
    if (imgEl) {
        imgEl.src = image;
        imgEl.alt = title;
    }

    document.getElementById('service-modal-details').textContent = details;

    const featuresWrap = document.getElementById('service-modal-features-wrap');
    const featuresList = document.getElementById('service-modal-features');
    if (featuresWrap && featuresList) {
        featuresList.replaceChildren();
        if (Array.isArray(features) && features.length > 0) {
            features.forEach((feat) => {
                const li = document.createElement('li');
                li.className = 'flex items-start gap-2.5';
                const dot = document.createElement('span');
                dot.className = 'w-1.5 h-1.5 rounded-full bg-bronze mt-2 shrink-0';
                const text = document.createElement('span');
                text.textContent = feat;
                li.append(dot, text);
                featuresList.appendChild(li);
            });
            featuresWrap.classList.remove('hidden');
        } else {
            featuresWrap.classList.add('hidden');
        }
    }

    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    animateModalPanel('#service-detail-modal [data-gsap="service-modal-panel"]');
    refreshLucideIcons();
}

function closeServiceModal() {
    const modal = document.getElementById('service-detail-modal');
    if (!modal) return;

    modal.classList.add('hidden');
    document.body.style.overflow = '';
}

function inquireFromServiceModal() {
    const targetService = activeServiceModalTitle;
    const targetServiceId = activeServiceModalId;
    closeServiceModal();
    if (targetService || targetServiceId) {
        selectServiceAndScroll(targetService, targetServiceId);
    }
}

function selectServiceAndScroll(serviceName, serviceId = null) {
    const contactSection = document.getElementById('contact');
    if (contactSection) {
        contactSection.scrollIntoView({ behavior: 'smooth' });
    }
    setActiveServicePill(serviceName, serviceId);
}

function setupServicePills() {
    document.querySelectorAll('.service-pill').forEach((pill) => {
        pill.addEventListener('click', () => {
            setActiveServicePill(
                pill.getAttribute('data-service'),
                pill.getAttribute('data-service-id')
            );
        });
    });
}

// Booking Form Submission
function clearBookingErrors() {
    const errorAlert = document.getElementById('booking-error-alert');
    const errorMessage = document.getElementById('booking-error-message');
    if (errorAlert) errorAlert.classList.add('hidden');
    if (errorMessage) errorMessage.textContent = '';

    document.querySelectorAll('#booking-form [data-error-for]').forEach((el) => {
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function showBookingSummary(summary) {
    const confirmationBox = document.getElementById('booking-confirmation');
    const summaryText = document.getElementById('confirmation-summary');
    if (!confirmationBox || !summaryText) return;

    summaryText.replaceChildren();
    summaryText.append('Thank you, ');
    const nameEl = document.createElement('strong');
    nameEl.className = 'text-ink font-medium';
    nameEl.textContent = summary.name;
    summaryText.append(nameEl, '. Your inquiry for a ');

    const serviceEl = document.createElement('strong');
    serviceEl.className = 'text-bronze font-medium';
    serviceEl.textContent = summary.service_name || summary.service_type || summary.service || '';
    summaryText.append(serviceEl, ' on ');

    const dateEl = document.createElement('strong');
    dateEl.className = 'text-ink font-medium';
    dateEl.textContent = summary.shoot_date;
    summaryText.append(dateEl, ' has been received. We will send a tailored treatment to ');

    const emailEl = document.createElement('span');
    emailEl.className = 'underline';
    emailEl.textContent = summary.email;
    summaryText.append(emailEl, ' shortly.');

    confirmationBox.classList.remove('hidden');
    confirmationBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

async function handleBookingSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const submitBtn = document.getElementById('booking-submit-btn');
    const submitLabel = document.getElementById('booking-submit-label');
    const selectedServiceId = document.getElementById('selected-service-input')?.value || '';
    const activePillTitle = document.querySelector(`.service-pill[data-service-id="${selectedServiceId}"]`)?.getAttribute('data-service')
        || document.querySelector('.service-pill')?.getAttribute('data-service')
        || 'Product Shoot';

    clearBookingErrors();

    if (submitBtn) submitBtn.disabled = true;
    if (submitLabel) submitLabel.textContent = 'Sending...';

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: new FormData(form),
        });

        const payload = await response.json().catch(() => ({}));

        if (response.status === 422 && payload.errors) {
            const errorAlert = document.getElementById('booking-error-alert');
            const errorMessage = document.getElementById('booking-error-message');
            const firstErrors = [];

            Object.entries(payload.errors).forEach(([field, messages]) => {
                const msg = Array.isArray(messages) ? messages[0] : String(messages);
                firstErrors.push(msg);
                const fieldError = form.querySelector(`[data-error-for="${field}"]`);
                if (fieldError) {
                    fieldError.textContent = msg;
                    fieldError.classList.remove('hidden');
                }
            });

            if (errorAlert && errorMessage && firstErrors.length) {
                errorMessage.textContent = firstErrors[0];
                errorAlert.classList.remove('hidden');
            }
            return;
        }

        if (!response.ok) {
            const errorAlert = document.getElementById('booking-error-alert');
            const errorMessage = document.getElementById('booking-error-message');
            if (errorAlert && errorMessage) {
                errorMessage.textContent = payload.message || 'Unable to send your inquiry right now. Please try again.';
                errorAlert.classList.remove('hidden');
            }
            return;
        }

        const summary = payload.summary || {
            name: document.getElementById('client-name')?.value || '',
            email: document.getElementById('client-email')?.value || '',
            shoot_date: document.getElementById('shoot-date')?.value || '',
            service_name: activePillTitle,
        };

        showBookingSummary(summary);
        form.reset();
        setActiveServicePill(activePillTitle, selectedServiceId);

        const dateInput = document.getElementById('shoot-date');
        if (dateInput) {
            const today = new Date().toISOString().split('T')[0];
            dateInput.min = today;
            dateInput.value = today;
        }
    } catch {
        const errorAlert = document.getElementById('booking-error-alert');
        const errorMessage = document.getElementById('booking-error-message');
        if (errorAlert && errorMessage) {
            errorMessage.textContent = 'Network error while sending inquiry. Please try again.';
            errorAlert.classList.remove('hidden');
        }
    } finally {
        if (submitBtn) submitBtn.disabled = false;
        if (submitLabel) submitLabel.textContent = 'Send Inquiry';
    }
}

// Expose handlers for inline HTML event attributes
window.openLightbox = openLightbox;
window.closeLightbox = closeLightbox;
window.navigateLightbox = navigateLightbox;
window.openServiceModal = openServiceModal;
window.closeServiceModal = closeServiceModal;
window.inquireFromServiceModal = inquireFromServiceModal;
window.selectServiceAndScroll = selectServiceAndScroll;
window.handleBookingSubmit = handleBookingSubmit;

// Keyboard & Backdrop Support for Modals
document.addEventListener('keydown', (e) => {
    const serviceModal = document.getElementById('service-detail-modal');
    if (serviceModal && !serviceModal.classList.contains('hidden') && e.key === 'Escape') {
        closeServiceModal();
        return;
    }

    const modal = document.getElementById('lightbox-modal');
    if (!modal || modal.classList.contains('hidden')) return;
    if (e.key === 'Escape') closeLightbox();
    if (e.key === 'ArrowLeft') navigateLightbox(-1);
    if (e.key === 'ArrowRight') navigateLightbox(1);
});

// Password Visibility Toggles
function setupPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const icon = btn.querySelector('[data-lucide]');
            if (icon) {
                icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                refreshLucideIcons();
            }
        });
    });
}

// Admin Mobile Sidebar Drawer
function setupAdminSidebar() {
    const sidebar = document.getElementById('admin-sidebar');
    const toggleBtn = document.getElementById('admin-sidebar-toggle');
    const closeBtn = document.getElementById('admin-sidebar-close');
    const backdrop = document.getElementById('admin-sidebar-backdrop');
    if (!sidebar || !toggleBtn || !backdrop) return;

    const openSidebar = () => {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeSidebar = () => {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.style.overflow = '';
    };

    toggleBtn.addEventListener('click', openSidebar);
    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    backdrop.addEventListener('click', closeSidebar);
}

// Admin Topbar Profile Dropdown
function setupAdminDropdown() {
    const container = document.getElementById('admin-profile-dropdown');
    const toggleBtn = document.getElementById('admin-profile-dropdown-btn');
    const menu = document.getElementById('admin-profile-dropdown-menu');
    if (!container || !toggleBtn || !menu) return;

    const closeMenu = () => {
        menu.classList.add('hidden');
        toggleBtn.setAttribute('aria-expanded', 'false');
    };

    toggleBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = menu.classList.contains('hidden');
        menu.classList.toggle('hidden', !isHidden);
        toggleBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
    });

    document.addEventListener('click', (e) => {
        if (!container.contains(e.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeMenu();
        }
    });
}

// Admin Enquiries Bulk Selection & Modal
function setupEnquiryControls() {
    const selectAll = document.getElementById('select-all-enquiries');
    const checkboxes = document.querySelectorAll('.enquiry-checkbox');
    const bulkBtn = document.getElementById('bulk-delete-btn');

    if (selectAll && checkboxes.length && bulkBtn) {
        const syncBulkButton = () => {
            const checkedCount = Array.from(checkboxes).filter((cb) => cb.checked).length;
            bulkBtn.disabled = checkedCount === 0;
            selectAll.checked = checkedCount === checkboxes.length;
        };

        selectAll.addEventListener('change', () => {
            checkboxes.forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            syncBulkButton();
        });

        checkboxes.forEach((cb) => cb.addEventListener('change', syncBulkButton));
    }

    const modal = document.getElementById('enquiry-detail-modal');
    const closeBtn = document.getElementById('close-enquiry-modal');
    if (modal) {
        document.querySelectorAll('[data-enquiry-view]').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.getElementById('modal-enquiry-service').textContent = btn.dataset.enquiryService || 'Client Brief';
                document.getElementById('modal-enquiry-name').textContent = btn.dataset.enquiryName || '';
                document.getElementById('modal-enquiry-company').textContent = btn.dataset.enquiryCompany || '—';
                document.getElementById('modal-enquiry-shoot-date').textContent = btn.dataset.enquiryShootDate || '—';
                document.getElementById('modal-enquiry-email').textContent = btn.dataset.enquiryEmail || '';
                document.getElementById('modal-enquiry-phone').textContent = btn.dataset.enquiryPhone || '';
                document.getElementById('modal-enquiry-date').textContent = btn.dataset.enquiryDate || '';
                document.getElementById('modal-enquiry-message').textContent = btn.dataset.enquiryMessage || '';
                modal.classList.remove('hidden');
            });
        });

        if (closeBtn) {
            closeBtn.addEventListener('click', () => modal.classList.add('hidden'));
        }
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.add('hidden');
        });
    }
}

// Admin Settings Phone Repeater
function setupPhoneRepeater() {
    const repeater = document.getElementById('phones-repeater');
    const addBtn = document.getElementById('add-phone-btn');
    if (!repeater || !addBtn) return;

    const bindRemove = (row) => {
        const removeBtn = row.querySelector('.remove-phone-btn');
        if (!removeBtn) return;
        removeBtn.addEventListener('click', () => {
            const rows = repeater.querySelectorAll('.phone-row');
            if (rows.length > 1) {
                row.remove();
            } else {
                const input = row.querySelector('input');
                if (input) input.value = '';
            }
        });
    };

    repeater.querySelectorAll('.phone-row').forEach(bindRemove);

    addBtn.addEventListener('click', () => {
        const row = document.createElement('div');
        row.className = 'phone-row flex items-center gap-3';
        row.innerHTML = `
            <input
                type="text"
                name="phones[]"
                maxlength="30"
                placeholder="+1 (212) 555-0194"
                class="flex-1 bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink transition-colors outline-none"
            />
            <button
                type="button"
                class="remove-phone-btn p-2 rounded-full bg-stone border border-sand hover:border-ink text-graphite hover:text-ink transition-colors"
                aria-label="Remove phone"
            >
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        `;
        repeater.appendChild(row);
        bindRemove(row);
        refreshLucideIcons();
    });
}

// Admin Hero Highlights Repeater & Image Previews
function setupHeroAdminControls() {
    const repeater = document.getElementById('hero-highlights-repeater');
    const addBtn = document.getElementById('add-hero-highlight-btn');

    if (repeater && addBtn) {
        const reindexRows = () => {
            repeater.querySelectorAll('.hero-highlight-row').forEach((row, index) => {
                const inputs = row.querySelectorAll('input');
                if (inputs[0]) inputs[0].name = `highlights[${index}][label]`;
                if (inputs[1]) inputs[1].name = `highlights[${index}][value]`;
            });
        };

        const bindRemove = (row) => {
            const removeBtn = row.querySelector('.remove-highlight-btn');
            if (!removeBtn) return;
            removeBtn.addEventListener('click', () => {
                const rows = repeater.querySelectorAll('.hero-highlight-row');
                if (rows.length > 1) {
                    row.remove();
                    reindexRows();
                } else {
                    row.querySelectorAll('input').forEach((input) => {
                        input.value = '';
                    });
                }
            });
        };

        repeater.querySelectorAll('.hero-highlight-row').forEach(bindRemove);

        addBtn.addEventListener('click', () => {
            const count = repeater.querySelectorAll('.hero-highlight-row').length;
            if (count >= 4) return;

            const row = document.createElement('div');
            row.className = 'hero-highlight-row grid grid-cols-1 sm:grid-cols-11 gap-3 items-end';
            row.innerHTML = `
                <div class="sm:col-span-4">
                    <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Label</label>
                    <input
                        type="text"
                        name="highlights[${count}][label]"
                        maxlength="40"
                        placeholder="Capture"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                    />
                </div>
                <div class="sm:col-span-6">
                    <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Value</label>
                    <input
                        type="text"
                        name="highlights[${count}][value]"
                        maxlength="60"
                        placeholder="150MP Medium"
                        class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                    />
                </div>
                <div class="sm:col-span-1 flex justify-end">
                    <button
                        type="button"
                        class="remove-highlight-btn p-2 rounded-full bg-stone border border-sand hover:border-ink text-graphite hover:text-ink transition-colors"
                        aria-label="Remove highlight"
                    >
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            `;
            repeater.appendChild(row);
            bindRemove(row);
            refreshLucideIcons();
        });
    }

    document.querySelectorAll('[data-image-preview]').forEach((input) => {
        input.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            const previewId = input.getAttribute('data-image-preview');
            const preview = document.getElementById(previewId);
            const fieldName = input.getAttribute('data-name') || input.getAttribute('data-webp-upload');
            const uploadWrapper = input.closest('.upload-image');
            if (!file) return;

            const showPreviewContainer = () => {
                const container = document.querySelector(`[data-preview-container="${previewId}"]`);
                if (container) {
                    container.classList.remove('hidden');
                    container.classList.add('inline-block');
                }
            };

            // Contact logo & favicon keep original format (no WebP conversion)
            if (!fieldName || !file.type.match(/image.*/)) {
                if (preview) {
                    preview.src = URL.createObjectURL(file);
                    showPreviewContainer();
                }
                return;
            }

            const form = input.closest('form');
            const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
            const statusEl = document.querySelector(`[data-webp-status="${fieldName}"]`);
            const maxSize = parseInt(input.getAttribute('data-size') || input.getAttribute('data-max-width') || '1920', 10);

            if (submitBtn) submitBtn.disabled = true;
            if (statusEl) {
                statusEl.textContent = 'Converting image to WebP...';
                statusEl.classList.remove('hidden');
            }

            const reader = new FileReader();
            reader.onload = (readerEvent) => {
                const image = new Image();
                image.onload = () => {
                    let targetWidth = image.width;
                    let targetHeight = image.height;

                    if (maxSize > 0 && targetWidth > maxSize) {
                        targetHeight = Math.round((targetHeight * maxSize) / targetWidth);
                        targetWidth = maxSize;
                    }

                    const canvas = document.createElement('canvas');
                    canvas.width = targetWidth;
                    canvas.height = targetHeight;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(image, 0, 0, targetWidth, targetHeight);

                    const dataUrl = canvas.toDataURL('image/webp', 0.88);
                    if (preview) {
                        preview.src = dataUrl;
                        showPreviewContainer();
                    }

                    if (uploadWrapper) {
                        uploadWrapper.querySelectorAll(`textarea[name="${fieldName}"]`).forEach((el) => el.remove());
                        const textarea = document.createElement('textarea');
                        textarea.name = fieldName;
                        textarea.className = 'hidden';
                        textarea.value = dataUrl;
                        uploadWrapper.appendChild(textarea);
                    }

                    if (statusEl) {
                        statusEl.textContent = `Converted to WebP (${targetWidth}×${targetHeight})`;
                        statusEl.classList.remove('hidden');
                    }

                    if (submitBtn) submitBtn.disabled = false;
                };
                image.onerror = () => {
                    if (submitBtn) submitBtn.disabled = false;
                    if (statusEl) {
                        statusEl.textContent = 'Unable to read image file.';
                        statusEl.classList.remove('hidden');
                    }
                };
                image.src = String(readerEvent.target?.result || '');
            };
            reader.readAsDataURL(file);
        });
    });
}

// Admin About Metrics Repeater
function setupAboutMetricsRepeater() {
    const repeater = document.getElementById('about-metrics-repeater');
    const addBtn = document.getElementById('add-about-metric-btn');
    if (!repeater || !addBtn) return;

    const reindexRows = () => {
        repeater.querySelectorAll('.about-metric-row').forEach((row, index) => {
            const inputs = row.querySelectorAll('input');
            if (inputs[0]) inputs[0].name = `metrics[${index}][value]`;
            if (inputs[1]) inputs[1].name = `metrics[${index}][suffix]`;
            if (inputs[2]) inputs[2].name = `metrics[${index}][label]`;
        });
    };

    const bindRemove = (row) => {
        const removeBtn = row.querySelector('.remove-metric-btn');
        if (!removeBtn) return;
        removeBtn.addEventListener('click', () => {
            const rows = repeater.querySelectorAll('.about-metric-row');
            if (rows.length > 1) {
                row.remove();
                reindexRows();
            } else {
                row.querySelectorAll('input').forEach((input) => {
                    input.value = '';
                });
            }
        });
    };

    repeater.querySelectorAll('.about-metric-row').forEach(bindRemove);

    addBtn.addEventListener('click', () => {
        const count = repeater.querySelectorAll('.about-metric-row').length;
        if (count >= 4) return;

        const row = document.createElement('div');
        row.className = 'about-metric-row grid grid-cols-1 sm:grid-cols-12 gap-3 items-end';
        row.innerHTML = `
            <div class="sm:col-span-3">
                <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Value</label>
                <input
                    type="text"
                    name="metrics[${count}][value]"
                    maxlength="20"
                    placeholder="340"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                />
            </div>
            <div class="sm:col-span-2">
                <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Suffix</label>
                <input
                    type="text"
                    name="metrics[${count}][suffix]"
                    maxlength="10"
                    placeholder="+"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                />
            </div>
            <div class="sm:col-span-6">
                <label class="block text-[10px] uppercase tracking-[0.18em] text-graphite mb-1">Label</label>
                <input
                    type="text"
                    name="metrics[${count}][label]"
                    maxlength="60"
                    placeholder="Campaigns"
                    class="w-full bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
                />
            </div>
            <div class="sm:col-span-1 flex justify-end">
                <button
                    type="button"
                    class="remove-metric-btn p-2 rounded-full bg-stone border border-sand hover:border-ink text-graphite hover:text-ink transition-colors"
                    aria-label="Remove metric"
                >
                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        `;
        repeater.appendChild(row);
        bindRemove(row);
        refreshLucideIcons();
    });
}

// Admin Services Bulk Selection & Features Repeater
function setupServiceAdminControls() {
    const selectAll = document.getElementById('select-all-services');
    const checkboxes = document.querySelectorAll('.service-checkbox');
    const bulkBtn = document.getElementById('bulk-delete-services-btn');

    if (selectAll && checkboxes.length && bulkBtn) {
        const syncBulkButton = () => {
            const checkedCount = Array.from(checkboxes).filter((cb) => cb.checked).length;
            bulkBtn.disabled = checkedCount === 0;
            selectAll.checked = checkedCount === checkboxes.length;
        };

        selectAll.addEventListener('change', () => {
            checkboxes.forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            syncBulkButton();
        });

        checkboxes.forEach((cb) => cb.addEventListener('change', syncBulkButton));
    }

    const repeater = document.getElementById('service-features-repeater');
    const addBtn = document.getElementById('add-service-feature-btn');
    if (!repeater || !addBtn) return;

    const bindRemove = (row) => {
        const removeBtn = row.querySelector('.remove-feature-btn');
        if (!removeBtn) return;
        removeBtn.addEventListener('click', () => {
            const rows = repeater.querySelectorAll('.service-feature-row');
            if (rows.length > 1) {
                row.remove();
            } else {
                const input = row.querySelector('input');
                if (input) input.value = '';
            }
        });
    };

    repeater.querySelectorAll('.service-feature-row').forEach(bindRemove);

    addBtn.addEventListener('click', () => {
        const count = repeater.querySelectorAll('.service-feature-row').length;
        if (count >= 8) return;

        const row = document.createElement('div');
        row.className = 'service-feature-row flex items-center gap-3';
        row.innerHTML = `
            <input
                type="text"
                name="features[]"
                maxlength="160"
                placeholder="Art-directed prop & architectural set styling"
                class="flex-1 bg-transparent border-0 border-b border-sandDark focus:border-ink px-0 py-2 text-sm text-ink outline-none"
            />
            <button
                type="button"
                class="remove-feature-btn p-2 rounded-full bg-stone border border-sand hover:border-ink text-graphite hover:text-ink transition-colors"
                aria-label="Remove feature"
            >
                <i data-lucide="x" class="w-3.5 h-3.5"></i>
            </button>
        `;
        repeater.appendChild(row);
        bindRemove(row);
        refreshLucideIcons();
    });
}

function setupServicesSwiper() {
    const sliderEl = document.querySelector('.services-swiper');
    if (!sliderEl) return;

    new Swiper(sliderEl, {
        modules: [Navigation, Pagination],
        slidesPerView: 1,
        spaceBetween: 24,
        watchOverflow: true,
        grabCursor: true,
        navigation: {
            nextEl: '.services-swiper-next',
            prevEl: '.services-swiper-prev',
        },
        pagination: {
            el: '.services-swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 24,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 32,
            },
        },
    });
}

// Admin Gallery Bulk Selection & Aspect-Ratio WebP Cropper
function setupGalleryAdminControls() {
    const selectAll = document.getElementById('select-all-galleries');
    const checkboxes = document.querySelectorAll('.gallery-checkbox');
    const bulkBtn = document.getElementById('bulk-delete-galleries-btn');

    if (selectAll && checkboxes.length && bulkBtn) {
        const syncBulkButton = () => {
            const checkedCount = Array.from(checkboxes).filter((cb) => cb.checked).length;
            bulkBtn.disabled = checkedCount === 0;
            selectAll.checked = checkedCount === checkboxes.length;
        };

        selectAll.addEventListener('change', () => {
            checkboxes.forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            syncBulkButton();
        });

        checkboxes.forEach((cb) => cb.addEventListener('change', syncBulkButton));
    }

    const fileInput = document.getElementById('gallery-image-input');
    const aspectOptions = document.getElementById('gallery-aspect-options');
    const previewFrame = document.getElementById('gallery-preview-frame');
    const previewImg = document.getElementById('gallery-image-preview');
    const ratioBadge = document.getElementById('gallery-preview-ratio-badge');
    const statusEl = document.getElementById('gallery-webp-status');
    const focusSelect = document.getElementById('gallery-crop-focus');
    if (!fileInput || !aspectOptions) return;

    const ratioMap = {
        '4:5': 4 / 5,
        '1:1': 1,
        '3:4': 3 / 4,
        '4:3': 4 / 3,
        '16:9': 16 / 9,
        '9:16': 9 / 16,
        original: null,
    };

    const allAspectClasses = [
        'aspect-[4/5]',
        'aspect-square',
        'aspect-[3/4]',
        'aspect-[4/3]',
        'aspect-[16/9]',
        'aspect-[9/16]',
    ];

    let loadedSourceImage = null;

    const getSelectedRadio = () => aspectOptions.querySelector('.gallery-aspect-radio:checked');

    const syncAspectCardsAndFrame = () => {
        const checkedRadio = getSelectedRadio();
        const selectedKey = checkedRadio ? checkedRadio.value : '4:5';
        const selectedCss = checkedRadio ? checkedRadio.getAttribute('data-aspect-css') || '' : 'aspect-[4/5]';

        aspectOptions.querySelectorAll('.gallery-aspect-card').forEach((card) => {
            const isSelected = card.getAttribute('data-aspect-option') === selectedKey;
            card.className = `gallery-aspect-card cursor-pointer rounded-xl border p-3 transition-all ${
                isSelected
                    ? 'bg-ink text-white border-ink shadow-sm'
                    : 'bg-alabaster text-ink border-sand hover:border-bronze'
            }`;
            const desc = card.querySelector('.gallery-aspect-desc');
            if (desc) {
                desc.className = `block text-[10px] mt-0.5 gallery-aspect-desc ${isSelected ? 'text-white/75' : 'text-graphite'}`;
            }
        });

        if (previewFrame) {
            allAspectClasses.forEach((cls) => previewFrame.classList.remove(cls));
            if (selectedCss) {
                previewFrame.classList.add(selectedCss);
            }
        }

        if (ratioBadge) {
            const cardLabel = checkedRadio?.closest('.gallery-aspect-card')?.querySelector('span')?.textContent?.trim();
            ratioBadge.textContent = cardLabel || selectedKey;
        }
    };

    const processGalleryCrop = () => {
        if (!loadedSourceImage) return;

        const form = fileInput.closest('form');
        const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
        const uploadWrapper = fileInput.closest('.upload-image');
        const maxEdge = parseInt(fileInput.getAttribute('data-size') || '1600', 10);
        const ratioKey = getSelectedRadio()?.value || '4:5';
        const targetRatio = ratioMap[ratioKey] ?? null;
        const focus = focusSelect ? focusSelect.value : 'center';

        const iw = loadedSourceImage.naturalWidth || loadedSourceImage.width;
        const ih = loadedSourceImage.naturalHeight || loadedSourceImage.height;
        if (!iw || !ih) return;

        let sx = 0;
        let sy = 0;
        let sw = iw;
        let sh = ih;

        if (targetRatio) {
            const sourceRatio = iw / ih;
            if (sourceRatio > targetRatio) {
                // Wider than target: crop horizontally
                sw = Math.round(ih * targetRatio);
                sh = ih;
                if (focus === 'left') {
                    sx = 0;
                } else if (focus === 'right') {
                    sx = Math.max(0, iw - sw);
                } else {
                    sx = Math.round((iw - sw) / 2);
                }
            } else if (sourceRatio < targetRatio) {
                // Taller than target: crop vertically
                sw = iw;
                sh = Math.round(iw / targetRatio);
                if (focus === 'top') {
                    sy = 0;
                } else if (focus === 'bottom') {
                    sy = Math.max(0, ih - sh);
                } else {
                    sy = Math.round((ih - sh) / 2);
                }
            }
        }

        let targetWidth = sw;
        let targetHeight = sh;
        const longest = Math.max(targetWidth, targetHeight);
        if (maxEdge > 0 && longest > maxEdge) {
            const scale = maxEdge / longest;
            targetWidth = Math.max(1, Math.round(targetWidth * scale));
            targetHeight = Math.max(1, Math.round(targetHeight * scale));
        }

        const canvas = document.createElement('canvas');
        canvas.width = targetWidth;
        canvas.height = targetHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(loadedSourceImage, sx, sy, sw, sh, 0, 0, targetWidth, targetHeight);

        const dataUrl = canvas.toDataURL('image/webp', 0.9);
        if (previewImg) {
            previewImg.src = dataUrl;
        }

        if (uploadWrapper) {
            uploadWrapper.querySelectorAll('textarea[name="image"]').forEach((el) => el.remove());
            const textarea = document.createElement('textarea');
            textarea.name = 'image';
            textarea.className = 'hidden';
            textarea.value = dataUrl;
            uploadWrapper.appendChild(textarea);
        }

        if (statusEl) {
            const label = ratioKey === 'original' ? 'Original Ratio' : ratioKey;
            statusEl.textContent = `Cropped ${label} • WebP (${targetWidth}×${targetHeight})`;
            statusEl.classList.remove('hidden');
        }

        if (submitBtn) submitBtn.disabled = false;
    };

    aspectOptions.querySelectorAll('.gallery-aspect-radio').forEach((radio) => {
        radio.addEventListener('change', () => {
            syncAspectCardsAndFrame();
            processGalleryCrop();
        });
    });

    if (focusSelect) {
        focusSelect.addEventListener('change', () => {
            processGalleryCrop();
        });
    }

    fileInput.addEventListener('change', (event) => {
        const file = event.target.files && event.target.files[0];
        if (!file || !file.type.match(/image.*/)) return;

        const form = fileInput.closest('form');
        const submitBtn = form ? form.querySelector('button[type="submit"]') : null;
        if (submitBtn) submitBtn.disabled = true;

        if (statusEl) {
            statusEl.textContent = 'Framing & converting to WebP...';
            statusEl.classList.remove('hidden');
        }

        const reader = new FileReader();
        reader.onload = (readerEvent) => {
            const img = new Image();
            img.onload = () => {
                loadedSourceImage = img;
                processGalleryCrop();
            };
            img.onerror = () => {
                if (submitBtn) submitBtn.disabled = false;
                if (statusEl) {
                    statusEl.textContent = 'Unable to read image file.';
                    statusEl.classList.remove('hidden');
                }
            };
            img.src = String(readerEvent.target?.result || '');
        };
        reader.readAsDataURL(file);
    });

    syncAspectCardsAndFrame();
}

// Editorial GSAP + ScrollTrigger Animations
function setupGsapAnimations() {
    if (!document.querySelector('[data-gsap="hero-heading"]')) return;

    const mm = gsap.matchMedia();

    mm.add('(prefers-reduced-motion: no-preference)', () => {
        const revealBatch = (batch) => {
            gsap.to(batch, {
                opacity: 1,
                y: 0,
                duration: 0.7,
                stagger: 0.08,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                overwrite: true,
            });
        };

        // Navbar subtle depth on scroll
        const navbar = document.getElementById('navbar');
        if (navbar) {
            ScrollTrigger.create({
                start: 'top -40',
                onEnter: () => navbar.classList.add('shadow-editorial'),
                onLeaveBack: () => navbar.classList.remove('shadow-editorial'),
            });
        }

        // 1. Hero Entrance Timeline
        const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });

        heroTl
            .from('[data-gsap="hero-eyebrow"]', { y: 18, opacity: 0, duration: 0.6, clearProps: 'transform,opacity' })
            .from('[data-gsap="hero-heading"]', { y: 26, opacity: 0, duration: 0.85, clearProps: 'transform,opacity' }, '-=0.42')
            .from('[data-gsap="hero-copy"]', { y: 18, opacity: 0, duration: 0.7, clearProps: 'transform,opacity' }, '-=0.55')
            .from('[data-gsap="hero-cta"]', { y: 16, opacity: 0, duration: 0.65, clearProps: 'transform,opacity' }, '-=0.5')
            .from('[data-gsap="hero-highlights"] > div', { y: 14, opacity: 0, duration: 0.55, stagger: 0.08, clearProps: 'transform,opacity' }, '-=0.42')
            .from('[data-gsap="hero-primary-frame"]', { scale: 0.96, y: 24, opacity: 0, duration: 0.95, clearProps: 'transform,opacity' }, 0.12)
            .from('[data-gsap="hero-badge"]', { y: -12, opacity: 0, duration: 0.6, clearProps: 'transform,opacity' }, 0.45)
            .from('[data-gsap="hero-secondary-frame"]', { y: 28, opacity: 0, duration: 0.8, clearProps: 'transform,opacity' }, 0.35);

        // 2. About Section Reveal
        const aboutSection = document.getElementById('about');
        if (aboutSection) {
            gsap.from('[data-gsap="about-offset-border"]', {
                x: -16,
                y: -16,
                opacity: 0,
                duration: 0.85,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: aboutSection,
                    start: 'top 82%',
                    once: true,
                },
            });

            gsap.from('[data-gsap="about-frame"]', {
                y: 26,
                opacity: 0,
                duration: 0.9,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: aboutSection,
                    start: 'top 82%',
                    once: true,
                },
            });

            gsap.from('[data-gsap="about-content"] > *', {
                y: 22,
                opacity: 0,
                duration: 0.75,
                stagger: 0.1,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: '[data-gsap="about-content"]',
                    start: 'top 84%',
                    once: true,
                },
            });
        }

        // 3. Gallery Header & Masonry Cards Batch Reveal
        const galleryHeader = document.querySelector('[data-gsap="gallery-header"]');
        if (galleryHeader) {
            gsap.from(galleryHeader, {
                y: 22,
                opacity: 0,
                duration: 0.75,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: galleryHeader,
                    start: 'top 86%',
                    once: true,
                },
            });
        }

        const galleryCards = gsap.utils.toArray('#gallery-grid .gallery-item');
        if (galleryCards.length) {
            gsap.set(galleryCards, { opacity: 0, y: 24 });
            ScrollTrigger.batch(galleryCards, {
                start: 'top 92%',
                onEnter: revealBatch,
                onEnterBack: revealBatch,
            });
        }

        // 4. Services Header & Slider Cards Reveal
        const servicesHeader = document.querySelector('[data-gsap="services-header"]');
        if (servicesHeader) {
            gsap.from(servicesHeader, {
                y: 22,
                opacity: 0,
                duration: 0.75,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: servicesHeader,
                    start: 'top 86%',
                    once: true,
                },
            });
        }

        const serviceSlides = gsap.utils.toArray('.services-swiper .swiper-slide');
        if (serviceSlides.length) {
            gsap.from(serviceSlides, {
                y: 26,
                opacity: 0,
                duration: 0.75,
                stagger: 0.1,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: '.services-swiper',
                    start: 'top 85%',
                    once: true,
                },
            });
        }

        // 5. Contact Info & Booking Card Reveal
        const contactInfo = document.querySelector('[data-gsap="contact-info"]');
        if (contactInfo) {
            gsap.from('[data-gsap="contact-info"] > *', {
                y: 20,
                opacity: 0,
                duration: 0.7,
                stagger: 0.1,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: contactInfo,
                    start: 'top 84%',
                    once: true,
                },
            });
        }

        const contactCard = document.querySelector('[data-gsap="contact-card"]');
        if (contactCard) {
            gsap.from(contactCard, {
                y: 26,
                opacity: 0,
                duration: 0.85,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: contactCard,
                    start: 'top 84%',
                    once: true,
                },
            });
        }
    });

    // Desktop-only subtle scroll parallax on secondary hero frame
    mm.add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
        const secondaryFrame = document.querySelector('[data-gsap="hero-secondary-frame"]');
        const heroSection = secondaryFrame?.closest('section');
        if (secondaryFrame && heroSection) {
            gsap.to(secondaryFrame, {
                y: -26,
                ease: 'none',
                scrollTrigger: {
                    trigger: heroSection,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: true,
                },
            });
        }
    });

    window.addEventListener('load', () => ScrollTrigger.refresh());
}

// Initialize on Load
function initApp() {
    setupGalleryFilters();
    setupServicesSwiper();
    setupServicePills();
    setupMobileMenu();
    setupPasswordToggles();
    setupAdminSidebar();
    setupAdminDropdown();
    setupEnquiryControls();
    setupPhoneRepeater();
    setupHeroAdminControls();
    setupAboutMetricsRepeater();
    setupServiceAdminControls();
    setupGalleryAdminControls();
    setupGsapAnimations();

    const lightboxModalEl = document.getElementById('lightbox-modal');
    if (lightboxModalEl) {
        lightboxModalEl.addEventListener('click', (e) => {
            if (e.target === lightboxModalEl) closeLightbox();
        });
    }

    const serviceModalEl = document.getElementById('service-detail-modal');
    if (serviceModalEl) {
        serviceModalEl.addEventListener('click', (e) => {
            if (e.target === serviceModalEl) closeServiceModal();
        });
    }

    const dateInput = document.getElementById('shoot-date');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.min = today;
        if (!dateInput.value) {
            dateInput.value = today;
        }
    }

    refreshLucideIcons();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}
