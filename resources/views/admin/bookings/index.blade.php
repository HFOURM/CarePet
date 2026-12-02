<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antrean Booking - CarePet Admin</title>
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
        .content { padding: 24px 28px; max-width: 1280px; width: 100%; }
        .page-title { font-size: 22px; font-weight: 700; margin: 0 0 4px; }
        .page-desc { font-size: 12px; color: #6b7280; margin: 0 0 18px; }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 18px; }
        .stat-card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 14px 16px; }
        .stat-label { font-size: 11px; color: #6b7280; margin-bottom: 6px; }
        .stat-value { font-size: 20px; font-weight: 700; color: #111827; }

        .main-grid { display: grid; grid-template-columns: 1.35fr 1fr; gap: 16px; align-items: start; }
        .card { background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; padding: 18px; }

        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
        .filter-pills { display: flex; gap: 6px; flex-wrap: wrap; }
        .pill { padding: 6px 12px; border-radius: 6px; border: 1px solid #d1d5db; background: #ffffff; color: #374151; font-size: 12px; text-decoration: none; font-weight: 600; }
        .pill.active { background: #1f2937; border-color: #1f2937; color: #ffffff; }

        .search-box { display: flex; gap: 6px; }
        input[type="text"], textarea { width: 100%; padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 13px; font-family: inherit; }

        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th { text-align: left; padding: 9px 10px; background: #f9fafb; color: #6b7280; font-size: 11px; border-bottom: 1px solid #e5e7eb; }
        td { padding: 10px; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
        tr.row-clickable { cursor: pointer; }
        tr.row-clickable:hover td { background: #f9fafb; }
        tr.row-selected td { background: #f3f4f6; }

        .badge { display: inline-block; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background: #e5e7eb; color: #1f2937; }
        .detail-title { font-size: 15px; font-weight: 700; margin: 0 0 12px; }
        .detail-row { display: flex; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid #f3f4f6; font-size: 12px; gap: 10px; }
        .detail-key { color: #6b7280; }
        .detail-val { font-weight: 600; color: #111827; text-align: right; }

        .btn { padding: 7px 13px; border-radius: 6px; border: 1px solid #d1d5db; background: #ffffff; color: #111827; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #1f2937; border-color: #1f2937; color: #ffffff; }
        .btn-danger { background: #ffffff; border-color: #dc2626; color: #dc2626; }
        .action-group { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 14px; }

        .alert-ok { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; font-size: 13px; }

        @media (max-width: 980px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .main-grid { grid-template-columns: 1fr; }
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
            <a href="{{ route('admin.bookings.index') }}" class="nav-link active">Antrean booking</a>
            <a href="{{ route('admin.bookings.manual.create') }}" class="nav-link">Booking manual</a>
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
            <div>Operasional / Antrean booking</div>
            <div>Admin</div>
        </header>

        <main class="content">
            <h1 class="page-title">Antrean booking</h1>
            <p class="page-desc">Kelola pengajuan booking masuk, persetujuan, check-in, dan penyelesaian layanan.</p>

            @if (session('success'))
                <div class="alert-ok">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert-err">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert-err">{{ $errors->first() }}</div>
            @endif

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Masuk hari ini</div>
                    <div class="stat-value">{{ $counts['total_today'] ?? 0 }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">In Progress</div>
                    <div class="stat-value">{{ $counts['in_progress'] ?? 0 }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Approved</div>
                    <div class="stat-value">{{ $counts['approved'] ?? 0 }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Checked-in</div>
                    <div class="stat-value">{{ $counts['checked_in'] ?? 0 }}</div>
                </div>
            </div>

            <div class="main-grid">
                <div class="card">
                    <div class="toolbar">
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
                                   class="pill {{ $statusFilter === $key ? 'active' : '' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>

                        <form method="GET" action="{{ route('admin.bookings.index') }}" class="search-box">
                            <input type="hidden" name="status" value="{{ $statusFilter }}">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / WA / hewan">
                            <button type="submit" class="btn">Cari</button>
                        </form>
                    </div>

                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pemilik &amp; Hewan</th>
                                <th>Layanan</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $item)
                                @php $isSel = $selectedBooking && $selectedBooking->id === $item->id; @endphp
                                <tr class="row-clickable {{ $isSel ? 'row-selected' : '' }}"
                                    onclick="window.location='{{ route('admin.bookings.index', ['status' => $statusFilter, 'search' => $search, 'selected' => $item->id]) }}'">
                                    <td>#{{ $item->id }}</td>
                                    <td>
                                        <div><strong>{{ $item->user->name ?? '-' }}</strong></div>
                                        <div style="color:#6b7280;">{{ $item->pet->name ?? '-' }} ({{ $item->pet->species ?? '-' }})</div>
                                    </td>
                                    <td>{{ $item->service->name ?? '-' }}</td>
                                    <td>
                                        <div>{{ $item->start_date }}</div>
                                        @if ($item->time_slot)
                                            <div style="color:#6b7280;">{{ $item->time_slot }}</div>
                                        @endif
                                    </td>
                                    <td><span class="badge">{{ $item->status }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align:center; color:#6b7280; padding:18px;">Belum ada data booking pada filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div style="margin-top:12px;">
                        {{ $bookings->links() }}
                    </div>
                </div>

                <div class="card">
                    <div class="detail-title">Detail booking</div>

                    @if ($selectedBooking)
                        <div class="detail-row">
                            <span class="detail-key">ID Booking</span>
                            <span class="detail-val">#{{ $selectedBooking->id }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-key">Status</span>
                            <span class="detail-val"><span class="badge">{{ $selectedBooking->status }}</span></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-key">Pemilik</span>
                            <span class="detail-val">{{ $selectedBooking->user->name ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-key">WhatsApp</span>
                            <span class="detail-val">{{ $selectedBooking->user->whatsapp_number ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-key">Hewan</span>
                            <span class="detail-val">{{ $selectedBooking->pet->name ?? '-' }} &bull; {{ $selectedBooking->pet->species ?? '-' }} ({{ $selectedBooking->pet->breed ?? '-' }})</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-key">Layanan</span>
                            <span class="detail-val">{{ $selectedBooking->service->name ?? '-' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-key">Tanggal</span>
                            <span class="detail-val">{{ $selectedBooking->start_date }}{{ $selectedBooking->end_date && $selectedBooking->end_date !== $selectedBooking->start_date ? ' s/d ' . $selectedBooking->end_date : '' }}</span>
                        </div>
                        @if ($selectedBooking->time_slot)
                            <div class="detail-row">
                                <span class="detail-key">Sesi jam</span>
                                <span class="detail-val">{{ $selectedBooking->time_slot }}</span>
                            </div>
                        @endif
                        <div class="detail-row">
                            <span class="detail-key">Kondisi / Catatan</span>
                            <span class="detail-val">{{ $selectedBooking->animal_condition_reason ?: '-' }}</span>
                        </div>
                        @if ($selectedBooking->rejection_reason)
                            <div class="detail-row">
                                <span class="detail-key">Alasan Penolakan</span>
                                <span class="detail-val" style="color:#dc2626;">{{ $selectedBooking->rejection_reason }}</span>
                            </div>
                        @endif

                        @if ($selectedBooking->status === 'In Progress')
                            <div class="action-group">
                                <form method="POST" action="{{ route('admin.bookings.approve', $selectedBooking) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Setujui (Approve)</button>
                                </form>
                            </div>

                            <form method="POST" action="{{ route('admin.bookings.reject', $selectedBooking) }}" style="margin-top:12px;">
                                @csrf
                                <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Alasan penolakan</label>
                                <textarea name="rejection_reason" rows="2" placeholder="Tuliskan alasan penolakan..." required></textarea>
                                <div class="action-group" style="margin-top:8px;">
                                    <button type="submit" class="btn btn-danger">Tolak (Reject)</button>
                                </div>
                            </form>
                        @elseif ($selectedBooking->status === 'approved')
                            <form method="POST" action="{{ route('admin.bookings.checkin', $selectedBooking) }}" style="margin-top:12px;">
                                @csrf
                                <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Catatan check-in (opsional)</label>
                                <input type="text" name="admin_note" placeholder="Catatan saat hewan tiba">
                                <div class="action-group" style="margin-top:8px;">
                                    <button type="submit" class="btn btn-primary">Check-in</button>
                                </div>
                            </form>
                        @elseif ($selectedBooking->status === 'checked_in')
                            <form method="POST" action="{{ route('admin.bookings.complete', $selectedBooking) }}" style="margin-top:12px;">
                                @csrf
                                <label style="display:block; font-size:12px; font-weight:600; margin-bottom:6px;">Catatan selesai (opsional)</label>
                                <input type="text" name="admin_note" placeholder="Catatan saat layanan selesai">
                                <div class="action-group" style="margin-top:8px;">
                                    <button type="submit" class="btn btn-primary">Selesaikan (Completed)</button>
                                </div>
                            </form>
                        @endif
                    @else
                        <div style="font-size:12px; color:#6b7280;">Pilih salah satu booking di tabel untuk melihat detailnya.</div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</div>
</body>
</html>