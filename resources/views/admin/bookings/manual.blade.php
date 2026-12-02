<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Booking Manual - CarePet Admin</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f6f7f9; margin: 0; color: #111827; }
        .layout { display: flex; min-height: 100vh; }
        .sidebar { width: 220px; background: #ffffff; border-right: 1px solid #e5e7eb; padding: 20px 14px; display: flex; flex-direction: column; justify-content: space-between; }
        .brand { font-size: 20px; font-weight: 700; margin-bottom: 3px; padding: 0 8px; }
        .brand-sub { font-size: 10px; letter-spacing: 0.08em; color: #6b7280; text-transform: uppercase; padding: 0 8px; margin-bottom: 24px; }
        .nav-label { font-size: 10px; letter-spacing: 0.08em; color: #9ca3af; text-transform: uppercase; padding: 0 8px; margin-bottom: 8px; }
        .nav-link { display: block; padding: 9px 12px; border-radius: 6px; color: #374151; text-decoration: none; font-size: 13px; margin-bottom: 4px; }
        .nav-link:hover { background: #f3f4f6; }
        .nav-link.active { background: #e5e7eb; color: #111827; font-weight: 600; }
        .sidebar-footer { font-size: 12px; color: #4b5563; padding: 0 8px; }
        .logout-btn { background: none; border: none; padding: 4px 0 0; color: #4b5563; font-size: 12px; cursor: pointer; text-align: left; }

        .main-wrap { flex: 1; display: flex; flex-direction: column; min-width: 0; }
        .topbar { background: #ffffff; border-bottom: 1px solid #e5e7eb; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: #6b7280; }
        .content { padding: 24px 28px; max-width: 1200px; width: 100%; }
        .page-title { font-size: 22px; font-weight: 700; margin: 0 0 4px; }
        .page-desc { font-size: 12px; color: #6b7280; margin: 0 0 20px; }

        .grid-2 { display: grid; grid-template-columns: 1.65fr 0.95fr; gap: 18px; align-items: start; }
        .card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 22px; }
        .card-title { font-size: 15px; font-weight: 700; margin: 0 0 16px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        input[type="text"], input[type="date"], input[type="number"], textarea {
            width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; font-family: inherit; background: #fff;
        }

        .pill-group { display: flex; gap: 8px; flex-wrap: wrap; }
        .pill-btn { padding: 8px 16px; border-radius: 6px; border: 1px solid #d1d5db; background: #ffffff; color: #1f2937; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
        .pill-btn.active { background: #1f2937; border-color: #1f2937; color: #ffffff; }

        .slot-card {
            border: 1px solid #e5e7eb; border-radius: 6px; padding: 12px 16px; margin-bottom: 10px;
            display: flex; justify-content: space-between; align-items: center; font-size: 12px;
            background: #f9fafb; cursor: pointer; transition: background 0.15s ease, border-color 0.15s ease;
        }
        .slot-card.selectable:hover { background: #f3f4f6; }
        .slot-card.selected { background: #e5e7eb; border-color: #d1d5db; }
        .slot-card.full { background: #fafafa; border-color: #f3f4f6; color: #6b7280; cursor: not-allowed; }
        .slot-card.full:hover { background: #fafafa; border-color: #f3f4f6; }
        .slot-card.full .slot-time { color: #111827; }
        .slot-time { font-size: 14px; font-weight: 700; color: #111827; }
        .slot-quota { color: #4b5563; }

        .info-box { background: #f3f4f6; border-radius: 6px; padding: 12px; font-size: 11px; color: #4b5563; line-height: 1.5; margin-top: 12px; }
        .btn-row { display: flex; justify-content: flex-end; gap: 10px; margin-top: 18px; }
        .btn { padding: 9px 16px; border-radius: 6px; border: 1px solid #d1d5db; background: #ffffff; color: #111827; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #1f2937; border-color: #1f2937; color: #ffffff; }

        .alert-ok { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
        @media (max-width: 960px) {
            .grid-2, .form-row { grid-template-columns: 1fr; }
            .layout { flex-direction: column; }
            .sidebar { width: 100%; border-right: none; border-bottom: 1px solid #e5e7eb; }
        }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div>
            <div class="brand">CarePet</div>
            <div class="brand-sub">Panel Admin</div>
            <div class="nav-label">Operasional</div>
            <a href="{{ route('admin.bookings.index') }}" class="nav-link">Antrean booking</a>
            <a href="{{ route('admin.bookings.manual.create') }}" class="nav-link active">Booking manual</a>
            <a href="{{ route('admin.services.quotas') }}" class="nav-link">Layanan &amp; kuota</a>
        </div>
        <div class="sidebar-footer">
            <div>{{ auth()->user()->name }}</div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">Keluar dari akun</button>
            </form>
        </div>
    </aside>

    <div class="main-wrap">
        <header class="topbar">
            <div>Operasional / Booking manual</div>
            <div>Admin</div>
        </header>

        <main class="content">
            <h1 class="page-title">Tambah booking manual</h1>
            <p class="page-desc">Catat pelanggan walk-in dalam antrean yang sama dengan aplikasi.</p>

            @if (session('success'))
                <div class="alert-ok">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-err">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-err">{{ $errors->first() }}</div>
            @endif

            @php
                $mode = $selectedOption['mode'] ?? 'grooming';
                $effectiveDate = $mode === 'grooming' ? $today : $selectedDate;
                $formattedDate = \Carbon\Carbon::parse($effectiveDate, 'Asia/Jakarta')->translatedFormat('d F Y');
            @endphp

            <div class="grid-2">
                <div class="card">
                    <div class="card-title">Data pemilik &amp; hewan</div>

                    <form method="POST" action="{{ route('admin.bookings.manual.store') }}">
                        @csrf

                        <div class="form-group">
                            <label>Sumber booking</label>
                            <input type="hidden" name="channel" value="Walk-in">
                            <div class="pill-group">
                                <span class="pill-btn active" style="cursor:default;">Walk-in</span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama pemilik *</label>
                                <input type="text" name="owner_name" value="{{ old('owner_name') }}" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label>Nomor WhatsApp *</label>
                                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama hewan *</label>
                                <input type="text" name="pet_name" value="{{ old('pet_name') }}" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label>Jenis / ras *</label>
                                <div style="display:flex; gap:8px;">
                                    <input type="text" name="species" value="{{ old('species') }}" placeholder="Kucing" required>
                                    <input type="text" name="breed" value="{{ old('breed') }}" placeholder="Domestik">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Layanan *</label>
                            <input type="hidden" name="option_key" id="option-key-input" value="{{ $selectedOption['key'] ?? 'grooming' }}">
                            <div class="pill-group">
                                @foreach ($serviceOptions as $opt)
                                    @php
                                        $isActiveOpt = $selectedOption && $selectedOption['key'] === $opt['key'];
                                        $targetQuery = $opt['key'] === 'grooming'
                                            ? ['option_key' => $opt['key'], 'date' => $today]
                                            : ['option_key' => $opt['key'], 'date' => $selectedDate];
                                    @endphp
                                    <a href="{{ route('admin.bookings.manual.create', $targetQuery) }}"
                                       class="pill-btn {{ $isActiveOpt ? 'active' : '' }}">
                                        {{ $opt['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        @if ($mode === 'grooming')
                            @php
                                $activeSlotObj = $slotItems->firstWhere('time_slot', $selectedSlot);
                                $remText = $activeSlotObj
                                    ? ($activeSlotObj['is_full'] ? 'Penuh' : 'tersisa ' . $activeSlotObj['remaining'] . ' slot')
                                    : 'Belum ada slot tersedia';
                            @endphp
                            <input type="hidden" name="start_date" id="start-date-input" value="{{ $today }}">
                            <input type="hidden" name="end_date" value="{{ $today }}">
                            <div class="form-group">
                                <label>Jam tersedia *</label>
                                <input type="hidden" name="time_slot" id="time-slot-input" value="{{ $selectedSlot }}">
                                <input type="text" id="slot-status-text" value="{{ $selectedSlot ? str_replace(':', '.', $selectedSlot) . ' • ' . $remText : $remText }}" readonly style="background:#f9fafb; color:#374151;">
                            </div>
                        @elseif ($mode === 'boarding')
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Tanggal mulai *</label>
                                    <input type="date" name="start_date" id="start-date-input" value="{{ old('start_date', $selectedDate) }}" onchange="reloadByDate()" required>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal selesai (khusus penitipan)</label>
                                    <input type="date" name="end_date" value="{{ old('end_date', $selectedEndDate) }}">
                                </div>
                            </div>
                            <input type="hidden" name="time_slot" value="">
                        @else
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Tanggal mulai *</label>
                                    <input type="date" name="start_date" id="start-date-input" value="{{ old('start_date', $selectedDate) }}" onchange="reloadByDate()" required>
                                </div>
                                <div class="form-group">
                                    <label>Tanggal selesai (khusus penitipan)</label>
                                    <input type="date" name="end_date" value="{{ old('end_date', $selectedEndDate) }}">
                                </div>
                            </div>
                            <input type="hidden" name="time_slot" value="">
                        @endif

                        <div class="form-group">
                            <label>Kondisi / penyakit / alergi (opsional)</label>
                            <textarea name="animal_condition_reason" rows="3" placeholder="">{{ old('animal_condition_reason') }}</textarea>
                        </div>

                        <div class="btn-row">
                            <a href="{{ route('admin.bookings.index') }}" class="btn">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan pengajuan</button>
                        </div>
                    </form>
                </div>

                <div>
                    <div class="card">
                        <div class="card-title">Kuota jadwal terpilih</div>
                        @if ($selectedOption)
                            <div style="font-size:12px; color:#6b7280; margin-bottom:12px;">
                                {{ $selectedOption['label'] }} &bull; {{ $formattedDate }}
                            </div>

                            @if ($mode === 'grooming')
                                @foreach ($slotItems as $item)
                                    @php
                                        $isFull = (bool) $item['is_full'];
                                        $isPicked = (! $isFull) && ($selectedSlot === $item['time_slot']);
                                        $baseQuotaText = $item['remaining'] . ' / ' . $item['capacity'] . ' slot tersisa';
                                    @endphp
                                    <div class="slot-card {{ $isFull ? 'full' : 'selectable' }} {{ $isPicked ? 'selected' : '' }}"
                                         data-time="{{ $item['time_slot'] }}"
                                         data-remaining="{{ $item['remaining'] }}"
                                         data-capacity="{{ $item['capacity'] }}"
                                         data-full="{{ $isFull ? '1' : '0' }}"
                                         aria-disabled="{{ $isFull ? 'true' : 'false' }}"
                                         onclick="pickSlot(this)">
                                        <span class="slot-time">{{ str_replace(':', '.', $item['time_slot']) }}</span>
                                        <span class="slot-quota">{{ $baseQuotaText }}{{ $isFull ? ' • Penuh' : ($isPicked ? ' • Dipilih' : '') }}</span>
                                    </div>
                                @endforeach
                            @endif

                            @if (in_array($mode, ['boarding', 'combo'], true))
                                <div class="slot-card selected" style="cursor:default; margin-top:8px;">
                                    <span class="slot-time">Kandang penitipan</span>
                                    <span class="slot-quota">{{ $remainingBoardingCount }} / {{ $boardingCapacity }} kandang tersisa ({{ $usedBoardingCount }} terpakai)</span>
                                </div>
                            @endif
                        @endif

                        <div class="info-box">Jika kuota berubah menjadi penuh, pengajuan tidak disimpan. Pilih slot lain sebelum mencoba kembali.</div>
                    </div>

                    <div class="info-box">Pesanan manual juga diajukan sebagai In Progress dan menahan kuota. Persetujuan tetap dilakukan melalui antrean booking.</div>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
function refreshSlotCards(activeTime) {
    document.querySelectorAll('.slot-card[data-time]').forEach(card => {
        const isFull = card.dataset.full === '1';
        const timeSlot = card.dataset.time;
        const remaining = parseInt(card.dataset.remaining || '0', 10);
        const capacity = parseInt(card.dataset.capacity || '0', 10);
        const qSpan = card.querySelector('.slot-quota');

        card.classList.remove('selected');

        if (isFull) {
            if (qSpan) qSpan.textContent = `${remaining} / ${capacity} slot tersisa • Penuh`;
            return;
        }

        const isSelected = timeSlot === activeTime;
        if (isSelected) {
            card.classList.add('selected');
        }
        if (qSpan) {
            qSpan.textContent = `${remaining} / ${capacity} slot tersisa` + (isSelected ? ' • Dipilih' : '');
        }
    });
}

function pickSlot(el) {
    if (el.dataset.full === '1') {
        return;
    }

    const timeSlot = el.dataset.time;
    const remaining = parseInt(el.dataset.remaining || '0', 10);
    const input = document.getElementById('time-slot-input');
    const statusInput = document.getElementById('slot-status-text');

    if (input) input.value = timeSlot;
    if (statusInput) {
        statusInput.value = timeSlot.replace(':', '.') + ' • tersisa ' + remaining + ' slot';
    }

    refreshSlotCards(timeSlot);
}

function reloadByDate() {
    const startInput = document.getElementById('start-date-input');
    if (!startInput || startInput.type === 'hidden') return;
    const dt = startInput.value;
    const optKey = document.getElementById('option-key-input').value;
    const url = new URL(window.location.href);
    if (optKey) url.searchParams.set('option_key', optKey);
    if (dt) url.searchParams.set('date', dt);
    window.location.href = url.toString();
}

(function syncTodayAutomatically() {
    const optKey = document.getElementById('option-key-input')?.value || 'grooming';
    if (optKey === 'grooming') return;

    const now = new Date();
    const yyyy = now.getFullYear();
    const mm = String(now.getMonth() + 1).padStart(2, '0');
    const dd = String(now.getDate()).padStart(2, '0');
    const browserToday = `${yyyy}-${mm}-${dd}`;
    const serverToday = "{{ $today }}";
    const activeDate = "{{ $selectedDate }}";

    if (browserToday !== serverToday || (activeDate === serverToday && browserToday !== activeDate)) {
        const url = new URL(window.location.href);
        url.searchParams.set('date', browserToday);
        window.location.replace(url.toString());
    }
})();
</script>
</body>
</html>