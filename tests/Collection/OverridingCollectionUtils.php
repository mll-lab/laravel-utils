<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Tests\Collection;

use Illuminate\Support\Collection;
use MLL\LaravelUtils\Collection\CollectionUtils;

final class OverridingCollectionUtils extends CollectionUtils
{
    /** @return Collection<int, string> */
    public static function flattenOnce(Collection $collection): Collection // @phpstan-ignore method.childReturnType
    {
        return new Collection();
    }
}
