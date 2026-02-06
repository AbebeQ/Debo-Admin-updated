<?php

namespace App\Service;

class EthiopianDateService
{
    private const ETHIOPIAN_MONTHS = [
        1 => 'መስከረም',
        2 => 'ጥቅምት',
        3 => 'ህዳር',
        4 => 'ታህሳስ',
        5 => 'ጥር',
        6 => 'የካቲት',
        7 => 'መጋቢት',
        8 => 'ሚያዚያ',
        9 => 'ግንቦት',
        10 => 'ሰኔ',
        11 => 'ሐምሌ',
        12 => 'ነሐሴ',
        13 => 'ጳጉሜ'
    ];

    private const REFERENCE_GREGORIAN_YEAR = 2025;
    private const REFERENCE_GREGORIAN_MONTH = 12;
    private const REFERENCE_GREGORIAN_DAY = 16;
    
    private const REFERENCE_ETHIOPIAN_YEAR = 2018;
    private const REFERENCE_ETHIOPIAN_MONTH = 4;
    private const REFERENCE_ETHIOPIAN_DAY = 7;

    /**
     * Converts a Gregorian DateTime object to an Ethiopian date string.
     *
     * @param \DateTimeInterface $gregorianDate
     * @return string Formatted Ethiopian date (e.g., "7 ታህሳስ 2018 ዓ.ም")
     */
    public function gregorianToEthiopian(\DateTimeInterface $gregorianDate): string
    {
        $referenceDate = new \DateTime(sprintf('%d-%d-%d', 
            self::REFERENCE_GREGORIAN_YEAR, 
            self::REFERENCE_GREGORIAN_MONTH, 
            self::REFERENCE_GREGORIAN_DAY
        ));

        // Get difference in days
        $interval = $referenceDate->diff($gregorianDate);
        $daysDiff = (int)$interval->format('%r%a');

        $ethYear = self::REFERENCE_ETHIOPIAN_YEAR;
        $ethMonth = self::REFERENCE_ETHIOPIAN_MONTH;
        $ethDay = self::REFERENCE_ETHIOPIAN_DAY;

        if ($daysDiff >= 0) {
            $this->addDays($ethYear, $ethMonth, $ethDay, $daysDiff);
        } else {
            $this->subtractDays($ethYear, $ethMonth, $ethDay, abs($daysDiff));
        }

        return sprintf('%s %s %s ዓ.ም', $ethDay, self::ETHIOPIAN_MONTHS[$ethMonth], $ethYear);
    }

    private function addDays(int &$year, int &$month, int &$day, int $daysToAdd): void
    {
        while ($daysToAdd > 0) {
            $daysInMonth = $this->getDaysInMonth($year, $month);
            $remaining = $daysInMonth - $day;

            if ($daysToAdd <= $remaining) {
                $day += $daysToAdd;
                $daysToAdd = 0;
            } else {
                $daysToAdd -= ($remaining + 1);
                $day = 1;
                $month++;
                if ($month > 13) {
                    $month = 1;
                    $year++;
                }
            }
        }
    }

    private function subtractDays(int &$year, int &$month, int &$day, int $daysToSubtract): void
    {
        while ($daysToSubtract > 0) {
            if ($daysToSubtract < $day) {
                $day -= $daysToSubtract;
                $daysToSubtract = 0;
            } else {
                $daysToSubtract -= $day;
                $month--;
                if ($month < 1) {
                    $month = 13;
                    $year--;
                }
                $day = $this->getDaysInMonth($year, $month);
            }
        }
    }

    private function getDaysInMonth(int $year, int $month): int
    {
        if ($month === 13) {
            return ($year % 4 === 0) ? 6 : 5;
        }
        return 30;
    }
}
