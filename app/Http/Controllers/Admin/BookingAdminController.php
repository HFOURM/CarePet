<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pet;
use App\Models\Service;
use App\Models\Slot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingAdminController extends Controller
{
    private const ACTIVE_STATUSES = ['In Progress', 'approved', 'checked_in'];
    private const TIMEZONE = 'Asia/Jakarta';
    private const DEFAULT_GROOMING_SLOTS = ['09:00', '11:00', '13:00', '15:00'];
    private const REPLACED_PREFIX = 'replaced:';

    public function showLogin()
    {
        if (Auth::check() && Auth::user()->role === 'admin') {
            return redirect()->route('admin.bookings.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak sesuai.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = trim((string) $request->input('email'));
        $password = (string) $request->input('password');
        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()
                ->withErrors(['password' => 'Kata sandi salah.'])
                ->onlyInput('email');
        }

        if ($user->role !== 'admin') {
            return back()
                ->withErrors(['email' => 'Akun ini bukan akun admin.'])
                ->onlyInput('email');
        }

        if (! Auth::attempt(['email' => $email, 'password' => $password])) {
            return back()
                ->withErrors(['password' => 'Kata sandi salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('admin.bookings.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function index(Request $request)
    {
        $today = Carbon::now(self::TIMEZONE)->toDateString();
        $statusFilter = $request->get('status', 'In Progress');
        $search = $request->get('search');
        $selectedId = $request->get('selected');

        $query = Booking::with(['user', 'pet', 'service'])->latest();

        if ($statusFilter && $statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%{$search}%")
                            ->orWhere('whatsapp_number', 'like', "%{$search}%");
                    })
                    ->orWhereHas('pet', function ($p) use ($search) {
                        $p->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $bookings = $query->paginate(10)->withQueryString();

        $selectedBooking = null;
        if ($selectedId) {
            $selectedBooking = Booking::with(['user', 'pet', 'service'])->find($selectedId);
        }
        if (! $selectedBooking) {
            $selectedBooking = $bookings->first();
        }

        $counts = [
            'total_today' => Booking::whereDate('created_at', $today)->count(),
            'in_progress' => Booking::where('status', 'In Progress')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'checked_in' => Booking::where('status', 'checked_in')->count(),
        ];

        return response()
            ->view('admin.bookings.index', compact(
                'bookings',
                'selectedBooking',
                'statusFilter',
                'search',
                'counts'
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'In Progress') {
            return back()->with('error', 'Hanya booking berstatus In Progress yang dapat disetujui.');
        }

        try {
            DB::transaction(function () use ($booking) {
                $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

                if ($lockedBooking->status !== 'In Progress') {
                    throw new \RuntimeException('INVALID_STATUS');
                }

                $lockedBooking->update([
                    'status' => 'approved',
                    'rejection_reason' => null,
                ]);
            });

            return back()->with('success', "Booking #{$booking->id} berhasil disetujui (approved).");
        } catch (\RuntimeException $e) {
            return back()->with('error', 'Status booking sudah berubah dan tidak dapat disetujui.');
        }
    }

    public function reject(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi sebelum menolak booking.',
        ]);

        if ($booking->status !== 'In Progress') {
            return back()->with('error', 'Hanya booking berstatus In Progress yang dapat ditolak.');
        }

        DB::transaction(function () use ($booking, $validated) {
            $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== 'In Progress') {
                return;
            }

            $lockedBooking->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            $slotQuery = Slot::where('service_id', $lockedBooking->service_id)
                ->where('date', $lockedBooking->start_date);

            if (! is_null($lockedBooking->time_slot)) {
                $slotQuery->where('time_slot', $lockedBooking->time_slot);
            } else {
                $slotQuery->whereNull('time_slot');
            }

            $slot = $slotQuery->lockForUpdate()->first();
            if ($slot) {
                $slot->increment('remaining_quota');
            }
        });

        return back()->with('success', "Booking #{$booking->id} ditolak (rejected) dan kuota telah dikembalikan.");
    }

    public function checkIn(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($booking->status !== 'approved') {
            return back()->with('error', 'Check-in hanya bisa dilakukan pada booking berstatus approved.');
        }

        DB::transaction(function () use ($booking, $validated) {
            $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== 'approved') {
                return;
            }

            $updates = ['status' => 'checked_in'];

            if (! empty($validated['admin_note'])) {
                $existing = $lockedBooking->animal_condition_reason;
                $note = '[Check-in] ' . trim($validated['admin_note']);
                $updates['animal_condition_reason'] = $existing
                    ? $existing . ' | ' . $note
                    : $note;
            }

            $lockedBooking->update($updates);
        });

        return back()->with('success', "Booking #{$booking->id} berhasil di-check-in (checked_in).");
    }

    public function complete(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        if ($booking->status !== 'checked_in') {
            return back()->with('error', 'Status completed hanya bisa diberikan setelah booking berstatus checked_in.');
        }

        DB::transaction(function () use ($booking, $validated) {
            $lockedBooking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            if ($lockedBooking->status !== 'checked_in') {
                return;
            }

            $updates = ['status' => 'completed'];

            if (! empty($validated['admin_note'])) {
                $existing = $lockedBooking->animal_condition_reason;
                $note = '[Selesai] ' . trim($validated['admin_note']);
                $updates['animal_condition_reason'] = $existing
                    ? $existing . ' | ' . $note
                    : $note;
            }

            $lockedBooking->update($updates);
        });

        return back()->with('success', "Booking #{$booking->id} telah selesai (completed).");
    }

    private function isReplacedMarker(?string $timeSlot): bool
    {
        return is_string($timeSlot) && str_starts_with($timeSlot, self::REPLACED_PREFIX);
    }

    private function extractReplacedFromTime(?string $timeSlot): ?string
    {
        if (! $this->isReplacedMarker($timeSlot)) {
            return null;
        }

        $body = substr((string) $timeSlot, strlen(self::REPLACED_PREFIX));
        $parts = explode('->', $body, 2);
        $oldTime = trim($parts[0] ?? '');

        return $oldTime !== '' ? $oldTime : null;
    }

    private function resolveEffectiveGroomingTimes(?int $serviceId, string $date, bool $includeDefaults = true)
    {
        $rawSlots = $serviceId
            ? Slot::where('service_id', $serviceId)
                ->where('date', $date)
                ->orderBy('time_slot')
                ->get()
            : collect();

        $replacedTimes = [];
        $activeDbSlots = collect();

        foreach ($rawSlots as $slot) {
            $oldTime = $this->extractReplacedFromTime($slot->time_slot);
            if ($oldTime !== null) {
                $replacedTimes[$oldTime] = true;
                continue;
            }

            if (! empty($slot->time_slot)) {
                $activeDbSlots->put($slot->time_slot, $slot);
            }
        }

        $baseTimes = $includeDefaults ? self::DEFAULT_GROOMING_SLOTS : [];
        $filteredDefaults = array_values(array_filter(
            $baseTimes,
            fn ($t) => ! isset($replacedTimes[$t])
        ));

        $times = collect($filteredDefaults)
            ->merge($activeDbSlots->keys())
            ->unique()
            ->sort()
            ->values();

        return [$times, $activeDbSlots];
    }

    private function buildManualServiceOptions()
    {
        $dbServices = Service::orderBy('id')->get();
        $groomingSvc = $dbServices->firstWhere('type', 'grooming');
        $boardingSvc = $dbServices->firstWhere('type', 'boarding');
        $comboSvc = $dbServices->first(function ($svc) {
            return $svc->type === 'combo'
                || (str_contains(strtolower($svc->name), 'grooming')
                    && (str_contains(strtolower($svc->name), 'penitipan') || str_contains(strtolower($svc->name), 'hotel')));
        });

        $groomingCap = $groomingSvc ? (int) $groomingSvc->max_capacity : 3;
        $boardingCap = $boardingSvc ? (int) $boardingSvc->max_capacity : 10;

        return collect([
            [
                'key' => 'grooming',
                'label' => 'Grooming',
                'mode' => 'grooming',
                'service_id' => $groomingSvc->id ?? null,
                'grooming_service_id' => $groomingSvc->id ?? null,
                'boarding_service_id' => $boardingSvc->id ?? null,
                'grooming_capacity' => $groomingCap,
                'boarding_capacity' => $boardingCap,
            ],
            [
                'key' => 'boarding',
                'label' => 'Penitipan',
                'mode' => 'boarding',
                'service_id' => $boardingSvc->id ?? null,
                'grooming_service_id' => $groomingSvc->id ?? null,
                'boarding_service_id' => $boardingSvc->id ?? null,
                'grooming_capacity' => $groomingCap,
                'boarding_capacity' => $boardingCap,
            ],
            [
                'key' => 'combo',
                'label' => 'Grooming + penitipan',
                'mode' => 'combo',
                'service_id' => $comboSvc->id ?? ($groomingSvc->id ?? ($boardingSvc->id ?? null)),
                'grooming_service_id' => $groomingSvc->id ?? null,
                'boarding_service_id' => $boardingSvc->id ?? null,
                'grooming_capacity' => $groomingCap,
                'boarding_capacity' => $boardingCap,
            ],
        ]);
    }

    public function createManual(Request $request)
    {
        $today = Carbon::now(self::TIMEZONE)->toDateString();
        $serviceOptions = $this->buildManualServiceOptions();

        $requestedOptionKey = $request->get('option_key', old('option_key', 'grooming'));
        $selectedOption = $serviceOptions->firstWhere('key', $requestedOptionKey) ?? $serviceOptions->first();

        $selectedDate = ($selectedOption['mode'] ?? 'grooming') === 'grooming'
            ? $today
            : ($request->get('date', old('start_date', $today)) ?: $today);
        $selectedEndDate = ($selectedOption['mode'] ?? 'grooming') === 'grooming'
            ? $today
            : ($request->get('end_date', old('end_date', $selectedDate)) ?: $selectedDate);
        $selectedSlot = $request->get('time_slot', old('time_slot'));

        $slotItems = collect();
        $usedBoardingCount = 0;
        $remainingBoardingCount = $selectedOption['boarding_capacity'] ?? 10;
        $boardingCapacity = $selectedOption['boarding_capacity'] ?? 10;

        $mode = $selectedOption['mode'] ?? 'grooming';
        $groomingSvcId = $selectedOption['grooming_service_id'] ?? null;
        $boardingSvcId = $selectedOption['boarding_service_id'] ?? null;
        $cap = (int) ($selectedOption['grooming_capacity'] ?? 3);

        if ($mode === 'grooming') {
            [$allTimes, $activeDbSlots] = $this->resolveEffectiveGroomingTimes($groomingSvcId, $selectedDate, true);

            $slotItems = $allTimes->map(function ($time) use ($activeDbSlots, $groomingSvcId, $selectedDate, $cap) {
                $activeBookings = $groomingSvcId
                    ? Booking::where('service_id', $groomingSvcId)
                        ->where('start_date', $selectedDate)
                        ->where('time_slot', $time)
                        ->whereIn('status', self::ACTIVE_STATUSES)
                        ->count()
                    : 0;

                if ($activeDbSlots->has($time)) {
                    $remaining = max(0, (int) $activeDbSlots[$time]->remaining_quota);
                } else {
                    $remaining = max(0, $cap - $activeBookings);
                }

                return [
                    'time_slot' => $time,
                    'capacity' => $cap,
                    'remaining' => $remaining,
                    'is_full' => $remaining <= 0,
                ];
            });

            if ($selectedSlot) {
                $pickedObj = $slotItems->firstWhere('time_slot', $selectedSlot);
                if (! $pickedObj || $pickedObj['is_full']) {
                    $selectedSlot = null;
                }
            }

            if (! $selectedSlot) {
                $firstAvailable = $slotItems->firstWhere('is_full', false);
                $selectedSlot = $firstAvailable['time_slot'] ?? null;
            }
        } else {
            $selectedSlot = null;
        }

        if (in_array($mode, ['boarding', 'combo'], true) && $boardingSvcId) {
            $usedBoardingCount = Booking::where('service_id', $boardingSvcId)
                ->whereIn('status', self::ACTIVE_STATUSES)
                ->where('start_date', '<=', $selectedDate)
                ->where(function ($q) use ($selectedDate) {
                    $q->whereNull('end_date')
                        ->orWhere('end_date', '>=', $selectedDate);
                })
                ->count();

            $remainingBoardingCount = max(0, $boardingCapacity - $usedBoardingCount);
        }

        return response()
            ->view('admin.bookings.manual', compact(
                'today',
                'serviceOptions',
                'selectedOption',
                'selectedDate',
                'selectedEndDate',
                'selectedSlot',
                'slotItems',
                'usedBoardingCount',
                'remainingBoardingCount',
                'boardingCapacity'
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'channel' => ['nullable', Rule::in(['Walk-in'])],
            'option_key' => ['nullable', Rule::in(['grooming', 'boarding', 'combo'])],
            'owner_name' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'pet_name' => ['required', 'string', 'max:100'],
            'species' => ['required', 'string', 'max:60'],
            'breed' => ['nullable', 'string', 'max:80'],
            'age' => ['nullable', 'integer', 'min:0', 'max:40'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'time_slot' => ['nullable', 'string', 'max:30'],
            'animal_condition_reason' => ['nullable', 'string', 'max:500'],
        ], [
            'owner_name.required' => 'Nama pemilik wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'pet_name.required' => 'Nama hewan wajib diisi.',
            'species.required' => 'Jenis hewan wajib diisi.',
        ]);

        try {
            $booking = DB::transaction(function () use ($validated) {
                $today = Carbon::now(self::TIMEZONE)->toDateString();
                $optionKey = $validated['option_key'] ?? 'grooming';
                $startDate = $optionKey === 'grooming'
                    ? $today
                    : ($validated['start_date'] ?: $today);
                $endDate = $optionKey === 'grooming'
                    ? $today
                    : ($validated['end_date'] ?: $startDate);
                $timeSlot = $optionKey === 'grooming'
                    ? ($validated['time_slot'] ?: null)
                    : null;

                $groomingSvc = Service::where('type', 'grooming')->lockForUpdate()->first();
                if (! $groomingSvc && $optionKey === 'grooming') {
                    $groomingSvc = Service::create([
                        'name' => 'Grooming',
                        'type' => 'grooming',
                        'description' => 'Mandi, pengeringan, dan perawatan bulu.',
                        'max_capacity' => 3,
                    ]);
                }

                $boardingSvc = Service::where('type', 'boarding')->lockForUpdate()->first();
                if (! $boardingSvc && in_array($optionKey, ['boarding', 'combo'], true)) {
                    $boardingSvc = Service::create([
                        'name' => 'Penitipan',
                        'type' => 'boarding',
                        'description' => 'Layanan penitipan hewan per malam.',
                        'max_capacity' => 10,
                    ]);
                }

                if ($optionKey === 'grooming') {
                    $targetService = $groomingSvc;
                } elseif ($optionKey === 'boarding') {
                    $targetService = $boardingSvc;
                } else {
                    $targetService = Service::where('type', 'combo')
                        ->orWhere(function ($q) {
                            $q->where('name', 'like', '%Grooming%')
                                ->where(function ($q2) {
                                    $q2->where('name', 'like', '%Penitipan%')
                                        ->orWhere('name', 'like', '%Hotel%');
                                });
                        })
                        ->lockForUpdate()
                        ->first() ?? $boardingSvc ?? $groomingSvc;
                }

                if (! $targetService) {
                    throw new \RuntimeException('Layanan belum tersedia di database.');
                }

                $needsGroomingQuota = $optionKey === 'grooming';
                $needsBoardingQuota = in_array($optionKey, ['boarding', 'combo'], true);

                if ($needsGroomingQuota && $groomingSvc) {
                    if (! $timeSlot) {
                        throw new \RuntimeException('Pilih sesi jam yang tersedia terlebih dahulu untuk layanan grooming.');
                    }

                    $slot = Slot::where('service_id', $groomingSvc->id)
                        ->where('date', $startDate)
                        ->where('time_slot', $timeSlot)
                        ->lockForUpdate()
                        ->first();

                    if ($slot) {
                        if ((int) $slot->remaining_quota <= 0) {
                            throw new \RuntimeException("Kuota sesi jam {$timeSlot} pada tanggal {$startDate} sudah penuh.");
                        }
                        $slot->decrement('remaining_quota');
                    } else {
                        $activeInSlot = Booking::where('service_id', $groomingSvc->id)
                            ->where('start_date', $startDate)
                            ->where('time_slot', $timeSlot)
                            ->whereIn('status', self::ACTIVE_STATUSES)
                            ->count();

                        if ($activeInSlot >= (int) $groomingSvc->max_capacity) {
                            throw new \RuntimeException("Kapasitas maksimal ({$groomingSvc->max_capacity}) pada jam {$timeSlot} sudah penuh.");
                        }
                    }
                }

                if ($needsBoardingQuota && $boardingSvc) {
                    $activeInRange = Booking::where('service_id', $boardingSvc->id)
                        ->whereIn('status', self::ACTIVE_STATUSES)
                        ->where('start_date', '<=', $endDate)
                        ->where(function ($q) use ($startDate) {
                            $q->whereNull('end_date')
                                ->orWhere('end_date', '>=', $startDate);
                        })
                        ->count();

                    if ($activeInRange >= (int) $boardingSvc->max_capacity) {
                        throw new \RuntimeException("Kapasitas kandang penitipan ({$boardingSvc->max_capacity}) pada rentang tanggal tersebut sudah penuh.");
                    }
                }

                $cleanWa = preg_replace('/\s+/', '', $validated['whatsapp_number']);
                $owner = User::where('whatsapp_number', $cleanWa)->first();

                if (! $owner) {
                    $existingRole = User::where('role', '!=', 'admin')->value('role') ?? 'admin';
                    $owner = User::create([
                        'name' => $validated['owner_name'],
                        'email' => 'walkin_' . Str::lower(Str::random(8)) . '@carepet.local',
                        'password' => bcrypt(Str::random(16)),
                        'role' => $existingRole,
                        'whatsapp_number' => $cleanWa,
                    ]);
                } else {
                    $owner->update(['name' => $validated['owner_name']]);
                }

                $conditionNote = trim((string) ($validated['animal_condition_reason'] ?? ''));

                $pet = Pet::create([
                    'user_id' => $owner->id,
                    'name' => $validated['pet_name'],
                    'species' => $validated['species'],
                    'breed' => $validated['breed'] ?: 'Umum',
                    'age' => $validated['age'] ?? 1,
                    'special_notes' => $conditionNote !== '' ? $conditionNote : null,
                ]);

                $prefix = $optionKey === 'combo'
                    ? '[Walk-in • Grooming + penitipan]'
                    : '[Walk-in]';

                $notes = $conditionNote !== ''
                    ? "{$prefix} {$conditionNote}"
                    : $prefix;

                return Booking::create([
                    'user_id' => $owner->id,
                    'pet_id' => $pet->id,
                    'service_id' => $targetService->id,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'time_slot' => $timeSlot,
                    'status' => 'In Progress',
                    'animal_condition_reason' => $notes,
                ]);
            });

            return redirect()
                ->route('admin.bookings.index', ['selected' => $booking->id])
                ->with('success', "Booking manual #{$booking->id} berhasil disimpan dengan status In Progress dan kuota telah ditahan.");
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    private function ensureDefaultServices()
    {
        if (! Service::where('type', 'grooming')->exists()) {
            Service::create([
                'name' => 'Grooming',
                'type' => 'grooming',
                'description' => 'Mandi, pengeringan, dan perawatan bulu.',
                'max_capacity' => 3,
            ]);
        }

        if (! Service::where('type', 'boarding')->exists()) {
            Service::create([
                'name' => 'Penitipan',
                'type' => 'boarding',
                'description' => 'Layanan penitipan hewan per malam.',
                'max_capacity' => 10,
            ]);
        }
    }

    public function servicesAndQuotas(Request $request)
    {
        $this->ensureDefaultServices();

        $today = Carbon::now(self::TIMEZONE)->toDateString();
        $services = Service::orderBy('id')->get();
        $isHistoryTab = $request->get('tab') === 'history';

        $activeServiceId = (int) ($request->get('service_id') ?: ($services->firstWhere('type', 'grooming')->id ?? ($services->first()->id ?? 0)));
        $activeService = $services->firstWhere('id', $activeServiceId) ?? $services->first();
        $selectedDate = $today;

        $sessionRows = collect();
        if ($activeService && $activeService->type !== 'boarding') {
            [$allTimes, $activeDbSlots] = $this->resolveEffectiveGroomingTimes(
                $activeService->id,
                $selectedDate,
                $activeService->type === 'grooming'
            );

            $cap = (int) $activeService->max_capacity;

            $sessionRows = $allTimes->map(function ($time) use ($activeDbSlots, $activeService, $selectedDate, $cap) {
                $usedCount = Booking::where('service_id', $activeService->id)
                    ->where('start_date', $selectedDate)
                    ->where('time_slot', $time)
                    ->whereIn('status', self::ACTIVE_STATUSES)
                    ->count();

                if ($activeDbSlots->has($time)) {
                    $remaining = max(0, (int) $activeDbSlots[$time]->remaining_quota);
                } else {
                    $remaining = max(0, $cap - $usedCount);
                }

                return [
                    'slot_id' => $activeDbSlots->has($time) ? $activeDbSlots[$time]->id : null,
                    'time_slot' => $time,
                    'capacity' => $cap,
                    'used' => $usedCount,
                    'remaining' => $remaining,
                ];
            });
        }

        $boardingService = $services->firstWhere('type', 'boarding');
        $boardingCapacity = $boardingService ? (int) $boardingService->max_capacity : 10;

        $date1 = $selectedDate;
        $date2 = Carbon::parse($selectedDate, self::TIMEZONE)->addDay()->toDateString();

        $usedD1 = 0;
        $usedD2 = 0;

        if ($boardingService) {
            $usedD1 = Booking::where('service_id', $boardingService->id)
                ->whereIn('status', self::ACTIVE_STATUSES)
                ->where('start_date', '<=', $date1)
                ->where(function ($q) use ($date1) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $date1);
                })->count();

            $usedD2 = Booking::where('service_id', $boardingService->id)
                ->whereIn('status', self::ACTIVE_STATUSES)
                ->where('start_date', '<=', $date2)
                ->where(function ($q) use ($date2) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $date2);
                })->count();
        }

        $boardingSummary = [
            'service' => $boardingService,
            'capacity' => $boardingCapacity,
            'date_1' => $date1,
            'date_1_label' => Carbon::parse($date1, self::TIMEZONE)->translatedFormat('d M Y'),
            'used_1' => $usedD1,
            'rem_1' => max(0, $boardingCapacity - $usedD1),
            'date_2' => $date2,
            'date_2_label' => Carbon::parse($date2, self::TIMEZONE)->translatedFormat('d M Y'),
            'used_2' => $usedD2,
            'rem_2' => max(0, $boardingCapacity - $usedD2),
        ];

        $historyBookings = Booking::with(['user', 'pet', 'service'])
            ->whereIn('status', ['completed', 'rejected'])
            ->latest('updated_at')
            ->limit(25)
            ->get();

        $serviceUpdates = $services
            ->sortByDesc('updated_at')
            ->values();

        $slotUpdates = Slot::with('service')
            ->latest('updated_at')
            ->limit(25)
            ->get()
            ->map(function ($sl) {
                $oldTime = $this->extractReplacedFromTime($sl->time_slot);
                $sl->is_replaced_marker = $oldTime !== null;
                $sl->replaced_old_time = $oldTime;
                $sl->replaced_new_time = $oldTime !== null
                    ? (explode('->', substr((string) $sl->time_slot, strlen(self::REPLACED_PREFIX)), 2)[1] ?? '-')
                    : null;
                return $sl;
            });

        return response()
            ->view('admin.services.quotas', compact(
                'today',
                'services',
                'isHistoryTab',
                'activeService',
                'selectedDate',
                'sessionRows',
                'boardingSummary',
                'historyBookings',
                'serviceUpdates',
                'slotUpdates'
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function storeService(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'string', 'max:40'],
            'description' => ['required', 'string', 'max:500'],
            'max_capacity' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $service = Service::create($validated);

        return redirect()
            ->route('admin.services.quotas', ['service_id' => $service->id])
            ->with('success', "Layanan '{$service->name}' berhasil ditambahkan.");
    }

    public function updateService(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:500'],
            'max_capacity' => ['required', 'integer', 'min:1', 'max:500'],
        ]);

        $maxActiveBookings = Booking::where('service_id', $service->id)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->selectRaw('start_date, time_slot, COUNT(*) as total')
            ->groupBy('start_date', 'time_slot')
            ->pluck('total')
            ->max() ?? 0;

        if ((int) $validated['max_capacity'] < (int) $maxActiveBookings) {
            return back()
                ->withInput()
                ->with('error', "Kapasitas tidak boleh lebih kecil dari jumlah booking aktif ({$maxActiveBookings}), termasuk pengajuan In Progress. Perubahan yang tidak valid ditolak.");
        }

        $service->update($validated);

        return back()->with('success', "Pengaturan layanan '{$service->name}' berhasil disimpan.");
    }

    public function storeOrUpdateSlot(Request $request)
    {
        $validated = $request->validate([
            'service_id' => ['required', 'exists:services,id'],
            'date' => ['required', 'date'],
            'original_time_slot' => ['nullable', 'string', 'max:30'],
            'time_slot' => ['required', 'string', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
            'remaining_quota' => ['required', 'integer', 'min:0', 'max:500'],
        ], [
            'time_slot.regex' => 'Format jam sesi harus HH:MM (contoh: 09:00 atau 13:30).',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $newTime = $validated['time_slot'];
        $originalTime = $validated['original_time_slot'] ?: null;

        if ((int) $validated['remaining_quota'] > (int) $service->max_capacity) {
            return back()
                ->withInput()
                ->with('error', "Sisa kuota slot ({$validated['remaining_quota']}) tidak boleh melebihi kapasitas maksimal layanan ({$service->max_capacity}).");
        }

        if ($originalTime && $originalTime !== $newTime) {
            $hasActiveOnOldSlot = Booking::where('service_id', $service->id)
                ->where('start_date', $validated['date'])
                ->where('time_slot', $originalTime)
                ->whereIn('status', self::ACTIVE_STATUSES)
                ->exists();

            if ($hasActiveOnOldSlot) {
                return back()
                    ->withInput()
                    ->with('error', "Jam sesi {$originalTime} sudah memiliki booking aktif pada tanggal {$validated['date']}, sehingga jamnya tidak dapat diubah.");
            }

            $conflictNewSlot = Slot::where('service_id', $service->id)
                ->where('date', $validated['date'])
                ->where('time_slot', $newTime)
                ->exists();

            if ($conflictNewSlot) {
                return back()
                    ->withInput()
                    ->with('error', "Jam sesi {$newTime} sudah terdaftar pada tanggal {$validated['date']}.");
            }

            Slot::where('service_id', $service->id)
                ->where('date', $validated['date'])
                ->where('time_slot', $originalTime)
                ->delete();

            if (in_array($originalTime, self::DEFAULT_GROOMING_SLOTS, true)) {
                Slot::updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'date' => $validated['date'],
                        'time_slot' => self::REPLACED_PREFIX . $originalTime . '->' . $newTime,
                    ],
                    [
                        'remaining_quota' => 0,
                    ]
                );
            }
        }

        Slot::updateOrCreate(
            [
                'service_id' => $service->id,
                'date' => $validated['date'],
                'time_slot' => $newTime,
            ],
            [
                'remaining_quota' => $validated['remaining_quota'],
            ]
        );

        return redirect()
            ->route('admin.services.quotas', [
                'service_id' => $service->id,
                'date' => $validated['date'],
            ])
            ->with('success', "Sesi jam {$newTime} pada {$validated['date']} berhasil disimpan.");
    }
}