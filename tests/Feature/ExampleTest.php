<?php

/**
 * ExampleTest.php
 *
 * Author: Kanatas Dimitrios (labschool.gr)
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertOk()
        ->assertSee(asset('images/logo-exams-wordmark.png'))
        ->assertSee(asset('images/favicon-exams.svg'))
        ->assertSee(asset('images/logo-exams-mark.png'));
});

it('declares the real dimensions of the default social preview image', function () {
    [$width, $height] = getimagesize(public_path('images/og-exams.png'));

    $this->get('/')
        ->assertOk()
        ->assertSee('<meta property="og:image" content="'.asset('images/og-exams.png').'">', false)
        ->assertSee('<meta property="og:image:width" content="'.$width.'">', false)
        ->assertSee('<meta property="og:image:height" content="'.$height.'">', false);
});

it('hides the source code link from the quiz join page while keeping it in public legal pages', function () {
    config()->set('app.source_url', 'https://example.com/source');

    $this->get('/')
        ->assertOk()
        ->assertDontSee('https://example.com/source', false)
        ->assertDontSee(__('navigation.source_code'));

    $this->get('/terms')
        ->assertOk()
        ->assertSee('https://example.com/source', false)
        ->assertSee(__('navigation.source_code'));
});

it('can cache application routes for production deployments', function () {
    $this->artisan('route:cache')->assertExitCode(0);

    $this->artisan('route:clear')->assertExitCode(0);
});
