<?php

declare(strict_types = 1);

test('unauthenticated user is redirected to tenant login if on tenant domain', function (): void {
    $response = $this->get('http://acme.localhost:8000/dashboard');
    $response->assertRedirect('http://acme.localhost:8000/login');
});
