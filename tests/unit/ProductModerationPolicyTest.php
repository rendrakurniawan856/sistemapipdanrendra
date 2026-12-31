<?php

use App\Libraries\ProductModerationPolicy;
use PHPUnit\Framework\TestCase;

final class ProductModerationPolicyTest extends TestCase
{
    public function testRejectsAlcoholicProductNames(): void
    {
        $this->assertTrue(ProductModerationPolicy::isProhibited([
            'name' => 'Arak Bali',
        ]));
    }

    public function testRejectsAlcoholTermsInDescription(): void
    {
        $this->assertTrue(ProductModerationPolicy::isProhibited([
            'name' => 'Minuman tradisional',
            'description' => 'Mengandung minuman keras.',
        ]));
    }

    public function testAllowsRegularDrinksAndAvoidsPartialWordMatches(): void
    {
        $this->assertFalse(ProductModerationPolicy::isProhibited([
            'name' => 'Teh Biru',
            'description' => 'Minuman teh segar.',
        ]));
    }
}
