<?php

namespace App\Support;

use App\Models\Phone;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * The Christmas offer phones (config/offers.php) and their slashed prices, while the festive offers are live.
 * Variants are matched through the legacy phone row the seeders create, by name.
 */
class ChristmasOffers
{
    /** @var array<int, int|null>|null legacy phone id => price before the offer */
    private static ?array $wasByPhoneId = null;

    /** @var Collection<int, ProductVariant>|null */
    private static ?Collection $drops = null;

    public static function live(): bool
    {
        return (bool) (FestiveSeason::context()['offers_live'] ?? false);
    }

    /**
     * @return array<int, array{0: string, 1: string}>  [icon, label]
     */
    public static function perks(): array
    {
        return config('offers.christmas.perks', []);
    }

    /**
     * @return array<int, int|null>
     */
    private static function wasByPhoneId(): array
    {
        if (self::$wasByPhoneId !== null) {
            return self::$wasByPhoneId;
        }

        $phones = config('offers.christmas.phones', []);

        return self::$wasByPhoneId = Phone::query()
            ->whereIn('name', array_keys($phones))
            ->pluck('id', 'name')
            ->mapWithKeys(fn (int $id, string $name) => [$id => $phones[$name]])
            ->all();
    }

    /**
     * @return array<int, int>
     */
    public static function phoneIds(): array
    {
        return self::live() ? array_keys(self::wasByPhoneId()) : [];
    }

    /**
     * Legacy phone ids of the offers that have a price before the offer listed.
     *
     * @return array<int, int>
     */
    public static function dropPhoneIds(): array
    {
        return self::live() ? array_keys(array_filter(self::wasByPhoneId(), fn (?int $was) => $was !== null)) : [];
    }

    public static function isOffer(?ProductVariant $variant): bool
    {
        return $variant !== null
            && self::live()
            && array_key_exists((int) $variant->legacy_phone_id, self::wasByPhoneId());
    }

    /** The price before the offer, only when it is above today's price. */
    public static function was(?ProductVariant $variant): ?int
    {
        if (! self::isOffer($variant) || $variant->price <= 0) {
            return null;
        }

        $was = self::wasByPhoneId()[(int) $variant->legacy_phone_id];

        return $was !== null && $was > $variant->price ? $was : null;
    }

    public static function saving(?ProductVariant $variant): int
    {
        $was = self::was($variant);

        return $was === null ? 0 : $was - $variant->price;
    }

    /** Narrow a variant query to the offer phones. */
    public static function scope(Builder $query): Builder
    {
        return $query->whereIn('legacy_phone_id', self::phoneIds() ?: [0]);
    }

    /**
     * The slashed offers, biggest saving first.
     *
     * @return Collection<int, ProductVariant>
     */
    public static function priceDrops(?int $limit = null): Collection
    {
        if (! self::live()) {
            return collect();
        }

        if (self::$drops === null) {
            $ids = array_keys(array_filter(self::wasByPhoneId(), fn (?int $was) => $was !== null));

            self::$drops = ProductVariant::query()
                ->published()
                ->with(['product.brand', 'media'])
                ->whereIn('legacy_phone_id', $ids ?: [0])
                ->get()
                ->filter(fn (ProductVariant $variant) => self::saving($variant) > 0)
                ->sortByDesc(fn (ProductVariant $variant) => self::saving($variant))
                ->values();
        }

        return $limit === null ? self::$drops : self::$drops->take($limit);
    }

    public static function biggestSaving(): int
    {
        return (int) self::priceDrops()->map(fn (ProductVariant $variant) => self::saving($variant))->max();
    }

    /** Forget the cached lookups (tests, long-running workers). */
    public static function flush(): void
    {
        self::$wasByPhoneId = null;
        self::$drops = null;
    }
}
