<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Christmas offers
    |--------------------------------------------------------------------------
    |
    | The phones on the Christmas price list (18 Dec 2026), keyed by the name
    | the seeders give them. The value is the price before the offer, shown
    | struck through next to today's price; null marks a phone that is on the
    | offer (badge, perks, offers filter) without a price drop to show.
    |
    | Only shown while the festive offers are live (config/seasonal.php), and
    | a "was" price is only shown while it is above the phone's current price.
    |
    */

    'christmas' => [
        'perks' => [
            ['ri-shield-star-line', 'Clean Grade A+++ 5G units'],
            ['ri-file-shield-2-line', '6 months warranty'],
            ['ri-gift-line', 'Free accessories'],
            ['ri-flashlight-line', 'Super-fast charger included'],
        ],

        'phones' => [
            // Price drops
            'Samsung Galaxy S22+ 5G 256GB' => 40000,
            'Samsung Galaxy S22 Ultra 5G 256GB' => 55000,
            'Samsung Galaxy S22 Ultra 5G 512GB' => 60000,
            'Samsung Galaxy S23 Ultra 5G 256GB' => 67000,
            'Samsung Galaxy S24 5G 128GB' => 50000,
            'Samsung Galaxy S24 5G 256GB' => 55000,
            'Samsung Galaxy S24+ 5G 256GB' => 65000,
            'Samsung Galaxy S24+ 5G 512GB' => 67000,
            'Samsung Galaxy S24 Ultra 5G 256GB' => 85000,
            'Samsung Galaxy S24 Ultra 5G 512GB' => 90000,
            'Samsung Galaxy S25 Ultra 5G 256GB' => 100000,
            'Samsung Galaxy S25 Ultra 5G 512GB' => 110000,
            'Samsung Galaxy Fold 7 512GB' => 157000,

            // On offer at the listed price (new to the list, or price unchanged)
            'Samsung Galaxy Note 10 5G 256GB' => null,
            'Samsung Galaxy Note 10+ 5G 256GB' => null,
            'Samsung Galaxy Note 20 5G 128GB' => null,
            'Samsung Galaxy Note 20 5G 256GB' => null,
            'Samsung Galaxy Note 20 Ultra 5G 128GB' => null,
            'Samsung Galaxy Note 20 Ultra 5G 256GB' => null,
            'Samsung Galaxy S20FE 5G 128GB' => null,
            'Samsung Galaxy S21 5G 128GB' => null,
            'Samsung Galaxy S21 5G 256GB' => null,
            'Samsung Galaxy S21FE 5G 128GB' => null,
            'Samsung Galaxy S21FE 5G 256GB' => null,
            'Samsung Galaxy S21+ 5G 128GB' => null,
            'Samsung Galaxy S21+ 5G 256GB' => null,
            'Samsung Galaxy S21 Ultra 5G 128GB' => null,
            'Samsung Galaxy S21 Ultra 5G 256GB' => null,
            'Samsung Galaxy S22 5G 128GB' => null,
            'Samsung Galaxy S22 5G 256GB' => null,
            'Samsung Galaxy S22+ 5G 128GB' => null,
            'Samsung Galaxy S22 Ultra 5G 128GB' => null,
            'Samsung Galaxy S23FE 5G 128GB' => null,
            'Samsung Galaxy S23FE 5G 256GB' => null,
            'Samsung Galaxy S23 5G 128GB' => null,
            'Samsung Galaxy S23 5G 256GB' => null,
            'Samsung Galaxy S23+ 5G 256GB' => null,
            'Samsung Galaxy S23+ 5G 512GB' => null,
            'Samsung Galaxy S23 Ultra 5G 512GB' => null,
            'Samsung Galaxy S24FE 5G 128GB' => null,
            'Samsung Galaxy S24FE 5G 256GB' => null,
            'Samsung Galaxy S24 5G 512GB' => null,
            'Samsung Galaxy S25 5G 128GB' => null,
            'Samsung Galaxy S25 5G 256GB' => null,
            'Samsung Galaxy S25 5G 512GB' => null,
            'Samsung Galaxy S25+ 5G 256GB' => null,
            'Samsung Galaxy S25+ 5G 512GB' => null,
            'Samsung Galaxy Fold 4 5G 256GB' => null,
            'Samsung Galaxy Fold 5 5G 256GB' => null,
            'Samsung Galaxy Fold 5 5G 512GB' => null,
            'Samsung Galaxy Fold 6 5G 256GB' => null,
            'Samsung Galaxy Fold 6 5G 512GB' => null,
            'Samsung Galaxy Fold 7 5G 256GB' => null,
            'Google Pixel 9 Pro 5G 256GB' => null,
            'Google Pixel 9 Pro 5G 512GB' => null,
            'Google Pixel 9 Pro XL 5G 256GB' => null,
        ],
    ],

];
