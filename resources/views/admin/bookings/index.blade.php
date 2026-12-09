@extends('admin.layouts.app')

@section('title', 'Antrean Booking - CarePet Admin')
@section('breadcrumb', 'Antrean booking')
@section('page_title', 'Antrean booking')
@section('page_desc', 'Kelola pengajuan booking masuk, persetujuan, check-in, dan penyelesaian layanan.')

@push('styles')
<style>
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }
    .kpi-grid > *,
    .queue-grid > * {
        min-width: 0;
        max-width: 100%;
    }
    .kpi-card {
        background-color: var(--pure-white);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 16px 18px;
    }
    .kpi-card.is-primary {
        background-color: var(--ink-black);
        border-color: var(--ink-black);
        color: var(--pure-white);
    }
    .kpi-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--dusty-denim);
        margin-bottom: 8px;
    }
    .kpi-card.is-primary .kpi-label {
        color: var(--alabaster-grey);
    }
    .kpi-value {
        font-size: 26px;
        font-weight: 700;
        color: var(--ink-black);
        line-height: 1.1;
    }
    .kpi-card.is-primary .kpi-value {
        color: var(--pure-white);
    }

    .queue-grid {
        display: grid;
        grid-template-columns: 1.45fr 1fr;
        gap: 18px;
        align-items: start;
    }

    .queue-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .filter-pills {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }
    .filter-pill {
        padding: 7px 13px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background-color: var(--pure-white);
        color: var(--dusk-blue);
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .filter-pill:hover {
        background-color: var(--surface-subtle);
        color: var(--ink-black);
    }
    .filter-pill.active {
        background-color: var(--ink-black);
        border-color: var(--ink-black);
        color: var(--pure-white);
    }

    .search-form {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .search-input {
        width: 220px;
        padding: 8px 12px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 13px;
        font-family: inherit;
        color: var(--ink-black);
        background-color: var(--pure-white);
    }
    .search-input:focus {
        outline: none;
        border-color: var(--dusk-blue);
    }

    .booking-code {
        font-weight: 700;
        color: var(--ink-black);
        font-size: 12px;
        letter-spacing: 0.01em;
    }
    .booking-sub {
        font-size: 12px;
        color: var(--dusty-denim);
        margin-top: 2px;
    }

    .detail-panel {
        position: sticky;
        top: 20px;
    }
    .detail-header-box {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        padding-bottom: 14px;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--divider-color);
    }
    .detail-code-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--ink-black);
        margin: 0 0 4px;
    }
    .detail-list {
        display: flex;
        flex-direction: column;
    }
    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        padding: 10px 0;
        border-bottom: 1px solid var(--divider-color);
        font-size: 13px;
    }
    .detail-row:last-child {
        border-bottom: none;
    }
    .detail-key {
        color: var(--dusty-denim);
        font-weight: 500;
        flex-shrink: 0;
    }
    .detail-val {
        font-weight: 600;
        color: var(--ink-black);
        text-align: right;
        word-break: break-word;
    }
    .detail-note-box {
        margin-top: 12px;
        background-color: var(--alabaster-grey);
        border-radius: 8px;
        padding: 12px 14px;
        font-size: 12px;
        color: var(--ink-black);
    }
    .detail-note-label {
        font-weight: 700;
        color: var(--dusk-blue);
        margin-bottom: 4px;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .detail-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid var(--divider-color);
    }
    .detail-actions form {
        flex: 1;
        min-width: 140px;
    }
    .detail-actions .btn {
        width: 100%;
    }
    .modal-summary-box {
        background-color: var(--alabaster-grey);
        border-radius: 8px;
        padding: 10px 14px;
        font-size: 13px;
        margin-bottom: 16px;
        color: var(--ink-black);
    }

    @media (max-width: 991px) {
        .kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .queue-grid {
            grid-template-columns: 1fr;
        }
        .detail-panel {
            position: static;
        }
        .queue-toolbar {
            flex-direction: column;
            align-items: stretch;
        }
        .filter-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .filter-pill {
            padding: 6px 11px;
            font-size: 12px;
        }
        .search-form {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
        }
        .search-input {
            flex: 1;
            width: auto;
            min-width: 0;
        }
        .search-form .btn {
            flex-shrink: 0;
        }
        .detail-actions {
            flex-direction: column;
        }
        .detail-actions form,
        .detail-actions .btn {
            width: 100%;
            min-width: 0;
        }
    }

    @media (max-width: 767px) {
        .kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 16px;
        }
        .kpi-card {
            padding: 12px 14px;
        }
        .kpi-label {
            font-size: 11px;
            margin-bottom: 4px;
        }
        .kpi-value {
            font-size: 20px;
        }
    }

    @media (max-width: 479px) {
        .detail-row {
            flex-direction: column;
            gap: 4px;
        }
        .detail-val {
            text-align: left;
        }
    }
