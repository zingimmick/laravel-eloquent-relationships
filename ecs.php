<?php

declare(strict_types=1);

use Symplify\EasyCodingStandard\Config\ECSConfig;
use Zing\CodingStandard\Set\ECSSetList;

return ECSConfig::configure()
    ->withSets([ECSSetList::PHP_82, ECSSetList::CUSTOM])
    ->withParallel()
    ->withSkip([
        \PHP_CodeSniffer\Standards\PSR1\Sniffs\Classes\ClassDeclarationSniff::class => ['*/migrations/*'],
        \PhpCsFixer\Fixer\ReturnNotation\SimplifiedNullReturnFixer::class => [
            __DIR__ . '/src/Relations/BelongsToOne.php',
            __DIR__ . '/src/Relations/MorphToOne.php',
        ],
    ])
    ->withPaths([__DIR__ . '/src', __DIR__ . '/tests', __DIR__ . '/ecs.php', __DIR__ . '/rector.php']);

