<?php

declare(strict_types=1);

use Rector\CodeQuality\Rector\Concat\DirnameDirConcatStringToDirectStringPathRector;
use Rector\Config\RectorConfig;
use Rector\Doctrine\Collection31\Rector\MethodCall\CriteriaOrderToSortDirectionRector;
use Rector\CodeQuality\Rector\If_\ExplicitNullableObjectInstanceRector;

return RectorConfig::configure()
    ->withPaths([__DIR__.'/src', __DIR__.'/config', __DIR__.'/tests'])
    ->withPhpSets()
    ->withComposerBased(phpunit: true, symfony: true, doctrine: true)
    ->withPreparedSets(
        deadCode: true,
        codeQuality: true,
        typeDeclarations: true,
    )
    ->withSkip([
        __DIR__.'/tests/App/config',
        // "null === $x" reads better than "!$x instanceof \Fully\Qualified\Name".
        ExplicitNullableObjectInstanceRector::class,
        // \SortDirection needs a newer doctrine/collections than the oldest supported one.
        CriteriaOrderToSortDirectionRector::class,
        // dirname(__DIR__) keeps paths free of "..".
        DirnameDirConcatStringToDirectStringPathRector::class,
    ]);
