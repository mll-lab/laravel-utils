<?php declare(strict_types=1);

namespace MLL\LaravelUtils\Collection;

use Illuminate\Support\Collection;
use PhpParser\Node\Expr\StaticCall;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\MethodReflection;
use PHPStan\Type\DynamicStaticMethodReturnTypeExtension;
use PHPStan\Type\Generic\GenericObjectType;
use PHPStan\Type\Generic\TemplateMixedType;
use PHPStan\Type\IntegerType;
use PHPStan\Type\Type;
use PHPStan\Type\TypeCombinator;
use PHPStan\Type\UnionType;

/**
 * Keeps elements that are not certainly iterable, such as instances of non-final classes.
 */
class FlattenOnceReturnTypeExtension implements DynamicStaticMethodReturnTypeExtension
{
    public function getClass(): string
    {
        return CollectionUtils::class;
    }

    public function isStaticMethodSupported(MethodReflection $methodReflection): bool
    {
        return $methodReflection->getName() === 'flattenOnce'
            && $methodReflection->getDeclaringClass()->getName() === CollectionUtils::class;
    }

    public function getTypeFromStaticMethodCall(MethodReflection $methodReflection, StaticCall $methodCall, Scope $scope): ?Type
    {
        $collectionArgument = $methodCall->getArgs()[0] ?? null;
        if ($collectionArgument === null || $collectionArgument->unpack) {
            return null;
        }

        $collectionType = $scope->getType($collectionArgument->value);
        $valueType = $collectionType->getTemplateType(Collection::class, 'TValue');
        if (! $valueType->isIterable()->maybe() || $valueType instanceof TemplateMixedType) {
            return null;
        }

        $valueTypes = $valueType instanceof UnionType
            ? $valueType->getTypes()
            : [$valueType];
        $flatTypes = array_map(
            static fn (Type $type): Type => $type->isIterable()->yes()
                ? $type->getIterableValueType()
                : $type,
            $valueTypes,
        );

        $flattensNothing = $flatTypes === $valueTypes;

        return new GenericObjectType(Collection::class, [
            new IntegerType(),
            $flattensNothing
                ? $valueType
                : TypeCombinator::union(...$flatTypes),
        ]);
    }
}
