<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Slot;
use App\Services\GroomingSlotResolver;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class QueueController extends Controller
{
    //endpoint GET api/v1/queues: riwayat booking milik pengguna yang login
    public function index(Request $request)
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['pet', 'service'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $walkInComboParts = $bookings->filter(function ($booking) {
            return stripos(
                (string) $booking->animal_condition_reason,
                'Grooming + penitipan'
            ) !== false;
        });
        $groomingParts = $walkInComboParts->filter(
            fn ($booking) => $booking->service?->type === 'grooming'
                && $booking->time_slot !== null
        );
        $boardingParts = $walkInComboParts->filter(
            fn ($booking) => $booking->service?->type === 'boarding'
                && $booking->time_slot === null
        );

        foreach ($groomingParts as $groomingPart) {
            $boardingPart = $boardingParts->first(fn ($candidate) =>
                $candidate->user_id === $groomingPart->user_id
                && $candidate->pet_id === $groomingPart->pet_id
                && $candidate->start_date === $groomingPart->start_date
                && $candidate->status === $groomingPart->status
                && $candidate->animal_condition_reason === $groomingPart->animal_condition_reason
                && $candidate->created_at?->format('Y-m-d H:i:s')
                    === $groomingPart->created_at?->format('Y-m-d H:i:s')
            );

            if ($boardingPart) {
                $groupIds = [$groomingPart->id, $boardingPart->id];
                $groomingPart->setAttribute('booking_group_ids', $groupIds);
                $boardingPart->setAttribute('booking_group_ids', $groupIds);
                $boardingParts = $boardingParts->reject(
                    fn ($candidate) => $candidate->id === $boardingPart->id
                );
            }
        }

        return response()->json([
            'message' => 'Riwayat booking berhasil dimuat',
            'data' => $bookings,
        ]);
    }

    public function cancel(Request $request, int $id)
    {
        $user = $request->user();
        $validated = $request->validate([
            'booking_ids' => ['sometimes', 'array', 'min:1', 'max:2'],
            'booking_ids.*' => ['integer', 'distinct'],
        ]);
        $bookingIds = collect($validated['booking_ids'] ?? [])
            ->push($id)
            ->map(fn ($bookingId) => (int) $bookingId)
            ->unique()
            ->sort()
            ->values();

        if ($bookingIds->count() > 2) {
            return response()->json([
                'message' => 'Permintaan pembatalan tidak valid.',
            ], 422);
        }

        try {
            $snapshots = $user->bookings()
                ->whereIn('id', $bookingIds)
                ->orderBy('id')
                ->get();

            if ($snapshots->count() !== $bookingIds->count()) {
                return response()->json([
                    'message' => 'Booking tidak ditemukan.',
                ], 404);
            }

            $cancelledBookings = DB::transaction(function () use (
                $user,
                $bookingIds,
                $snapshots
            ) {
                $serviceIds = $snapshots->pluck('service_id')->unique()->sort()->values();
                $lockedServices = Service::whereIn('id', $serviceIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();
                if ($lockedServices->count() !== $serviceIds->count()) {
                    return null;
                }

                $slotsByBooking = [];
                foreach ($snapshots as $snapshot) {
                    $slotQuery = Slot::where('service_id', $snapshot->service_id);
                    if ($snapshot->time_slot !== null) {
                        $slotQuery->where('date', $snapshot->start_date)
                            ->where('time_slot', $snapshot->time_slot);
                    } else {
                        $slotQuery->whereIn(
                            'date',
                            $this->bookingNights(
                                $snapshot->start_date,
                                $snapshot->end_date ?? $snapshot->start_date
                            )
                        )->whereNull('time_slot');
                    }
                    $slotsByBooking[$snapshot->id] = $slotQuery
                        ->orderBy('date')
                        ->lockForUpdate()
                        ->get();
                }

                $bookings = $user->bookings()
                    ->whereIn('id', $bookingIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();
                if (
                    $bookings->count() !== $bookingIds->count()
                    || $bookings->contains(fn ($booking) => $booking->status !== 'In Progress')
                ) {
                    return null;
                }

                foreach ($bookings as $booking) {
                    $booking->update(['status' => 'cancelled']);
                }
                foreach ($bookings as $booking) {
                    foreach ($slotsByBooking[$booking->id] ?? [] as $slot) {
                        $slot->increment('remaining_quota');
                    }
                }

                return $bookings->map(fn ($booking) => $booking->fresh(['pet', 'service']));
            });

            if ($cancelledBookings === null) {
                return response()->json([
                    'message' => 'Booking ini tidak lagi dapat dibatalkan.',
                ], 409);
            }

            return response()->json([
                'message' => 'Booking berhasil dibatalkan.',
                'data' => $cancelledBookings->first(),
                'cancelled_booking_ids' => $cancelledBookings->pluck('id'),
            ]);
        } catch (Throwable $exception) {
            Log::error('Booking cancellation failed.', [
                'user_id' => $user->id,
                'booking_ids' => $bookingIds->all(),
                'exception' => $exception,
            ]);

            return response()->json([
                'message' => 'Booking gagal dibatalkan. Silakan coba kembali.',
            ], 500);
        }
    }

    //endpoint POST api/v1/queues
    public function store(Request $request) {
        $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.start_date' => 'required|date',
            'items.*.end_date' => 'nullable|date|after_or_equal:items.*.start_date',
            'items.*.time_slot' => 'nullable|date_format:H:i',
            'items.*.animal_condition_reason' => 'nullable|string',
        ]);

        //memastikan hewan milik pet owner yang sedang login
        $pet = $request->user()->pets()->where('id', $request->pet_id)->first();
        if (! $pet) {
            return response()->json([
                'message' => 'Hewan peliharaan tidak ditemukan'
            ], 403);
        }

        $activeStatuses = ['In Progress', 'approved', 'checked_in'];

        try {
            $createdBookings = DB::transaction(function () use ($request, $pet, $activeStatuses) {
                $bookings = [];

                foreach ($request->items as $item) {
                    //mengunci baris service agar tidak overbooking
                    $service = Service::where('id', $item['service_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    $startDate = Carbon::parse($item['start_date'])->toDateString();
                    $endDate = isset($item['end_date'])
                        ? Carbon::parse($item['end_date'])->toDateString()
                        : $startDate;

                    if ($service->type === 'grooming') {
                        if (empty($item['time_slot'])) {
                            throw new \RuntimeException('VALIDATION_TIME_SLOT');
                        }

                        $timeSlot = Carbon::createFromFormat('H:i', $item['time_slot'])->format('H:i:s');

                        $slotResolver = app(GroomingSlotResolver::class);
                        [$configuredTimes] = $slotResolver->forDate($service->id, $startDate);
                        if (! $slotResolver->containsTime($configuredTimes, $timeSlot)) {
                            throw new \RuntimeException('INVALID_TIME_SLOT');
                        }

                        //Lock baris slot spesifik jika sudah ada
                        $slot = Slot::where('service_id', $service->id)
                            ->where('date', $startDate)
                            ->where('time_slot', $timeSlot)
                            ->lockForUpdate()
                            ->first();

                        if ($slot) {
                            if ((int) $slot->remaining_quota <= 0) {
                                throw new \RuntimeException('QUOTA_FULL_GROOMING');
                            }
                            $slot->decrement('remaining_quota');
                        } else {
                            $bookedCount = Booking::where('service_id', $service->id)
                                ->where('start_date', $startDate)
                                ->where('time_slot', $timeSlot)
                                ->whereIn('status', $activeStatuses)
                                ->lockForUpdate()
                                ->count();

                            if ($bookedCount >= (int) $service->max_capacity) {
                                throw new \RuntimeException('QUOTA_FULL_GROOMING');
                            }
                        }

                        $bookings[] = Booking::create([
                            'user_id' => $request->user()->id,
                            'pet_id' => $pet->id,
                            'service_id' => $service->id,
                            'start_date' => $startDate,
                            'end_date' => null,
                            'time_slot' => $timeSlot,
                            'status' => 'In Progress',
                            'animal_condition_reason' => $item['animal_condition_reason'] ?? null,
                        ]);
                    } else {
                        //Penitipan dihitung per malam; tanggal checkout tidak menahan kandang.
                        foreach ($this->bookingNights($startDate, $endDate) as $night) {
                            $slot = Slot::where('service_id', $service->id)
                                ->where('date', $night)
                                ->whereNull('time_slot')
                                ->lockForUpdate()
                                ->first();

                            if ($slot) {
                                if ((int) $slot->remaining_quota <= 0) {
                                    throw new \RuntimeException('QUOTA_FULL_BOARDING');
                                }
                                $slot->decrement('remaining_quota');
                                continue;
                            }

                            $bookedCount = $this->activeBoardingCount(
                                $service->id,
                                $night,
                                $activeStatuses,
                                true
                            );
                            if ($bookedCount >= (int) $service->max_capacity) {
                                throw new \RuntimeException('QUOTA_FULL_BOARDING');
                            }
                        }

                        $bookings[] = Booking::create([
                            'user_id' => $request->user()->id,
                            'pet_id' => $pet->id,
                            'service_id' => $service->id,
                            'start_date' => $startDate,
                            'end_date' => $endDate,
                            'time_slot' => null,
                            'status' => 'In Progress',
                            'animal_condition_reason' => $item['animal_condition_reason'] ?? null,
                        ]);
                    }
                }
                return $bookings;
            })  ;
            return response()->json([
                'message' => 'Booking berhasil diajukan',
                'data' => $createdBookings
            ], 201);
        } catch (\RuntimeException $e) {
            if (in_array($e->getMessage(), ['QUOTA_FULL_GROOMING', 'QUOTA_FULL_BOARDING'])) {
                return response()->json([
                    'message' => 'Kuota slot atau kandang penuh pada jadwal yang dipilh',
                    'error_code' => $e->getMessage()
                ], 409);
            }

            if ($e->getMessage() === 'VALIDATION_TIME_SLOT') {
                return response()->json([
                    'message' => 'Harap mengisi time slot untuk layanan grooming',
                    'errors' => [
                        'time_slot' => ['Harap mengisi time slot untuk layanan grooming'],
                    ],
                ], 422);
            }
            if ($e->getMessage() === 'INVALID_TIME_SLOT') {
                return response()->json([
                    'message' => 'Pilih sesi grooming yang tersedia.',
                    'errors' => [
                        'time_slot' => ['Sesi grooming tidak ditemukan untuk tanggal tersebut.'],
                    ],
                ], 422);
            }
            throw $e;
        }
    }

    private function bookingNights(string $startDate, string $endDate): array
    {
        $night = Carbon::parse($startDate)->startOfDay();
        $checkout = Carbon::parse($endDate)->startOfDay();
        if (! $checkout->gt($night)) {
            return [$night->toDateString()];
        }

        $nights = [];
        while ($night->lt($checkout)) {
            $nights[] = $night->toDateString();
            $night->addDay();
        }

        return $nights;
    }

    private function activeBoardingCount(
        int $serviceId,
        string $date,
        array $activeStatuses,
        bool $lock = false
    ): int {
        $query = Booking::where('service_id', $serviceId)
            ->whereIn('status', $activeStatuses)
            ->where('start_date', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>', $date)
                    ->orWhere(function ($sameDay) use ($date) {
                        $sameDay->where('start_date', $date)
                            ->where('end_date', $date);
                    });
            });

        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->count();
    }
}
