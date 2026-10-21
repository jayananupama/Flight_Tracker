<?php

namespace Tests\Feature;

use Tests\TestCase;

class SriLankaPackagesTest extends TestCase
{
    public function test_home_page_shows_the_east_coast_tour_package(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('The East Coast Escape')
            ->assertSee('Colombo · Polonnaruwa · Trincomalee · Passikudah')
            ->assertSee('US$1,341')
            ->assertSee('data-plan-package="east-coast"', false);
    }
}
