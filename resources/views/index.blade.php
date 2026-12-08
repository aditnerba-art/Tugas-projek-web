<!DOCTYPE html>
<html lang="id" data-portal-theme="light">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        try {
            if (localStorage.getItem('teckfo.portal-theme') === 'dark') {
                document.documentElement.dataset.portalTheme = 'dark';
            }
        } catch (error) {
            console.warn('Preferensi tema portal tidak dapat dibaca', error);
        }
    </script>
    <script>
    (() => {
        const nativeFetch = window.fetch.bind(window);
        window.fetch = (input, init = {}) => {
            const headers = new Headers(init.headers || (input instanceof Request ? input.headers : undefined));
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            if (token) headers.set('X-CSRF-TOKEN', token);
            return nativeFetch(input, { ...init, headers });
        };
    })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pelanggan TECKFO Service | Lacak Servis</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('partials.realtime-scripts', ['withStyles' => true])
    <link rel="icon" type="image/png" href="{{ asset('teckfo-logo.png') }}">
</head>

<body class="customer-portal portal-pelanggan min-h-screen flex flex-col font-sans">

    <header class="portal-nav">
        <svg class="portal-nav-art" viewBox="0 0 1440 76" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                <pattern id="portal-circuit-pattern" width="238" height="76" patternUnits="userSpaceOnUse">
                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke-width="1.5" d="M-8 14h14v13c0 8 9 9 17 9m-6 13h20l9-10h18m-18-32v9h13m18 34h17c9 0 6-14 17-14h7" />
                        <path stroke-width="1.1" d="M69-6v15c0 9 12 7 12 17v9c0 6-8 9-8 16v17m-18-31h13m-3 13H52m44-20h15l8-8h18" />
                        <path stroke-width="1.4" d="M127 3c-2 9 13 9 13 18v8h12m-5 8h-17v13c0 8 9 9 17 9h13m23-44h14v15m-4 17h17" />
                        <path stroke-width="1.2" d="M183-5v14c0 7-11 8-11 16v9c0 8 13 7 13 15v20m-37-26h13m22-2h18v-9h20m-48 21h16" />
                        <g transform="rotate(-11 35 38)">
                            <rect x="25" y="28" width="20" height="20" rx="3" stroke-width="1.6" />
                            <rect x="30" y="33" width="10" height="10" rx="1" stroke-width="1.1" />
                            <path stroke-width="1.2" d="M29 25v3m6-3v3m6-3v3m-12 20v3m6-3v3m6-3v3m-13-13h3m20 0h3" />
                        </g>
                        <g transform="rotate(18 105 53)">
                            <rect x="98" y="48" width="15" height="10" rx="2" stroke-width="1.3" />
                            <path stroke-width="1.1" d="M102 46v-3m7 3v-3m-7 17v3m7-3v3" />
                        </g>
                        <g transform="rotate(-16 162 21)">
                            <rect x="155" y="14" width="16" height="14" rx="2" stroke-width="1.4" />
                            <path stroke-width="1.1" d="M159 11v3m8-3v3m-8 14v4m8-4v4m-7-10h4m-2-2v4" />
                        </g>
                        <path stroke-width="1.4" d="m75 24 4-3 4 3-4 3 4 3-4 3m95 23 5-4 5 4-5 4 5 4" />
                        <circle cx="12" cy="60" r="3" stroke-width="1.3" />
                        <circle cx="137" cy="67" r="2.5" stroke-width="1.3" />
                        <circle cx="218" cy="12" r="3.5" stroke-width="1.3" />
                    </g>
                    <g fill="currentColor">
                        <circle cx="6" cy="14" r="1.8" />
                        <circle cx="54" cy="51" r="1.7" />
                        <circle cx="123" cy="38" r="1.8" />
                        <circle cx="201" cy="51" r="1.8" />
                    </g>
                </pattern>
            </defs>
            <rect width="1440" height="76" fill="url(#portal-circuit-pattern)" />
        </svg>
        <a class="portal-brand" href="/" aria-label="TECKFO Service - Portal Pelanggan">
            <img class="portal-brand-logo" src="{{ asset('teckfo-logo.png') }}" alt="Logo Teckfo Komputer">
            <span>Servis Komputer<small>Portal Pelanggan</small></span>
        </a>
        <button
            type="button"
            id="portalThemeToggle"
            class="portal-theme-toggle"
            aria-label="Aktifkan mode gelap"
            aria-pressed="false"
            title="Aktifkan mode gelap"
        >
            <svg class="portal-theme-icon portal-theme-icon--moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M20.2 15.4A8.2 8.2 0 0 1 8.6 3.8 8.3 8.3 0 1 0 20.2 15.4Z" />
            </svg>
            <svg class="portal-theme-icon portal-theme-icon--sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="12" r="4" />
                <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
            </svg>
            <span id="portalThemeLabel">Mode gelap</span>
        </button>
    </header>

    <!-- ============ HALAMAN LOGIN ============ -->
    <div id="loginPage" class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="login-layout">
            <section class="login-intro" aria-labelledby="loginIntroTitle">
                <span class="login-eyebrow">Informasi servis Anda</span>
                <h1 id="loginIntroTitle">Pantau status servis Anda.</h1>
                <p>Lihat progres, estimasi biaya, dan riwayat pengerjaan perangkat di satu tempat.</p>
            </section>

            <x-ui.card class="login-card" aria-labelledby="loginTitle">
                <div class="login-card-heading">
                    <div class="login-card-mark">
                        <span class="login-card-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="4" width="18" height="13" rx="2"></rect>
                                <path d="M8 21h8m-4-4v4m-4-9 2.5 2.5L16 9"></path>
                            </svg>
                        </span>
                        <span class="login-card-kicker">Portal pelanggan</span>
                    </div>
                    <h2 id="loginTitle">Cek status servis</h2>
                    <p class="card-description">Masuk dengan nama dan kode akses.</p>
                </div>
                <x-ui.alert id="loginContext" tone="info" class="hidden" role="status" aria-live="polite"></x-ui.alert>
                <p id="portalLoadStatus" class="portal-status hidden" role="status" aria-live="polite">Memeriksa sesi tersimpan…</p>
                <x-ui.alert id="loginError" class="hidden" role="alert" aria-live="assertive"></x-ui.alert>
                <form id="loginForm" onsubmit="doLogin(event)" class="space-y-3">
                    <x-ui.input
                        id="loginName"
                        label="Nama pelanggan"
                        name="customer_name"
                        placeholder="Nama sesuai data servis"
                        autocomplete="name"
                        maxlength="100"
                        required
                        autofocus
                    />
                    <x-ui.input
                        id="loginToken"
                        label="Kode akses pelanggan"
                        help="Kode 5 angka dari bengkel."
                        name="token"
                        placeholder="Contoh: 01234"
                        autocomplete="one-time-code"
                        inputmode="numeric"
                        pattern="[0-9]{5}"
                        maxlength="5"
                        enterkeyhint="go"
                        required
                    />
                    <x-ui.button type="submit" id="loginBtn" class="w-full">
                        <span id="loginBtnLabel">Lihat status servis</span>
                        <svg class="login-btn-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M4 10h12m-5-5 5 5-5 5"></path>
                        </svg>
                    </x-ui.button>
                </form>
                <p class="login-support">
                    <span class="login-support-mark" aria-hidden="true">?</span>
                    <span>Belum punya kode akses? <strong>Hubungi bengkel.</strong></span>
                </p>
            </x-ui.card>
        </div>
    </div>

    <!-- ============ HALAMAN HASIL (tersembunyi sampai login) ============ -->
    <div id="resultPage" class="hidden flex-1 py-8 px-4 sm:px-6">
        <div class="max-w-3xl mx-auto space-y-6">

            <!-- Header Selamat Datang -->
            <div class="portal-feature-card portal-welcome-card flex flex-wrap items-center justify-between gap-3 rounded-2xl px-5 py-4 border">
                <div class="portal-welcome-identity">
                    <span class="portal-welcome-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M20 21a8 8 0 0 0-16 0m8-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"></path>
                        </svg>
                    </span>
                    <div>
                        <p class="portal-welcome-kicker">Portal pelanggan</p>
                        <p id="welcomeName" class="portal-welcome-name"></p>
                    </div>
                </div>
                <div class="portal-welcome-actions flex flex-wrap items-center gap-3">
                    <p id="realtimeStatus" class="portal-status" role="status" aria-live="polite">Pembaruan otomatis</p>
                    <x-ui.button id="btnCustomerLogin" class="hidden" variant="secondary">Masuk</x-ui.button>
                    <x-ui.button id="logoutBtn" variant="secondary" onclick="doLogout()">Keluar</x-ui.button>
                </div>
            </div>

            <x-ui.alert id="sessionExpiredNotice" tone="info" class="hidden" role="status" aria-live="polite">
                Sesi portal berakhir. Masuk kembali dengan nama dan kode akses servis untuk melanjutkan.
                <x-ui.button id="btnReturnLogin" variant="secondary" class="mt-3">Masuk kembali</x-ui.button>
            </x-ui.alert>

            <!-- Card Banner Konfirmasi Persetujuan Pelanggan -->
            <div id="persetujuanCard" class="hidden portal-feature-card rounded-2xl p-6 border shadow-2xl space-y-4">
                <div class="flex items-start gap-4">
                    <div class="portal-card-icon w-12 h-12 rounded-xl flex items-center justify-center text-2xl flex-shrink-0 shadow-inner">
                        🔔
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-amber-300 uppercase tracking-wider bg-amber-500/20 px-2.5 py-0.5 rounded-full border border-amber-500/40">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                            Menunggu persetujuan
                        </span>
                        <h2 class="text-base sm:text-lg font-bold text-white mt-1.5">Persetujuan biaya perbaikan</h2>
                        <p class="text-xs text-slate-400 mt-1">
                            Tinjau rincian estimasi di bawah, lalu pilih keputusan Anda.
                        </p>
                    </div>
                </div>

                <p id="approvalFeedback" class="hidden" role="status" aria-live="polite"></p>
                <div id="approvalActions" class="flex flex-col gap-3 border-t border-amber-500/20 pt-3 sm:flex-row">
                    <x-ui.button type="button" id="btnSetujui" variant="success" class="flex-1" onclick="mintaPersetujuan('dikerjakan')">
                        Setuju
                    </x-ui.button>
                    <x-ui.button type="button" id="btnBatal" variant="danger" class="flex-1" onclick="mintaPersetujuan('batal')">
                        Tolak
                    </x-ui.button>
                </div>
                <div id="approvalLoginPrompt" class="hidden border-t border-amber-500/20 pt-4">
                    <p class="mb-3 text-sm text-amber-100">Untuk menyetujui atau membatalkan, masuk dengan nama dan kode akses servis ini.</p>
                    <x-ui.button type="button" id="btnPortalLogin" variant="secondary">Masuk untuk memberi persetujuan</x-ui.button>
                </div>
            </div>

            <section id="estimateApprovalCard" class="hidden portal-feature-card rounded-2xl border border-sky-400/40 p-5 shadow-xl sm:p-6" aria-labelledby="estimateApprovalTitle">
                <h2 id="estimateApprovalTitle" class="text-base font-extrabold text-white">Konfirmasi perubahan estimasi</h2>
                <p id="estimateCurrentRow" class="mt-2 hidden text-sm text-slate-200">Estimasi saat ini: <strong id="estimateCurrentDate"></strong></p>
                <p id="estimateProposedRow" class="mt-1 hidden text-sm text-slate-200">Usulan baru: <strong id="estimateProposedDate" class="text-sky-200"></strong> <span id="estimateAdditionalDays"></span></p>
                <p id="estimateChangeReasonRow" class="mt-2 hidden text-xs text-slate-300">Alasan: <span id="estimateChangeReason"></span></p>
                <p id="estimateApprovalFeedback" class="mt-3 text-sm" role="status" aria-live="polite"></p>
                <div id="estimateApprovalActions" class="mt-4 flex flex-col gap-3 border-t border-slate-600 pt-4 sm:flex-row">
                    <x-ui.button type="button" class="estimate-decision flex-1" variant="success" onclick="submitEstimateDecision('approved')">Setuju</x-ui.button>
                    <x-ui.button type="button" class="estimate-decision flex-1" variant="danger" onclick="submitEstimateDecision('rejected')">Tolak</x-ui.button>
                </div>
                <div id="estimateApprovalLoginPrompt" class="mt-4 hidden border-t border-slate-600 pt-4">
                    <p class="mb-3 text-sm text-slate-200">Masuk dengan kode akses servis untuk memberi keputusan.</p>
                    <x-ui.button type="button" id="btnEstimatePortalLogin" variant="secondary">Masuk untuk memberi keputusan</x-ui.button>
                </div>
                <h3 id="estimateChangeHistoryTitle" class="mt-4 hidden border-t border-slate-600 pt-3 text-xs font-bold uppercase tracking-wide text-slate-300">Riwayat perubahan estimasi</h3>
                <ol id="estimateChangeHistory" class="mt-2 space-y-2 text-xs text-slate-300"></ol>
            </section>

            <!-- 1. Unit & Customer Overview Card -->
            <div class="portal-feature-card portal-service-card rounded-2xl p-6 border shadow-xl space-y-5">
                <div class="portal-ticket-header flex flex-col sm:flex-row justify-between sm:items-center gap-3 border-b border-slate-700/80 pb-4">
                    <div>
                        <span class="portal-ticket-label">Nomor nota</span>
                        <div id="resNota" class="portal-ticket-number"></div>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-ui.badge id="resStatusBadge" class="portal-status-badge" tone="neutral" aria-live="polite"></x-ui.badge>
                    </div>
                </div>

                <!-- Progress Stepper Tracker -->
                <div class="py-2">
                    <div id="serviceStepper" class="portal-stepper grid grid-cols-5 gap-2 text-center text-xs" role="list" aria-label="Tahapan servis">
                        <div id="step_masuk" class="flex flex-col items-center" role="listitem">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-1 bg-slate-700 text-slate-400">1</div>
                            <span class="text-[11px] font-medium text-slate-400">Masuk</span>
                        </div>
                        <div id="step_diperiksa" class="flex flex-col items-center" role="listitem">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-1 bg-slate-700 text-slate-400">2</div>
                            <span class="text-[11px] font-medium text-slate-400">Diperiksa</span>
                        </div>
                        <div id="step_dikerjakan" class="flex flex-col items-center" role="listitem">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-1 bg-slate-700 text-slate-400">3</div>
                            <span class="text-[11px] font-medium text-slate-400">Dikerjakan</span>
                        </div>
                        <div id="step_selesai" class="flex flex-col items-center" role="listitem">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-1 bg-slate-700 text-slate-400">4</div>
                            <span class="text-[11px] font-medium text-slate-400">Selesai</span>
                        </div>
                        <div id="step_diambil" class="flex flex-col items-center" role="listitem">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-1 bg-slate-700 text-slate-400">5</div>
                            <span class="text-[11px] font-medium text-slate-400">Diambil</span>
                        </div>
                    </div>
                </div>

                <div class="portal-status-summary" role="status" aria-live="polite">
                    <p id="statusSummaryText" class="font-semibold"></p>
                    <p id="lastUpdated" class="mt-1 text-xs"></p>
                </div>

                <!-- Data Info Grid -->
                <div class="portal-info-grid grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm p-4 rounded-xl border">
                    <div id="unitRow">
                        <span class="text-xs text-slate-400">Perangkat / Unit</span>
                        <div id="resUnit" class="font-semibold text-slate-100 mt-0.5"></div>
                    </div>
                    <div id="technicianRow">
                        <span class="text-xs text-slate-400">👨‍🔧 Teknisi Penanggung Jawab (PIC)</span>
                        <div id="resTeknisi" class="font-bold text-blue-400 flex items-center gap-1.5 mt-0.5"></div>
                    </div>
                    <div id="complaintRow">
                        <span class="text-xs text-slate-400">Keluhan Kerusakan</span>
                        <div id="resKeluhan" class="font-medium text-rose-300 mt-0.5"></div>
                    </div>
                </div>
                <a id="customerWhatsApp" class="portal-whatsapp-button" target="_blank" rel="noopener noreferrer">
                    <span aria-hidden="true">💬</span> Chat WhatsApp toko
                </a>
            </div>

            <details id="unitConditionDetails" class="portal-feature-card rounded-2xl border p-5 shadow-xl" open>
                <summary class="cursor-pointer text-base font-bold text-slate-100">Kondisi unit saat diterima</summary>
                <div class="portal-estimate-grid mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                    <p id="accessoriesRow">Kelengkapan: <strong id="resAccessories"></strong></p>
                    <p id="physicalConditionRow">Kondisi fisik: <strong id="resPhysicalCondition"></strong></p>
                </div>
                <div id="intakePhotosSection" class="mt-4">
                    <h3 id="servicePhotosTitle" class="mb-2 text-sm font-bold text-slate-100">Foto unit saat diterima</h3>
                    <div id="servicePhotos" class="grid grid-cols-2 gap-3 sm:grid-cols-4" aria-live="polite"></div>
                </div>
            </details>

            <section id="estimateCard" class="hidden portal-feature-card space-y-3 rounded-2xl border p-5 shadow-xl" aria-labelledby="estimateTitle">
                <h2 id="estimateTitle" class="text-base font-bold text-slate-100">Hasil pemeriksaan</h2>
                <p id="diagnosisRow" class="hidden text-sm"></p>
                <p id="completionEstimateRow" class="hidden text-sm">Estimasi selesai: <strong id="resEstimatedCompletion"></strong></p>
            </section>

            <section id="repairPartsCard" class="hidden portal-feature-card space-y-3 rounded-2xl border p-5 shadow-xl" aria-labelledby="repairPartsTitle">
                <h2 id="repairPartsTitle" class="text-base font-bold text-slate-100">Sparepart servis</h2>
                <ul id="repairPartsList" class="space-y-2 text-sm"></ul>
            </section>

            <section id="pickupCard" class="hidden portal-feature-card space-y-2 rounded-2xl border p-5 shadow-xl" aria-labelledby="pickupTitle">
                <h2 id="pickupTitle" class="text-base font-bold text-slate-100">Informasi pengambilan</h2>
                <p id="pickupMessage" class="text-sm"></p>
                <p id="shopAddressRow" class="hidden text-sm"><strong>Alamat:</strong> <span id="shopAddress"></span></p>
                <p id="shopHoursRow" class="hidden text-sm"><strong>Jam buka:</strong> <span id="shopHours"></span></p>
            </section>

            <section id="takenCard" class="hidden portal-feature-card space-y-3 rounded-2xl border p-5 shadow-xl" aria-labelledby="takenTitle">
                <h2 id="takenTitle" class="text-base font-bold text-slate-100">Servis selesai diambil</h2>
                <p id="dateTakenRow" class="hidden text-sm">Tanggal pengambilan: <strong id="dateTaken"></strong></p>
                <p id="warrantyRow" class="hidden text-sm">Garansi: <strong id="warrantyDetails"></strong></p>
                <p id="receiptFeedback" class="hidden text-sm" role="status" aria-live="polite"></p>
                <div id="takenActions" class="flex flex-col gap-3 sm:flex-row">
                    <x-ui.button type="button" id="downloadReceiptButton" variant="secondary" class="flex-1">Unduh nota</x-ui.button>
                    <a id="warrantyWhatsApp" class="portal-whatsapp-button flex-1" target="_blank" rel="noopener noreferrer">Klaim garansi via WhatsApp</a>
                </div>
            </section>

            <!-- 2. Rincian Biaya -->
            <div id="costCard" class="hidden portal-feature-card rounded-2xl p-5 border shadow-xl space-y-3">
                <div class="flex items-center gap-2.5 border-b border-slate-700/80 pb-3">
                    <span class="portal-card-icon p-1.5 rounded-lg text-base">💰</span>
                    <div>
                        <h2 id="costTitle" class="text-base font-bold text-slate-100">Rincian Biaya</h2>
                    </div>
                </div>

                <div class="portal-table-wrap" role="region" aria-label="Rincian biaya, geser tabel ke samping bila diperlukan" tabindex="0">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr>
                                <th class="p-2.5">Item Deskripsi</th>
                                <th class="p-2.5 text-center">Jumlah</th>
                                <th class="p-2.5 text-right">Harga Satuan</th>
                                <th class="p-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="rincianBiayaTable" class="divide-y divide-slate-700/50 text-slate-200"></tbody>
                        <tfoot class="font-bold border-t">
                            <tr id="costTotalRow">
                                <td id="costTotalLabel" colspan="3" class="p-3 text-right text-slate-300">Total:</td>
                                <td id="resTotalBiaya" class="p-3 text-right text-emerald-400 text-sm font-extrabold"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Status Pembayaran -->
                <div id="paymentPanel" class="portal-payment-panel p-4 rounded-xl border space-y-2.5 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">Status Pembayaran:</span>
                        <x-ui.badge id="resStatusBayarBadge" tone="neutral"></x-ui.badge>
                    </div>
                    <div id="paymentMethodRow" class="flex justify-between items-center">
                        <span class="text-slate-400">Metode Pembayaran:</span>
                        <span id="resMetodeBayar" class="font-semibold text-slate-200"></span>
                    </div>
                    <div id="row_dp" class="flex justify-between items-center hidden">
                        <span class="text-slate-400">Jumlah dibayar:</span>
                        <span id="resDP" class="font-bold text-blue-400"></span>
                    </div>
                    <div id="row_sisa" class="flex justify-between items-center hidden">
                        <span class="text-slate-400">Sisa Tagihan yang Harus Dibayar:</span>
                        <span id="resSisa" class="font-bold text-rose-400"></span>
                    </div>
                    <div id="row_kembalian" class="flex justify-between items-center hidden">
                        <span class="text-slate-400">Kembalian Diterima:</span>
                        <span id="resKembalian" class="font-bold text-emerald-400"></span>
                    </div>
                </div>
            </div>

            <!-- 3. Timeline Pengerjaan -->
            <div class="portal-feature-card rounded-2xl p-5 border shadow-xl space-y-3">
                <div class="flex items-center gap-2.5 border-b border-slate-700/80 pb-3">
                    <span class="portal-card-icon p-1.5 rounded-lg text-base">⏱️</span>
                    <div>
                        <h2 class="text-base font-bold text-slate-100">Riwayat Pengerjaan</h2>
                    </div>
                </div>
                <ul id="timelineList" class="relative border-l-2 border-blue-500/40 ml-3 space-y-5 pl-5 text-xs" aria-live="polite"></ul>
            </div>
        </div>
    </div>

    <dialog id="approvalDialog" aria-labelledby="approvalDialogTitle" aria-describedby="approvalDialogDescription">
        <h2 id="approvalDialogTitle" class="text-lg font-bold">Konfirmasi keputusan</h2>
        <p id="approvalDialogDescription" class="my-3 text-sm text-slate-200"></p>
        <div class="mt-5 flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <x-ui.button id="approvalDialogCancel" variant="secondary">Kembali</x-ui.button>
            <x-ui.button id="approvalDialogConfirm" variant="success">Ya, lanjutkan</x-ui.button>
        </div>
    </dialog>

    <dialog id="photoDialog" aria-label="Pratinjau foto servis">
        <div class="flex items-center justify-between gap-3">
            <p id="photoDialogCaption" class="font-semibold"></p>
            <x-ui.button id="photoDialogClose" variant="secondary" aria-label="Tutup pratinjau foto">Tutup</x-ui.button>
        </div>
        <div id="photoDialogContent" class="mt-4"></div>
    </dialog>

    <script>
        window.initialTrackingKey = @json($trackingKey ?? null);
        window.customerPortalSettings = @json(config('customer-portal'));
        window.customerApiUrls = {
            login: @json(url('/api/customer/login')),
            me: @json(url('/api/customer/me')),
            logout: @json(url('/api/customer/logout')),
            statusUpdates: @json(url('/api/customer/status-updates')),
            approval: @json(url('/api/customer/approval')),
            estimateApproval: @json(url('/api/customer/estimate-approval')),
            tracking: @json(url('/api/tracking')),
            trackingLink: @json(url('/api/tracking-link')),
        };
        let currentServiceData = null;
        let pendingApprovalAction = null;
        let pendingEstimateDecision = null;
        let publicTrackingTimer = null;
        let publicTrackingEtag = '';
        const customerSessionFlag = 'teckfo.customer-session-active';
        const portalThemeToggle = document.getElementById('portalThemeToggle');
        const portalThemeLabel = document.getElementById('portalThemeLabel');

        function setPortalTheme(theme) {
            const isDark = theme === 'dark';
            document.documentElement.dataset.portalTheme = isDark ? 'dark' : 'light';
            portalThemeToggle.setAttribute('aria-pressed', String(isDark));
            portalThemeToggle.setAttribute('aria-label', `Aktifkan mode ${isDark ? 'terang' : 'gelap'}`);
            portalThemeToggle.title = `Aktifkan mode ${isDark ? 'terang' : 'gelap'}`;
            portalThemeLabel.textContent = `Mode ${isDark ? 'terang' : 'gelap'}`;
        }

        setPortalTheme(document.documentElement.dataset.portalTheme);
        portalThemeToggle.addEventListener('click', () => {
            const nextTheme = document.documentElement.dataset.portalTheme === 'dark' ? 'light' : 'dark';
            setPortalTheme(nextTheme);
            try {
                localStorage.setItem('teckfo.portal-theme', nextTheme);
            } catch (error) {
                console.warn('Preferensi tema portal tidak dapat disimpan', error);
            }
        });

        function setLoginMessage(message) {
            const error = document.getElementById('loginError');
            error.textContent = message;
            error.classList.toggle('hidden', !message);
        }

        function setLoginContext(message) {
            const context = document.getElementById('loginContext');
            context.textContent = message;
            context.classList.toggle('hidden', !message);
        }

        function setRealtimeStatus(state) {
            const status = document.getElementById('realtimeStatus');
            const expiredNotice = document.getElementById('sessionExpiredNotice');
            if (!expiredNotice.classList.contains('hidden') && state !== 'session-expired') return;
            const labels = {
                realtime: 'Langsung diperbarui',
                polling: 'Pembaruan otomatis',
                offline: 'Menghubungkan…',
                'session-expired': 'Sesi berakhir',
                manual: 'Perlu masuk untuk pembaruan',
            };
            status.textContent = labels[state] || 'Pembaruan otomatis';
            status.dataset.state = state;
            if (state === 'session-expired') {
                document.getElementById('sessionExpiredNotice').classList.remove('hidden');
            }
        }

        function formatDateWib(value, includeTime = false) {
            if (!value) return '-';
            const rawDate = String(value);
            const date = /^\d{4}-\d{2}-\d{2}$/.test(rawDate)
                ? new Date(`${rawDate}T00:00:00+07:00`)
                : new Date(rawDate);
            return date.toLocaleString('id-ID', {
                timeZone: 'Asia/Jakarta',
                dateStyle: 'medium',
                ...(includeTime ? { timeStyle: 'short' } : {}),
            });
        }

        function stopPublicTrackingPolling() {
            if (publicTrackingTimer !== null) {
                window.clearInterval(publicTrackingTimer);
                publicTrackingTimer = null;
            }
        }

        async function pollPublicTracking() {
            if (!window.initialTrackingKey || currentServiceData?.status_channel_key || document.hidden) return;
            try {
                const headers = publicTrackingEtag ? { 'If-None-Match': publicTrackingEtag } : {};
                const response = await fetch(
                    `${window.customerApiUrls.trackingLink}/${encodeURIComponent(window.initialTrackingKey)}`,
                    { headers },
                );
                if (response.status === 304) {
                    setRealtimeStatus('polling');
                    return;
                }
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                publicTrackingEtag = response.headers.get('ETag') || publicTrackingEtag;
                const result = await response.json();
                if (result.status === 'success') {
                    window.trackingServiceId = result.data.unit.id;
                    tampilkanHasil(result.data);
                    setRealtimeStatus('polling');
                }
            } catch (error) {
                setRealtimeStatus('offline');
                console.error('Gagal memperbarui tautan pelacakan', error);
            }
        }

        function startPublicTrackingPolling() {
            if (!window.initialTrackingKey || currentServiceData?.status_channel_key || publicTrackingTimer !== null) return;
            setRealtimeStatus('polling');
            pollPublicTracking();
            publicTrackingTimer = window.setInterval(pollPublicTracking, 12000);
        }

        function showLogin(message = '') {
            if (window.customerRealtimeStop) window.customerRealtimeStop();
            window.customerRealtimeStop = null;
            window.customerRealtimeKey = null;
            stopPublicTrackingPolling();
            document.getElementById('resultPage').classList.add('hidden');
            document.getElementById('loginPage').classList.remove('hidden');
            setLoginMessage(message);
            document.getElementById('loginName').focus({ preventScroll: true });
        }

        // ===================== LOGIN DENGAN KODE AKSES =====================
        async function doLogin(e) {
            e.preventDefault();
            const token = document.getElementById('loginToken').value.trim();
            const customerName = document.getElementById('loginName').value.trim();
            const btn = document.getElementById('loginBtn');
            const btnLabel = document.getElementById('loginBtnLabel');
            if (!/^\d{5}$/.test(token)) {
                setLoginMessage('Kode akses harus terdiri dari tepat 5 angka.');
                document.getElementById('loginToken').focus();
                return;
            }
            if (!customerName) {
                setLoginMessage('Masukkan nama sesuai data servis.');
                document.getElementById('loginName').focus();
                return;
            }

            btn.disabled = true;
            btnLabel.textContent = 'Memverifikasi…';
            setLoginMessage('');
            try {
                const loginRes = await fetch(window.customerApiUrls.login, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ token, customer_name: customerName })
                });
                const loginResult = await loginRes.json();
                if (!loginRes.ok) {
                    if (loginRes.status === 429) {
                        const seconds = Number(loginRes.headers.get('Retry-After'));
                        const wait = seconds > 0
                            ? ` Coba kembali dalam ${Math.ceil(seconds / 60)} menit.`
                            : '';
                        throw new Error(`Terlalu banyak percobaan kode akses.${wait}`);
                    }
                    throw new Error(loginResult.message || 'Nama dan kode akses tidak cocok. Periksa kembali keduanya.');
                }
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                if (!loginResult.csrf_token) throw new Error('Sesi masuk tidak dapat diperbarui. Muat ulang halaman dan coba kembali.');
                if (csrfMeta) csrfMeta.content = loginResult.csrf_token;

                const dataRes = await fetch(window.customerApiUrls.me, {
                    headers: { 'Accept': 'application/json' }
                });
                const dataResult = await dataRes.json();
                if (!dataRes.ok) throw new Error(dataResult.message || 'Data servis tidak dapat dimuat.');
                if (window.trackingServiceId && Number(dataResult.data.unit.id) !== Number(window.trackingServiceId)) {
                    await fetch(window.customerApiUrls.logout, { method: 'POST' });
                    throw new Error('Kode akses tersebut bukan untuk servis pada tautan ini. Periksa kembali kode yang diberikan bengkel.');
                }
                sessionStorage.setItem(customerSessionFlag, '1');
                setLoginContext('');
                document.getElementById('sessionExpiredNotice').classList.add('hidden');
                tampilkanHasil(dataResult.data);
            } catch (err) {
                const message = ['TypeError', 'SyntaxError'].includes(err.name)
                    ? 'Tidak dapat terhubung ke server. Periksa koneksi, lalu coba lagi.'
                    : err.message;
                setLoginMessage(message || 'Tidak dapat memverifikasi kode akses. Coba kembali.');
            } finally {
                btn.disabled = false;
                btnLabel.textContent = 'Lihat status servis';
            }
        }

        async function doLogout() {
            if (window.customerRealtimeStop) window.customerRealtimeStop();
            window.customerRealtimeKey = null;
            sessionStorage.removeItem(customerSessionFlag);
            try {
                await fetch(window.customerApiUrls.logout, { method: 'POST' });
            } catch (error) {
                console.error('Sesi portal gagal ditutup di server', error);
            }
            document.getElementById('loginForm').reset();
            document.getElementById('sessionExpiredNotice').classList.add('hidden');
            setLoginMessage('');
            showLogin();
        }

        // ===================== TAMPILKAN HASIL =====================
        function tampilkanHasil(data) {
            const { unit, onderdil, timeline, photos } = data;
            const timelineNewestFirst = [...(timeline || [])].reverse();
            const rawStatus = (unit.status || 'masuk').toString().trim();
            const st = rawStatus.toLowerCase();
            const isCancelled = ['batal', 'dibatalkan', 'tidak_bisa_diperbaiki', 'tidak_dapat_diperbaiki'].includes(st);
            currentServiceData = unit;
            const hasCustomerSession = Boolean(unit.status_channel_key);

            document.getElementById('loginPage').classList.add('hidden');
            document.getElementById('resultPage').classList.remove('hidden');
            document.getElementById('sessionExpiredNotice').classList.add('hidden');
            document.getElementById('btnCustomerLogin').classList.toggle('hidden', hasCustomerSession);
            document.getElementById('logoutBtn').classList.toggle('hidden', !hasCustomerSession);

            // Sambutan
            document.getElementById('welcomeName').textContent = unit.nama_pelanggan;

            // Overview
            document.getElementById('resNota').innerText = unit.no_nota;
            const unitDescription = [unit.jenis_unit, unit.merek_tipe, unit.no_seri ? `(${unit.no_seri})` : ''].filter(Boolean).join(' ');
            document.getElementById('resUnit').textContent = unitDescription;
            document.getElementById('unitRow').classList.toggle('hidden', !unitDescription);
            document.getElementById('resKeluhan').textContent = unit.keluhan || '';
            document.getElementById('complaintRow').classList.toggle('hidden', !unit.keluhan);
            const accessories = [...new Set([...(unit.accessories || []), unit.kelengkapan].filter(Boolean))].join(', ');
            document.getElementById('resAccessories').textContent = accessories;
            document.getElementById('accessoriesRow').classList.toggle('hidden', !accessories);
            document.getElementById('resPhysicalCondition').textContent = unit.physical_condition || '';
            document.getElementById('physicalConditionRow').classList.toggle('hidden', !unit.physical_condition);
            document.getElementById('unitConditionDetails').open = st === 'masuk';
            const photosWrap = document.getElementById('servicePhotos');
            photosWrap.replaceChildren();
            const visiblePhotos = (photos || []).filter(photo => st !== 'masuk' || photo.kind === 'intake');
            visiblePhotos.forEach(photo => {
                const trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = 'photo-trigger block w-full overflow-hidden border border-slate-600';
                trigger.setAttribute('aria-label', `Lihat foto ${photo.kind === 'intake' ? 'saat unit masuk' : 'setelah servis'}`);
                const skeleton = document.createElement('span');
                skeleton.className = 'photo-skeleton block';
                skeleton.setAttribute('aria-hidden', 'true');
                const image = document.createElement('img');
                image.src = photo.thumbnail_url;
                image.alt = photo.kind === 'intake' ? 'Kondisi unit saat masuk' : 'Kondisi unit setelah selesai';
                image.loading = 'lazy';
                image.className = 'h-32 w-full object-cover';
                const caption = document.createElement('span');
                caption.className = 'block p-2 text-xs text-slate-200';
                caption.textContent = photo.kind === 'intake' ? 'Saat masuk' : 'Setelah selesai';
                image.addEventListener('load', () => skeleton.remove(), { once: true });
                image.addEventListener('error', () => {
                    image.remove();
                    skeleton.remove();
                    const failed = document.createElement('span');
                    failed.className = 'block p-4 text-sm text-rose-200';
                    failed.textContent = 'Foto tidak dapat dimuat. Coba muat ulang halaman.';
                    trigger.prepend(failed);
                }, { once: true });
                trigger.addEventListener('click', () => bukaFoto(photo.url, caption.textContent));
                trigger.append(skeleton, image, caption);
                photosWrap.append(trigger);
            });
            if (!photosWrap.childElementCount) {
                const empty = document.createElement('p');
                empty.className = 'text-xs text-slate-400';
                empty.textContent = st === 'masuk' ? 'Foto saat diterima belum tersedia.' : 'Foto kondisi unit belum tersedia.';
                photosWrap.append(empty);
            }
            const intakePhotosSection = document.getElementById('intakePhotosSection');
            intakePhotosSection.classList.toggle('hidden', st !== 'masuk' && visiblePhotos.length === 0);
            document.getElementById('servicePhotosTitle').textContent = st === 'masuk'
                ? 'Foto unit saat diterima'
                : 'Foto kondisi unit';
            document.getElementById('unitConditionDetails').classList.toggle(
                'hidden',
                st !== 'masuk' && !accessories && !unit.physical_condition && visiblePhotos.length === 0,
            );

            // Teknisi PIC
            const teknisiEl = document.getElementById('resTeknisi');
            teknisiEl.replaceChildren();
            if (unit.nama_teknisi) {
                const icon = document.createElement('span');
                icon.textContent = '👤';
                teknisiEl.append(icon, document.createTextNode(` ${unit.nama_teknisi}`));
                teknisiEl.className = 'font-bold text-blue-400 flex items-center gap-1.5 mt-0.5';
            } else {
                teknisiEl.innerText = 'Menunggu penugasan teknisi';
                teknisiEl.className = 'font-semibold text-slate-500 italic mt-0.5';
            }
            document.getElementById('technicianRow').classList.remove('hidden');

            // Status Badge & Stepper
            const statusBadge = document.getElementById('resStatusBadge');
            const statusDetails = {
                masuk: ['📥', 'Servis diterima'],
                diperiksa: ['🔎', 'Sedang diperiksa'],
                dikerjakan: ['🔧', 'Sedang dikerjakan'],
                menunggu_persetujuan: ['📝', 'Menunggu persetujuan'],
                'menunggu persetujuan': ['📝', 'Menunggu persetujuan'],
                menunggu_sparepart: ['📦', 'Menunggu sparepart'],
                selesai: ['✅', 'Selesai'],
                diambil: ['📤', 'Unit diambil'],
                batal: ['✖️', 'Dibatalkan / tidak bisa diperbaiki'],
                dibatalkan: ['✖️', 'Dibatalkan / tidak bisa diperbaiki'],
                tidak_bisa_diperbaiki: ['🛠️', 'Tidak bisa diperbaiki'],
                tidak_dapat_diperbaiki: ['🛠️', 'Tidak bisa diperbaiki'],
            };
            const [statusIcon, statusLabel] = statusDetails[st] || ['ℹ️', rawStatus.replace(/_/g, ' ')];
            let badgeClass = 'bg-blue-500/20 text-blue-400 border-blue-500/30';
            if (st === 'selesai') badgeClass = 'bg-emerald-500/20 text-emerald-400 border-emerald-500/30';
            else if (st === 'diambil') badgeClass = 'bg-purple-500/20 text-purple-400 border-purple-500/30';
            else if (isCancelled) badgeClass = 'bg-rose-500/20 text-rose-400 border-rose-500/30';
            else if (st === 'menunggu_sparepart' || st === 'menunggu_persetujuan' || st === 'menunggu persetujuan') badgeClass = 'bg-amber-500/20 text-amber-400 border-amber-500/30';
            statusBadge.className = `ui-badge ${badgeClass}`;
            statusBadge.classList.add('portal-status-badge');
            statusBadge.dataset.state = st;
            statusBadge.textContent = `${statusIcon} ${statusLabel}`;
            updateStepper(st);

            const totalBiaya = Number(unit.total_biaya || 0);
            const waitingForEstimateApproval = ['menunggu_persetujuan', 'menunggu persetujuan'].includes(st)
                || (st === 'diperiksa' && totalBiaya > 0);
            const latestReason = timelineNewestFirst.find(log => {
                const logStatus = (log.status_baru || '').toLowerCase();
                const matchesCurrentOutcome = !isCancelled
                    || ['batal', 'dibatalkan', 'tidak_bisa_diperbaiki', 'tidak_dapat_diperbaiki'].includes(logStatus);

                return matchesCurrentOutcome && (log.catatan || log.catatan_teknis);
            });
            const statusMessages = {
                masuk: 'Unit sudah diterima dan menunggu diperiksa. Langkah berikutnya: teknisi melakukan diagnosis.',
                diperiksa: waitingForEstimateApproval
                    ? 'Diagnosis selesai. Mohon tinjau estimasi agar teknisi dapat melanjutkan perbaikan.'
                    : 'Teknisi sedang memeriksa unit. Langkah berikutnya: hasil diagnosis dan estimasi akan diperbarui.',
                menunggu_persetujuan: 'Estimasi menunggu keputusan Anda. Setelah disetujui, teknisi dapat mulai memperbaiki unit.',
                'menunggu persetujuan': 'Estimasi menunggu keputusan Anda. Setelah disetujui, teknisi dapat mulai memperbaiki unit.',
                dikerjakan: 'Teknisi sedang memperbaiki unit. Langkah berikutnya: pengujian sebelum servis dinyatakan selesai.',
                menunggu_sparepart: 'Perbaikan menunggu sparepart tersedia. Proses dilanjutkan setelah barang diterima.',
                selesai: 'Unit siap diambil. Silakan hubungi toko atau datang pada jam operasional.',
                diambil: 'Unit sudah diambil. Rincian pembayaran dan garansi tersedia di bawah.',
                batal: `Servis dibatalkan atau unit tidak dapat diperbaiki.${latestReason ? ` Alasan: ${latestReason.catatan || latestReason.catatan_teknis}` : ''} Hubungi toko untuk informasi pengambilan.`,
                dibatalkan: `Servis dibatalkan atau unit tidak dapat diperbaiki.${latestReason ? ` Alasan: ${latestReason.catatan || latestReason.catatan_teknis}` : ''} Hubungi toko untuk informasi pengambilan.`,
                tidak_bisa_diperbaiki: `Unit tidak dapat diperbaiki.${latestReason ? ` Alasan: ${latestReason.catatan || latestReason.catatan_teknis}` : ''} Hubungi toko untuk informasi pengambilan.`,
                tidak_dapat_diperbaiki: `Unit tidak dapat diperbaiki.${latestReason ? ` Alasan: ${latestReason.catatan || latestReason.catatan_teknis}` : ''} Hubungi toko untuk informasi pengambilan.`,
            };
            document.getElementById('statusSummaryText').textContent = statusMessages[st]
                || 'Status servis diperbarui. Hubungi toko jika Anda memerlukan bantuan.';

            const updatedTimes = [unit.updated_at, ...timelineNewestFirst.map(log => log.created_at)]
                .filter(Boolean)
                .sort((first, second) => new Date(first) - new Date(second));
            const lastUpdated = updatedTimes[updatedTimes.length - 1];
            document.getElementById('lastUpdated').textContent = lastUpdated
                ? `Terakhir diperbarui ${formatDateWib(lastUpdated, true)}`
                : '';

            // Banner Konfirmasi Persetujuan Pelanggan
            const persetujuanCard = document.getElementById('persetujuanCard');
            const approvalFeedback = document.getElementById('approvalFeedback');
            if (persetujuanCard) {
                if (waitingForEstimateApproval) {
                    persetujuanCard.classList.remove('hidden');
                    document.getElementById('approvalActions').classList.toggle('hidden', !unit.status_channel_key);
                    document.getElementById('approvalLoginPrompt').classList.toggle('hidden', Boolean(unit.status_channel_key));
                    approvalFeedback.classList.add('hidden');
                } else {
                    persetujuanCard.classList.add('hidden');
                }
            }

            const diagnosisLog = timelineNewestFirst.find(log =>
                ['diperiksa', 'menunggu_persetujuan', 'menunggu persetujuan'].includes((log.status_baru || '').toLowerCase())
                && (log.catatan || log.catatan_teknis),
            );
            const diagnosisRow = document.getElementById('diagnosisRow');
            const diagnosis = diagnosisLog?.catatan || diagnosisLog?.catatan_teknis || '';
            diagnosisRow.classList.toggle('hidden', !diagnosis);
            if (diagnosis) diagnosisRow.textContent = `Hasil diagnosa: ${diagnosis}`;
            const completionRow = document.getElementById('completionEstimateRow');
            completionRow.classList.toggle('hidden', !unit.estimated_completion_at);
            document.getElementById('resEstimatedCompletion').textContent = unit.estimated_completion_at
                ? formatDateWib(String(unit.estimated_completion_at).slice(0, 10))
                : '';
            document.getElementById('estimateCard').classList.toggle('hidden',
                !['diperiksa', 'menunggu_persetujuan', 'menunggu persetujuan', 'dikerjakan', 'menunggu_sparepart'].includes(st)
                || (!diagnosis && !unit.estimated_completion_at),
            );

            const estimateCard = document.getElementById('estimateApprovalCard');
            const estimateChange = unit.pending_estimate_change;
            const estimateHistory = unit.estimate_change_history || [];
            estimateCard.classList.toggle('hidden', !estimateChange && estimateHistory.length === 0);
            document.getElementById('estimateApprovalTitle').textContent = estimateChange
                ? 'Konfirmasi perubahan estimasi'
                : 'Riwayat perubahan estimasi';
            if (estimateChange) {
                const hasPreviousEstimate = Boolean(estimateChange.previous_estimated_completion_at);
                document.getElementById('estimateCurrentRow').classList.toggle('hidden', !hasPreviousEstimate);
                if (hasPreviousEstimate) {
                    document.getElementById('estimateCurrentDate').textContent = formatDateWib(
                        String(estimateChange.previous_estimated_completion_at).slice(0, 10),
                    );
                }
                document.getElementById('estimateProposedRow').classList.remove('hidden');
                document.getElementById('estimateProposedDate').textContent = formatDateWib(
                    String(estimateChange.proposed_estimated_completion_at).slice(0, 10),
                );
                document.getElementById('estimateAdditionalDays').textContent = Number(estimateChange.additional_days) > 0
                    ? `(+${estimateChange.additional_days} hari)`
                    : '';
                document.getElementById('estimateChangeReasonRow').classList.toggle('hidden', !estimateChange.reason);
                document.getElementById('estimateChangeReason').textContent = estimateChange.reason || '';
            } else {
                document.getElementById('estimateCurrentRow').classList.add('hidden');
                document.getElementById('estimateProposedRow').classList.add('hidden');
                document.getElementById('estimateChangeReasonRow').classList.add('hidden');
            }
            document.getElementById('estimateApprovalActions').classList.toggle('hidden', !estimateChange || !hasCustomerSession);
            document.getElementById('estimateApprovalLoginPrompt').classList.toggle('hidden', !estimateChange || hasCustomerSession);
            document.getElementById('estimateChangeHistoryTitle').classList.toggle('hidden', estimateHistory.length === 0);
            const estimateHistoryList = document.getElementById('estimateChangeHistory');
            estimateHistoryList.replaceChildren();
            estimateHistory.forEach(change => {
                const item = document.createElement('li');
                const to = formatDateWib(String(change.proposed_estimated_completion_at).slice(0, 10));
                const decision = {
                    pending: 'Menunggu keputusan',
                    approved: 'Disetujui',
                    rejected: 'Ditolak',
                    superseded: 'Digantikan usulan baru',
                }[change.status] || change.status;
                const from = change.previous_estimated_completion_at
                    ? `${formatDateWib(String(change.previous_estimated_completion_at).slice(0, 10))} → `
                    : '';
                item.textContent = `${from}${to} · ${decision}${change.reason ? ` · ${change.reason}` : ''}`;
                estimateHistoryList.appendChild(item);
            });

            const repairPartsCard = document.getElementById('repairPartsCard');
            const repairPartsList = document.getElementById('repairPartsList');
            repairPartsList.replaceChildren();
            const isRepairing = ['dikerjakan', 'menunggu_sparepart'].includes(st);
            repairPartsCard.classList.toggle('hidden', !isRepairing);
            const activeParts = (onderdil || []).filter(item => item.approval_status !== 'cancelled');
            activeParts.forEach(part => {
                const item = document.createElement('li');
                item.className = 'portal-detail-row';
                item.textContent = `${part.nama_barang || 'Sparepart'}${part.jumlah ? ` · ${part.jumlah} unit` : ''}`;
                repairPartsList.append(item);
            });
            if (isRepairing && !activeParts.length) {
                const emptyParts = document.createElement('li');
                emptyParts.className = 'text-sm text-slate-500';
                emptyParts.textContent = 'Belum ada sparepart tercatat.';
                repairPartsList.append(emptyParts);
            }

            const pickupCard = document.getElementById('pickupCard');
            const shouldShowPickup = st === 'selesai' || isCancelled;
            pickupCard.classList.toggle('hidden', !shouldShowPickup);
            document.getElementById('pickupMessage').textContent = isCancelled
                ? 'Silakan hubungi toko untuk mengatur pengambilan unit.'
                : 'Unit siap diambil. Bawa nomor nota dan konfirmasi pembayaran di toko.';
            const shopAddress = window.customerPortalSettings.address || '';
            const shopHours = window.customerPortalSettings.opening_hours || '';
            document.getElementById('shopAddress').textContent = shopAddress;
            document.getElementById('shopHours').textContent = shopHours;
            document.getElementById('shopAddressRow').classList.toggle('hidden', !shopAddress);
            document.getElementById('shopHoursRow').classList.toggle('hidden', !shopHours);

            const takenCard = document.getElementById('takenCard');
            takenCard.classList.toggle('hidden', st !== 'diambil');
            const takenLog = timelineNewestFirst.find(log => (log.status_baru || '').toLowerCase() === 'diambil');
            const dateTakenRow = document.getElementById('dateTakenRow');
            dateTakenRow.classList.toggle('hidden', st !== 'diambil' || !takenLog?.created_at);
            if (takenLog?.created_at) {
                document.getElementById('dateTaken').textContent = formatDateWib(takenLog.created_at, true);
            }
            const warrantyDays = Number(unit.warranty_days || 0);
            const warrantyExpiry = unit.warranty_expires_at
                ? formatDateWib(String(unit.warranty_expires_at).slice(0, 10))
                : '';
            const hasWarranty = Boolean(warrantyExpiry || warrantyDays > 0);
            const warrantyRow = document.getElementById('warrantyRow');
            warrantyRow.classList.toggle('hidden', st !== 'diambil' || (!warrantyExpiry && warrantyDays <= 0));
            document.getElementById('warrantyDetails').textContent = warrantyExpiry
                ? `${warrantyDays > 0 ? `${warrantyDays} hari · ` : ''}${unit.warranty_active ? 'berlaku sampai' : 'berakhir pada'} ${warrantyExpiry}`
                : warrantyDays > 0 ? `${warrantyDays} hari setelah unit diambil` : '';
            document.getElementById('warrantyWhatsApp').classList.toggle('hidden', !hasWarranty);
            document.getElementById('downloadReceiptButton').classList.toggle('w-full', !hasWarranty);
            document.getElementById('downloadReceiptButton').classList.toggle('flex-1', hasWarranty);

            const whatsappNumber = String(window.customerPortalSettings.whatsapp || '').replace(/\D/g, '').replace(/^0/, '62');
            const customerWhatsApp = document.getElementById('customerWhatsApp');
            customerWhatsApp.classList.toggle('hidden', !whatsappNumber);
            if (whatsappNumber) {
                const message = `Halo, saya ingin menanyakan servis dengan nomor nota ${unit.no_nota}.`;
                customerWhatsApp.href = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
                const warrantyMessage = `Halo, saya ingin mengajukan klaim garansi untuk servis dengan nomor nota ${unit.no_nota}.`;
                document.getElementById('warrantyWhatsApp').href = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(warrantyMessage)}`;
            }

            // Rincian Biaya
            const tbody = document.getElementById('rincianBiayaTable');
            tbody.innerHTML = '';
            const biayaJasa = Number(unit.biaya_jasa || 0);
            const showPayment = ['selesai', 'diambil'].includes(st);
            const hasCost = totalBiaya > 0 || activeParts.some(item => Number(item.subtotal || 0) > 0);
            const showCost = hasCost && !['masuk'].includes(st);
            const costCard = document.getElementById('costCard');
            costCard.classList.toggle('hidden', !showCost);
            const costTitle = isCancelled
                ? 'Biaya pengecekan'
                : ['diperiksa', 'menunggu_persetujuan', 'menunggu persetujuan'].includes(st)
                    ? 'Estimasi biaya'
                    : isRepairing ? 'Biaya yang disetujui' : 'Rincian biaya final';
            document.getElementById('costTitle').textContent = costTitle;
            document.getElementById('costTotalLabel').textContent = isCancelled
                ? 'Biaya pengecekan:'
                : ['diperiksa', 'menunggu_persetujuan', 'menunggu persetujuan'].includes(st)
                    ? 'Total estimasi:'
                    : 'Total biaya:';
            document.getElementById('paymentPanel').classList.toggle('hidden', !showPayment || !showCost);
            document.getElementById('costTotalRow').classList.toggle('hidden', totalBiaya <= 0);
            document.getElementById('resTotalBiaya').textContent = totalBiaya > 0
                ? `Rp ${totalBiaya.toLocaleString('id-ID')}`
                : '';
            const addCostRow = ({ name, detail = '', quantity, unitPrice, subtotal, nameClass, subtotalClass }) => {
                const row = document.createElement('tr');
                const itemCell = document.createElement('td');
                itemCell.className = 'p-2.5';
                const itemName = document.createElement('div');
                itemName.className = nameClass;
                itemName.textContent = name;
                itemCell.append(itemName);
                if (detail) {
                    const itemDetail = document.createElement('div');
                    itemDetail.className = 'text-xs text-slate-400';
                    itemDetail.textContent = detail;
                    itemCell.append(itemDetail);
                }
                const quantityCell = document.createElement('td');
                quantityCell.className = 'p-2.5 text-center font-semibold';
                quantityCell.textContent = String(quantity);
                const priceCell = document.createElement('td');
                priceCell.className = 'p-2.5 text-right';
                priceCell.textContent = Number(unitPrice || 0) > 0
                    ? `Rp ${Number(unitPrice).toLocaleString('id-ID')}`
                    : '—';
                const subtotalCell = document.createElement('td');
                subtotalCell.className = `p-2.5 text-right font-bold ${subtotalClass}`;
                subtotalCell.textContent = Number(subtotal || 0) > 0
                    ? `Rp ${Number(subtotal).toLocaleString('id-ID')}`
                    : '—';
                row.append(itemCell, quantityCell, priceCell, subtotalCell);
                tbody.append(row);
            };

            if (biayaJasa > 0) {
                addCostRow({
                    name: '🔧 Jasa servis',
                    quantity: 1,
                    unitPrice: biayaJasa,
                    subtotal: biayaJasa,
                    nameClass: 'font-bold text-slate-100',
                    subtotalClass: 'text-blue-300',
                });
            }

            if (activeParts.length > 0) {
                activeParts.filter(item => Number(item.subtotal || 0) > 0).forEach(item => {
                    addCostRow({
                        name: `📦 ${item.nama_barang || 'Sparepart'}`,
                        quantity: item.jumlah,
                        unitPrice: item.harga_satuan,
                        subtotal: item.subtotal,
                        nameClass: 'font-semibold text-slate-200',
                        subtotalClass: 'text-emerald-300',
                    });
                });
            }

            // Status Pembayaran
            const payBadge = document.getElementById('resStatusBayarBadge');
            const methodRow = document.getElementById('paymentMethodRow');
            methodRow.classList.toggle('hidden', !unit.metode_pembayaran);
            document.getElementById('resMetodeBayar').innerText = unit.metode_pembayaran || '';
            const rowDp = document.getElementById('row_dp');
            const rowSisa = document.getElementById('row_sisa');
            const rowKembalian = document.getElementById('row_kembalian');
            rowDp.classList.add('hidden'); rowSisa.classList.add('hidden'); rowKembalian.classList.add('hidden');
            const paidAmount = Number(unit.nominal_dibayar || 0);

            if (unit.status_pembayaran === 'lunas') {
                payBadge.className = 'ui-badge bg-emerald-500/20 text-emerald-300 border border-emerald-500/40';
                payBadge.innerText = '✅ Lunas';
                if (paidAmount > 0) {
                    rowDp.classList.remove('hidden');
                    document.getElementById('resDP').innerText = `Rp ${paidAmount.toLocaleString('id-ID')}`;
                }
                if (Number(unit.kembalian || 0) > 0) {
                    rowKembalian.classList.remove('hidden');
                    document.getElementById('resKembalian').innerText = `Rp ${Number(unit.kembalian).toLocaleString('id-ID')}`;
                }
            } else if (['sebagian', 'dp'].includes(unit.status_pembayaran)) {
                payBadge.className = 'ui-badge bg-blue-500/20 text-blue-200 border border-blue-500/40';
                payBadge.innerText = '⏳ Dibayar Sebagian';
                if (paidAmount > 0) {
                    rowDp.classList.remove('hidden');
                    document.getElementById('resDP').innerText = `Rp ${paidAmount.toLocaleString('id-ID')}`;
                }
                const sisa = Math.max(0, totalBiaya - paidAmount);
                if (sisa > 0) {
                    rowSisa.classList.remove('hidden');
                    document.getElementById('resSisa').innerText = `Rp ${sisa.toLocaleString('id-ID')}`;
                }
            } else {
                payBadge.className = 'ui-badge bg-amber-500/20 text-amber-100 border border-amber-500/40';
                payBadge.innerText = '⚠️ Belum Bayar';
                if (totalBiaya > 0) {
                    rowSisa.classList.remove('hidden');
                    document.getElementById('resSisa').innerText = `Rp ${totalBiaya.toLocaleString('id-ID')}`;
                }
            }

            // Timeline
            const timelineList = document.getElementById('timelineList');
            timelineList.innerHTML = '';
            if (timelineNewestFirst.length > 0) {
                timelineNewestFirst.forEach(log => {
                    const item = document.createElement('li');
                    item.className = 'relative timeline-entry';
                    const dot = document.createElement('div');
                    dot.className = 'absolute -left-[27px] top-1 w-3 h-3 bg-blue-500 rounded-full border-2 border-slate-900 ring-2 ring-blue-500/30';
                    const heading = document.createElement('div');
                    heading.className = 'flex items-center justify-between gap-3';
                    const status = document.createElement('span');
                    status.className = 'font-bold text-slate-100 uppercase tracking-wide text-xs';
                    const timelineStatus = (log.status_baru || 'UPDATE').toLowerCase();
                    const [timelineIcon, timelineLabel] = statusDetails[timelineStatus] || ['ℹ️', timelineStatus.replaceAll('_', ' ')];
                    status.textContent = `${timelineIcon} ${timelineLabel}`;
                    const timestamp = document.createElement('time');
                    timestamp.className = 'text-xs text-slate-400';
                    timestamp.dateTime = log.created_at || '';
                    timestamp.textContent = formatDateWib(log.created_at, true);
                    heading.append(status, timestamp);

                    const actor = document.createElement('div');
                    actor.className = 'mt-1 text-[10px] text-blue-200';
                    actor.textContent = log.user
                        ? `${log.user}${log.user_role ? ` · ${log.user_role}` : ''}`
                        : 'Pelanggan / sistem';
                    item.append(dot, heading, actor);
                    const noteText = log.catatan || log.catatan_teknis || '';
                    const noteIsDiagnosis = st === 'diperiksa' && diagnosisLog === log;
                    if (noteText && !noteIsDiagnosis) {
                        const note = document.createElement('div');
                        note.className = 'mt-1 break-words text-xs text-slate-300 bg-slate-900/60 p-2.5 rounded-lg border border-slate-700/60';
                        note.textContent = noteText;
                        item.append(note);
                    }
                    timelineList.appendChild(item);
                });
            } else {
                timelineList.innerHTML = '<li class="text-slate-500 italic">Belum ada riwayat pengerjaan tercatat.</li>';
            }

            if (unit.status_channel_key && window.ServiceRealtime && window.customerRealtimeKey !== unit.status_channel_key) {
                stopPublicTrackingPolling();
                if (window.customerRealtimeStop) window.customerRealtimeStop();
                window.customerRealtimeKey = unit.status_channel_key;
                window.customerRealtimeStop = window.ServiceRealtime.startCustomer(unit.status_channel_key, (update, source) => {
                    if (update?.data?.unit) {
                        tampilkanHasil(update.data);
                    } else if (source === 'reverb') {
                        fetch(window.customerApiUrls.me)
                            .then(response => {
                                if (response.status === 401) {
                                    setRealtimeStatus('session-expired');
                                    return null;
                                }
                                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                                return response.json();
                            })
                            .then(result => {
                                if (result?.status === 'success') tampilkanHasil(result.data);
                            })
                            .catch(error => {
                                setRealtimeStatus('offline');
                                console.error('Gagal memperbarui status servis', error);
                            });
                    }
                }, setRealtimeStatus, window.customerApiUrls.statusUpdates);
            } else if (!unit.status_channel_key && window.initialTrackingKey) {
                startPublicTrackingPolling();
            } else if (!unit.status_channel_key) {
                setRealtimeStatus('manual');
            }
        }

        function downloadReceipt() {
            const trackingKey = currentServiceData?.tracking_key || window.initialTrackingKey;
            const feedback = document.getElementById('receiptFeedback');
            if (!trackingKey) {
                feedback.textContent = 'Tautan unduh nota tidak tersedia. Hubungi toko melalui WhatsApp.';
                feedback.classList.remove('hidden');
                return;
            }

            window.location.assign(
                `${window.customerApiUrls.trackingLink}/${encodeURIComponent(trackingKey)}/receipt`,
            );
        }

        function bukaFoto(url, caption) {
            const dialog = document.getElementById('photoDialog');
            const content = document.getElementById('photoDialogContent');
            content.replaceChildren();
            document.getElementById('photoDialogCaption').textContent = caption;
            const loading = document.createElement('p');
            loading.className = 'portal-status';
            loading.textContent = 'Memuat foto…';
            const image = document.createElement('img');
            image.src = url;
            image.alt = caption;
            image.className = 'mx-auto max-h-[72dvh] w-auto max-w-full rounded-lg object-contain';
            image.addEventListener('load', () => loading.remove(), { once: true });
            image.addEventListener('error', () => {
                loading.textContent = 'Foto tidak dapat dimuat. Coba muat ulang halaman.';
                loading.classList.add('text-rose-200');
            }, { once: true });
            content.append(loading, image);
            dialog.showModal();
        }

        function updateStepper(status) {
            const s = (status || '').toLowerCase().trim();
            const steps = ['masuk', 'diperiksa', 'dikerjakan', 'selesai', 'diambil'];
            let currentIndex = steps.indexOf(s);
            if (currentIndex === -1) {
                if (s === 'menunggu_persetujuan' || s === 'menunggu persetujuan') {
                    currentIndex = 1; // Tahap diagnosa/diperiksa selesai, menunggu persetujuan pelanggan
                } else if (s === 'menunggu_sparepart') {
                    currentIndex = 2; // Sedang dikerjakan menunggu sparepart
                }
            }
            document.getElementById('serviceStepper').style.setProperty(
                '--step-progress',
                `${currentIndex > 0 ? currentIndex * 20 : 0}%`,
            );
            steps.forEach((st, idx) => {
                const el = document.getElementById(`step_${st}`);
                if (!el) return;
                const circle = el.querySelector('div');
                const label = el.querySelector('span');
                const baseLabel = label.dataset.label || label.textContent.replace(' · saat ini', '');
                label.dataset.label = baseLabel;
                if (idx === currentIndex) {
                    el.setAttribute('aria-current', 'step');
                    label.textContent = `${baseLabel} · saat ini`;
                } else {
                    el.removeAttribute('aria-current');
                    label.textContent = baseLabel;
                }
                if (currentIndex >= idx && s !== 'batal') {
                    circle.className = 'w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-1 bg-blue-600 text-white shadow-md shadow-blue-500/30';
                    label.className = 'text-[11px] font-bold text-blue-400';
                } else {
                    circle.className = 'w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs mb-1 bg-slate-700 text-slate-400';
                    label.className = 'text-[11px] font-medium text-slate-500';
                }
            });
        }

        // ===================== HANDLER PERSETUJUAN / PEMBATALAN =====================
        function mintaPersetujuan(aksi) {
            if (!currentServiceData) {
                tampilkanFeedbackPersetujuan('Data servis tidak ditemukan. Muat ulang halaman dan coba kembali.', 'error');
                return;
            }
            if (!currentServiceData.status_channel_key) {
                document.getElementById('approvalLoginPrompt').classList.remove('hidden');
                return;
            }

            pendingApprovalAction = aksi;
            const isSetuju = aksi === 'dikerjakan';
            document.getElementById('approvalDialogTitle').textContent = isSetuju
                ? 'Setujui estimasi perbaikan?'
                : 'Tolak estimasi perbaikan?';
            document.getElementById('approvalDialogDescription').textContent = isSetuju
                ? `Anda menyetujui estimasi total Rp ${Number(currentServiceData.total_biaya || 0).toLocaleString('id-ID')}. Teknisi akan melanjutkan pengerjaan.`
                : 'Estimasi akan ditolak dan keputusan Anda dicatat pada riwayat servis.';
            const confirmButton = document.getElementById('approvalDialogConfirm');
            confirmButton.textContent = isSetuju ? 'Ya, setuju' : 'Ya, tolak';
            confirmButton.className = `ui-button ${isSetuju ? 'ui-button--success' : 'ui-button--danger'}`;
            document.getElementById('approvalDialog').showModal();
        }

        function tampilkanFeedbackPersetujuan(message, tone = 'info') {
            const feedback = document.getElementById('approvalFeedback');
            feedback.textContent = message;
            feedback.className = `ui-alert ui-alert--${tone}`;
            feedback.setAttribute('role', tone === 'error' ? 'alert' : 'status');
        }

        async function kirimPersetujuan(aksi) {
            if (!currentServiceData || !currentServiceData.status_channel_key) {
                tampilkanFeedbackPersetujuan('Masuk dengan kode akses servis sebelum mengirim keputusan.', 'error');
                return;
            }

            const isSetuju = aksi === 'dikerjakan';
            const statusTarget = isSetuju ? 'dikerjakan' : 'batal';
            const buttons = [
                document.getElementById('btnSetujui'),
                document.getElementById('btnBatal'),
                document.getElementById('approvalDialogConfirm'),
            ];
            buttons.forEach(button => { button.disabled = true; });
            document.getElementById('approvalDialog').close();
            tampilkanFeedbackPersetujuan('Mengirim keputusan Anda…');

            try {
                const response = await fetch(window.customerApiUrls.approval, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        status_baru: statusTarget,
                        service_id: currentServiceData.id,
                        no_nota: currentServiceData.no_nota,
                    }),
                });
                const result = await response.json();
                if (!response.ok || result.status !== 'success') {
                    if (response.status === 401) {
                        setRealtimeStatus('session-expired');
                        tampilkanFeedbackPersetujuan('Sesi portal berakhir. Masuk kembali untuk mengirim persetujuan.', 'error');
                    } else {
                        tampilkanFeedbackPersetujuan(result.message || 'Keputusan tidak dapat disimpan. Coba kembali.', 'error');
                    }
                    return;
                }

                tampilkanFeedbackPersetujuan(isSetuju
                    ? 'Terima kasih, persetujuan Anda sudah diterima bengkel.'
                    : 'Keputusan menolak estimasi sudah dikirim ke bengkel.');
                const reload = await fetch(window.customerApiUrls.me);
                if (reload.status === 401) {
                    setRealtimeStatus('session-expired');
                    return;
                }
                if (!reload.ok) {
                    tampilkanFeedbackPersetujuan('Keputusan tersimpan, tetapi status terbaru belum dapat dimuat. Muat ulang halaman untuk memperbarui.', 'info');
                    return;
                }
                const refreshed = await reload.json();
                if (refreshed.status === 'success') tampilkanHasil(refreshed.data);
            } catch (error) {
                console.error('Gagal mengirim keputusan persetujuan', error);
                tampilkanFeedbackPersetujuan('Tidak dapat terhubung ke server. Periksa koneksi, lalu coba kembali.', 'error');
            } finally {
                buttons.forEach(button => { button.disabled = false; });
            }
        }

        function submitEstimateDecision(decision) {
            const change = currentServiceData?.pending_estimate_change;
            if (!change) return;
            if (!currentServiceData?.status_channel_key) {
                document.getElementById('estimateApprovalLoginPrompt').classList.remove('hidden');
                return;
            }
            pendingEstimateDecision = decision;
            pendingApprovalAction = null;
            document.getElementById('approvalDialogTitle').textContent = decision === 'approved'
                ? 'Setujui perubahan estimasi?'
                : 'Tolak perubahan estimasi?';
            document.getElementById('approvalDialogDescription').textContent = decision === 'approved'
                ? `Tanggal estimasi baru ${formatDateWib(String(change.proposed_estimated_completion_at).slice(0, 10))} akan digunakan.`
                : 'Usulan perubahan estimasi akan ditolak dan keputusan Anda dicatat.';
            const confirmButton = document.getElementById('approvalDialogConfirm');
            confirmButton.textContent = decision === 'approved' ? 'Ya, setujui' : 'Ya, tolak';
            confirmButton.className = `ui-button ${decision === 'approved' ? 'ui-button--success' : 'ui-button--danger'}`;
            document.getElementById('approvalDialog').showModal();
        }

        async function kirimKeputusanEstimasi(decision) {
            const change = currentServiceData?.pending_estimate_change;
            if (!change || !currentServiceData?.status_channel_key) return;
            const buttons = Array.from(document.querySelectorAll('.estimate-decision'));
            const feedback = document.getElementById('estimateApprovalFeedback');
            buttons.forEach(button => { button.disabled = true; });
            feedback.className = 'mt-3 text-sm text-slate-200';
            feedback.textContent = 'Menyimpan keputusan…';
            try {
                const response = await fetch(window.customerApiUrls.estimateApproval, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ estimate_change_id: change.id, decision }),
                });
                const result = await response.json();
                if (!response.ok || result.status !== 'success') {
                    if (response.status === 401) setRealtimeStatus('session-expired');
                    feedback.className = 'mt-3 text-sm font-semibold text-rose-300';
                    feedback.textContent = result.message || 'Keputusan tidak dapat disimpan. Coba kembali.';
                    return;
                }

                feedback.className = 'mt-3 text-sm font-semibold text-emerald-300';
                feedback.textContent = result.message;
                const reload = await fetch(window.customerApiUrls.me);
                if (reload.status === 401) {
                    setRealtimeStatus('session-expired');
                    return;
                }
                if (!reload.ok) {
                    feedback.textContent = 'Keputusan tersimpan, tetapi status terbaru belum dapat dimuat. Muat ulang halaman.';
                    return;
                }
                const refreshed = await reload.json();
                if (refreshed.status === 'success') tampilkanHasil(refreshed.data);
            } catch (error) {
                console.error('Gagal menyimpan keputusan estimasi', error);
                feedback.className = 'mt-3 text-sm font-semibold text-rose-300';
                feedback.textContent = 'Tidak dapat terhubung ke server. Periksa koneksi, lalu coba kembali.';
            } finally {
                buttons.forEach(button => { button.disabled = false; });
            }
        }

        document.getElementById('btnPortalLogin').addEventListener('click', () => {
            const note = currentServiceData
                ? `Masuk untuk servis ${currentServiceData.no_nota}. Gunakan nama dan kode akses yang diterima untuk servis ini.`
                : 'Masukkan nama dan kode akses servis untuk melanjutkan.';
            setLoginContext(note);
            showLogin();
        });
        document.getElementById('btnCustomerLogin').addEventListener('click', () => {
            const note = currentServiceData
                ? `Masuk untuk servis ${currentServiceData.no_nota} agar mendapat pembaruan otomatis.`
                : 'Masukkan nama dan kode akses servis untuk melanjutkan.';
            setLoginContext(note);
            showLogin();
        });
        document.getElementById('btnEstimatePortalLogin').addEventListener('click', () => {
            const note = currentServiceData
                ? `Masuk untuk memberi keputusan perubahan estimasi servis ${currentServiceData.no_nota}.`
                : 'Masukkan nama dan kode akses servis untuk melanjutkan.';
            setLoginContext(note);
            showLogin();
        });
        document.getElementById('btnReturnLogin').addEventListener('click', () => {
            sessionStorage.removeItem(customerSessionFlag);
            showLogin('Sesi portal berakhir. Masuk kembali dengan nama dan kode akses servis.');
        });

        document.getElementById('approvalDialogCancel').addEventListener('click', () => {
            pendingApprovalAction = null;
            pendingEstimateDecision = null;
            document.getElementById('approvalDialog').close();
        });
        document.getElementById('approvalDialogConfirm').addEventListener('click', () => {
            const action = pendingApprovalAction;
            const estimateDecision = pendingEstimateDecision;
            pendingApprovalAction = null;
            pendingEstimateDecision = null;
            if (estimateDecision) kirimKeputusanEstimasi(estimateDecision);
            else if (action) kirimPersetujuan(action);
        });
        document.getElementById('downloadReceiptButton').addEventListener('click', downloadReceipt);
        document.getElementById('photoDialogClose').addEventListener('click', () => {
            document.getElementById('photoDialog').close();
        });
        document.getElementById('photoDialog').addEventListener('click', event => {
            if (event.target === event.currentTarget) event.currentTarget.close();
        });
        const loginNameInput = document.getElementById('loginName');
        const loginTokenInput = document.getElementById('loginToken');
        loginNameInput.addEventListener('invalid', () => {
            loginNameInput.setCustomValidity('Masukkan nama sesuai data servis.');
            setLoginMessage('Masukkan nama sesuai data servis.');
        });
        loginNameInput.addEventListener('input', () => {
            loginNameInput.setCustomValidity('');
            setLoginMessage('');
        });
        loginTokenInput.addEventListener('invalid', () => {
            loginTokenInput.setCustomValidity('Kode akses harus terdiri dari tepat 5 angka.');
            setLoginMessage('Kode akses harus terdiri dari tepat 5 angka.');
        });
        loginTokenInput.addEventListener('input', () => {
            loginTokenInput.setCustomValidity('');
            setLoginMessage('');
        });

        // Pulihkan sesi dari cookie HttpOnly atau muat tautan tracking acak.
        window.addEventListener('load', async () => {
            const loading = document.getElementById('portalLoadStatus');
            loading.classList.remove('hidden');
            let loadError = '';
            try {
                if (window.initialTrackingKey) {
                    try {
                        const response = await fetch(`${window.customerApiUrls.trackingLink}/${encodeURIComponent(window.initialTrackingKey)}`);
                        publicTrackingEtag = response.headers.get('ETag') || '';
                        const tracked = await response.json();
                        if (response.ok && tracked.status === 'success') {
                            window.trackingServiceId = tracked.data.unit.id;
                            try {
                                const sessionResponse = await fetch(window.customerApiUrls.me);
                                if (sessionResponse.ok) {
                                    const sessionResult = await sessionResponse.json();
                                    if (
                                        sessionResult.status === 'success'
                                        && Number(sessionResult.data.unit.id) === Number(tracked.data.unit.id)
                                    ) {
                                        sessionStorage.setItem(customerSessionFlag, '1');
                                        tampilkanHasil(sessionResult.data);
                                        return;
                                    }
                                }
                            } catch (sessionError) {
                                console.error('Gagal memulihkan sesi portal pelanggan', sessionError);
                            }
                            tampilkanHasil(tracked.data);
                            return;
                        }
                        loadError = response.status === 404
                            ? 'Tautan pelacakan tidak ditemukan. Periksa kembali tautan dari bengkel.'
                            : 'Tautan pelacakan tidak dapat dimuat. Periksa koneksi internet, lalu coba lagi.';
                    } catch (error) {
                        console.error('Gagal memuat tautan pelacakan', error);
                        loadError = 'Tautan pelacakan tidak dapat dimuat. Periksa koneksi internet, lalu coba lagi.';
                    }
                }

                try {
                    const response = await fetch(window.customerApiUrls.me);
                    if (response.ok) {
                        const result = await response.json();
                        if (result.status === 'success') {
                            sessionStorage.setItem(customerSessionFlag, '1');
                            tampilkanHasil(result.data);
                            return;
                        }
                    } else if (response.status === 401 && sessionStorage.getItem(customerSessionFlag)) {
                        loadError = 'Sesi portal telah berakhir. Masuk kembali dengan nama dan kode akses servis.';
                        sessionStorage.removeItem(customerSessionFlag);
                    }
                } catch (error) {
                    console.error('Gagal memulihkan sesi portal pelanggan', error);
                    loadError = 'Tidak dapat menghubungi server. Periksa koneksi internet, lalu coba lagi.';
                }

                const storedNota = sessionStorage.getItem('pelanggan_nota');
                if (storedNota) {
                    try {
                        const response = await fetch(`${window.customerApiUrls.tracking}/${encodeURIComponent(storedNota)}`);
                        if (response.ok) {
                            const result = await response.json();
                            if (result.status === 'success') {
                                tampilkanHasil(result.data);
                                return;
                            }
                        }
                    } catch (error) {
                        console.error('Gagal memulihkan pelacakan servis tersimpan', error);
                    }
                }

                setLoginMessage(loadError);
            } finally {
                loading.classList.add('hidden');
            }
        });
    </script>
</body>

</html>