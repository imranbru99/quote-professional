<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\QuoteProfessionalRecord;
use App\Models\QuoteProfessionalParty;
use App\Models\QuoteProfessionalCash;
use App\Models\QuoteProfessionalCrew;
use App\Models\QuoteProfessionalSupply;
use App\Models\QuoteProfessionalDiary;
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
                'name' => 'Fablegate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+25100000632',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@quote-professional.test'],
            [
                'name' => 'Amara Mensah Fablegate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+251000006321',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@quote-professional.test'],
            [
                'name' => 'Chika Nkrumah Fablegate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+251000006322',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fablegate',
            'legal_name' => 'Fablegate Quote Professional',
            'tagline' => 'Quote Professional in Addis Ababa',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Ethiopia',
            'city' => 'Addis Ababa',
            'currency' => 'ETB',
            'address' => '732 Bole Road, Addis Ababa, Ethiopia',
            'timezone' => 'Africa/Addis_Ababa',
            'locale' => 'en_ET',
            'company_phone' => '+25100000632',
            'company_email' => 'hello@quote-professional.test',
            'whatsapp' => '25100000632',
            'service_area' => 'Addis Ababa, Ethiopia',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'FABL-0632',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                QuoteProfessionalRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Professional record 1 · Amara Mensah Fablegate · Fablegate'],
            [
                'quote_no' => 'Quote Professional record 1 · Amara Mensah Fablegate · Fablegate',
                'prospect_name' => 'Amara Mensah Fablegate',
                'margin_pct' => 4,
                'fee_amount' => 2448.00,
                'reference_code' => 'Addis Ababa Reference 1',
                'priority_band' => 'low'
            ]
        );
        QuoteProfessionalRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Professional record 2 · Chika Nkrumah Fablegate · Fablegate'],
            [
                'quote_no' => 'Quote Professional record 2 · Chika Nkrumah Fablegate · Fablegate',
                'prospect_name' => 'Chika Nkrumah Fablegate',
                'margin_pct' => 9,
                'fee_amount' => 2472.00,
                'reference_code' => 'Addis Ababa Reference 2',
                'priority_band' => 'normal'
            ]
        );
        QuoteProfessionalRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Professional record 3 · Kwame Mensah Fablegate · Fablegate'],
            [
                'quote_no' => 'Quote Professional record 3 · Kwame Mensah Fablegate · Fablegate',
                'prospect_name' => 'Kwame Mensah Fablegate',
                'margin_pct' => 14,
                'fee_amount' => 2496.00,
                'reference_code' => 'Addis Ababa Reference 3',
                'priority_band' => 'high'
            ]
        );
        QuoteProfessionalRecord::query()->updateOrCreate(
            ['quote_no' => 'Quote Professional record 4 · Amina Nkrumah Fablegate · Fablegate'],
            [
                'quote_no' => 'Quote Professional record 4 · Amina Nkrumah Fablegate · Fablegate',
                'prospect_name' => 'Amina Nkrumah Fablegate',
                'margin_pct' => 19,
                'fee_amount' => 2520.00,
                'reference_code' => 'Addis Ababa Reference 4',
                'priority_band' => 'urgent'
            ]
        );
        QuoteProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Quote Professional party 1 · Jelani Mensah Fablegate · Fablegate'],
            [
                'account_name' => 'Quote Professional party 1 · Jelani Mensah Fablegate · Fablegate',
                'contact_name' => 'Jelani Mensah Fablegate',
                'reference_code' => 'Addis Ababa Reference 1',
                'money_amount' => 2459.00,
                'handler_name' => 'Jelani Mensah Fablegate',
                'approved_flag' => true
            ]
        );
        QuoteProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Quote Professional party 2 · Zuri Nkrumah Fablegate · Fablegate'],
            [
                'account_name' => 'Quote Professional party 2 · Zuri Nkrumah Fablegate · Fablegate',
                'contact_name' => 'Zuri Nkrumah Fablegate',
                'reference_code' => 'Addis Ababa Reference 2',
                'money_amount' => 2483.00,
                'handler_name' => 'Zuri Nkrumah Fablegate',
                'approved_flag' => false
            ]
        );
        QuoteProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Quote Professional party 3 · Kofi Mensah Fablegate · Fablegate'],
            [
                'account_name' => 'Quote Professional party 3 · Kofi Mensah Fablegate · Fablegate',
                'contact_name' => 'Kofi Mensah Fablegate',
                'reference_code' => 'Addis Ababa Reference 3',
                'money_amount' => 2507.00,
                'handler_name' => 'Kofi Mensah Fablegate',
                'approved_flag' => true
            ]
        );
        QuoteProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Quote Professional party 4 · Ayo Nkrumah Fablegate · Fablegate'],
            [
                'account_name' => 'Quote Professional party 4 · Ayo Nkrumah Fablegate · Fablegate',
                'contact_name' => 'Ayo Nkrumah Fablegate',
                'reference_code' => 'Addis Ababa Reference 4',
                'money_amount' => 2531.00,
                'handler_name' => 'Ayo Nkrumah Fablegate',
                'approved_flag' => false
            ]
        );
        QuoteProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Quote Professional cash 1 · Imani Mensah Fablegate · Fablegate'],
            [
                'money_title' => 'Quote Professional cash 1 · Imani Mensah Fablegate · Fablegate',
                'money_state' => 'draft',
                'currency_code' => 'Addis Ababa Currency 1',
                'late_fee' => 2470.00,
                'approved_flag' => true,
                'money_note' => 'Quote Professional cash 1 · Imani Mensah Fablegate · Fablegate is a professional services row for Fablegate in Addis Ababa, Ethiopia. The amount on this row is 2470.00 ETB. It belongs on the Money · Fablegate book and is not reused by another application.'
            ]
        );
        QuoteProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Quote Professional cash 2 · Thabo Nkrumah Fablegate · Fablegate'],
            [
                'money_title' => 'Quote Professional cash 2 · Thabo Nkrumah Fablegate · Fablegate',
                'money_state' => 'sent',
                'currency_code' => 'Addis Ababa Currency 2',
                'late_fee' => 2494.00,
                'approved_flag' => false,
                'money_note' => 'Quote Professional cash 2 · Thabo Nkrumah Fablegate · Fablegate is a professional services row for Fablegate in Addis Ababa, Ethiopia. The amount on this row is 2494.00 ETB. It belongs on the Money · Fablegate book and is not reused by another application.'
            ]
        );
        QuoteProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Quote Professional cash 3 · Nia Mensah Fablegate · Fablegate'],
            [
                'money_title' => 'Quote Professional cash 3 · Nia Mensah Fablegate · Fablegate',
                'money_state' => 'partial',
                'currency_code' => 'Addis Ababa Currency 3',
                'late_fee' => 2518.00,
                'approved_flag' => true,
                'money_note' => 'Quote Professional cash 3 · Nia Mensah Fablegate · Fablegate is a professional services row for Fablegate in Addis Ababa, Ethiopia. The amount on this row is 2518.00 ETB. It belongs on the Money · Fablegate book and is not reused by another application.'
            ]
        );
        QuoteProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Quote Professional cash 4 · Sefu Nkrumah Fablegate · Fablegate'],
            [
                'money_title' => 'Quote Professional cash 4 · Sefu Nkrumah Fablegate · Fablegate',
                'money_state' => 'paid',
                'currency_code' => 'Addis Ababa Currency 4',
                'late_fee' => 2542.00,
                'approved_flag' => false,
                'money_note' => 'Quote Professional cash 4 · Sefu Nkrumah Fablegate · Fablegate is a professional services row for Fablegate in Addis Ababa, Ethiopia. The amount on this row is 2542.00 ETB. It belongs on the Money · Fablegate book and is not reused by another application.'
            ]
        );
        QuoteProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Professional crew 1 · Amara Mensah Fablegate · Fablegate'],
            [
                'role_title' => 'Quote Professional crew 1 · Amara Mensah Fablegate · Fablegate',
                'shift_name' => 'open',
                'hourly_rate' => 2481.00,
                'hours_week' => 4,
                'station_name' => 'Amara Mensah Fablegate',
                'review_on' => '2026-12-12'
            ]
        );
        QuoteProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Professional crew 2 · Chika Nkrumah Fablegate · Fablegate'],
            [
                'role_title' => 'Quote Professional crew 2 · Chika Nkrumah Fablegate · Fablegate',
                'shift_name' => 'mid',
                'hourly_rate' => 2505.00,
                'hours_week' => 9,
                'station_name' => 'Chika Nkrumah Fablegate',
                'review_on' => '2026-12-13'
            ]
        );
        QuoteProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Professional crew 3 · Kwame Mensah Fablegate · Fablegate'],
            [
                'role_title' => 'Quote Professional crew 3 · Kwame Mensah Fablegate · Fablegate',
                'shift_name' => 'close',
                'hourly_rate' => 2529.00,
                'hours_week' => 14,
                'station_name' => 'Kwame Mensah Fablegate',
                'review_on' => '2026-12-14'
            ]
        );
        QuoteProfessionalCrew::query()->updateOrCreate(
            ['role_title' => 'Quote Professional crew 4 · Amina Nkrumah Fablegate · Fablegate'],
            [
                'role_title' => 'Quote Professional crew 4 · Amina Nkrumah Fablegate · Fablegate',
                'shift_name' => 'night',
                'hourly_rate' => 2553.00,
                'hours_week' => 19,
                'station_name' => 'Amina Nkrumah Fablegate',
                'review_on' => '2026-12-15'
            ]
        );
        QuoteProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Professional supply 1 · Jelani Mensah Fablegate · Fablegate'],
            [
                'item_name' => 'Quote Professional supply 1 · Jelani Mensah Fablegate · Fablegate',
                'sku_code' => 'Addis Ababa Supplier SKU 1',
                'last_cost' => 2492.00,
                'lead_days' => 4,
                'contact_name' => 'Jelani Mensah Fablegate',
                'warehouse_name' => 'Jelani Mensah Fablegate'
            ]
        );
        QuoteProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Professional supply 2 · Zuri Nkrumah Fablegate · Fablegate'],
            [
                'item_name' => 'Quote Professional supply 2 · Zuri Nkrumah Fablegate · Fablegate',
                'sku_code' => 'Addis Ababa Supplier SKU 2',
                'last_cost' => 2516.00,
                'lead_days' => 9,
                'contact_name' => 'Zuri Nkrumah Fablegate',
                'warehouse_name' => 'Zuri Nkrumah Fablegate'
            ]
        );
        QuoteProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Professional supply 3 · Kofi Mensah Fablegate · Fablegate'],
            [
                'item_name' => 'Quote Professional supply 3 · Kofi Mensah Fablegate · Fablegate',
                'sku_code' => 'Addis Ababa Supplier SKU 3',
                'last_cost' => 2540.00,
                'lead_days' => 14,
                'contact_name' => 'Kofi Mensah Fablegate',
                'warehouse_name' => 'Kofi Mensah Fablegate'
            ]
        );
        QuoteProfessionalSupply::query()->updateOrCreate(
            ['item_name' => 'Quote Professional supply 4 · Ayo Nkrumah Fablegate · Fablegate'],
            [
                'item_name' => 'Quote Professional supply 4 · Ayo Nkrumah Fablegate · Fablegate',
                'sku_code' => 'Addis Ababa Supplier SKU 4',
                'last_cost' => 2564.00,
                'lead_days' => 19,
                'contact_name' => 'Ayo Nkrumah Fablegate',
                'warehouse_name' => 'Ayo Nkrumah Fablegate'
            ]
        );
        QuoteProfessionalDiary::query()->updateOrCreate(
            ['location_name' => 'Quote Professional diary 1 · Imani Mensah Fablegate · Fablegate'],
            [
                'location_name' => 'Quote Professional diary 1 · Imani Mensah Fablegate · Fablegate',
                'attachment_ref' => 'Addis Ababa File reference 1',
                'cost_impact' => 2503.00,
                'diary_note' => 'Quote Professional diary 1 · Imani Mensah Fablegate · Fablegate is a professional services row for Fablegate in Addis Ababa, Ethiopia. The amount on this row is 2503.00 ETB. It belongs on the Diary · Fablegate book and is not reused by another application.',
                'happened_on' => '2026-12-12',
                'happened_at' => '2026-12-12 08:15:00'
            ]
        );
        QuoteProfessionalDiary::query()->updateOrCreate(
            ['location_name' => 'Quote Professional diary 2 · Thabo Nkrumah Fablegate · Fablegate'],
            [
                'location_name' => 'Quote Professional diary 2 · Thabo Nkrumah Fablegate · Fablegate',
                'attachment_ref' => 'Addis Ababa File reference 2',
                'cost_impact' => 2527.00,
                'diary_note' => 'Quote Professional diary 2 · Thabo Nkrumah Fablegate · Fablegate is a professional services row for Fablegate in Addis Ababa, Ethiopia. The amount on this row is 2527.00 ETB. It belongs on the Diary · Fablegate book and is not reused by another application.',
                'happened_on' => '2026-12-13',
                'happened_at' => '2026-12-13 09:15:00'
            ]
        );
        QuoteProfessionalDiary::query()->updateOrCreate(
            ['location_name' => 'Quote Professional diary 3 · Nia Mensah Fablegate · Fablegate'],
            [
                'location_name' => 'Quote Professional diary 3 · Nia Mensah Fablegate · Fablegate',
                'attachment_ref' => 'Addis Ababa File reference 3',
                'cost_impact' => 2551.00,
                'diary_note' => 'Quote Professional diary 3 · Nia Mensah Fablegate · Fablegate is a professional services row for Fablegate in Addis Ababa, Ethiopia. The amount on this row is 2551.00 ETB. It belongs on the Diary · Fablegate book and is not reused by another application.',
                'happened_on' => '2026-12-14',
                'happened_at' => '2026-12-14 10:15:00'
            ]
        );
        QuoteProfessionalDiary::query()->updateOrCreate(
            ['location_name' => 'Quote Professional diary 4 · Sefu Nkrumah Fablegate · Fablegate'],
            [
                'location_name' => 'Quote Professional diary 4 · Sefu Nkrumah Fablegate · Fablegate',
                'attachment_ref' => 'Addis Ababa File reference 4',
                'cost_impact' => 2575.00,
                'diary_note' => 'Quote Professional diary 4 · Sefu Nkrumah Fablegate · Fablegate is a professional services row for Fablegate in Addis Ababa, Ethiopia. The amount on this row is 2575.00 ETB. It belongs on the Diary · Fablegate book and is not reused by another application.',
                'happened_on' => '2026-12-15',
                'happened_at' => '2026-12-15 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'quote-professional-open'],
            [
                'title' => 'How Fablegate opens Quote Professional',
                'excerpt' => 'Fablegate in Addis Ababa: For professional services in Addis Ababa, Fablegate uses Quote Professional instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Fablegate in Addis Ababa runs Quote Professional from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'quote-professional-monday'],
            [
                'title' => 'Quote Professional Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Quote Professional, then Money · Fablegate, then Diary · Fablegate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
