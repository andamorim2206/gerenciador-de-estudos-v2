<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_check_responds_successfully(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_uses_the_dedicated_mysql_test_database(): void
    {
        $this->assertSame('mysql', DB::getDriverName());
        $this->assertSame('gerenciador_estudo_test', DB::selectOne('select database() as name')->name);
    }
}
