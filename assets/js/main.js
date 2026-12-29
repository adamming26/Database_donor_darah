/**
 * Interaksi frontend Donor Darah Kendari:
 * - Toggle navigasi mobile
 * - Dropdown notifikasi
 * - Tutup alert flash
 * - Modal hubungi pendonor
 * - Pengurutan prioritas fasilitas kesehatan sesuai kecamatan yang dipilih
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile navigation toggle
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // 2. Notification dropdown
    const notifToggle = document.getElementById('notifToggle');
    const notifDropdown = document.getElementById('notifDropdown');
    if (notifToggle && notifDropdown) {
        notifToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            const willShow = notifDropdown.hasAttribute('hidden');
            if (willShow) {
                notifDropdown.removeAttribute('hidden');
                notifToggle.setAttribute('aria-expanded', 'true');
            } else {
                notifDropdown.setAttribute('hidden', '');
                notifToggle.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('click', (e) => {
            if (!notifDropdown.contains(e.target) && !notifToggle.contains(e.target)) {
                notifDropdown.setAttribute('hidden', '');
                notifToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // 3. Close alert buttons
    document.querySelectorAll('.alert-close').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alert = btn.closest('.alert');
            if (alert) {
                alert.remove();
            }
        });
    });

    // 4. Modal Hubungi Pendonor (Cari Pendonor)
    const contactModal = document.getElementById('contactDonorModal');
    if (contactModal) {
        const modalName = document.getElementById('modalDonorName');
        const modalBlood = document.getElementById('modalDonorBlood');
        const modalLoc = document.getElementById('modalDonorLocation');
        const modalPhone = document.getElementById('modalDonorPhone');
        const modalCallBtn = document.getElementById('modalCallLink');
        const modalWaBtn = document.getElementById('modalWaLink');

        document.querySelectorAll('[data-contact-donor]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const name = btn.getAttribute('data-name') || '';
                const blood = btn.getAttribute('data-blood') || '';
                const loc = btn.getAttribute('data-location') || '';
                const phoneDisplay = btn.getAttribute('data-phone-display') || '';
                const phoneRaw = btn.getAttribute('data-phone-raw') || '';

                if (modalName) modalName.textContent = name;
                if (modalBlood) modalBlood.textContent = blood;
                if (modalLoc) modalLoc.textContent = loc;
                if (modalPhone) modalPhone.textContent = phoneDisplay;
                if (modalCallBtn) modalCallBtn.href = 'tel:' + phoneRaw;

                if (modalWaBtn) {
                    let waNum = phoneRaw.replace(/\D/g, '');
                    if (waNum.startsWith('0')) {
                        waNum = '62' + waNum.slice(1);
                    }
                    const text = encodeURIComponent(`Halo ${name}, saya dari layanan Donor Darah Kendari ingin menanyakan ketersediaan donor darah golongan ${blood}.`);
                    modalWaBtn.href = `https://wa.me/${waNum}?text=${text}`;
                }

                contactModal.removeAttribute('hidden');
            });
        });

        contactModal.querySelectorAll('[data-close-modal]').forEach((closeBtn) => {
            closeBtn.addEventListener('click', () => {
                contactModal.setAttribute('hidden', '');
            });
        });

        contactModal.addEventListener('click', (e) => {
            if (e.target === contactModal) {
                contactModal.setAttribute('hidden', '');
            }
        });
    }

    // 5. Prioritaskan fasilitas kesehatan di kecamatan yang dipilih pada form Buat Permintaan
    const kecSelect = document.getElementById('id_kecamatan');
    const fasSelect = document.getElementById('id_fasilitas');
    if (kecSelect && fasSelect && fasSelect.dataset.smartSort === '1') {
        const originalOptions = Array.from(fasSelect.options);
        const sortFacilities = () => {
            const selectedKec = kecSelect.value;
            const currentVal = fasSelect.value;

            const sorted = [...originalOptions].sort((a, b) => {
                if (!a.value) return -1;
                if (!b.value) return 1;
                const aMatch = a.dataset.kecamatan === selectedKec ? 0 : 1;
                const bMatch = b.dataset.kecamatan === selectedKec ? 0 : 1;
                if (aMatch !== bMatch) return aMatch - bMatch;
                return a.text.localeCompare(b.text);
            });

            fasSelect.innerHTML = '';
            sorted.forEach((opt) => fasSelect.appendChild(opt));
            if (currentVal) {
                fasSelect.value = currentVal;
            }
        };

        kecSelect.addEventListener('change', sortFacilities);
    }
});
