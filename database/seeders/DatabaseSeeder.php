<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MovingCompanyOpsRecord;
use App\Models\MovingCompanyOpsParty;
use App\Models\MovingCompanyOpsCash;
use App\Models\MovingCompanyOpsCrew;
use App\Models\MovingCompanyOpsSupply;
use App\Models\MovingCompanyOpsDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Clearhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000874',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@moving-company-ops.test'],
            [
                'name' => 'Elena Moreau Clearhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000008741',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@moving-company-ops.test'],
            [
                'name' => 'Jonas Costa Clearhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000008742',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearhall',
            'legal_name' => 'Clearhall Moving Company',
            'tagline' => 'Moving Company in Auckland',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '974 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000874',
            'company_email' => 'hello@moving-company-ops.test',
            'whatsapp' => '6400000874',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'CLEA-0874',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MovingCompanyOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Moving Company record 1 · Elena Moreau Clearhall · Clearhall'],
            [
                'job_title' => 'Moving Company record 1 · Elena Moreau Clearhall · Clearhall',
                'booked_for' => '2026-12-11 08:15:00',
                'charge_amt' => 2246.00,
                'desk_note' => 'Moving Company record 1 · Elena Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2246.00 NZD. It belongs on the Moving Company book and is not reused by another application.',
                'owner_name' => 'Elena Moreau Clearhall',
                'channel_name' => 'Elena Moreau Clearhall'
            ]
        );
        MovingCompanyOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Moving Company record 2 · Jonas Costa Clearhall · Clearhall'],
            [
                'job_title' => 'Moving Company record 2 · Jonas Costa Clearhall · Clearhall',
                'booked_for' => '2026-12-12 09:15:00',
                'charge_amt' => 2270.00,
                'desk_note' => 'Moving Company record 2 · Jonas Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2270.00 NZD. It belongs on the Moving Company book and is not reused by another application.',
                'owner_name' => 'Jonas Costa Clearhall',
                'channel_name' => 'Jonas Costa Clearhall'
            ]
        );
        MovingCompanyOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Moving Company record 3 · Ines Moreau Clearhall · Clearhall'],
            [
                'job_title' => 'Moving Company record 3 · Ines Moreau Clearhall · Clearhall',
                'booked_for' => '2026-12-13 10:15:00',
                'charge_amt' => 2294.00,
                'desk_note' => 'Moving Company record 3 · Ines Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2294.00 NZD. It belongs on the Moving Company book and is not reused by another application.',
                'owner_name' => 'Ines Moreau Clearhall',
                'channel_name' => 'Ines Moreau Clearhall'
            ]
        );
        MovingCompanyOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Moving Company record 4 · Hugo Costa Clearhall · Clearhall'],
            [
                'job_title' => 'Moving Company record 4 · Hugo Costa Clearhall · Clearhall',
                'booked_for' => '2026-12-14 11:15:00',
                'charge_amt' => 2318.00,
                'desk_note' => 'Moving Company record 4 · Hugo Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2318.00 NZD. It belongs on the Moving Company book and is not reused by another application.',
                'owner_name' => 'Hugo Costa Clearhall',
                'channel_name' => 'Hugo Costa Clearhall'
            ]
        );
        MovingCompanyOpsParty::query()->updateOrCreate(
            ['account_name' => 'Moving Company party 1 · Greta Moreau Clearhall · Clearhall'],
            [
                'account_name' => 'Moving Company party 1 · Greta Moreau Clearhall · Clearhall',
                'phone_no' => 'Auckland Phone 1',
                'city_name' => 'Greta Moreau Clearhall',
                'open_balance' => 2257.00,
                'credit_ok' => true,
                'account_note' => 'Moving Company party 1 · Greta Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2257.00 NZD. It belongs on the Accounts · Moving Company book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsParty::query()->updateOrCreate(
            ['account_name' => 'Moving Company party 2 · Luca Costa Clearhall · Clearhall'],
            [
                'account_name' => 'Moving Company party 2 · Luca Costa Clearhall · Clearhall',
                'phone_no' => 'Auckland Phone 2',
                'city_name' => 'Luca Costa Clearhall',
                'open_balance' => 2281.00,
                'credit_ok' => false,
                'account_note' => 'Moving Company party 2 · Luca Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2281.00 NZD. It belongs on the Accounts · Moving Company book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsParty::query()->updateOrCreate(
            ['account_name' => 'Moving Company party 3 · Freya Moreau Clearhall · Clearhall'],
            [
                'account_name' => 'Moving Company party 3 · Freya Moreau Clearhall · Clearhall',
                'phone_no' => 'Auckland Phone 3',
                'city_name' => 'Freya Moreau Clearhall',
                'open_balance' => 2305.00,
                'credit_ok' => true,
                'account_note' => 'Moving Company party 3 · Freya Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2305.00 NZD. It belongs on the Accounts · Moving Company book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsParty::query()->updateOrCreate(
            ['account_name' => 'Moving Company party 4 · Mateo Costa Clearhall · Clearhall'],
            [
                'account_name' => 'Moving Company party 4 · Mateo Costa Clearhall · Clearhall',
                'phone_no' => 'Auckland Phone 4',
                'city_name' => 'Mateo Costa Clearhall',
                'open_balance' => 2329.00,
                'credit_ok' => false,
                'account_note' => 'Moving Company party 4 · Mateo Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2329.00 NZD. It belongs on the Accounts · Moving Company book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Moving Company cash 1 · Clara Moreau Clearhall · Clearhall'],
            [
                'reference_code' => 'Moving Company cash 1 · Clara Moreau Clearhall · Clearhall',
                'approved_flag' => true,
                'net_amount' => 2268.00,
                'tax_amount' => 2268.00,
                'paid_amount' => 2268.00,
                'method_name' => 'cash'
            ]
        );
        MovingCompanyOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Moving Company cash 2 · Soren Costa Clearhall · Clearhall'],
            [
                'reference_code' => 'Moving Company cash 2 · Soren Costa Clearhall · Clearhall',
                'approved_flag' => false,
                'net_amount' => 2292.00,
                'tax_amount' => 2292.00,
                'paid_amount' => 2292.00,
                'method_name' => 'card'
            ]
        );
        MovingCompanyOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Moving Company cash 3 · Petra Moreau Clearhall · Clearhall'],
            [
                'reference_code' => 'Moving Company cash 3 · Petra Moreau Clearhall · Clearhall',
                'approved_flag' => true,
                'net_amount' => 2316.00,
                'tax_amount' => 2316.00,
                'paid_amount' => 2316.00,
                'method_name' => 'transfer'
            ]
        );
        MovingCompanyOpsCash::query()->updateOrCreate(
            ['reference_code' => 'Moving Company cash 4 · Nolan Costa Clearhall · Clearhall'],
            [
                'reference_code' => 'Moving Company cash 4 · Nolan Costa Clearhall · Clearhall',
                'approved_flag' => false,
                'net_amount' => 2340.00,
                'tax_amount' => 2340.00,
                'paid_amount' => 2340.00,
                'method_name' => 'credit'
            ]
        );
        MovingCompanyOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Moving Company crew 1 · Elena Moreau Clearhall · Clearhall'],
            [
                'phone_no' => 'Moving Company crew 1 · Elena Moreau Clearhall · Clearhall',
                'hired_on' => '2026-12-11',
                'station_name' => 'Elena Moreau Clearhall',
                'skill_name' => 'Elena Moreau Clearhall',
                'review_on' => '2026-12-11',
                'crew_note' => 'Moving Company crew 1 · Elena Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2279.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Moving Company crew 2 · Jonas Costa Clearhall · Clearhall'],
            [
                'phone_no' => 'Moving Company crew 2 · Jonas Costa Clearhall · Clearhall',
                'hired_on' => '2026-12-12',
                'station_name' => 'Jonas Costa Clearhall',
                'skill_name' => 'Jonas Costa Clearhall',
                'review_on' => '2026-12-12',
                'crew_note' => 'Moving Company crew 2 · Jonas Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2303.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Moving Company crew 3 · Ines Moreau Clearhall · Clearhall'],
            [
                'phone_no' => 'Moving Company crew 3 · Ines Moreau Clearhall · Clearhall',
                'hired_on' => '2026-12-13',
                'station_name' => 'Ines Moreau Clearhall',
                'skill_name' => 'Ines Moreau Clearhall',
                'review_on' => '2026-12-13',
                'crew_note' => 'Moving Company crew 3 · Ines Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2327.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Moving Company crew 4 · Hugo Costa Clearhall · Clearhall'],
            [
                'phone_no' => 'Moving Company crew 4 · Hugo Costa Clearhall · Clearhall',
                'hired_on' => '2026-12-14',
                'station_name' => 'Hugo Costa Clearhall',
                'skill_name' => 'Hugo Costa Clearhall',
                'review_on' => '2026-12-14',
                'crew_note' => 'Moving Company crew 4 · Hugo Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2351.00 NZD. It belongs on the Crew · Auckland book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Moving Company supply 1 · Greta Moreau Clearhall · Clearhall'],
            [
                'contact_name' => 'Moving Company supply 1 · Greta Moreau Clearhall · Clearhall',
                'min_order' => 66,
                'quality_ok' => true,
                'tax_number' => 'Auckland Tax number 1',
                'last_cost' => 2290.00,
                'next_delivery' => '2026-12-11'
            ]
        );
        MovingCompanyOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Moving Company supply 2 · Luca Costa Clearhall · Clearhall'],
            [
                'contact_name' => 'Moving Company supply 2 · Luca Costa Clearhall · Clearhall',
                'min_order' => 71,
                'quality_ok' => false,
                'tax_number' => 'Auckland Tax number 2',
                'last_cost' => 2314.00,
                'next_delivery' => '2026-12-12'
            ]
        );
        MovingCompanyOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Moving Company supply 3 · Freya Moreau Clearhall · Clearhall'],
            [
                'contact_name' => 'Moving Company supply 3 · Freya Moreau Clearhall · Clearhall',
                'min_order' => 76,
                'quality_ok' => true,
                'tax_number' => 'Auckland Tax number 3',
                'last_cost' => 2338.00,
                'next_delivery' => '2026-12-13'
            ]
        );
        MovingCompanyOpsSupply::query()->updateOrCreate(
            ['contact_name' => 'Moving Company supply 4 · Mateo Costa Clearhall · Clearhall'],
            [
                'contact_name' => 'Moving Company supply 4 · Mateo Costa Clearhall · Clearhall',
                'min_order' => 81,
                'quality_ok' => false,
                'tax_number' => 'Auckland Tax number 4',
                'last_cost' => 2362.00,
                'next_delivery' => '2026-12-14'
            ]
        );
        MovingCompanyOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Moving Company diary 1 · Clara Moreau Clearhall · Clearhall'],
            [
                'location_name' => 'Moving Company diary 1 · Clara Moreau Clearhall · Clearhall',
                'entry_body' => 'Moving Company diary 1 · Clara Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2301.00 NZD. It belongs on the Diary · Clearhall book and is not reused by another application.',
                'minutes_spent' => 66,
                'public_flag' => true,
                'next_step' => 'Auckland Next step 1',
                'diary_note' => 'Moving Company diary 1 · Clara Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2301.00 NZD. It belongs on the Diary · Clearhall book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Moving Company diary 2 · Soren Costa Clearhall · Clearhall'],
            [
                'location_name' => 'Moving Company diary 2 · Soren Costa Clearhall · Clearhall',
                'entry_body' => 'Moving Company diary 2 · Soren Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2325.00 NZD. It belongs on the Diary · Clearhall book and is not reused by another application.',
                'minutes_spent' => 71,
                'public_flag' => false,
                'next_step' => 'Auckland Next step 2',
                'diary_note' => 'Moving Company diary 2 · Soren Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2325.00 NZD. It belongs on the Diary · Clearhall book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Moving Company diary 3 · Petra Moreau Clearhall · Clearhall'],
            [
                'location_name' => 'Moving Company diary 3 · Petra Moreau Clearhall · Clearhall',
                'entry_body' => 'Moving Company diary 3 · Petra Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2349.00 NZD. It belongs on the Diary · Clearhall book and is not reused by another application.',
                'minutes_spent' => 76,
                'public_flag' => true,
                'next_step' => 'Auckland Next step 3',
                'diary_note' => 'Moving Company diary 3 · Petra Moreau Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2349.00 NZD. It belongs on the Diary · Clearhall book and is not reused by another application.'
            ]
        );
        MovingCompanyOpsDiary::query()->updateOrCreate(
            ['location_name' => 'Moving Company diary 4 · Nolan Costa Clearhall · Clearhall'],
            [
                'location_name' => 'Moving Company diary 4 · Nolan Costa Clearhall · Clearhall',
                'entry_body' => 'Moving Company diary 4 · Nolan Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2373.00 NZD. It belongs on the Diary · Clearhall book and is not reused by another application.',
                'minutes_spent' => 81,
                'public_flag' => false,
                'next_step' => 'Auckland Next step 4',
                'diary_note' => 'Moving Company diary 4 · Nolan Costa Clearhall · Clearhall is a local business row for Clearhall in Auckland, New Zealand. The amount on this row is 2373.00 NZD. It belongs on the Diary · Clearhall book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'moving-company-ops-open'],
            [
                'title' => 'How Clearhall opens Moving Company',
                'excerpt' => 'In Auckland, Clearhall runs Moving Company as the daily book of the desk, from the first quote to the paid invoice.',
                'body' => 'Clearhall in Auckland runs Moving Company from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'moving-company-ops-monday'],
            [
                'title' => 'Moving Company Monday checklist',
                'category' => 'local business',
                'body' => 'Open Moving Company, then Money · Clearhall, then Diary · Clearhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