</style>
@endpush

@php
    $formatBookingCode = function ($booking) {
        $datePart = \Carbon\Carbon::parse($booking->created_at ?? $booking->start_date, 'Asia/Jakarta')->format('ymd');
        return 'CP-' . $datePart . '-' . str_pad((string) $booking->id, 3, '0', STR_PAD_LEFT);
    };

    $getChannel = function ($booking) {
        $note = (string) ($booking->animal_condition_reason ?? '');
        return str_starts_with($note, '[Walk-in') ? 'Walk-in' : 'Aplikasi';
    };

    $getStatusMeta = function ($status) {
        return match ($status) {
            'In Progress' => ['label' => 'In Progress', 'class' => 'badge-in-progress'],
            'approved' => ['label' => 'Approved', 'class' => 'badge-approved'],
            'checked_in' => ['label' => 'Checked-in', 'class' => 'badge-checked-in'],
            'completed' => ['label' => 'Completed', 'class' => 'badge-completed'],
            'rejected' => ['label' => 'Rejected', 'class' => 'badge-rejected'],
            default => ['label' => $status, 'class' => 'badge-in-progress'],
        };
    };
@endphp

@section('content')
    {{-- 4 Kartu KPI Harian --}}
    <div class="kpi-grid">
        <div class="kpi-card is-primary">
            <div class="kpi-label">Booking hari ini</div>
            <div class="kpi-value">{{ $counts['total_today'] ?? 0 }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">In Progress</div>
            <div class="kpi-value">{{ $counts['in_progress'] ?? 0 }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Approved</div>
            <div class="kpi-value">{{ $counts['approved'] ?? 0 }}</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Checked-in</div>
            <div class="kpi-value">{{ $counts['checked_in'] ?? 0 }}</div>
        </div>
    </div>

    <div class="queue-grid">
        {{-- Panel Kiri: Tabel Antrean --}}
        <div class="card">
            <div class="queue-toolbar">
                <div class="filter-pills">
                    @php
                        $statuses = [
                            'In Progress' => 'In Progress',
                            'approved' => 'Approved',
                            'checked_in' => 'Checked-in',
                            'completed' => 'Completed',
                            'rejected' => 'Rejected',
                            'all' => 'Semua',
                        ];
                    @endphp
                    @foreach ($statuses as $key => $label)
                        <a href="{{ route('admin.bookings.index', ['status' => $key, 'search' => $search]) }}"
                           class="filter-pill {{ $statusFilter === $key ? 'active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('admin.bookings.index') }}" class="search-form">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nama / WA / hewan"
                           class="search-input">
                    <button type="submit" class="btn btn-primary btn-sm">Cari</button>
                </form>
            </div>

            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Kode / ID</th>
                            <th>Pemilik &amp; Hewan</th>
                            <th>Layanan</th>
                            <th>Jadwal</th>
                            <th>Status</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $item)
                            @php
                                $isSel = $selectedBooking && $selectedBooking->id === $item->id;
                                $itemCode = $formatBookingCode($item);
                                $itemChannel = $getChannel($item);
                                $statusMeta = $getStatusMeta($item->status);
                                $detailUrl = route('admin.bookings.index', ['status' => $statusFilter, 'search' => $search, 'selected' => $item->id]);
                            @endphp
                            <tr class="row-clickable {{ $isSel ? 'row-selected' : '' }}"
                                onclick="window.location='{{ $detailUrl }}'">
                                <td>
                                    <div class="booking-code">{{ $itemCode }}</div>
                                    <div class="booking-sub">#{{ $item->id }}</div>
                                </td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                                        <strong>{{ $item->user->name ?? '-' }}</strong>
                                        <span class="badge-channel {{ $itemChannel === 'Walk-in' ? 'badge-channel-walkin' : 'badge-channel-app' }}">
                                            {{ $itemChannel }}
                                        </span>
                                    </div>
                                    <div class="booking-sub">{{ $item->pet->name ?? '-' }} ({{ $item->pet->species ?? '-' }})</div>
                                </td>
                                <td>{{ $item->service->name ?? '-' }}</td>
                                <td>
                                    <div>{{ $item->start_date }}</div>
                                    @if ($item->time_slot)
                                        <div class="booking-sub">{{ str_replace(':', '.', substr((string) $item->time_slot, 0, 5)) }}</div>
                                    @elseif ($item->end_date && $item->end_date !== $item->start_date)
                                        <div class="booking-sub">s/d {{ $item->end_date }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-status {{ $statusMeta['class'] }}">{{ $statusMeta['label'] }}</span>
                                </td>
                                <td style="text-align:right;" onclick="event.stopPropagation();">
                                    <a href="{{ $detailUrl }}" class="btn btn-sm">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; color:var(--dusty-denim); padding:28px 14px;">
                                    Belum ada data booking pada filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap" style="margin-top:16px;">
                {{ $bookings->links() }}
            </div>
        </div>

        {{-- Panel Kanan: Detail Booking --}}
        <div class="card detail-panel" id="booking-detail-panel">
            @if ($selectedBooking)
                @php
                    $selCode = $formatBookingCode($selectedBooking);
                    $selChannel = $getChannel($selectedBooking);
                    $selStatus = $getStatusMeta($selectedBooking->status);
                    $petSpecies = $selectedBooking->pet->species ?? '-';
                    $petBreed = $selectedBooking->pet->breed ?? '';
                    $petAge = $selectedBooking->pet->age;
                    $petProfile = ($selectedBooking->pet->name ?? '-') . ' • ' . $petSpecies . ($petBreed ? ' ' . $petBreed : '') . ($petAge !== null ? ' • ' . $petAge . ' th' : '');
                @endphp

                <div class="detail-header-box">
                    <div>
                        <h2 class="detail-code-title">{{ $selCode }}</h2>
                        <div class="booking-sub">ID #{{ $selectedBooking->id }} &bull; Kanal {{ $selChannel }}</div>
                    </div>
                    <span class="badge-status {{ $selStatus['class'] }}">{{ $selStatus['label'] }}</span>
                </div>

                <div class="detail-list">
                    <div class="detail-row">
                        <span class="detail-key">Pemilik</span>
                        <span class="detail-val">{{ $selectedBooking->user->name ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-key">WhatsApp</span>
                        <span class="detail-val">{{ $selectedBooking->user->whatsapp_number ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-key">Profil Hewan</span>
                        <span class="detail-val">{{ $petProfile }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-key">Layanan</span>
                        <span class="detail-val">{{ $selectedBooking->service->name ?? '-' }}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-key">Tanggal</span>
                        <span class="detail-val">
                            {{ $selectedBooking->start_date }}{{ $selectedBooking->end_date && $selectedBooking->end_date !== $selectedBooking->start_date ? ' s/d ' . $selectedBooking->end_date : '' }}
                        </span>
                    </div>
                    @if ($selectedBooking->time_slot)
                        <div class="detail-row">
                            <span class="detail-key">Sesi Jam</span>
                            <span class="detail-val">{{ str_replace(':', '.', substr((string) $selectedBooking->time_slot, 0, 5)) }}</span>
                        </div>
                    @endif
                </div>

                <div class="detail-note-box">
                    <div class="detail-note-label">Kondisi / Catatan Alergi</div>
                    <div>{{ $selectedBooking->animal_condition_reason ?: 'Tidak ada catatan khusus.' }}</div>
                </div>

                @if ($selectedBooking->rejection_reason)
                    <div class="detail-note-box" style="background-color: var(--status-rejected-bg); color: var(--status-rejected-text); margin-top: 10px;">
                        <div class="detail-note-label" style="color: var(--status-rejected-text);">Alasan Penolakan</div>
                        <div>{{ $selectedBooking->rejection_reason }}</div>
                    </div>
                @endif

                @if ($selectedBooking->status === 'In Progress')
                    <div class="detail-actions">
                        <form method="POST" action="{{ route('admin.bookings.approve', $selectedBooking) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-primary">Setujui booking</button>
                        </form>
                        <button type="button"
                                class="btn btn-danger"
                                style="flex:1; min-width:140px;"
                                onclick="CarePetModal.open('modal-reject-booking')">
                            Tolak booking
                        </button>
                    </div>
                @elseif ($selectedBooking->status === 'approved')
                    <div class="detail-actions">
                        <button type="button"
                                class="btn btn-primary"
                                style="width:100%;"
                                onclick="CarePetModal.open('modal-checkin-booking')">
                            Check-in hewan
                        </button>
                    </div>
                @elseif ($selectedBooking->status === 'checked_in')
                    <div class="detail-actions">
                        <button type="button"
                                class="btn btn-primary"
                                style="width:100%;"
                                onclick="CarePetModal.open('modal-complete-booking')">
                            Selesai layanan
                        </button>
                    </div>
                @endif
            @else
                <h2 class="card-title">Detail booking</h2>
                <p class="card-sub" style="margin-top:8px;">Pilih salah satu baris booking pada tabel di sebelah kiri untuk meninjau detail dan melakukan verifikasi.</p>
            @endif
        </div>
    </div>
@endsection

@push('modals')
@if ($selectedBooking)
    @php $modalCode = $formatBookingCode($selectedBooking); @endphp

    {{-- Modal Tolak Booking --}}
    @if ($selectedBooking->status === 'In Progress')
        <div id="modal-reject-booking" class="modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modal-reject-title">
            <div class="modal-dialog">
                <div class="modal-header">
                    <h3 id="modal-reject-title" class="modal-title">Tolak booking</h3>
                    <button type="button" class="modal-close-btn" aria-label="Tutup" onclick="CarePetModal.close('modal-reject-booking')">&times;</button>
                </div>
                <form method="POST" action="{{ route('admin.bookings.reject', $selectedBooking) }}">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="modal-summary-box">
                            <strong>{{ $modalCode }}</strong> &bull; {{ $selectedBooking->user->name ?? '-' }} ({{ $selectedBooking->pet->name ?? '-' }})
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="rejection_reason_input" class="form-label">Alasan penolakan *</label>
                            <textarea id="rejection_reason_input"
                                      name="rejection_reason"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Tuliskan alasan penolakan yang jelas untuk pemilik hewan..."
                                      required>{{ old('rejection_reason') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" onclick="CarePetModal.close('modal-reject-booking')">Batal</button>
                        <button type="submit" class="btn btn-danger-solid">Konfirmasi tolak</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Check-in --}}
    @if ($selectedBooking->status === 'approved')
        <div id="modal-checkin-booking" class="modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modal-checkin-title">
            <div class="modal-dialog">
                <div class="modal-header">
                    <h3 id="modal-checkin-title" class="modal-title">Konfirmasi check-in</h3>
                    <button type="button" class="modal-close-btn" aria-label="Tutup" onclick="CarePetModal.close('modal-checkin-booking')">&times;</button>
                </div>
                <form method="POST" action="{{ route('admin.bookings.checkin', $selectedBooking) }}">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="modal-summary-box">
                            <strong>{{ $modalCode }}</strong> &bull; {{ $selectedBooking->user->name ?? '-' }} ({{ $selectedBooking->pet->name ?? '-' }})
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="checkin_note_input" class="form-label">Catatan kondisi fisik hewan saat tiba (opsional)</label>
                            <textarea id="checkin_note_input"
                                      name="admin_note"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Contoh: Hewan aktif, tidak ada luka atau kutu...">{{ old('admin_note') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" onclick="CarePetModal.close('modal-checkin-booking')">Batal</button>
                        <button type="submit" class="btn btn-primary">Konfirmasi check-in</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Selesai --}}
    @if ($selectedBooking->status === 'checked_in')
        <div id="modal-complete-booking" class="modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modal-complete-title">
            <div class="modal-dialog">
                <div class="modal-header">
                    <h3 id="modal-complete-title" class="modal-title">Selesaikan layanan</h3>
                    <button type="button" class="modal-close-btn" aria-label="Tutup" onclick="CarePetModal.close('modal-complete-booking')">&times;</button>
                </div>
                <form method="POST" action="{{ route('admin.bookings.complete', $selectedBooking) }}">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <div class="modal-summary-box">
                            <strong>{{ $modalCode }}</strong> &bull; {{ $selectedBooking->user->name ?? '-' }} ({{ $selectedBooking->pet->name ?? '-' }})
                        </div>
                        <div class="form-group" style="margin-bottom:0;">
                            <label for="complete_note_input" class="form-label">Catatan hasil akhir layanan (opsional)</label>
                            <textarea id="complete_note_input"
                                      name="admin_note"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Contoh: Grooming selesai, bulu bersih & rapi...">{{ old('admin_note') }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" onclick="CarePetModal.close('modal-complete-booking')">Batal</button>
                        <button type="submit" class="btn btn-primary">Selesaikan booking</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endif
@endpush

@push('scripts')
@if ($errors->has('rejection_reason'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        CarePetModal.open('modal-reject-booking');
    });
</script>
@endif
@endpush
