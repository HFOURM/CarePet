<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan & Kuota - CarePet Admin</title>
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
        .content { padding: 24px 28px; max-width: 1100px; width: 100%; }
        .page-title { font-size: 22px; font-weight: 700; margin: 0 0 4px; }
        .page-desc { font-size: 12px; color: #6b7280; margin: 0 0 20px; }

        .card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 24px; margin-bottom: 16px; }
        .card-title { font-size: 15px; font-weight: 700; margin: 0 0 4px; }
        .card-sub { font-size: 12px; color: #6b7280; margin: 0 0 16px; }
        .section-divider { margin-top: 22px; padding-top: 20px; border-top: 1px solid #e5e7eb; }

        .tab-bar { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 22px; }
        .tab-left { display: flex; gap: 8px; flex-wrap: wrap; }
        .tab-btn { padding: 8px 18px; border-radius: 6px; border: 1px solid #d1d5db; background: #ffffff; color: #1f2937; font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; display: inline-block; }
        .tab-btn.active { background: #1f2937; border-color: #1f2937; color: #ffffff; }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
        input[type="text"], input[type="date"], input[type="number"], select, textarea {
            width: 100%; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; font-family: inherit; background: #fff;
        }
        input.readonly-field { background: #ffffff; color: #111827; }

        .session-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-top: 10px; }
        .session-table th { text-align: left; font-size: 11px; color: #6b7280; font-weight: 600; background: #f3f4f6; padding: 10px 14px; }
        .session-table td { padding: 12px 14px; border-bottom: 1px solid #f3f4f6; }
        .session-table tr:nth-child(even) td { background: #fafafa; }

        .history-table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 8px; }
        .history-table th { text-align: left; font-size: 11px; color: #6b7280; font-weight: 600; background: #f3f4f6; padding: 9px 12px; }
        .history-table td { padding: 10px 12px; border-bottom: 1px solid #f3f4f6; vertical-align: top; }
        .badge-done { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #dcfce7; color: #166534; }
        .badge-reject { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #fee2e2; color: #991b1b; }

        .night-list { margin-bottom: 14px; }
        .night-row { background: #f3f4f6; border-radius: 6px; padding: 12px 16px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; }
        .night-date { font-weight: 700; color: #111827; }
        .night-stat { color: #4b5563; }

        .bottom-actions { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; gap: 12px; flex-wrap: wrap; }
        .link-add-slot { background: none; border: none; padding: 0; font-size: 12px; font-weight: 700; color: #111827; cursor: pointer; }
        .link-add-slot:hover { text-decoration: underline; }

        .btn { padding: 9px 18px; border-radius: 6px; border: 1px solid #1f2937; background: #1f2937; color: #ffffff; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-outline { background: #ffffff; color: #1f2937; border-color: #d1d5db; }
        .btn-sm { padding: 6px 12px; font-size: 11px; }

        .info-list { margin-top: 16px; display: grid; gap: 10px; }
        .info-box { background: #f3f4f6; border-radius: 6px; padding: 12px 14px; font-size: 11px; color: #4b5563; line-height: 1.5; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }

        @media (max-width: 960px) {
            .form-row { grid-template-columns: 1fr; }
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
            <a href="{{ route('admin.bookings.manual.create') }}" class="nav-link">Booking manual</a>
            <a href="{{ route('admin.services.quotas') }}" class="nav-link active">Layanan &amp; kuota</a>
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
            <div>Operasional / Layanan &amp; kuota</div>
            <div>Admin</div>
        </header>

        <main class="content">
            <h1 class="page-title">Layanan &amp; kuota</h1>
            <p class="page-desc">Atur layanan, slot grooming per jam, dan kapasitas kandang per malam.</p>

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
                        <button type="button" class="tab-btn" onclick="toggleAddServiceCard()">+ Tambah layanan</button>
                    @endif
                </div>

                @if ($isHistoryTab)
                    <div>
                        <div class="card-title" style="margin-bottom: 12px;">Riwayat booking selesai &amp; ditolak</div>

                        <table class="history-table">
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
                                        <td>#{{ $hb->id }}</td>
                                        <td>
                                            <div><strong>{{ $hb->user->name ?? '-' }}</strong></div>
                                            <div style="color:#6b7280;">{{ $hb->pet->name ?? '-' }}</div>
                                        </td>
                                        <td>
                                            <div>{{ $hb->service->name ?? '-' }}</div>
                                            <div style="color:#6b7280;">
                                                {{ $hb->start_date }}{{ $hb->time_slot ? ' • ' . str_replace(':', '.', $hb->time_slot) : '' }}
                                            </div>
                                        </td>
                                        <td>
                                            @if ($hb->status === 'completed')
                                                <span class="badge-done">Completed</span>
                                            @else
                                                <span class="badge-reject">Rejected</span>
                                            @endif
                                        </td>
                                        <td>{{ $hb->rejection_reason ?: ($hb->animal_condition_reason ?: '-') }}</td>
                                        <td style="color:#6b7280; white-space:nowrap;">
                                            {{ optional($hb->updated_at)->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align:center; color:#6b7280; padding:16px;">Belum ada riwayat booking selesai atau ditolak.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="section-divider">
                        <div class="card-title">Jejak perubahan sesi jam &amp; kapasitas</div>
                        <p class="card-sub">Waktu pembaruan terakhir pada kuota sesi jam dan kapasitas layanan.</p>

                        <table class="history-table">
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
                                        <td style="color:#6b7280; white-space:nowrap;">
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
                                                Tanggal {{ $sl->date }} &bull; Jam {{ $sl->time_slot ? str_replace(':', '.', $sl->time_slot) : '-' }} &bull; Sisa kuota: {{ $sl->remaining_quota }}
                                            @endif
                                        </td>
                                        <td style="color:#6b7280; white-space:nowrap;">
                                            {{ optional($sl->updated_at)->timezone('Asia/Jakarta')->format('d M Y H:i') ?? '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="text-align:center; color:#6b7280; padding:14px;">Belum ada perubahan sesi jam tercatat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @elseif ($activeService)
                    <form method="POST" action="{{ route('admin.services.update', $activeService) }}" id="service-update-form">
                        @csrf
                        @method('PUT')

                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama layanan</label>
                                <input type="text" name="name" value="{{ old('name', $activeService->name) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Status layanan</label>
                                <input type="text" value="Aktif" readonly class="readonly-field">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" rows="2" required>{{ old('description', $activeService->description) }}</textarea>
                        </div>

                        @if ($isBoardingActive)
                            <div class="section-divider">
                                <div class="card-title">Kapasitas penitipan</div>
                                <p class="card-sub">Kandang tersedia per malam (berlaku untuk penitipan 1 malam maupun beberapa malam).</p>

                                <div class="form-group" style="max-width: 480px;">
                                    <label>Kapasitas maksimal kandang</label>
                                    <input type="number" name="max_capacity" min="1" max="500" value="{{ old('max_capacity', $boardingSummary['capacity']) }}" required>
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

                                <div class="info-list">
                                    <div class="info-box">Kapasitas tidak boleh lebih kecil dari jumlah booking aktif, termasuk pengajuan In Progress. Perubahan yang tidak valid ditolak.</div>
                                    <div class="info-box">Penitipan diperiksa untuk setiap malam. Booking gabungan hanya berhasil jika slot grooming dan seluruh malam tersedia.</div>
                                </div>

                                <div class="bottom-actions">
                                    <span></span>
                                    <button type="submit" class="btn">Simpan kapasitas</button>
                                </div>
                            </div>
                        @else
                            <input type="hidden" name="max_capacity" value="{{ old('max_capacity', $activeService->max_capacity) }}">

                            <div class="section-divider">
                                <div class="card-title" style="margin-bottom: 10px;">Kuota per sesi</div>

                                <table class="session-table">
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
                                                <td>{{ str_replace(':', '.', $row['time_slot']) }}</td>
                                                <td><strong>{{ $row['capacity'] }}</strong></td>
                                                <td>{{ $row['used'] }}</td>
                                                <td>{{ $row['remaining'] }}</td>
                                                <td style="text-align:right;">
                                                    <button
                                                        type="button"
                                                        class="btn btn-outline btn-sm"
                                                        onclick="openEditSlot('{{ $row['time_slot'] }}', {{ (int) $row['remaining'] }})"
                                                    >
                                                        Edit
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" style="text-align:center; color:#6b7280; padding:16px;">Belum ada sesi jam tercatat untuk hari ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                                <div class="bottom-actions">
                                    <button type="button" class="link-add-slot" onclick="openAddSlot()">+ Tambah sesi jam</button>
                                    <button type="submit" class="btn">Simpan perubahan</button>
                                </div>
                            </div>
                        @endif
                    </form>

                    @if (! $isBoardingActive)
                        <form method="POST" action="{{ route('admin.slots.upsert') }}" id="slot-form" style="display:none; margin-top:16px; padding-top:16px; border-top:1px solid #e5e7eb;">
                            @csrf
                            <input type="hidden" name="service_id" value="{{ $activeService->id }}">
                            <input type="hidden" name="date" value="{{ $selectedDate }}">
                            <input type="hidden" name="original_time_slot" id="slot-original-time" value="">

                            <div id="slot-form-heading" class="card-title" style="margin-bottom:12px;">Tambah sesi jam</div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Jam sesi (format HH:MM, contoh: 17:00)</label>
                                    <input type="text" name="time_slot" id="slot-time-input" placeholder="17:00" required>
                                </div>
                                <div class="form-group">
                                    <label>Sisa kuota sesi</label>
                                    <input type="number" name="remaining_quota" id="slot-quota-input" min="0" max="{{ $activeService->max_capacity }}" value="{{ $activeService->max_capacity }}" required>
                                </div>
                            </div>
                            <div style="display:flex; justify-content:flex-end; gap:8px;">
                                <button type="button" class="btn btn-outline btn-sm" onclick="hideSlotForm()">Batal</button>
                                <button type="submit" class="btn btn-sm">Simpan sesi jam</button>
                            </div>
                        </form>
                    @endif
                @endif
            </div>

            @if (! $isHistoryTab)
                <div class="card" id="add-service-card" style="display:none;">
                    <div class="card-title">+ Tambah layanan baru</div>
                    <p class="card-sub">Tambahkan layanan tambahan ke sistem CarePet.</p>
                    <form method="POST" action="{{ route('admin.services.store') }}">
                        @csrf
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nama layanan</label>
                                <input type="text" name="name" placeholder="" required>
                            </div>
                            <div class="form-group">
                                <label>Tipe layanan</label>
                                <select name="type">
                                    <option value="grooming">grooming</option>
                                    <option value="boarding">boarding</option>
                                    <option value="combo">combo</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Kapasitas maksimal</label>
                                <input type="number" name="max_capacity" min="1" max="500" value="3" required>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi</label>
                                <input type="text" name="description" placeholder="" required>
                            </div>
                        </div>
                        <div style="display:flex; justify-content:flex-end; gap:8px;">
                            <button type="button" class="btn btn-outline" onclick="toggleAddServiceCard()">Tutup</button>
                            <button type="submit" class="btn">Tambah layanan</button>
                        </div>
                    </form>
                </div>
            @endif
        </main>
    </div>
</div>

<script>
function openAddSlot() {
    const form = document.getElementById('slot-form');
    if (!form) return;
    document.getElementById('slot-form-heading').textContent = 'Tambah sesi jam';
    document.getElementById('slot-original-time').value = '';
    document.getElementById('slot-time-input').value = '';
    document.getElementById('slot-quota-input').value = '{{ (int) ($activeService->max_capacity ?? 3) }}';
    form.style.display = 'block';
    document.getElementById('slot-time-input').focus();
}

function openEditSlot(timeSlot, remainingQuota) {
    const form = document.getElementById('slot-form');
    if (!form) return;
    document.getElementById('slot-form-heading').textContent = 'Edit sesi jam (' + timeSlot.replace(':', '.') + ')';
    document.getElementById('slot-original-time').value = timeSlot;
    document.getElementById('slot-time-input').value = timeSlot;
    document.getElementById('slot-quota-input').value = remainingQuota;
    form.style.display = 'block';
    document.getElementById('slot-time-input').focus();
}

function hideSlotForm() {
    const form = document.getElementById('slot-form');
    if (form) form.style.display = 'none';
}

function toggleAddServiceCard() {
    const el = document.getElementById('add-service-card');
    if (!el) return;
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}
</script>
</body>
</html>