<?php

namespace Tests\Feature;

use Database\Seeders\CustomerSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_sample_customer_is_created_on_a_local_computer(): void
    {
        $this->app['env'] = 'local';

        $this->seed(CustomerSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'customer@laundry.com', 'role' => 'customer']);
    }

    public function test_sample_customer_is_never_created_on_a_server(): void
    {
        foreach (['production', 'staging'] as $environment) {
            $this->app['env'] = $environment;

            (new CustomerSeeder)->setContainer($this->app)->__invoke();

            $this->assertDatabaseMissing('users', ['email' => 'customer@laundry.com']);
        }
    }
}
