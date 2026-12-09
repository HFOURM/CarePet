<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Slot;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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

        return response()->json([
            'message' => 'Riwayat booking berhasil dimuat',
            'data' => $bookings,
        ]);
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

                        //Lock baris slot spesifik jika sudah ada
                        $slot = Slot::where('service_id', $service->id)
                            ->where('date', $startDate)
                            ->where('time_slot', $timeSlot)
                            ->lockForUpdate()
                            ->first();

                        $bookedCount = Booking::where('service_id', $service->id)
                            ->where('start_date', $startDate)
                            ->where('time_slot', $timeSlot)
                            ->whereIn('status', $activeStatuses)
                            ->lockForUpdate()
                            ->count();
                        
                        $capacity = $slot ? $slot->remaining_quota : $service->max_capacity;

                        if ($bookedCount >= $capacity || $capacity <= 0) {
                            throw new \RuntimeException('QUOTA_FULL_GROOMING');
                        }

                        if ($slot) {
                            $slot->decrement('remaining_quota');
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
                        //layanan penitipan per malam
                        $slot = Slot::where('service_id', $service->id)
                            ->where('date', $startDate)
                            ->whereNull('time_slot')
                            ->lockForUpdate()
                            ->first();

                        $bookedCount = Booking::where('service_id', $service->id)
                            ->whereIn('status', $activeStatuses)
                            ->where(function ($query) use ($startDate, $endDate) {
                                $query->where('start_date', '<=', $endDate)
                                    ->where(function ($q) use ($startDate) {
                                        $q->where('end_date', '>=', $startDate)
                                            ->orWhereNull('end_date');
                                    });
                            })
                            ->lockForUpdate()
                            ->count();

                        $capacity = $slot ? $slot->remaining_quota : $service->max_capacity;

                        if ($bookedCount >= $capacity || $capacity <= 0) {
                            throw new \RuntimeException('QUOTA_FULL_BOARDING');
                        }

                        if ($slot) {
                            $slot->decrement('remaining_quota');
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
            throw $e;
        }
    }
}
