<?php

use Inertia\Testing\AssertableInertia as Assert;

test('all public pages render successfully with expected inertia components', function (string $uri, string $component) {
    $response = $this->get($uri);

    $response
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    'home' => ['/', 'Welcome'],
    'about' => ['/about', 'About'],
    'portfolio' => ['/portfolio', 'Portfolio'],
    'learn' => ['/learn', 'Learn'],
    'resources' => ['/resources', 'Resources/Index'],
    'services' => ['/services', 'Services'],
    'contact' => ['/contact', 'Contact'],
]);
