<?php

namespace App\Services;

use App\Enums\SpotType;
use App\Models\ParkingSpot;
use Illuminate\Support\Collection;

class ConsecutiveSpotFinder
{
    /**
     * @param  Collection<int, ParkingSpot>  $spots
     * @return Collection<int, ParkingSpot>|null
     */
    public function findConsecutive(Collection $spots, int $requiredCount): ?Collection
    {
        if ($spots->count() < $requiredCount) {
            return null;
        }

        $ordered = $spots->sortBy('position')->values();

        for ($index = 0; $index <= $ordered->count() - $requiredCount; $index++) {
            $window = $ordered->slice($index, $requiredCount)->values();

            if ($this->isConsecutiveWindow($window)) {
                return $window;
            }
        }

        return null;
    }

    /**
     * @param  Collection<int, ParkingSpot>  $spots
     */
    public function countConsecutiveWindows(Collection $spots, int $requiredCount): int
    {
        if ($spots->count() < $requiredCount) {
            return 0;
        }

        $ordered = $spots->sortBy('position')->values();
        $count = 0;

        for ($index = 0; $index <= $ordered->count() - $requiredCount; $index++) {
            $window = $ordered->slice($index, $requiredCount)->values();

            if ($this->isConsecutiveWindow($window)) {
                $count++;
            }
        }

        return $count;
    }

    /**
     * @param  Collection<int, ParkingSpot>  $carSpots  available car spots in a section
     */
    public function findVanSpots(Collection $carSpots): ?Collection
    {
        return $this->findConsecutive($carSpots, 3);
    }

    /**
     * @param  Collection<int, ParkingSpot>  $sectionsSpots  grouped by section externally
     */
    public function countVanWindowsAcrossSections(Collection $sectionsSpots): int
    {
        return $sectionsSpots
            ->groupBy('section_id')
            ->sum(fn (Collection $sectionSpots) => $this->countConsecutiveWindows(
                $sectionSpots->filter(fn (ParkingSpot $spot) => $spot->type === SpotType::Car),
                3
            ));
    }

    /**
     * @param  Collection<int, ParkingSpot>  $window
     */
    private function isConsecutiveWindow(Collection $window): bool
    {
        for ($index = 1; $index < $window->count(); $index++) {
            $previous = $window[$index - 1];
            $current = $window[$index];

            if ($current->position !== $previous->position + 1) {
                return false;
            }
        }

        return true;
    }
}
