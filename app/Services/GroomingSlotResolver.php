<?php

namespace App\Services;

use App\Models\Slot;
use Illuminate\Support\Collection;

class GroomingSlotResolver
{
    private const DEFAULT_TIMES = ['09:00', '11:00', '13:00', '15:00'];
    private const REPLACED_PREFIX = 'replaced:';

    /** @return array{0: Collection<int, string>, 1: Collection<string, Slot>} */
    public function forDate(?int $serviceId, string $date, bool $includeDefaults = true): array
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
            $time = (string) $slot->time_slot;
            if (str_starts_with($time, self::REPLACED_PREFIX)) {
                $oldTime = trim(explode(
                    '->',
                    substr($time, strlen(self::REPLACED_PREFIX)),
                    2
                )[0] ?? '');
                if ($oldTime !== '') {
                    $replacedTimes[$oldTime] = true;
                }
                continue;
            }

            if ($time !== '') {
                $activeDbSlots->put(substr($time, 0, 5), $slot);
            }
        }

        $defaults = $includeDefaults
            ? array_values(array_filter(
                self::DEFAULT_TIMES,
                fn ($time) => ! isset($replacedTimes[$time])
            ))
            : [];

        $times = collect($defaults)
            ->merge($activeDbSlots->keys())
            ->unique()
            ->sort()
            ->values();

        return [$times, $activeDbSlots];
    }

    public function containsTime(Collection $times, string $time): bool
    {
        $normalizedTime = substr($time, 0, 5);

        return $times->contains(
            fn ($candidate) => substr((string) $candidate, 0, 5) === $normalizedTime
        );
    }
}
