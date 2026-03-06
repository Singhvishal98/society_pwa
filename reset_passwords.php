<?php
$admin = App\Models\User::where('role', 'admin')->first();
if($admin) { $admin->password = bcrypt('password'); $admin->save(); echo "Admin: {$admin->email}\n"; }

$member = App\Models\User::where('role', 'member')->first();
if($member) { $member->password = bcrypt('password'); $member->save(); echo "Member: {$member->email}\n"; }

$gatekeeper = App\Models\User::where('role', 'gatekeeper')->first();
if($gatekeeper) { $gatekeeper->password = bcrypt('password'); $gatekeeper->save(); echo "Gatekeeper: {$gatekeeper->email}\n"; }
