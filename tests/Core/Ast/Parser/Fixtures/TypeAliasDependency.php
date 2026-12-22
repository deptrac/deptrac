<?php

declare(strict_types=1);

namespace Tests\Deptrac\Deptrac\Core\Ast\Parser\Fixtures;

/**
 * @template T of object
 *
 * @phpstan-type PhpstanAlias array<string, mixed>
 * @psalm-type PsalmAlias = list<string>
 *
 * @phpstan-import-type PhpstanExported from TypeAliasProvider
 * @phpstan-import-type PhpstanOriginal from TypeAliasProvider as PhpstanRenamed
 * @psalm-import-type PsalmExported from TypeAliasProvider
 * @psalm-import-type PsalmOriginal from TypeAliasProvider as PsalmRenamed
 */
final class TypeAliasDependency
{
    /**
     * @param T $template
     * @param PhpstanAlias $phpstanAlias
     * @param PsalmAlias $psalmAlias
     */
    public function aliases(object $template, array $phpstanAlias, array $psalmAlias): void
    {
    }

    /**
     * @param PhpstanExported $phpstanExported
     * @param PhpstanRenamed $phpstanRenamed
     * @param PsalmExported $psalmExported
     * @param PsalmRenamed $psalmRenamed
     */
    public function importedAliases(array $phpstanExported, array $phpstanRenamed, array $psalmExported, array $psalmRenamed): void
    {
    }

    /**
     * @param TypeAliasProvider $provider
     */
    public function realClass($provider): void
    {
    }
}

/**
 * @phpstan-type PhpstanExported array<string, mixed>
 * @phpstan-type PhpstanOriginal array<string, mixed>
 *
 * @psalm-type PsalmExported = list<string>
 * @psalm-type PsalmOriginal = list<string>
 */
final class TypeAliasProvider
{
}
