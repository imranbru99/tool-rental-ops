<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ToolRentalOpsRecord;
use App\Models\ToolRentalOpsParty;
use App\Models\ToolRentalOpsCash;
use App\Models\ToolRentalOpsCrew;
use App\Models\ToolRentalOpsSupply;
use App\Models\ToolRentalOpsDiary;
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
                'name' => 'Elmhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000881',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tool-rental-ops.test'],
            [
                'name' => 'Mateo Silva Elmhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000008811',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@tool-rental-ops.test'],
            [
                'name' => 'Sofia Pereira Elmhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000008812',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Elmhall',
            'legal_name' => 'Elmhall Tool Rental',
            'tagline' => 'Tool Rental in Toronto',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Canada',
            'city' => 'Toronto',
            'currency' => 'CAD',
            'address' => '981 Queen Street, Toronto, Canada',
            'timezone' => 'America/Toronto',
            'locale' => 'en_CA',
            'company_phone' => '+100000881',
            'company_email' => 'hello@tool-rental-ops.test',
            'whatsapp' => '100000881',
            'service_area' => 'Toronto, Canada',
            'tax_name' => 'HST',
            'tax_rate' => '13',
            'invoice_prefix' => 'ELMH-0881',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ToolRentalOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Tool Rental record 1 · Mateo Silva Elmhall · Elmhall'],
            [
                'job_title' => 'Tool Rental record 1 · Mateo Silva Elmhall · Elmhall',
                'booked_for' => '2026-12-18 08:15:00',
                'charge_amt' => 2379.00,
                'desk_note' => 'Tool Rental record 1 · Mateo Silva Elmhall · Elmhall is a local business row for Elmhall in Toronto, Canada. The amount on this row is 2379.00 CAD. It belongs on the Tool Rental book and is not reused by another application.',
                'window_end' => '2026-12-18 08:15:00',
                'condition_note' => 'Tool Rental record 1 · Mateo Silva Elmhall · Elmhall is a local business row for Elmhall in Toronto, Canada. The amount on this row is 2379.00 CAD. It belongs on the Tool Rental book and is not reused by another application.'
            ]
        );
        ToolRentalOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Tool Rental record 2 · Sofia Pereira Elmhall · Elmhall'],
            [
                'job_title' => 'Tool Rental record 2 · Sofia Pereira Elmhall · Elmhall',
                'booked_for' => '2026-12-19 09:15:00',
                'charge_amt' => 2403.00,
                'desk_note' => 'Tool Rental record 2 · Sofia Pereira Elmhall · Elmhall is a local business row for Elmhall in Toronto, Canada. The amount on this row is 2403.00 CAD. It belongs on the Tool Rental book and is not reused by another application.',
                'window_end' => '2026-12-19 09:15:00',
                'condition_note' => 'Tool Rental record 2 · Sofia Pereira Elmhall · Elmhall is a local business row for Elmhall in Toronto, Canada. The amount on this row is 2403.00 CAD. It belongs on the Tool Rental book and is not reused by another application.'
            ]
        );
        ToolRentalOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Tool Rental record 3 · Camila Silva Elmhall · Elmhall'],
            [
                'job_title' => 'Tool Rental record 3 · Camila Silva Elmhall · Elmhall',
                'booked_for' => '2026-12-20 10:15:00',
                'charge_amt' => 2427.00,
                'desk_note' => 'Tool Rental record 3 · Camila Silva Elmhall · Elmhall is a local business row for Elmhall in Toronto, Canada. The amount on this row is 2427.00 CAD. It belongs on the Tool Rental book and is not reused by another application.',
                'window_end' => '2026-12-20 10:15:00',
                'condition_note' => 'Tool Rental record 3 · Camila Silva Elmhall · Elmhall is a local business row for Elmhall in Toronto, Canada. The amount on this row is 2427.00 CAD. It belongs on the Tool Rental book and is not reused by another application.'
            ]
        );
        ToolRentalOpsRecord::query()->updateOrCreate(
            ['job_title' => 'Tool Rental record 4 · Andre Pereira Elmhall · Elmhall'],
            [
                'job_title' => 'Tool Rental record 4 · Andre Pereira Elmhall · Elmhall',
                'booked_for' => '2026-12-21 11:15:00',
                'charge_amt' => 2451.00,
                'desk_note' => 'Tool Rental record 4 · Andre Pereira Elmhall · Elmhall is a local business row for Elmhall in Toronto, Canada. The amount on this row is 2451.00 CAD. It belongs on the Tool Rental book and is not reused by another application.',
                'window_end' => '2026-12-21 11:15:00',
                'condition_note' => 'Tool Rental record 4 · Andre Pereira Elmhall · Elmhall is a local business row for Elmhall in Toronto, Canada. The amount on this row is 2451.00 CAD. It belongs on the Tool Rental book and is not reused by another application.'
            ]
        );
        ToolRentalOpsParty::query()->updateOrCreate(
            ['account_name' => 'Tool Rental party 1 · Lucia Silva Elmhall · Elmhall'],
            [
                'account_name' => 'Tool Rental party 1 · Lucia Silva Elmhall · Elmhall',
                'phone_no' => 'Toronto Phone 1',
                'city_name' => 'Lucia Silva Elmhall',
                'open_balance' => 2390.00,
                'priority_band' => 'low',
                'balance_due' => 2390.00
            ]
        );
        ToolRentalOpsParty::query()->updateOrCreate(
            ['account_name' => 'Tool Rental party 2 · Diego Pereira Elmhall · Elmhall'],
            [
                'account_name' => 'Tool Rental party 2 · Diego Pereira Elmhall · Elmhall',
                'phone_no' => 'Toronto Phone 2',
                'city_name' => 'Diego Pereira Elmhall',
                'open_balance' => 2414.00,
                'priority_band' => 'normal',
                'balance_due' => 2414.00
            ]
        );
        ToolRentalOpsParty::query()->updateOrCreate(
            ['account_name' => 'Tool Rental party 3 · Valentina Silva Elmhall · Elmhall'],
            [
                'account_name' => 'Tool Rental party 3 · Valentina Silva Elmhall · Elmhall',
                'phone_no' => 'Toronto Phone 3',
                'city_name' => 'Valentina Silva Elmhall',
                'open_balance' => 2438.00,
                'priority_band' => 'high',
                'balance_due' => 2438.00
            ]
        );
        ToolRentalOpsParty::query()->updateOrCreate(
            ['account_name' => 'Tool Rental party 4 · Noah Pereira Elmhall · Elmhall'],
            [
                'account_name' => 'Tool Rental party 4 · Noah Pereira Elmhall · Elmhall',
                'phone_no' => 'Toronto Phone 4',
                'city_name' => 'Noah Pereira Elmhall',
                'open_balance' => 2462.00,
                'priority_band' => 'urgent',
                'balance_due' => 2462.00
            ]
        );
        ToolRentalOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Tool Rental cash 1 · Isabella Silva Elmhall · Elmhall'],
            [
                'currency_code' => 'Tool Rental cash 1 · Isabella Silva Elmhall · Elmhall',
                'late_fee' => 2401.00,
                'net_amount' => 2401.00,
                'tax_amount' => 2401.00,
                'method_name' => 'cash',
                'receipt_sent' => true
            ]
        );
        ToolRentalOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Tool Rental cash 2 · Leo Pereira Elmhall · Elmhall'],
            [
                'currency_code' => 'Tool Rental cash 2 · Leo Pereira Elmhall · Elmhall',
                'late_fee' => 2425.00,
                'net_amount' => 2425.00,
                'tax_amount' => 2425.00,
                'method_name' => 'card',
                'receipt_sent' => false
            ]
        );
        ToolRentalOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Tool Rental cash 3 · Maya Silva Elmhall · Elmhall'],
            [
                'currency_code' => 'Tool Rental cash 3 · Maya Silva Elmhall · Elmhall',
                'late_fee' => 2449.00,
                'net_amount' => 2449.00,
                'tax_amount' => 2449.00,
                'method_name' => 'transfer',
                'receipt_sent' => true
            ]
        );
        ToolRentalOpsCash::query()->updateOrCreate(
            ['currency_code' => 'Tool Rental cash 4 · Owen Pereira Elmhall · Elmhall'],
            [
                'currency_code' => 'Tool Rental cash 4 · Owen Pereira Elmhall · Elmhall',
                'late_fee' => 2473.00,
                'net_amount' => 2473.00,
                'tax_amount' => 2473.00,
                'method_name' => 'credit',
                'receipt_sent' => false
            ]
        );
        ToolRentalOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Tool Rental crew 1 · Mateo Silva Elmhall · Elmhall'],
            [
                'phone_no' => 'Tool Rental crew 1 · Mateo Silva Elmhall · Elmhall',
                'hours_week' => 73,
                'active_crew' => true,
                'overtime_ok' => true,
                'emergency_name' => 'Mateo Silva Elmhall',
                'language_name' => 'Mateo Silva Elmhall'
            ]
        );
        ToolRentalOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Tool Rental crew 2 · Sofia Pereira Elmhall · Elmhall'],
            [
                'phone_no' => 'Tool Rental crew 2 · Sofia Pereira Elmhall · Elmhall',
                'hours_week' => 78,
                'active_crew' => false,
                'overtime_ok' => false,
                'emergency_name' => 'Sofia Pereira Elmhall',
                'language_name' => 'Sofia Pereira Elmhall'
            ]
        );
        ToolRentalOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Tool Rental crew 3 · Camila Silva Elmhall · Elmhall'],
            [
                'phone_no' => 'Tool Rental crew 3 · Camila Silva Elmhall · Elmhall',
                'hours_week' => 83,
                'active_crew' => true,
                'overtime_ok' => true,
                'emergency_name' => 'Camila Silva Elmhall',
                'language_name' => 'Camila Silva Elmhall'
            ]
        );
        ToolRentalOpsCrew::query()->updateOrCreate(
            ['phone_no' => 'Tool Rental crew 4 · Andre Pereira Elmhall · Elmhall'],
            [
                'phone_no' => 'Tool Rental crew 4 · Andre Pereira Elmhall · Elmhall',
                'hours_week' => 88,
                'active_crew' => false,
                'overtime_ok' => false,
                'emergency_name' => 'Andre Pereira Elmhall',
                'language_name' => 'Andre Pereira Elmhall'
            ]
        );
        ToolRentalOpsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Tool Rental supply 1 · Lucia Silva Elmhall · Elmhall'],
            [
                'warehouse_name' => 'Tool Rental supply 1 · Lucia Silva Elmhall · Elmhall',
                'tax_number' => 'Toronto Tax number 1',
                'last_cost' => 2423.00,
                'preferred' => true,
                'contract_until' => '2026-12-18',
                'quality_ok' => true
            ]
        );
        ToolRentalOpsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Tool Rental supply 2 · Diego Pereira Elmhall · Elmhall'],
            [
                'warehouse_name' => 'Tool Rental supply 2 · Diego Pereira Elmhall · Elmhall',
                'tax_number' => 'Toronto Tax number 2',
                'last_cost' => 2447.00,
                'preferred' => false,
                'contract_until' => '2026-12-19',
                'quality_ok' => false
            ]
        );
        ToolRentalOpsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Tool Rental supply 3 · Valentina Silva Elmhall · Elmhall'],
            [
                'warehouse_name' => 'Tool Rental supply 3 · Valentina Silva Elmhall · Elmhall',
                'tax_number' => 'Toronto Tax number 3',
                'last_cost' => 2471.00,
                'preferred' => true,
                'contract_until' => '2026-12-20',
                'quality_ok' => true
            ]
        );
        ToolRentalOpsSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Tool Rental supply 4 · Noah Pereira Elmhall · Elmhall'],
            [
                'warehouse_name' => 'Tool Rental supply 4 · Noah Pereira Elmhall · Elmhall',
                'tax_number' => 'Toronto Tax number 4',
                'last_cost' => 2495.00,
                'preferred' => false,
                'contract_until' => '2026-12-21',
                'quality_ok' => false
            ]
        );
        ToolRentalOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Tool Rental diary 1 · Isabella Silva Elmhall · Elmhall'],
            [
                'witness_name' => 'Tool Rental diary 1 · Isabella Silva Elmhall · Elmhall',
                'minutes_spent' => 73,
                'cost_impact' => 2434.00,
                'follow_up_on' => '2026-12-18',
                'closed_flag' => true,
                'severity' => 'info'
            ]
        );
        ToolRentalOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Tool Rental diary 2 · Leo Pereira Elmhall · Elmhall'],
            [
                'witness_name' => 'Tool Rental diary 2 · Leo Pereira Elmhall · Elmhall',
                'minutes_spent' => 78,
                'cost_impact' => 2458.00,
                'follow_up_on' => '2026-12-19',
                'closed_flag' => false,
                'severity' => 'watch'
            ]
        );
        ToolRentalOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Tool Rental diary 3 · Maya Silva Elmhall · Elmhall'],
            [
                'witness_name' => 'Tool Rental diary 3 · Maya Silva Elmhall · Elmhall',
                'minutes_spent' => 83,
                'cost_impact' => 2482.00,
                'follow_up_on' => '2026-12-20',
                'closed_flag' => true,
                'severity' => 'act'
            ]
        );
        ToolRentalOpsDiary::query()->updateOrCreate(
            ['witness_name' => 'Tool Rental diary 4 · Owen Pereira Elmhall · Elmhall'],
            [
                'witness_name' => 'Tool Rental diary 4 · Owen Pereira Elmhall · Elmhall',
                'minutes_spent' => 88,
                'cost_impact' => 2506.00,
                'follow_up_on' => '2026-12-21',
                'closed_flag' => false,
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'tool-rental-ops-open'],
            [
                'title' => 'How Elmhall opens Tool Rental',
                'excerpt' => 'Tool Rental is the operating desk Elmhall uses in Toronto for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Elmhall in Toronto runs Tool Rental from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'tool-rental-ops-monday'],
            [
                'title' => 'Tool Rental Monday checklist',
                'category' => 'local business',
                'body' => 'Open Tool Rental, then Money · Elmhall, then Diary · Elmhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
