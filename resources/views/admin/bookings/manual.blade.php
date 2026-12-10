@extends('admin.layouts.app')

@section('title', 'Tambah Booking Manual - CarePet Admin')
@section('breadcrumb', 'Booking manual')
@section('page_title', 'Tambah booking manual')
@section('page_desc', 'Catat pelanggan walk-in dalam antrean yang sama dengan aplikasi.')

@push('styles')
<style>
    .manual-grid {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: 18px;
        align-items: start;
    }

    .manual-grid > * {
        min-width: 0;
        max-width: 100%;
    }

    .pill-group {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .pill-btn {
        padding: 8px 16px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background-color: var(--pure-white);
        color: var(--ink-black);
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.15s ease;
    }

    .pill-btn:hover {
        background-color: var(--surface-subtle);
        border-color: var(--dusk-blue);
    }

    .pill-btn.active {
        background-color: var(--dusk-blue);
        border-color: var(--dusk-blue);
        color: var(--pure-white);
    }

    .slot-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 14px;
    }

    .slot-card {
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 12px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        font-size: 13px;
        background-color: var(--pure-white);
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .slot-card.selectable:hover {
        background-color: var(--surface-subtle);
        border-color: var(--dusk-blue);
    }

    .slot-card.selected {
        background-color: #EFF4F9;
        border-color: var(--dusk-blue);
        box-shadow: inset 3px 0 0 var(--dusk-blue);
    }

    .slot-card.full {
        background-color: var(--surface-subtle);
        border-color: var(--divider-color);
        color: var(--dusty-denim);
        cursor: not-allowed;
        opacity: 0.78;
    }

    .slot-time {
        font-size: 15px;
        font-weight: 700;
        color: var(--ink-black);
    }

    .slot-card.full .slot-time {
        color: var(--dusty-denim);
    }

    .slot-quota {
        font-size: 12px;
        font-weight: 600;
        color: var(--dusk-blue);
        text-align: right;
    }

    .slot-card.full .slot-quota {
        color: #991B1B;
    }

    .btn-row {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--divider-color);
    }

    .side-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .species-breed-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    @media (max-width: 991px) {
        .manual-grid {
            grid-template-columns: 1fr;
        }
        .species-breed-row {
            grid-template-columns: 1fr;
        }
        .btn-row {
            flex-direction: column-reverse;
        }
        .btn-row .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
    @php
        $mode = $selectedOption['mode'] ?? 'grooming';
        $effectiveDate = $mode === 'grooming' ? $today : $selectedDate;
        $formattedDate = \Carbon\Carbon::parse($effectiveDate, 'Asia/Jakarta')->translatedFormat('d F Y');
    @endphp

    <div class="manual-grid">
        {{-- Form Data Pemilik & Hewan --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">Data pemilik &amp; hewan</h2>
                    <p class="card-sub">Lengkapi identitas pelanggan walk-in dan jadwal layanan.</p>
                </div>
                <span class="badge-channel badge-channel-walkin">Walk-in</span>
            </div>

            <form method="POST" action="{{ route('admin.bookings.manual.store') }}">
                @csrf
                <input type="hidden" name="channel" value="Walk-in">

                <div class="form-row">
                    <div class="form-group">
                        <label for="owner_name" class="form-label">Nama pemilik *</label>
                        <input id="owner_name"
                               type="text"
                               name="owner_name"
                               value="{{ old('owner_name') }}"
                               class="form-control"
                               placeholder="Nama lengkap pemilik"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="whatsapp_number" class="form-label">Nomor WhatsApp *</label>
                        <input id="whatsapp_number"
                               type="text"
                               name="whatsapp_number"
                               value="{{ old('whatsapp_number') }}"
                               class="form-control"
                               placeholder="08xxxxxxxxxx"
                               required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="pet_name" class="form-label">Nama hewan *</label>
                        <input id="pet_name"
                               type="text"
                               name="pet_name"
                               value="{{ old('pet_name') }}"
                               class="form-control"
                               placeholder="Nama hewan peliharaan"
                               required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jenis / ras *</label>
                        <div class="species-breed-row">
                            <input type="text"
                                   name="species"
                                   value="{{ old('species') }}"
                                   class="form-control"
                                   placeholder="Kucing / Anjing"
                                   required>
                            <input type="text"
                                   name="breed"
                                   value="{{ old('breed') }}"
                                   class="form-control"
                                   placeholder="Ras (Domestik, Persia)">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Layanan *</label>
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
                        <label for="slot-status-text" class="form-label">Jam tersedia *</label>
                        <input type="hidden" name="time_slot" id="time-slot-input" value="{{ $selectedSlot }}">
                        <input type="text"
                               id="slot-status-text"
                               value="{{ $selectedSlot ? str_replace(':', '.', $selectedSlot) . ' • ' . $remText : $remText }}"
                               class="form-control"
                               readonly>
                    </div>
                @elseif ($mode === 'boarding')
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start-date-input" class="form-label">Tanggal mulai *</label>
                            <input type="date"
                                   name="start_date"
                                   id="start-date-input"
                                   value="{{ old('start_date', $selectedDate) }}"
                                   class="form-control"
                                   onchange="reloadByDate()"
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="end-date-input" class="form-label">Tanggal selesai (khusus penitipan)</label>
                            <input type="date"
                                   id="end-date-input"
                                   name="end_date"
                                   value="{{ old('end_date', $selectedEndDate) }}"
                                   class="form-control">
                        </div>
                    </div>
                    <input type="hidden" name="time_slot" value="">
                @else
                    <div class="form-row">
                        <div class="form-group">
                            <label for="start-date-input" class="form-label">Tanggal mulai *</label>
                            <input type="date"
                                   name="start_date"
                                   id="start-date-input"
                                   value="{{ old('start_date', $selectedDate) }}"
                                   class="form-control"
                                   onchange="reloadByDate()"
                                   required>
                        </div>
                        <div class="form-group">
                            <label for="end-date-input" class="form-label">Tanggal selesai (khusus penitipan)</label>
                            <input type="date"
                                   id="end-date-input"
                                   name="end_date"
                                   value="{{ old('end_date', $selectedEndDate) }}"
                                   class="form-control">
                        </div>
                    </div>
                    @php
                        $activeSlotObj = $slotItems->firstWhere('time_slot', $selectedSlot);
                        $remText = $activeSlotObj
                            ? ($activeSlotObj['is_full'] ? 'Penuh' : 'tersisa ' . $activeSlotObj['remaining'] . ' slot')
                            : 'Belum ada slot tersedia';
                    @endphp
                    <div class="form-group">
                        <label for="slot-status-text" class="form-label">Jam Grooming tersedia *</label>
                        <input type="hidden" name="time_slot" id="time-slot-input" value="{{ $selectedSlot }}">
                        <input type="text"
                               id="slot-status-text"
                               value="{{ $selectedSlot ? str_replace(':', '.', $selectedSlot) . ' • ' . $remText : $remText }}"
                               class="form-control"
                               readonly>
                    </div>
                @endif

                <div class="form-group" style="margin-bottom:0;">
                    <label for="animal_condition_reason" class="form-label">Kondisi / penyakit / alergi (opsional)</label>
                    <textarea id="animal_condition_reason"
                              name="animal_condition_reason"
                              rows="3"
                              class="form-control"
                              placeholder="Catat alergi, kulit sensitif, atau kondisi khusus hewan...">{{ old('animal_condition_reason') }}</textarea>
                </div>

                <div class="btn-row">
                    <a href="{{ route('admin.bookings.index') }}" class="btn">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan pengajuan</button>
                </div>
            </form>
        </div>

        {{-- Panel Samping Kuota Jadwal Terpilih --}}
        <div class="side-stack">
            <div class="card">
                <div class="card-header" style="margin-bottom:12px;">
                    <div>
                        <h2 class="card-title">Kuota jadwal terpilih</h2>
                        @if ($selectedOption)
                            <p class="card-sub">{{ $selectedOption['label'] }} &bull; {{ $formattedDate }}</p>
                        @endif
                    </div>
                </div>

                @if ($selectedOption)
                    @if (in_array($mode, ['grooming', 'combo'], true))
                        <div class="slot-list">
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
                        </div>
                    @endif

                    @if (in_array($mode, ['boarding', 'combo'], true))
                        <div class="slot-card selected" style="cursor:default; margin-bottom:14px;">
                            <span class="slot-time">Kandang penitipan</span>
                            <span class="slot-quota">{{ $remainingBoardingCount }} / {{ $boardingCapacity }} kandang tersisa ({{ $usedBoardingCount }} terpakai)</span>
                        </div>
                    @endif
                @endif

                <div class="info-callout">
                    Jika kuota berubah menjadi penuh, pengajuan tidak disimpan. Pilih slot lain sebelum mencoba kembali.
                </div>
            </div>

            <div class="info-callout">
                Pesanan manual juga diajukan sebagai <strong>In Progress</strong> dan langsung menahan kuota. Persetujuan tetap dilakukan melalui Antrean booking.
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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
@endpush
