<?php

it('shows the tournament discovery homepage', function () {
    $this->get('/')
        ->assertOk()
        ->assertViewIs('tournaments')
        ->assertSeeText('Find your next')
        ->assertSee('id="tournament-grid"', false)
        ->assertSee('/css/tournament-site.css', false)
        ->assertSee('/js/tournament-site.js', false);
});
