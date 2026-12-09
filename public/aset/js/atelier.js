/**
 * Skrip Utilitas Global Kafeina Atelier POS (100% Lokal & Reusable)
 */

function toggleLihatSandi(idInput, idIkon) {
    const input = document.getElementById(idInput);
    const ikon = document.getElementById(idIkon);
    if (!input || !ikon) {
        return;
    }

    if (input.type === 'password') {
        input.type = 'text';
        ikon.classList.remove('bi-eye');
        ikon.classList.add('bi-eye-slash');
    } else {
        input.type = 'password';
        ikon.classList.remove('bi-eye-slash');
        ikon.classList.add('bi-eye');
    }
}

function batasiHanyaHuruf(input, idPeringatan) {
    const nilaiAwal = input.value;
    const nilaiBersih = nilaiAwal.replace(/[^a-zA-Z\s]/g, '');

    if (nilaiAwal !== nilaiBersih) {
        input.value = nilaiBersih;
        const peringatanEl = document.getElementById(idPeringatan);
        if (peringatanEl) {
            peringatanEl.classList.remove('d-none');
            clearTimeout(input._timerPeringatan);
            input._timerPeringatan = setTimeout(() => {
                peringatanEl.classList.add('d-none');
            }, 3000);
        }
    }
}

/**
 * Tampilkan notifikasi toast gelap minimalis di pojok kanan atas layar.
 */
function tampilkanToast(pesan, tipe = 'peringatan') {
    const wadah = document.getElementById('wadahToastAtelier');
    if (!wadah || typeof bootstrap === 'undefined') {
        return;
    }

    const petaTipe = {
        sukses: { kelas: 'toast-dark-sukses', ikon: 'bi-check-circle-fill' },
        error: { kelas: 'toast-dark-error', ikon: 'bi-exclamation-circle-fill' },
        peringatan: { kelas: 'toast-dark-peringatan', ikon: 'bi-exclamation-triangle-fill' },
    };

    const meta = petaTipe[tipe] || petaTipe.peringatan;
    const toastEl = document.createElement('div');
    toastEl.className = `toast toast-dark ${meta.kelas}`;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');
    toastEl.setAttribute('data-bs-delay', '4200');

    const isi = document.createElement('div');
    isi.className = 'toast-dark-isi';

    const ikonWrap = document.createElement('span');
    ikonWrap.className = 'toast-dark-ikon';
    const ikonEl = document.createElement('i');
    ikonEl.className = `bi ${meta.ikon}`;
    ikonWrap.appendChild(ikonEl);

    const teksEl = document.createElement('div');
    teksEl.className = 'toast-dark-teks';
    teksEl.textContent = pesan;

    const btnTutup = document.createElement('button');
    btnTutup.type = 'button';
    btnTutup.className = 'toast-dark-tutup';
    btnTutup.setAttribute('data-bs-dismiss', 'toast');
    btnTutup.setAttribute('aria-label', 'Tutup');
    const ikonTutup = document.createElement('i');
    ikonTutup.className = 'bi bi-x fs-6';
    btnTutup.appendChild(ikonTutup);

    isi.appendChild(ikonWrap);
    isi.appendChild(teksEl);
    isi.appendChild(btnTutup);
    toastEl.appendChild(isi);
    wadah.appendChild(toastEl);

    const instance = new bootstrap.Toast(toastEl);
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
    instance.show();
}

document.addEventListener('DOMContentLoaded', function () {
    // Inisialisasi seluruh Toast dari session Laravel secara otomatis
    if (typeof bootstrap !== 'undefined') {
        document.querySelectorAll('#wadahToastAtelier .toast').forEach((el) => {
            const instance = new bootstrap.Toast(el);
            instance.show();
        });
    }

    // Ikat modal konfirmasi hapus terpusat secara dinamis
    const modalHapus = document.getElementById('modalKonfirmasiHapus');
    if (modalHapus) {
        modalHapus.addEventListener('show.bs.modal', function (event) {
            const tombolPemicu = event.relatedTarget;
            if (!tombolPemicu) {
                return;
            }

            const urlHapus = tombolPemicu.getAttribute('data-url') || '';
            const pesanHapus = tombolPemicu.getAttribute('data-pesan') || 'Apakah Anda yakin ingin menghapus data ini?';
            const judulHapus = tombolPemicu.getAttribute('data-judul') || 'Konfirmasi Hapus';

            const form = document.getElementById('formKonfirmasiHapus');
            const pesanEl = document.getElementById('pesanKonfirmasiHapus');
            const judulEl = document.getElementById('judulKonfirmasiHapus');

            if (form) {
                form.setAttribute('action', urlHapus);
            }
            if (pesanEl) {
                pesanEl.textContent = pesanHapus;
            }
            if (judulEl) {
                judulEl.textContent = judulHapus;
            }
        });
    }
});
