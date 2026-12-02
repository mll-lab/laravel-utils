<?php declare(strict_types=1);

use MLL\LaravelUtils\Collection\CollectionUtils;

use function PHPStan\Testing\assertType;

/** @var iterable<string, int> $values */
$list = CollectionUtils::fromValues($values);
assertType('Illuminate\Support\Collection<int, int>', $list);
