<?php

namespace Tests\Feature;

use Tests\TestCase;

class RaceCalculatorControllerTest extends TestCase
{
    public function test_get_teszt_shows_default_form(): void
    {
        $this->get('/teszt')
            ->assertOk()
            ->assertSee('Forma-1 kalkulátor')
            ->assertSee('name="a"', false)
            ->assertSee('name="b"', false)
            ->assertSee('value="speed"', false);
    }

    public function test_post_teszt_race_distance(): void
    {
        $this->post('/teszt', ['a' => 5.412, 'b' => 57, 'op' => 'distance'])
            ->assertOk()
            ->assertSee('5,412 km × 57 kör =')
            ->assertSee('308,48 km');
    }

    public function test_post_teszt_average_speed_formats_decimal_result(): void
    {
        $this->post('/teszt', ['a' => 305, 'b' => 1.5, 'op' => 'speed'])
            ->assertOk()
            ->assertSee('305 km ÷ 1,5 óra =')
            ->assertSee('203,33 km/h');
    }

    public function test_post_teszt_lap_time_with_zero_laps_shows_error(): void
    {
        $this->post('/teszt', ['a' => 5400, 'b' => 0, 'op' => 'laptime'])
            ->assertOk()
            ->assertSee('A körszám nem lehet nulla!');
    }
}
