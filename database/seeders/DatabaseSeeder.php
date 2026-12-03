<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiBusinessManagerRecord;
use App\Models\MultiBusinessManagerParty;
use App\Models\MultiBusinessManagerCash;
use App\Models\MultiBusinessManagerCrew;
use App\Models\MultiBusinessManagerSupply;
use App\Models\MultiBusinessManagerDiary;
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
                'name' => 'Pioneerpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6400000920',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-business-manager.test'],
            [
                'name' => 'Elena Horvat Pioneerpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+64000009201',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-business-manager.test'],
            [
                'name' => 'Jonas Silva Pioneerpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+64000009202',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerpoint',
            'legal_name' => 'Pioneerpoint Multi Business Manager',
            'tagline' => 'Multi Business Manager in Auckland',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'New Zealand',
            'city' => 'Auckland',
            'currency' => 'NZD',
            'address' => '1020 Queen Street, Auckland, New Zealand',
            'timezone' => 'Pacific/Auckland',
            'locale' => 'en_NZ',
            'company_phone' => '+6400000920',
            'company_email' => 'hello@multi-business-manager.test',
            'whatsapp' => '6400000920',
            'service_area' => 'Auckland, New Zealand',
            'tax_name' => 'GST',
            'tax_rate' => '15',
            'invoice_prefix' => 'PION-0920',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiBusinessManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Multi Business Manager record 1 · Elena Horvat Pioneerpoint · Pioneerpoint'],
            [
                'job_title' => 'Multi Business Manager record 1 · Elena Horvat Pioneerpoint · Pioneerpoint',
                'booked_for' => '2026-12-03 08:15:00',
                'charge_amt' => 3120.00,
                'location_name' => 'Elena Horvat Pioneerpoint',
                'handler_name' => 'Elena Horvat Pioneerpoint',
                'balance_due' => 3120.00
            ]
        );
        MultiBusinessManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Multi Business Manager record 2 · Jonas Silva Pioneerpoint · Pioneerpoint'],
            [
                'job_title' => 'Multi Business Manager record 2 · Jonas Silva Pioneerpoint · Pioneerpoint',
                'booked_for' => '2026-12-04 09:15:00',
                'charge_amt' => 3144.00,
                'location_name' => 'Jonas Silva Pioneerpoint',
                'handler_name' => 'Jonas Silva Pioneerpoint',
                'balance_due' => 3144.00
            ]
        );
        MultiBusinessManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Multi Business Manager record 3 · Ines Horvat Pioneerpoint · Pioneerpoint'],
            [
                'job_title' => 'Multi Business Manager record 3 · Ines Horvat Pioneerpoint · Pioneerpoint',
                'booked_for' => '2026-12-05 10:15:00',
                'charge_amt' => 3168.00,
                'location_name' => 'Ines Horvat Pioneerpoint',
                'handler_name' => 'Ines Horvat Pioneerpoint',
                'balance_due' => 3168.00
            ]
        );
        MultiBusinessManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Multi Business Manager record 4 · Hugo Silva Pioneerpoint · Pioneerpoint'],
            [
                'job_title' => 'Multi Business Manager record 4 · Hugo Silva Pioneerpoint · Pioneerpoint',
                'booked_for' => '2026-12-06 11:15:00',
                'charge_amt' => 3192.00,
                'location_name' => 'Hugo Silva Pioneerpoint',
                'handler_name' => 'Hugo Silva Pioneerpoint',
                'balance_due' => 3192.00
            ]
        );
        MultiBusinessManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Business Manager party 1 · Greta Horvat Pioneerpoint · Pioneerpoint'],
            [
                'account_name' => 'Multi Business Manager party 1 · Greta Horvat Pioneerpoint · Pioneerpoint',
                'phone_no' => 'Auckland Phone 1',
                'city_name' => 'Greta Horvat Pioneerpoint',
                'account_note' => 'Multi Business Manager party 1 · Greta Horvat Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3131.00 NZD. It belongs on the Accounts · Multi Business Manager book and is not reused by another application.',
                'location_name' => 'Greta Horvat Pioneerpoint',
                'source_name' => 'Greta Horvat Pioneerpoint'
            ]
        );
        MultiBusinessManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Business Manager party 2 · Luca Silva Pioneerpoint · Pioneerpoint'],
            [
                'account_name' => 'Multi Business Manager party 2 · Luca Silva Pioneerpoint · Pioneerpoint',
                'phone_no' => 'Auckland Phone 2',
                'city_name' => 'Luca Silva Pioneerpoint',
                'account_note' => 'Multi Business Manager party 2 · Luca Silva Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3155.00 NZD. It belongs on the Accounts · Multi Business Manager book and is not reused by another application.',
                'location_name' => 'Luca Silva Pioneerpoint',
                'source_name' => 'Luca Silva Pioneerpoint'
            ]
        );
        MultiBusinessManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Business Manager party 3 · Freya Horvat Pioneerpoint · Pioneerpoint'],
            [
                'account_name' => 'Multi Business Manager party 3 · Freya Horvat Pioneerpoint · Pioneerpoint',
                'phone_no' => 'Auckland Phone 3',
                'city_name' => 'Freya Horvat Pioneerpoint',
                'account_note' => 'Multi Business Manager party 3 · Freya Horvat Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3179.00 NZD. It belongs on the Accounts · Multi Business Manager book and is not reused by another application.',
                'location_name' => 'Freya Horvat Pioneerpoint',
                'source_name' => 'Freya Horvat Pioneerpoint'
            ]
        );
        MultiBusinessManagerParty::query()->updateOrCreate(
            ['account_name' => 'Multi Business Manager party 4 · Mateo Silva Pioneerpoint · Pioneerpoint'],
            [
                'account_name' => 'Multi Business Manager party 4 · Mateo Silva Pioneerpoint · Pioneerpoint',
                'phone_no' => 'Auckland Phone 4',
                'city_name' => 'Mateo Silva Pioneerpoint',
                'account_note' => 'Multi Business Manager party 4 · Mateo Silva Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3203.00 NZD. It belongs on the Accounts · Multi Business Manager book and is not reused by another application.',
                'location_name' => 'Mateo Silva Pioneerpoint',
                'source_name' => 'Mateo Silva Pioneerpoint'
            ]
        );
        MultiBusinessManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Business Manager cash 1 · Clara Horvat Pioneerpoint · Pioneerpoint'],
            [
                'reference_code' => 'Multi Business Manager cash 1 · Clara Horvat Pioneerpoint · Pioneerpoint',
                'chase_on' => '2026-12-03',
                'approved_flag' => true,
                'money_note' => 'Multi Business Manager cash 1 · Clara Horvat Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3142.00 NZD. It belongs on the Money · Pioneerpoint book and is not reused by another application.',
                'paid_amount' => 3142.00,
                'money_state' => 'draft'
            ]
        );
        MultiBusinessManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Business Manager cash 2 · Soren Silva Pioneerpoint · Pioneerpoint'],
            [
                'reference_code' => 'Multi Business Manager cash 2 · Soren Silva Pioneerpoint · Pioneerpoint',
                'chase_on' => '2026-12-04',
                'approved_flag' => false,
                'money_note' => 'Multi Business Manager cash 2 · Soren Silva Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3166.00 NZD. It belongs on the Money · Pioneerpoint book and is not reused by another application.',
                'paid_amount' => 3166.00,
                'money_state' => 'sent'
            ]
        );
        MultiBusinessManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Business Manager cash 3 · Petra Horvat Pioneerpoint · Pioneerpoint'],
            [
                'reference_code' => 'Multi Business Manager cash 3 · Petra Horvat Pioneerpoint · Pioneerpoint',
                'chase_on' => '2026-12-05',
                'approved_flag' => true,
                'money_note' => 'Multi Business Manager cash 3 · Petra Horvat Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3190.00 NZD. It belongs on the Money · Pioneerpoint book and is not reused by another application.',
                'paid_amount' => 3190.00,
                'money_state' => 'partial'
            ]
        );
        MultiBusinessManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Multi Business Manager cash 4 · Nolan Silva Pioneerpoint · Pioneerpoint'],
            [
                'reference_code' => 'Multi Business Manager cash 4 · Nolan Silva Pioneerpoint · Pioneerpoint',
                'chase_on' => '2026-12-06',
                'approved_flag' => false,
                'money_note' => 'Multi Business Manager cash 4 · Nolan Silva Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3214.00 NZD. It belongs on the Money · Pioneerpoint book and is not reused by another application.',
                'paid_amount' => 3214.00,
                'money_state' => 'paid'
            ]
        );
        MultiBusinessManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Business Manager crew 1 · Elena Horvat Pioneerpoint · Pioneerpoint'],
            [
                'crew_name' => 'Multi Business Manager crew 1 · Elena Horvat Pioneerpoint · Pioneerpoint',
                'role_title' => 'Auckland Role title 1',
                'shift_name' => 'open',
                'hourly_rate' => 3153.00,
                'phone_no' => 'Auckland Phone 1',
                'hired_on' => '2026-12-03'
            ]
        );
        MultiBusinessManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Business Manager crew 2 · Jonas Silva Pioneerpoint · Pioneerpoint'],
            [
                'crew_name' => 'Multi Business Manager crew 2 · Jonas Silva Pioneerpoint · Pioneerpoint',
                'role_title' => 'Auckland Role title 2',
                'shift_name' => 'mid',
                'hourly_rate' => 3177.00,
                'phone_no' => 'Auckland Phone 2',
                'hired_on' => '2026-12-04'
            ]
        );
        MultiBusinessManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Business Manager crew 3 · Ines Horvat Pioneerpoint · Pioneerpoint'],
            [
                'crew_name' => 'Multi Business Manager crew 3 · Ines Horvat Pioneerpoint · Pioneerpoint',
                'role_title' => 'Auckland Role title 3',
                'shift_name' => 'close',
                'hourly_rate' => 3201.00,
                'phone_no' => 'Auckland Phone 3',
                'hired_on' => '2026-12-05'
            ]
        );
        MultiBusinessManagerCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Business Manager crew 4 · Hugo Silva Pioneerpoint · Pioneerpoint'],
            [
                'crew_name' => 'Multi Business Manager crew 4 · Hugo Silva Pioneerpoint · Pioneerpoint',
                'role_title' => 'Auckland Role title 4',
                'shift_name' => 'night',
                'hourly_rate' => 3225.00,
                'phone_no' => 'Auckland Phone 4',
                'hired_on' => '2026-12-06'
            ]
        );
        MultiBusinessManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Business Manager supply 1 · Greta Horvat Pioneerpoint · Pioneerpoint'],
            [
                'supplier_name' => 'Multi Business Manager supply 1 · Greta Horvat Pioneerpoint · Pioneerpoint',
                'item_name' => 'Greta Horvat Pioneerpoint',
                'sku_code' => 'Auckland Supplier SKU 1',
                'lead_days' => 22,
                'preferred' => true,
                'min_order' => 22
            ]
        );
        MultiBusinessManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Business Manager supply 2 · Luca Silva Pioneerpoint · Pioneerpoint'],
            [
                'supplier_name' => 'Multi Business Manager supply 2 · Luca Silva Pioneerpoint · Pioneerpoint',
                'item_name' => 'Luca Silva Pioneerpoint',
                'sku_code' => 'Auckland Supplier SKU 2',
                'lead_days' => 27,
                'preferred' => false,
                'min_order' => 27
            ]
        );
        MultiBusinessManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Business Manager supply 3 · Freya Horvat Pioneerpoint · Pioneerpoint'],
            [
                'supplier_name' => 'Multi Business Manager supply 3 · Freya Horvat Pioneerpoint · Pioneerpoint',
                'item_name' => 'Freya Horvat Pioneerpoint',
                'sku_code' => 'Auckland Supplier SKU 3',
                'lead_days' => 32,
                'preferred' => true,
                'min_order' => 32
            ]
        );
        MultiBusinessManagerSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Business Manager supply 4 · Mateo Silva Pioneerpoint · Pioneerpoint'],
            [
                'supplier_name' => 'Multi Business Manager supply 4 · Mateo Silva Pioneerpoint · Pioneerpoint',
                'item_name' => 'Mateo Silva Pioneerpoint',
                'sku_code' => 'Auckland Supplier SKU 4',
                'lead_days' => 37,
                'preferred' => false,
                'min_order' => 37
            ]
        );
        MultiBusinessManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Business Manager diary 1 · Clara Horvat Pioneerpoint · Pioneerpoint'],
            [
                'entry_title' => 'Multi Business Manager diary 1 · Clara Horvat Pioneerpoint · Pioneerpoint',
                'happened_on' => '2026-12-03',
                'happened_at' => '2026-12-03 08:15:00',
                'witness_name' => 'Clara Horvat Pioneerpoint',
                'cost_impact' => 3175.00,
                'diary_note' => 'Multi Business Manager diary 1 · Clara Horvat Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3175.00 NZD. It belongs on the Diary · Pioneerpoint book and is not reused by another application.'
            ]
        );
        MultiBusinessManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Business Manager diary 2 · Soren Silva Pioneerpoint · Pioneerpoint'],
            [
                'entry_title' => 'Multi Business Manager diary 2 · Soren Silva Pioneerpoint · Pioneerpoint',
                'happened_on' => '2026-12-04',
                'happened_at' => '2026-12-04 09:15:00',
                'witness_name' => 'Soren Silva Pioneerpoint',
                'cost_impact' => 3199.00,
                'diary_note' => 'Multi Business Manager diary 2 · Soren Silva Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3199.00 NZD. It belongs on the Diary · Pioneerpoint book and is not reused by another application.'
            ]
        );
        MultiBusinessManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Business Manager diary 3 · Petra Horvat Pioneerpoint · Pioneerpoint'],
            [
                'entry_title' => 'Multi Business Manager diary 3 · Petra Horvat Pioneerpoint · Pioneerpoint',
                'happened_on' => '2026-12-05',
                'happened_at' => '2026-12-05 10:15:00',
                'witness_name' => 'Petra Horvat Pioneerpoint',
                'cost_impact' => 3223.00,
                'diary_note' => 'Multi Business Manager diary 3 · Petra Horvat Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3223.00 NZD. It belongs on the Diary · Pioneerpoint book and is not reused by another application.'
            ]
        );
        MultiBusinessManagerDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Business Manager diary 4 · Nolan Silva Pioneerpoint · Pioneerpoint'],
            [
                'entry_title' => 'Multi Business Manager diary 4 · Nolan Silva Pioneerpoint · Pioneerpoint',
                'happened_on' => '2026-12-06',
                'happened_at' => '2026-12-06 11:15:00',
                'witness_name' => 'Nolan Silva Pioneerpoint',
                'cost_impact' => 3247.00,
                'diary_note' => 'Multi Business Manager diary 4 · Nolan Silva Pioneerpoint · Pioneerpoint is a local business row for Pioneerpoint in Auckland, New Zealand. The amount on this row is 3247.00 NZD. It belongs on the Diary · Pioneerpoint book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-business-manager-open'],
            [
                'title' => 'How Pioneerpoint opens Multi Business Manager',
                'excerpt' => 'Pioneerpoint in Auckland: For local business in Auckland, Pioneerpoint uses Multi Business Manager instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Pioneerpoint in Auckland runs Multi Business Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-business-manager-monday'],
            [
                'title' => 'Multi Business Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Multi Business Manager, then Money · Pioneerpoint, then Diary · Pioneerpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
