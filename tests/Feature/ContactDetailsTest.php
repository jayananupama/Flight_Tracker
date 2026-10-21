<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactDetailsTest extends TestCase
{
    public function test_home_page_shows_contact_details_and_worldwide_service_area(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('mailto:anupamajayan103@gmail.com')
            ->assertSee('tel:0702495305')
            ->assertSee('070 249 5305')
            ->assertSee('Worldwide · Online travel planning')
            ->assertSee('id="contact-form"', false)
            ->assertSee('We don’t store form messages on this site.');
    }
}
