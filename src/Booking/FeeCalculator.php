<?php

/*
 * Full Name: [MUHAMMAD FARIS SYAHMI BIN ADAM MALIK]
 * Student Reg. Number: [18DIT25F1181]
 * Class: [DIT4B]
 * Track & Group: [SOFTWARE - SW4_G1]
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

namespace App\Booking;

class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {
        if (!isset($this->courts[$courtId])) {
            throw new \InvalidArgumentException("Invalid court ID.");
        }

        if ($hours < 1 || $hours > 4) {
            throw new \InvalidArgumentException(
                "Booking must be between 1 and 4 hours."
            );
        }

        $court = $this->courts[$courtId];
        $totalFee = 0;

        for ($i = 0; $i < $hours; $i++) {
            $currentTime = strtotime("+$i hours", strtotime($startTime));
            $hour = (int) date('H', $currentTime);

            if ($hour >= 17) {
                $totalFee += $court['peakRate'];
            } else {
                $totalFee += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }

        return (float) $totalFee;
    }
}
