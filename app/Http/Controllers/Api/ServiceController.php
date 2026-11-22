<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Slot;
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
            //daftar jam operasional petshop per jam
            $operationalHours = ['09:00:00', '10:00:00', '11:00:00', '13:00:00', '14:00:00', '15:00:00', '16:00:00'];
            $availability = [];

            foreach ($operationalHours as $timeSlot) {
                //mengecek apakah admin mengatur kuota khusus di tabel slots
                $customSlot = Slot::where('service_id', $service->id)
                    ->where('date', $date)
                    ->where('time_slot', $timeSlot)
                    ->first();
                
                //menghitung jumlah booking aktif pada tanggal dan jam yang dipilih
                $bookedCount = Booking::where('service_id', $service->id)
                    ->where('start_date', $date)
                    ->where('time_slot', $timeSlot)
                    ->whereIn('status', $activeStatuses)
                    ->count();

                $maxCapacity = $customSlot ? $customSlot->remaining_quota : $service->max_capacity;
                $remaining = max(0, $maxCapacity - $bookedCount);

                $availability[] = [
                    'time_slot' => substr($timeSlot, 0, 5), //format HH:MM
                    'max_capacity' => $maxCapacity,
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

        //logic untuk penitipan hewan per malam
        $endDate = $request->end_date?? $date;

        $customSlot = Slot::where('service_id', $service->id)
            ->where('date', $date)
            ->whereNull('time_slot')
            ->first();

        //hitung kandang yang tersedia pada tanggal dan jam yang diajukan
        $bookedCount = Booking::where('service_id', $service->id)
            ->whereIn('status', $activeStatuses)
            ->where(function ($query) use ($date, $endDate) {
                $query->where('start_date', '<=', $endDate) 
                    ->where(function ($q) use ($date) {
                        $q->where('end_date', '>=', $date)
                        ->orWhereNull('end_date');
                    });
            })
            ->count();
            
        $maxCapacity = $customSlot ? $customSlot->remaining_quota : $service->max_capacity;
        $remaining = max(0, $maxCapacity - $bookedCount);

        return response()->json([
            'message' => 'Cek ketersediaan kandang penitipan berhasil',
            'service' => $service->name,
            'type' => $service->type,
            'start_date' => $date,
            'end_date' => $endDate,
            'max_capacity' => $maxCapacity,
            'booked' => $bookedCount,
            'remaining_quota' => $remaining,
            'is_available' => $remaining > 0,
        ], 200);
    }
}
