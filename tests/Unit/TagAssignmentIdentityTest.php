<?php

declare(strict_types=1);

namespace App\Tagging\Tests\Unit;

use App\Tagging\Entity\Tag\TagAssignmentEntity;
use PHPUnit\Framework\TestCase;

final class TagAssignmentIdentityTest extends TestCase
{
    public function testCreateStoresTrimmedAssignmentIdentity(): void
    {
        $assignment = TagAssignmentEntity::create(' tenant ', ' assignment-1 ', ' tag-1 ', ' product ', ' product-1 ');

        self::assertSame('assignment-1', $assignment->id());
        self::assertSame('tenant', $assignment->tenant());
        self::assertSame('tag-1', $assignment->tagId());
        self::assertSame('product', $assignment->assignedType());
        self::assertSame('product-1', $assignment->assignedId());
    }

    public function testConstructorRejectsPaddedOrEmptyIdentity(): void
    {
        $cases = [
            ['', 'tenant', 'tag-1', 'product', 'product-1'],
            [' assignment-1 ', 'tenant', 'tag-1', 'product', 'product-1'],
            ['assignment-1', ' tenant ', 'tag-1', 'product', 'product-1'],
            ['assignment-1', 'tenant', ' tag-1 ', 'product', 'product-1'],
            ['assignment-1', 'tenant', 'tag-1', ' product ', 'product-1'],
            ['assignment-1', 'tenant', 'tag-1', 'product', ' product-1 '],
        ];

        foreach ($cases as [$id, $tenant, $tagId, $type, $assignedId]) {
            try {
                new TagAssignmentEntity($id, $tenant, $tagId, $type, $assignedId);
                self::fail('Expected a non-canonical assignment identity to be rejected.');
            } catch (\InvalidArgumentException $exception) {
                self::assertStringContainsString('non-empty trimmed value', $exception->getMessage());
            }
        }
    }
}
