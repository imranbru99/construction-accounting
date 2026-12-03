<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConstructionAccountingRecord;
use App\Models\ConstructionAccountingParty;
use App\Models\ConstructionAccountingCash;
use App\Models\ConstructionAccountingCrew;
use App\Models\ConstructionAccountingSupply;
use App\Models\ConstructionAccountingDiary;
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
                'name' => 'Elmforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+88000000231',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@construction-accounting.test'],
            [
                'name' => 'Amina Rahman Elmforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+880000002311',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@construction-accounting.test'],
            [
                'name' => 'Yusuf Khan Elmforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+880000002312',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Elmforge',
            'legal_name' => 'Elmforge Construction Accounting',
            'tagline' => 'Construction Accounting in Dhaka',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Bangladesh',
            'city' => 'Dhaka',
            'currency' => 'BDT',
            'address' => '331 Gulshan Avenue, Dhaka, Bangladesh',
            'timezone' => 'Asia/Dhaka',
            'locale' => 'bn_BD',
            'company_phone' => '+88000000231',
            'company_email' => 'hello@construction-accounting.test',
            'whatsapp' => '88000000231',
            'service_area' => 'Dhaka, Bangladesh',
            'tax_name' => 'VAT',
            'tax_rate' => '15',
            'invoice_prefix' => 'ELMF-0231',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConstructionAccountingRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Accounting record 1 · Amina Rahman Elmforge · Elmforge'],
            [
                'job_code' => 'Construction Accounting record 1 · Amina Rahman Elmforge · Elmforge',
                'site_name' => 'Amina Rahman Elmforge',
                'percent_done' => 53,
                'channel_name' => 'Amina Rahman Elmforge',
                'handler_name' => 'Amina Rahman Elmforge',
                'external_ref' => 'Dhaka External reference 1'
            ]
        );
        ConstructionAccountingRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Accounting record 2 · Yusuf Khan Elmforge · Elmforge'],
            [
                'job_code' => 'Construction Accounting record 2 · Yusuf Khan Elmforge · Elmforge',
                'site_name' => 'Yusuf Khan Elmforge',
                'percent_done' => 58,
                'channel_name' => 'Yusuf Khan Elmforge',
                'handler_name' => 'Yusuf Khan Elmforge',
                'external_ref' => 'Dhaka External reference 2'
            ]
        );
        ConstructionAccountingRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Accounting record 3 · Noor Rahman Elmforge · Elmforge'],
            [
                'job_code' => 'Construction Accounting record 3 · Noor Rahman Elmforge · Elmforge',
                'site_name' => 'Noor Rahman Elmforge',
                'percent_done' => 63,
                'channel_name' => 'Noor Rahman Elmforge',
                'handler_name' => 'Noor Rahman Elmforge',
                'external_ref' => 'Dhaka External reference 3'
            ]
        );
        ConstructionAccountingRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Accounting record 4 · Farid Khan Elmforge · Elmforge'],
            [
                'job_code' => 'Construction Accounting record 4 · Farid Khan Elmforge · Elmforge',
                'site_name' => 'Farid Khan Elmforge',
                'percent_done' => 68,
                'channel_name' => 'Farid Khan Elmforge',
                'handler_name' => 'Farid Khan Elmforge',
                'external_ref' => 'Dhaka External reference 4'
            ]
        );
        ConstructionAccountingParty::query()->updateOrCreate(
            ['account_name' => 'Construction Accounting party 1 · Hana Rahman Elmforge · Elmforge'],
            [
                'account_name' => 'Construction Accounting party 1 · Hana Rahman Elmforge · Elmforge',
                'contact_name' => 'Hana Rahman Elmforge',
                'city_name' => 'Hana Rahman Elmforge',
                'quantity_count' => 53,
                'money_amount' => 4440.00,
                'tax_amount' => 4440.00
            ]
        );
        ConstructionAccountingParty::query()->updateOrCreate(
            ['account_name' => 'Construction Accounting party 2 · Imran Khan Elmforge · Elmforge'],
            [
                'account_name' => 'Construction Accounting party 2 · Imran Khan Elmforge · Elmforge',
                'contact_name' => 'Imran Khan Elmforge',
                'city_name' => 'Imran Khan Elmforge',
                'quantity_count' => 58,
                'money_amount' => 4464.00,
                'tax_amount' => 4464.00
            ]
        );
        ConstructionAccountingParty::query()->updateOrCreate(
            ['account_name' => 'Construction Accounting party 3 · Sadia Rahman Elmforge · Elmforge'],
            [
                'account_name' => 'Construction Accounting party 3 · Sadia Rahman Elmforge · Elmforge',
                'contact_name' => 'Sadia Rahman Elmforge',
                'city_name' => 'Sadia Rahman Elmforge',
                'quantity_count' => 63,
                'money_amount' => 4488.00,
                'tax_amount' => 4488.00
            ]
        );
        ConstructionAccountingParty::query()->updateOrCreate(
            ['account_name' => 'Construction Accounting party 4 · Rahim Khan Elmforge · Elmforge'],
            [
                'account_name' => 'Construction Accounting party 4 · Rahim Khan Elmforge · Elmforge',
                'contact_name' => 'Rahim Khan Elmforge',
                'city_name' => 'Rahim Khan Elmforge',
                'quantity_count' => 68,
                'money_amount' => 4512.00,
                'tax_amount' => 4512.00
            ]
        );
        ConstructionAccountingCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Accounting cash 1 · Lamia Rahman Elmforge · Elmforge'],
            [
                'payer_name' => 'Construction Accounting cash 1 · Lamia Rahman Elmforge · Elmforge',
                'due_on' => '2026-12-16',
                'money_state' => 'draft',
                'receipt_sent' => true,
                'late_fee' => 4451.00,
                'money_note' => 'Construction Accounting cash 1 · Lamia Rahman Elmforge · Elmforge is a construction row for Elmforge in Dhaka, Bangladesh. The amount on this row is 4451.00 BDT. It belongs on the Money · Elmforge book and is not reused by another application.'
            ]
        );
        ConstructionAccountingCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Accounting cash 2 · Kabir Khan Elmforge · Elmforge'],
            [
                'payer_name' => 'Construction Accounting cash 2 · Kabir Khan Elmforge · Elmforge',
                'due_on' => '2026-12-17',
                'money_state' => 'sent',
                'receipt_sent' => false,
                'late_fee' => 4475.00,
                'money_note' => 'Construction Accounting cash 2 · Kabir Khan Elmforge · Elmforge is a construction row for Elmforge in Dhaka, Bangladesh. The amount on this row is 4475.00 BDT. It belongs on the Money · Elmforge book and is not reused by another application.'
            ]
        );
        ConstructionAccountingCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Accounting cash 3 · Nusrat Rahman Elmforge · Elmforge'],
            [
                'payer_name' => 'Construction Accounting cash 3 · Nusrat Rahman Elmforge · Elmforge',
                'due_on' => '2026-12-18',
                'money_state' => 'partial',
                'receipt_sent' => true,
                'late_fee' => 4499.00,
                'money_note' => 'Construction Accounting cash 3 · Nusrat Rahman Elmforge · Elmforge is a construction row for Elmforge in Dhaka, Bangladesh. The amount on this row is 4499.00 BDT. It belongs on the Money · Elmforge book and is not reused by another application.'
            ]
        );
        ConstructionAccountingCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Accounting cash 4 · Tariq Khan Elmforge · Elmforge'],
            [
                'payer_name' => 'Construction Accounting cash 4 · Tariq Khan Elmforge · Elmforge',
                'due_on' => '2026-12-19',
                'money_state' => 'paid',
                'receipt_sent' => false,
                'late_fee' => 4523.00,
                'money_note' => 'Construction Accounting cash 4 · Tariq Khan Elmforge · Elmforge is a construction row for Elmforge in Dhaka, Bangladesh. The amount on this row is 4523.00 BDT. It belongs on the Money · Elmforge book and is not reused by another application.'
            ]
        );
        ConstructionAccountingCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Accounting crew 1 · Amina Rahman Elmforge · Elmforge'],
            [
                'role_title' => 'Construction Accounting crew 1 · Amina Rahman Elmforge · Elmforge',
                'phone_no' => 'Dhaka Phone 1',
                'hired_on' => '2026-12-16',
                'skill_name' => 'Amina Rahman Elmforge',
                'overtime_ok' => true,
                'badge_code' => 'Dhaka Badge 1'
            ]
        );
        ConstructionAccountingCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Accounting crew 2 · Yusuf Khan Elmforge · Elmforge'],
            [
                'role_title' => 'Construction Accounting crew 2 · Yusuf Khan Elmforge · Elmforge',
                'phone_no' => 'Dhaka Phone 2',
                'hired_on' => '2026-12-17',
                'skill_name' => 'Yusuf Khan Elmforge',
                'overtime_ok' => false,
                'badge_code' => 'Dhaka Badge 2'
            ]
        );
        ConstructionAccountingCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Accounting crew 3 · Noor Rahman Elmforge · Elmforge'],
            [
                'role_title' => 'Construction Accounting crew 3 · Noor Rahman Elmforge · Elmforge',
                'phone_no' => 'Dhaka Phone 3',
                'hired_on' => '2026-12-18',
                'skill_name' => 'Noor Rahman Elmforge',
                'overtime_ok' => true,
                'badge_code' => 'Dhaka Badge 3'
            ]
        );
        ConstructionAccountingCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Accounting crew 4 · Farid Khan Elmforge · Elmforge'],
            [
                'role_title' => 'Construction Accounting crew 4 · Farid Khan Elmforge · Elmforge',
                'phone_no' => 'Dhaka Phone 4',
                'hired_on' => '2026-12-19',
                'skill_name' => 'Farid Khan Elmforge',
                'overtime_ok' => false,
                'badge_code' => 'Dhaka Badge 4'
            ]
        );
        ConstructionAccountingSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Accounting supply 1 · Hana Rahman Elmforge · Elmforge'],
            [
                'item_name' => 'Construction Accounting supply 1 · Hana Rahman Elmforge · Elmforge',
                'last_cost' => 4473.00,
                'preferred' => true,
                'contact_name' => 'Hana Rahman Elmforge',
                'warehouse_name' => 'Hana Rahman Elmforge',
                'currency_code' => 'Dhaka Currency 1'
            ]
        );
        ConstructionAccountingSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Accounting supply 2 · Imran Khan Elmforge · Elmforge'],
            [
                'item_name' => 'Construction Accounting supply 2 · Imran Khan Elmforge · Elmforge',
                'last_cost' => 4497.00,
                'preferred' => false,
                'contact_name' => 'Imran Khan Elmforge',
                'warehouse_name' => 'Imran Khan Elmforge',
                'currency_code' => 'Dhaka Currency 2'
            ]
        );
        ConstructionAccountingSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Accounting supply 3 · Sadia Rahman Elmforge · Elmforge'],
            [
                'item_name' => 'Construction Accounting supply 3 · Sadia Rahman Elmforge · Elmforge',
                'last_cost' => 4521.00,
                'preferred' => true,
                'contact_name' => 'Sadia Rahman Elmforge',
                'warehouse_name' => 'Sadia Rahman Elmforge',
                'currency_code' => 'Dhaka Currency 3'
            ]
        );
        ConstructionAccountingSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Accounting supply 4 · Rahim Khan Elmforge · Elmforge'],
            [
                'item_name' => 'Construction Accounting supply 4 · Rahim Khan Elmforge · Elmforge',
                'last_cost' => 4545.00,
                'preferred' => false,
                'contact_name' => 'Rahim Khan Elmforge',
                'warehouse_name' => 'Rahim Khan Elmforge',
                'currency_code' => 'Dhaka Currency 4'
            ]
        );
        ConstructionAccountingDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Accounting diary 1 · Lamia Rahman Elmforge · Elmforge'],
            [
                'witness_name' => 'Construction Accounting diary 1 · Lamia Rahman Elmforge · Elmforge',
                'minutes_spent' => 53,
                'happened_on' => '2026-12-16',
                'follow_up_on' => '2026-12-16',
                'closed_flag' => true,
                'severity' => 'info'
            ]
        );
        ConstructionAccountingDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Accounting diary 2 · Kabir Khan Elmforge · Elmforge'],
            [
                'witness_name' => 'Construction Accounting diary 2 · Kabir Khan Elmforge · Elmforge',
                'minutes_spent' => 58,
                'happened_on' => '2026-12-17',
                'follow_up_on' => '2026-12-17',
                'closed_flag' => false,
                'severity' => 'watch'
            ]
        );
        ConstructionAccountingDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Accounting diary 3 · Nusrat Rahman Elmforge · Elmforge'],
            [
                'witness_name' => 'Construction Accounting diary 3 · Nusrat Rahman Elmforge · Elmforge',
                'minutes_spent' => 63,
                'happened_on' => '2026-12-18',
                'follow_up_on' => '2026-12-18',
                'closed_flag' => true,
                'severity' => 'act'
            ]
        );
        ConstructionAccountingDiary::query()->updateOrCreate(
            ['witness_name' => 'Construction Accounting diary 4 · Tariq Khan Elmforge · Elmforge'],
            [
                'witness_name' => 'Construction Accounting diary 4 · Tariq Khan Elmforge · Elmforge',
                'minutes_spent' => 68,
                'happened_on' => '2026-12-19',
                'follow_up_on' => '2026-12-19',
                'closed_flag' => false,
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'construction-accounting-open'],
            [
                'title' => 'How Elmforge opens Construction Accounting',
                'excerpt' => 'Elmforge\'s Construction Accounting is the construction record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Elmforge in Dhaka runs Construction Accounting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'construction-accounting-monday'],
            [
                'title' => 'Construction Accounting Monday checklist',
                'category' => 'construction',
                'body' => 'Open Construction Accounting, then Money · Elmforge, then Diary · Elmforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
