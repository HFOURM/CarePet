@extends('admin.layouts.app')

@section('title', 'Layanan & Kuota - CarePet Admin')
@section('breadcrumb', 'Layanan & kuota')
@section('page_title', 'Layanan & kuota')
@section('page_desc', 'Atur layanan, slot grooming per jam, kapasitas kandang per malam, dan histori operasional.')

@push('styles')
<style>
    .tab-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 22px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--divider-color);
    }

    .tab-left {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .tab-btn {
        padding: 8px 18px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background-color: var(--pure-white);
        color: var(--ink-black);
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        transition: all 0.15s ease;
    }

    .tab-btn:hover {
        background-color: var(--surface-subtle);
        border-color: var(--dusk-blue);
    }

    .tab-btn.active {
        background-color: var(--dusk-blue);
        border-color: var(--dusk-blue);
        color: var(--pure-white);
    }

    .night-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 12px;
        margin-bottom: 16px;
    }

    .night-row {
        background-color: var(--surface-subtle);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        padding: 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 13px;
    }

    .night-date {
        font-weight: 700;
        color: var(--ink-black);
    }

    .night-stat {
        color: var(--dusk-blue);
        font-weight: 600;
    }

    .bottom-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        gap: 12px;
        flex-wrap: wrap;
    }

    .boarding-capacity-actions {
        margin-top: 0;
    }

    @media (max-width: 991px) {
        .tab-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .tab-left {
            flex-wrap: nowrap;
            overflow-x: auto;
            padding-bottom: 4px;
            -webkit-overflow-scrolling: touch;
        }
        .tab-btn {
            flex-shrink: 0;
            white-space: nowrap;
        }
        .tab-bar > .btn {
            width: 100%;
        }
        .bottom-actions .btn {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
    @php
        $groomingTab = $services->firstWhere('type', 'grooming');
        $boardingTab = $services->firstWhere('type', 'boarding');
        $isBoardingActive = (! $isHistoryTab) && $activeService && $activeService->type === 'boarding';
        $hasBoardingBookings = ((int) ($boardingSummary['used_1'] ?? 0) > 0) || ((int) ($boardingSummary['used_2'] ?? 0) > 0);
    @endphp

    <div class="card">
        <div class="tab-bar">
            <div class="tab-left">
                @if ($groomingTab)
                    <a href="{{ route('admin.services.quotas', ['service_id' => $groomingTab->id]) }}"
                       class="tab-btn {{ (! $isHistoryTab) && $activeService && $activeService->id === $groomingTab->id ? 'active' : '' }}">
                        Grooming
                    </a>
                @endif
                @if ($boardingTab)
                    <a href="{{ route('admin.services.quotas', ['service_id' => $boardingTab->id]) }}"
                       class="tab-btn {{ (! $isHistoryTab) && $activeService && $activeService->id === $boardingTab->id ? 'active' : '' }}">
                        Penitipan
                    </a>
                @endif
                @foreach ($services as $svc)
                    @if (! in_array($svc->type, ['grooming', 'boarding'], true))
                        <a href="{{ route('admin.services.quotas', ['service_id' => $svc->id]) }}"
                           class="tab-btn {{ (! $isHistoryTab) && $activeService && $activeService->id === $svc->id ? 'active' : '' }}">
                            {{ $svc->name }}
                        </a>
                    @endif
                @endforeach
                <a href="{{ route('admin.services.quotas', ['tab' => 'history']) }}"
                   class="tab-btn {{ $isHistoryTab ? 'active' : '' }}">
                    Histori
                </a>
            </div>

            @if (! $isHistoryTab)
                <button type="button" class="btn btn-primary btn-sm" onclick="CarePetModal.open('modal-add-service')">
                    + Tambah layanan
                </button>
            @endif
        </div>

        @if ($isHistoryTab)
            {{-- Tab Histori --}}
            <div>
                <div class="card-header" style="margin-bottom:12px;">
                    <div>
                        <h2 class="card-title">Riwayat booking selesai &amp; ditolak</h2>
                        <p class="card-sub">Daftar 25 transaksi terakhir yang telah diselesaikan atau ditolak.</p>
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemilik &amp; Hewan</th>
                                <th>Layanan &amp; Jadwal</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                                <th>Diperbarui</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($historyBookings as $hb)
                                <tr>
                                    <td><strong>#{{ $hb->id }}</strong></td>
                                    <td>
                                        <div><strong>{{ $hb->user->name ?? '-' }}</strong></div>
                                        <div style="font-size:12px; color:var(--dusty-denim);">{{ $hb->pet->name ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $hb->service->name ?? '-' }}</div>
                                        <div style="font-size:12px; color:var(--dusty-denim);">
                                            {{ $hb->start_date }}{{ $hb->time_slot ? ' • ' . str_replace(':', '.', substr((string) $hb->time_slot, 0, 5)) : '' }}
                                        </div>
                                    </td>
                                    <td>
                                        @if ($hb->status === 'completed')
                                            <span class="badge-status badge-completed">Completed</span>
                                        @else
                                            <span class="badge-status badge-rejected">Rejected</span>
                                        @endif
                                    </td>
                                    <td style="max-width:280px;">{{ $hb->rejection_reason ?: ($hb->animal_condition_reason ?: '-') }}</td>
                                    <td style="color:var(--dusty-denim); white-space:nowrap; font-size:12px;">
                                        {{ optional($hb->updated_at)->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align:center; color:var(--dusty-denim); padding:24px;">
                                        Belum ada riwayat booking selesai atau ditolak.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="section-divider">
                <div class="card-header" style="margin-bottom:12px;">
                    <div>
                        <h2 class="card-title">Jejak perubahan sesi jam &amp; kapasitas</h2>
                        <p class="card-sub">Audit pembaruan terakhir pada kuota sesi jam dan kapasitas layanan.</p>
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Jenis catatan</th>
                                <th>Layanan</th>
                                <th>Detail</th>
                                <th>Terakhir diubah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($serviceUpdates as $su)
                                <tr>
                                    <td>Kapasitas layanan</td>
                                    <td><strong>{{ $su->name }}</strong></td>
                                    <td>Kapasitas maksimal: {{ $su->max_capacity }}</td>
                                    <td style="color:var(--dusty-denim); white-space:nowrap; font-size:12px;">
                                        {{ optional($su->updated_at)->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                            @forelse ($slotUpdates as $sl)
                                <tr>
                                    <td>Sesi jam</td>
                                    <td>{{ $sl->service->name ?? 'Grooming' }}</td>
                                    <td>
                                        @if ($sl->is_replaced_marker)
                                            Tanggal {{ $sl->date }} &bull; Jam {{ str_replace(':', '.', $sl->replaced_old_time) }} diganti menjadi {{ str_replace(':', '.', $sl->replaced_new_time) }}
                                        @else
                                            Tanggal {{ $sl->date }} &bull; Jam {{ $sl->time_slot ? str_replace(':', '.', substr((string) $sl->time_slot, 0, 5)) : '-' }} &bull; Sisa kuota: {{ $sl->remaining_quota }}
                                        @endif
                                    </td>
                                    <td style="color:var(--dusty-denim); white-space:nowrap; font-size:12px;">
                                        {{ optional($sl->updated_at)->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align:center; color:var(--dusty-denim); padding:20px;">
                                        Belum ada perubahan sesi jam tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @elseif ($activeService)
            {{-- Tab Grooming / Penitipan / Layanan Lainnya --}}
            <form method="POST" action="{{ route('admin.services.update', $activeService) }}" id="service-update-form">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label for="service-name-input" class="form-label">Nama layanan</label>
                        <input id="service-name-input"
                               type="text"
                               name="name"
                               value="{{ old('name', $activeService->name) }}"
                               class="form-control"
                               required>
                    </div>
                    <div class="form-group">
                        <label for="service-status-input" class="form-label">Status layanan</label>
                        <input id="service-status-input"
                               type="text"
                               value="Aktif"
                               readonly
                               class="form-control">
                    </div>
                </div>

                <div class="form-group" style="margin-bottom:0;">
                    <label for="service-desc-input" class="form-label">Deskripsi</label>
                    <textarea id="service-desc-input"
                              name="description"
                              rows="2"
                              class="form-control"
                              required>{{ old('description', $activeService->description) }}</textarea>
                </div>

                @if ($isBoardingActive)
                    <div class="section-divider">
                        <div class="card-header" style="margin-bottom:14px;">
                            <div>
                                <h2 class="card-title">Kapasitas penitipan</h2>
                                <p class="card-sub">Kandang tersedia per malam (berlaku untuk penitipan 1 malam maupun beberapa malam).</p>
                            </div>
                        </div>

                        <div class="form-group" style="max-width: 420px;">
                            <label for="boarding-max-cap" class="form-label">Kapasitas maksimal kandang</label>
                            <input id="boarding-max-cap"
                                   type="number"
                                   name="max_capacity"
                                   min="1"
                                   max="500"
                                   step="1"
                                   value="{{ old('max_capacity', $boardingSummary['capacity']) }}"
                                   class="form-control"
                                   required>
                        </div>

                        @if ($hasBoardingBookings)
                            <div class="night-list">
                                @if ((int) ($boardingSummary['used_1'] ?? 0) > 0)
                                    <div class="night-row">
                                        <span class="night-date">{{ $boardingSummary['date_1_label'] }}</span>
                                        <span class="night-stat">{{ $boardingSummary['used_1'] }} terpakai / {{ $boardingSummary['rem_1'] }} sisa</span>
                                    </div>
                                @endif

                                @if ((int) ($boardingSummary['used_2'] ?? 0) > 0)
                                    <div class="night-row">
                                        <span class="night-date">{{ $boardingSummary['date_2_label'] }}</span>
                                        <span class="night-stat">{{ $boardingSummary['used_2'] }} terpakai / {{ $boardingSummary['rem_2'] }} sisa</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="bottom-actions boarding-capacity-actions">
                            <span></span>
                            <button type="submit" class="btn btn-primary">Simpan kapasitas</button>
                        </div>
                    </div>
                @else
                    <input type="hidden" name="max_capacity" value="{{ old('max_capacity', $activeService->max_capacity) }}">

                    <div class="section-divider">
                        <div class="card-header" style="margin-bottom:14px;">
                            <div>
                                <h2 class="card-title">Kuota per sesi</h2>
                                <p class="card-sub">Tanggal aktif: {{ \Carbon\Carbon::parse($selectedDate, 'Asia/Jakarta')->translatedFormat('d F Y') }}</p>
                            </div>
                            <button type="button" class="btn btn-secondary btn-sm" onclick="openAddSlotModal()">
                                + Tambah sesi jam
                            </button>
                        </div>

                        <div class="table-wrap">
                            <table class="admin-table">
                                <thead>
                                    <tr>
                                        <th>Jam sesi</th>
                                        <th>Kapasitas</th>
                                        <th>Terpakai</th>
                                        <th>Sisa</th>
                                        <th style="text-align:right;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($sessionRows as $row)
                                        <tr>
                                            <td><strong>{{ str_replace(':', '.', $row['time_slot']) }}</strong></td>
                                            <td>{{ $row['capacity'] }}</td>
                                            <td>{{ $row['used'] }}</td>
                                            <td>
                                                <span class="badge-status {{ $row['remaining'] > 0 ? 'badge-approved' : 'badge-rejected' }}">
                                                    {{ $row['remaining'] }} slot
                                                </span>
                                            </td>
                                            <td style="text-align:right;">
                                                <button type="button"
                                                        class="btn btn-sm"
                                                        onclick="openEditSlotModal('{{ $row['time_slot'] }}', {{ (int) $row['remaining'] }})">
                                                    Edit
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" style="text-align:center; color:var(--dusty-denim); padding:24px;">
                                                Belum ada sesi jam tercatat untuk hari ini.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="bottom-actions">
                            <span></span>
                            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
                        </div>
                    </div>
                @endif
            </form>
        @endif
    </div>
@endsection

@push('modals')
@if (! $isHistoryTab)
    {{-- Modal Tambah Layanan Baru --}}
    <div id="modal-add-service" class="modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modal-add-service-title">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 id="modal-add-service-title" class="modal-title">Tambah layanan baru</h3>
                <button type="button" class="modal-close-btn" aria-label="Tutup" onclick="CarePetModal.close('modal-add-service')">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.services.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="new-svc-name" class="form-label">Nama layanan *</label>
                        <input id="new-svc-name"
                               type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control"
                               placeholder="Contoh: Grooming Kutu & Jamur"
                               required>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="new-svc-type" class="form-label">Tipe layanan *</label>
                            <select id="new-svc-type" name="type" class="form-control">
                                <option value="grooming" {{ old('type') === 'grooming' ? 'selected' : '' }}>grooming</option>
                                <option value="boarding" {{ old('type') === 'boarding' ? 'selected' : '' }}>boarding</option>
                                <option value="combo" {{ old('type') === 'combo' ? 'selected' : '' }}>combo</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="new-svc-cap" class="form-label">Kapasitas maksimal *</label>
                            <input id="new-svc-cap"
                                   type="number"
                                   name="max_capacity"
                                   min="1"
                                   max="500"
                                   value="{{ old('max_capacity', 3) }}"
                                   class="form-control"
                                   required>
                        </div>
                    </div>
                    <div class="form-group" style="margin-bottom:0;">
                        <label for="new-svc-desc" class="form-label">Deskripsi *</label>
                        <textarea id="new-svc-desc"
                                  name="description"
                                  rows="3"
                                  class="form-control"
                                  placeholder="Jelaskan cakupan layanan..."
                                  required>{{ old('description') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="CarePetModal.close('modal-add-service')">Tutup</button>
                    <button type="submit" class="btn btn-primary">Tambah layanan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Tambah / Edit Sesi Jam --}}
    @if ($activeService && ! $isBoardingActive)
        <div id="modal-slot-upsert" class="modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modal-slot-title">
            <div class="modal-dialog">
                <div class="modal-header">
                    <h3 id="modal-slot-title" class="modal-title">Tambah sesi jam</h3>
                    <button type="button" class="modal-close-btn" aria-label="Tutup" onclick="CarePetModal.close('modal-slot-upsert')">&times;</button>
                </div>
                <form method="POST" action="{{ route('admin.slots.upsert') }}">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $activeService->id }}">
                    <input type="hidden" name="original_time_slot" id="slot-original-time" value="{{ old('original_time_slot') }}">

                    <div class="modal-body">
                        <div class="form-group">
                            <label for="slot-date-input" class="form-label">Tanggal *</label>
                            <input id="slot-date-input"
                                   type="date"
                                   name="date"
                                   value="{{ old('date', $selectedDate) }}"
                                   class="form-control"
                                   required>
                        </div>
                        <div class="form-row" style="margin-bottom:0;">
                            <div class="form-group" style="margin-bottom:0;">
                                <label for="slot-time-input" class="form-label">Jam sesi (HH:MM) *</label>
                                <input id="slot-time-input"
                                       type="text"
                                       name="time_slot"
                                       value="{{ old('time_slot') }}"
                                       placeholder="17:00"
                                       class="form-control"
                                       required>
                            </div>
                            <div class="form-group" style="margin-bottom:0;">
                                <label for="slot-quota-input" class="form-label">Kapasitas kuota *</label>
                                <input id="slot-quota-input"
                                       type="number"
                                       name="remaining_quota"
                                       min="0"
                                       max="{{ $activeService->max_capacity }}"
                                       value="{{ old('remaining_quota', $activeService->max_capacity) }}"
                                       class="form-control"
                                       required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn" onclick="CarePetModal.close('modal-slot-upsert')">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan sesi</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endif
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const capacityInput = document.getElementById('boarding-max-cap');
    if (!capacityInput) {
        return;
    }

    const sanitizeCapacity = function () {
        capacityInput.value = capacityInput.value.replace(/\D/g, '').replace(/^0+/, '');
        capacityInput.setCustomValidity('');
    };

    capacityInput.addEventListener('keydown', function (event) {
        if (['-', '+', 'e', 'E', '.', ','].includes(event.key)) {
            event.preventDefault();
        }
    });

    capacityInput.addEventListener('input', sanitizeCapacity);

    capacityInput.addEventListener('paste', function (event) {
        event.preventDefault();
        capacityInput.value = event.clipboardData.getData('text').replace(/\D/g, '').replace(/^0+/, '');
        sanitizeCapacity();
    });

    capacityInput.addEventListener('blur', function () {
        sanitizeCapacity();
        if (!capacityInput.value || Number(capacityInput.value) < 1) {
            capacityInput.value = capacityInput.min || '1';
        }
    });

    capacityInput.form.addEventListener('submit', function (event) {
        const capacity = Number(capacityInput.value);
        if (!capacityInput.value || !Number.isInteger(capacity) || capacity < 1) {
            event.preventDefault();
            capacityInput.setCustomValidity('Masukkan kapasitas minimal 1.');
            capacityInput.reportValidity();
        }
    });
});

function openAddSlotModal() {
    document.getElementById('modal-slot-title').textContent = 'Tambah sesi jam';
    document.getElementById('slot-original-time').value = '';
    document.getElementById('slot-date-input').value = '{{ $selectedDate }}';
    document.getElementById('slot-time-input').value = '';
    document.getElementById('slot-quota-input').value = '{{ (int) ($activeService->max_capacity ?? 3) }}';
    CarePetModal.open('modal-slot-upsert');
}

function openEditSlotModal(timeSlot, remainingQuota) {
    document.getElementById('modal-slot-title').textContent = 'Edit sesi jam (' + timeSlot.replace(':', '.') + ')';
    document.getElementById('slot-original-time').value = timeSlot;
    document.getElementById('slot-date-input').value = '{{ $selectedDate }}';
    document.getElementById('slot-time-input').value = timeSlot;
    document.getElementById('slot-quota-input').value = remainingQuota;
    CarePetModal.open('modal-slot-upsert');
}

@if ($errors->hasAny(['time_slot', 'remaining_quota', 'date']) && ! $isHistoryTab && $activeService && ! $isBoardingActive)
document.addEventListener('DOMContentLoaded', function () {
    CarePetModal.open('modal-slot-upsert');
});
@elseif ($errors->has('type') && ! $isHistoryTab)
document.addEventListener('DOMContentLoaded', function () {
    CarePetModal.open('modal-add-service');
});
@endif
</script>
@endpush
