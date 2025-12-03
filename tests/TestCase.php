<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Core\Services\TenantService;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Limpa o tenant atual antes de cada teste
     */
    protected function setUp(): void
    {
        parent::setUp();
        TenantService::clearCurrentTenant();
    }

    /**
     * Limpa o tenant atual após cada teste
     */
    protected function tearDown(): void
    {
        TenantService::clearCurrentTenant();
        parent::tearDown();
    }
}
