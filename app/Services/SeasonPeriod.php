<?php

namespace App\Services;

use DateTimeImmutable;
use InvalidArgumentException;

/** Date-only policy, independent of Eloquent and the application clock. */
final class SeasonPeriod
{
    public static function validDate(?string $date): bool
    {
        if ($date === null || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date)) {
            return false;
        }
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    public static function contains(?string $start, ?string $end, ?string $date): bool
    {
        return self::validDate($date)
            && ($start === null || $date >= $start)
            && ($end === null || $date <= $end);
    }

    /** @param array<array{id:int,starts_on:?string,ends_on:?string,active:bool}> $periods */
    public static function validatePeriods(array $periods): void
    {
        if ($periods === []) {
            throw new InvalidArgumentException('Belum ada data musim.');
        }
        // Multiple seasons may share a boundary date; IDs reflect creation order.
        usort($periods, fn($a, $b) => strcmp($a['starts_on'] ?? '', $b['starts_on'] ?? '') ?: ((int) $a['id'] <=> (int) $b['id']));
        $previous = null;
        $activeCount = 0;
        foreach ($periods as $period) {
            $start = $period['starts_on'];
            $end = $period['ends_on'];
            if (($start !== null && !self::validDate($start))
                || ($end !== null && !self::validDate($end))
                || ($start !== null && $end !== null && $end < $start)
                || ($period['active'] && $end !== null)
                || (!$period['active'] && $end === null)
            ) {
                throw new InvalidArgumentException('Periode tidak valid: musim #' . $period['id']);
            }
            if ($period['active'] && ++$activeCount > 1) {
                throw new InvalidArgumentException('Terdapat lebih dari satu musim aktif.');
            }
            if ($previous !== null && ($previous['ends_on'] === null || $start === null || $start < $previous['ends_on'])) {
                throw new InvalidArgumentException('Periode musim bertumpang tindih: #' . $previous['id'] . ' dan #' . $period['id']);
            }
            $previous = $period;
        }
    }

    /** Return a unique owner for legacy backfill only; shared boundary dates stay ambiguous without season_id. */
    public static function owner(array $periods, ?string $date): ?int
    {
        $ids = [];
        foreach ($periods as $period) {
            if (self::contains($period['starts_on'], $period['ends_on'], $date)) {
                $ids[] = (int) $period['id'];
            }
        }
        return count($ids) === 1 ? $ids[0] : null;
    }

    public static function acceptsWrite(?int $activeId, ?int $originalId, ?string $start, ?string $end, ?string $date, string $today): bool
    {
        return $activeId !== null
            && ($originalId === null || $originalId === $activeId)
            && self::contains($start, $end, $date)
            && $date <= $today;
    }
}
