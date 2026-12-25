<?php

// Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
declare(strict_types=1);

namespace Tests;

use App\Tagging\Service\Core\Record\TagEntityCreateRecord;
use App\Tagging\Service\Core\Slug\TagSlugifier;
use App\Tagging\Service\Core\Slug\TagSlugPolicy;
use App\Tagging\Service\Core\TagCrudRepositoryInterface;
use PHPUnit\Framework\TestCase;

final class TagSlugCollisionTest extends TestCase
{
    public function testCollisionSuffixReservedBaseAndValidationStayOnTheExistingPolicy(): void
    {
        $occupied = [
            'tenant-a' => [
                'hello' => true,
                'hello-2' => true,
            ],
        ];
        $policy = new TagSlugPolicy($this->repository($occupied), new TagSlugifier(), ['sale']);

        self::assertSame('hello-3', $policy->make('tenant-a', 'Hello'));
        self::assertSame('sale-x', $policy->make('tenant-a', 'Sale'));
        self::assertSame('tag', $policy->make('tenant-a', '---'));
        self::assertFalse($policy->validate('a'));
        self::assertFalse($policy->validate('sale'));
        self::assertFalse($policy->validate('Hello'));
        self::assertTrue($policy->validate('hello-3'));
        self::assertTrue($policy->validate('sale-x'));

        $truncated = new TagSlugPolicy(
            $this->repository(['tenant-a' => ['hello' => true]]),
            new TagSlugifier(),
            [],
            4,
        );

        self::assertSame('he-2', $truncated->make('tenant-a', 'Hello'));
    }

    /** @param array<string, array<string, true>> $occupied */
    private function repository(array $occupied): TagCrudRepositoryInterface
    {
        return new class($occupied) implements TagCrudRepositoryInterface {
            /** @param array<string, array<string, true>> $occupied */
            public function __construct(private array $occupied)
            {
            }

            public function existsSlug(string $tenant, string $slug, ?string $excludeId = null): bool
            {
                return isset($this->occupied[$tenant][$slug]);
            }

            public function findById(string $tenant, string $id): ?array
            {
                return null;
            }

            public function create(string $tenant, TagEntityCreateRecord $record): array
            {
                return [];
            }

            public function patch(string $tenant, string $id, array $patch): void
            {
            }

            public function delete(string $tenant, string $id): void
            {
            }
        };
    }
}
