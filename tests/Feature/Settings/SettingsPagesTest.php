<?php

use App\Models\User;

test('the settings pages open', function (string $address) {
    $this->actingAs(User::factory()->create())->get($address)->assertOk();
})->with(['/settings/profile', '/settings/password', '/settings/appearance']);
