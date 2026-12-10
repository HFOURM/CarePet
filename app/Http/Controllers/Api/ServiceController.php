<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Slot;
use App\Services\GroomingSlotResolver;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    //endpoint katalog (api/v1/services)
    public function index (Request $request) {
        $query = Service::query();
        $services = $query->get();

        return response()->json([
            'message' => 'Daftar layanan berhasil diambil',
            'data' => $services
        ], 200);
    }

    //endpoint cek sisa kuota (api/v1/queues/availability)
    public function checkAvailability(Request $request) {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date', //tanggal check-in untuk penitipan
            'end_date' => 'nullable|date|after_or_equal:date',
        ]);

        $service = Service::findOrFail($request->service_id);
        $date = $request->date;

        //status booking yang mengurangi jatah kuota yang tersedia
        $activeStatuses = ['In Progress', 'approved', 'checked_in'];

        if ($service->type === 'grooming') {
            [$operationalHours, $activeDbSlots] = app(GroomingSlotResolver::class)
                ->forDate($service->id, $date);
            $availability = [];

            foreach ($operationalHours as $timeSlot) {
                //menghitung jumlah booking aktif pada tanggal dan jam yang dipilih
                $bookedCount = Booking::where('service_id', $service->id)
                    ->where('start_date', $date)
                    ->where('time_slot', $timeSlot)
                    ->whereIn('status', $activeStatuses)
                    ->count();

                $customSlot = $activeDbSlots->get($timeSlot);
                $remaining = $customSlot
                    ? max(0, (int) $customSlot->remaining_quota)
                    : max(0, (int) $service->max_capacity - $bookedCount);

                $availability[] = [
                    'time_slot' => substr((string) $timeSlot, 0, 5), //format HH:MM
                    'max_capacity' => (int) $service->max_capacity,
                    'booked' => $bookedCount,
                    'remaining_quota' => $remaining,
                    'is_available' => $remaining > 0,
                ];
            }
            return response()->json([
                'message' => 'Cek ketersediaan kuota grooming berhasil',
                'service' => $service->name,
                'type' => $service->type,
                'date' => $date,
                'slots' => $availability
            ], 200);
        }

        //Penitipan dihitung per malam; tanggal checkout tidak menahan kandang.
        $endDate = $request->end_date ?? $date;
        $nightlyAvailability = [];
        foreach ($this->bookingNights($date, $endDate) as $night) {
            $customSlot = Slot::where('service_id', $service->id)
                ->where('date', $night)
                ->whereNull('time_slot')
                ->first();
            $bookedCount = $this->activeBoardingCount(
                $service->id,
                $night,
                $activeStatuses
            );
            $remaining = $customSlot
                ? max(0, (int) $customSlot->remaining_quota)
                : max(0, (int) $service->max_capacity - $bookedCount);

            $nightlyAvailability[] = [
                'date' => $night,
                'booked' => $bookedCount,
                'remaining_quota' => $remaining,
                'is_available' => $remaining > 0,
            ];
        }

        $remaining = min(array_column($nightlyAvailability, 'remaining_quota'));
        $bookedCount = max(array_column($nightlyAvailability, 'booked'));

        return response()->json([
            'message' => 'Cek ketersediaan kandang penitipan berhasil',
            'service' => $service->name,
            'type' => $service->type,
            'start_date' => $date,
            'end_date' => $endDate,
            'max_capacity' => (int) $service->max_capacity,
            'booked' => $bookedCount,
            'remaining_quota' => $remaining,
            'is_available' => $remaining > 0,
            'nights' => $nightlyAvailability,
        ], 200);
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
        array $activeStatuses
    ): int {
        return Booking::where('service_id', $serviceId)
            ->whereIn('status', $activeStatuses)
            ->where('start_date', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>', $date)
                    ->orWhere(function ($sameDay) use ($date) {
                        $sameDay->where('start_date', $date)
                            ->where('end_date', $date);
                    });
            })
            ->count();
    }
}
