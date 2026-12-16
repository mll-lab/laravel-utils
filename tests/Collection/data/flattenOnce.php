<?php declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Collection;
use MLL\LaravelUtils\Collection\CollectionUtils;
use MLL\LaravelUtils\Tests\Collection\InheritingCollectionUtils;
use MLL\LaravelUtils\Tests\Collection\OverridingCollectionUtils;

use function PHPStan\Testing\assertType;

/** @var Collection<int, array<int>> $nestedArrays */
assertType('Illuminate\Support\Collection<int, int>', CollectionUtils::flattenOnce($nestedArrays));

/** @var Collection<int, Collection<int, string>> $nestedCollections */
assertType('Illuminate\Support\Collection<int, string>', CollectionUtils::flattenOnce($nestedCollections));

/** @var Collection<int, ArrayObject<int, string>> $nestedArrayObjects */
assertType('Illuminate\Support\Collection<int, string>', CollectionUtils::flattenOnce($nestedArrayObjects));

/** @var Collection<int, stdClass> $objects */
assertType('Illuminate\Support\Collection<int, stdClass>', CollectionUtils::flattenOnce($objects));

/** @var Collection<int, int> $scalars */
assertType('Illuminate\Support\Collection<int, int>', CollectionUtils::flattenOnce($scalars));

/** @var Collection<int, int|array<int, string>> $mixedScalarsAndArrays */
assertType('Illuminate\Support\Collection<int, int|string>', CollectionUtils::flattenOnce($mixedScalarsAndArrays));

/** @var Collection<int, stdClass|Collection<int, string>> $mixedObjectsAndCollections */
assertType('Illuminate\Support\Collection<int, stdClass|string>', CollectionUtils::flattenOnce($mixedObjectsAndCollections));

/** @var Illuminate\Database\Eloquent\Collection<int, User> $users */
assertType('Illuminate\Support\Collection<int, App\Models\User>', CollectionUtils::flattenOnce($users));

assertType('Illuminate\Support\Collection<int, stdClass>', InheritingCollectionUtils::flattenOnce($objects));
assertType('Illuminate\Support\Collection<int, string>', OverridingCollectionUtils::flattenOnce($objects));

/** @var Collection<int, Collection<int, array<int, string>>> $packedArguments */
assertType('Illuminate\Support\Collection<int, string>', CollectionUtils::flattenOnce(...$packedArguments));

/**
 * @template TScalar of int|string
 *
 * @param Collection<int, TScalar> $scalars
 */
function flattenTemplatedScalars(Collection $scalars): void
{
    assertType('Illuminate\Support\Collection<int, TScalar of int|string (function flattenTemplatedScalars(), argument)>', CollectionUtils::flattenOnce($scalars));
}

/**
 * @template TScalarOrObject of int|stdClass
 *
 * @param Collection<int, TScalarOrObject> $scalarsOrObjects
 */
function flattenTemplatedScalarsOrObjects(Collection $scalarsOrObjects): void
{
    assertType('Illuminate\Support\Collection<int, TScalarOrObject of int|stdClass (function flattenTemplatedScalarsOrObjects(), argument)>', CollectionUtils::flattenOnce($scalarsOrObjects));
}

/**
 * @template TAnything
 *
 * @param Collection<int, TAnything> $anything
 */
function flattenTemplatedAnything(Collection $anything): void
{
    assertType('Illuminate\Support\Collection<int, mixed>', CollectionUtils::flattenOnce($anything));
}
