@php
    $daftarToast = [];

    if (session('pesan_sukses')) {
        $daftarToast[] = [
            'kelas' => 'toast-dark-sukses',
            'ikon' => 'bi-check-circle-fill',
            'pesan' => session('pesan_sukses'),
        ];
    }

    if (session('pesan_error')) {
        $daftarToast[] = [
            'kelas' => 'toast-dark-error',
            'ikon' => 'bi-exclamation-circle-fill',
            'pesan' => session('pesan_error'),
        ];
    }

    if (session('pesan_peringatan')) {
        $daftarToast[] = [
            'kelas' => 'toast-dark-peringatan',
            'ikon' => 'bi-exclamation-triangle-fill',
            'pesan' => session('pesan_peringatan'),
        ];
    }

    if ($errors->any()) {
        $daftarToast[] = [
            'kelas' => 'toast-dark-error',
            'ikon' => 'bi-x-circle-fill',
            'daftar' => $errors->all(),
        ];
    }
@endphp

<!-- Wadah Toast Pojok Kanan Atas (Simpel, Gelap Minimalis, Reusable) -->
<div id="wadahToastAtelier" class="toast-container position-fixed top-0 end-0 p-3 no-print" style="z-index: 1095;">
    @foreach($daftarToast as $toast)
        <div class="toast toast-dark {{ $toast['kelas'] }}"
             role="alert"
             aria-live="assertive"
             aria-atomic="true"
             data-bs-delay="4200">
            <div class="toast-dark-isi">
                <span class="toast-dark-ikon">
                    <i class="bi {{ $toast['ikon'] }}"></i>
                </span>
                <div class="toast-dark-teks">
                    @isset($toast['pesan'])
                        {{ $toast['pesan'] }}
                    @endisset
                    @isset($toast['daftar'])
                        <ul class="mb-0 ps-3">
                            @foreach($toast['daftar'] as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    @endisset
                </div>
                <button type="button"
                        class="toast-dark-tutup"
                        data-bs-dismiss="toast"
                        aria-label="Tutup">
                    <i class="bi bi-x fs-6"></i>
                </button>
            </div>
        </div>
    @endforeach
</div>
