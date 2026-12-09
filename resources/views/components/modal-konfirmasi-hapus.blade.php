<!-- Modal Konfirmasi Hapus Terpusat (Reusable untuk Admin Dasbor) -->
<div class="modal fade no-print" id="modalKonfirmasiHapus" tabindex="-1" aria-labelledby="judulKonfirmasiHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 370px;">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px; overflow: hidden;">
            <div class="modal-body text-center p-4">
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle"
                     style="width: 52px; height: 52px; background-color: #fde8e8; color: #c81e1e;">
                    <i class="bi bi-trash3 fs-4"></i>
                </div>

                <h6 class="font-serif fw-bold text-dark fs-5 mb-2" id="judulKonfirmasiHapus">
                    Konfirmasi Hapus
                </h6>

                <p class="text-muted mb-4" id="pesanKonfirmasiHapus" style="font-size: 0.82rem; line-height: 1.45;">
                    Apakah Anda yakin ingin menghapus data ini?
                </p>

                <form id="formKonfirmasiHapus" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <button type="button"
                                class="btn btn-sm btn-outline-secondary px-3 py-2 fw-semibold flex-fill"
                                style="font-size: 0.76rem; border-radius: 6px;"
                                data-bs-dismiss="modal">
                            Tidak, Batal
                        </button>
                        <button type="submit"
                                class="btn btn-sm btn-danger px-3 py-2 fw-semibold flex-fill"
                                style="font-size: 0.76rem; border-radius: 6px;">
                            <i class="bi bi-trash me-1"></i>Ya, Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
