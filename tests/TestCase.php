<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Str;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Blade layouts use @vite; tests should not depend on a built manifest.
        $this->withoutVite();
    }

    /**
     * A random password that satisfies the app's rules (8+ chars, mixed case, a digit).
     * Generated at runtime so no credential-like literals live in the repo.
     */
    protected function strongPassword(): string
    {
        return Str::password(16, symbols: false);
    }
}
