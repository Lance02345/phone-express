<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Christmas theme
    |--------------------------------------------------------------------------
    |
    | Adds the festive touches (red accents, header candy stripe, snowfall, the
    | offers teaser, gift finder and gift tags) on top of the editorial theme.
    | See App\Support\FestiveSeason for the logic and the wording.
    |
    | "auto" shows it between the dates below (inclusive, month-day), so it
    | switches itself off after the holidays. Set CHRISTMAS_THEME=true or
    | false in .env to force it on or off.
    |
    */

    'christmas' => [
        'mode' => env('CHRISTMAS_THEME', 'auto'),
        'starts' => '12-01',
        'ends' => '01-06',
        'timezone' => 'Africa/Nairobi',

        // From this date the wording switches from Christmas to Boxing Day / New Year.
        // CHRISTMAS_PHASE=christmas or new-year forces one (for previewing).
        'new_year_from' => '12-26',
        'phase' => env('CHRISTMAS_PHASE'),

        // When the offers go live, set CHRISTMAS_OFFERS_LIVE=true and the
        // teaser switches from "coming soon" to linking to the catalogue.
        'offers_live' => (bool) env('CHRISTMAS_OFFERS_LIVE', false),
    ],

];
