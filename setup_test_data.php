<?php

$society = App\Models\Society::firstOrCreate(['name' => 'Test Society', 'address' => 'Test Address', 'registration_number' => 'REG123']);
$wing = App\Models\Wing::firstOrCreate(['society_id' => $society->id, 'name' => 'A Wing']);
$flat = App\Models\Flat::firstOrCreate(['wing_id' => $wing->id, 'flat_number' => '101', 'type' => '2BHK', 'status' => 'Occupied']);

$admin = App\Models\User::updateOrCreate(['email' => 'admin_test@society.com'], ['name' => 'Test Admin', 'password' => bcrypt('password'), 'role' => 'admin']);
$member = App\Models\User::updateOrCreate(['email' => 'member_test@society.com'], ['name' => 'Test Member', 'password' => bcrypt('password'), 'role' => 'member', 'phone' => '1234567890']);
$gatekeeper = App\Models\User::updateOrCreate(['email' => 'gatekeeper_test@society.com'], ['name' => 'Test Gatekeeper', 'password' => bcrypt('password'), 'role' => 'gatekeeper']);

if(!$member->flats()->where('flat_id', $flat->id)->exists()) {
    $member->flats()->attach($flat->id, ['is_owner' => true, 'occupancy_status' => 'Residing']);
}
echo 'Test data setup complete.';
