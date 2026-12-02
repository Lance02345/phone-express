<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * The storefront's festive season (see config/seasonal.php): whether it is on, which phase it is in
 * (Christmas until 25 Dec, then New Year), and the wording each phase uses.
 */
class FestiveSeason
{
    public const CHRISTMAS = 'christmas';

    public const NEW_YEAR = 'new-year';

    public static function today(): Carbon
    {
        return now(config('seasonal.christmas.timezone', 'Africa/Nairobi'));
    }

    public static function isActive(): bool
    {
        $mode = config('seasonal.christmas.mode', 'auto');

        if (is_bool($mode)) {
            return $mode;
        }

        $mode = strtolower((string) $mode);

        if (in_array($mode, ['true', 'on', '1'], true)) {
            return true;
        }

        if (in_array($mode, ['false', 'off', '0'], true)) {
            return false;
        }

        $today = self::today()->format('m-d');
        $starts = config('seasonal.christmas.starts', '12-01');
        $ends = config('seasonal.christmas.ends', '01-06');

        // The window wraps over New Year, e.g. 12-01 .. 01-06.
        return $starts <= $ends
            ? $today >= $starts && $today <= $ends
            : $today >= $starts || $today <= $ends;
    }

    /**
     * "christmas" up to Christmas Day, "new-year" from the switch-over date (26 Dec) and into January.
     * CHRISTMAS_PHASE in .env forces one (handy for previewing).
     */
    public static function phase(): string
    {
        $forced = config('seasonal.christmas.phase');
        if (in_array($forced, [self::CHRISTMAS, self::NEW_YEAR], true)) {
            return $forced;
        }

        $today = self::today();

        if ($today->month !== 12) {
            return self::NEW_YEAR;
        }

        return $today->format('m-d') >= config('seasonal.christmas.new_year_from', '12-26')
            ? self::NEW_YEAR
            : self::CHRISTMAS;
    }

    /**
     * Wording for the current phase, shared with every view as $festive (null outside the season).
     *
     * @return array<string, mixed>|null
     */
    public static function context(): ?array
    {
        if (! self::isActive()) {
            return null;
        }

        $phase = self::phase();
        $today = self::today();
        $offersLive = (bool) config('seasonal.christmas.offers_live');
        $christmas = $phase === self::CHRISTMAS;
        $newYear = $today->month === 12 ? $today->year + 1 : $today->year;

        // Boxing Day wording only while it is still that week.
        $offers = $christmas ? 'Christmas offers' : ($today->month === 12 ? 'Boxing Day & New Year deals' : 'New Year deals');

        return [
            'phase' => $phase,
            'is_christmas' => $christmas,
            'offers_live' => $offersLive,
            'status' => $offersLive ? 'now live' : 'coming soon',

            // "Christmas offers" / "Boxing Day & New Year deals" / "New Year deals"
            'offers' => $offers,
            'occasion' => $christmas ? 'Christmas' : 'New Year',
            'kicker' => $christmas ? "Season's greetings" : "Happy New Year {$newYear}",
            'section_kicker' => $christmas ? 'Christmas at Digital District' : 'A new year at Digital District',
            'collection' => $christmas ? 'The Christmas collection' : 'The New Year collection',
            'greeting' => $christmas
                ? 'Merry Christmas & a happy New Year from all of us at Digital District Kenya.'
                : "Happy New Year from all of us at Digital District Kenya. Here’s to {$newYear}.",

            'gift_finder_title' => $christmas ? 'Find a gift by budget' : 'Treat yourself, by budget',
            'gift_finder_copy' => $christmas
                ? 'Shopping for someone? Start with what you want to spend.'
                : 'New year, new phone. Start with what you want to spend.',

            // Countdown target, worked out in the visitor's local time by the page script.
            'countdown' => $christmas ? 'christmas' : 'new-year',
            'countdown_label' => $christmas ? 'Until Christmas Day' : "Until {$newYear}",
            'countdown_done' => $christmas
                ? 'Merry Christmas & a happy New Year from Digital District'
                : "Happy New Year {$newYear} from Digital District",
        ];
    }
}
