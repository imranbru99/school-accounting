<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolAccountingRecord;
use App\Models\SchoolAccountingParty;
use App\Models\SchoolAccountingCash;
use App\Models\SchoolAccountingCrew;
use App\Models\SchoolAccountingSupply;
use App\Models\SchoolAccountingDiary;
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
                'name' => 'Northroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000351',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@school-accounting.test'],
            [
                'name' => 'Amara Okeke Northroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000003511',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@school-accounting.test'],
            [
                'name' => 'Chika Mwangi Northroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000003512',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northroom',
            'legal_name' => 'Northroom School Accounting',
            'tagline' => 'School Accounting in Casablanca',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '451 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000351',
            'company_email' => 'hello@school-accounting.test',
            'whatsapp' => '21200000351',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'NORT-0351',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SchoolAccountingRecord::query()->updateOrCreate(
            ['student_code' => 'School Accounting record 1 · Amara Okeke Northroom · Northroom'],
            [
                'student_code' => 'School Accounting record 1 · Amara Okeke Northroom · Northroom',
                'course_name' => 'Amara Okeke Northroom',
                'fee_balance' => 1909.00,
                'handler_name' => 'Amara Okeke Northroom',
                'tax_amount' => 1909.00,
                'condition_note' => 'School Accounting record 1 · Amara Okeke Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1909.00 MAD. It belongs on the School Accounting book and is not reused by another application.'
            ]
        );
        SchoolAccountingRecord::query()->updateOrCreate(
            ['student_code' => 'School Accounting record 2 · Chika Mwangi Northroom · Northroom'],
            [
                'student_code' => 'School Accounting record 2 · Chika Mwangi Northroom · Northroom',
                'course_name' => 'Chika Mwangi Northroom',
                'fee_balance' => 1933.00,
                'handler_name' => 'Chika Mwangi Northroom',
                'tax_amount' => 1933.00,
                'condition_note' => 'School Accounting record 2 · Chika Mwangi Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1933.00 MAD. It belongs on the School Accounting book and is not reused by another application.'
            ]
        );
        SchoolAccountingRecord::query()->updateOrCreate(
            ['student_code' => 'School Accounting record 3 · Kwame Okeke Northroom · Northroom'],
            [
                'student_code' => 'School Accounting record 3 · Kwame Okeke Northroom · Northroom',
                'course_name' => 'Kwame Okeke Northroom',
                'fee_balance' => 1957.00,
                'handler_name' => 'Kwame Okeke Northroom',
                'tax_amount' => 1957.00,
                'condition_note' => 'School Accounting record 3 · Kwame Okeke Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1957.00 MAD. It belongs on the School Accounting book and is not reused by another application.'
            ]
        );
        SchoolAccountingRecord::query()->updateOrCreate(
            ['student_code' => 'School Accounting record 4 · Amina Mwangi Northroom · Northroom'],
            [
                'student_code' => 'School Accounting record 4 · Amina Mwangi Northroom · Northroom',
                'course_name' => 'Amina Mwangi Northroom',
                'fee_balance' => 1981.00,
                'handler_name' => 'Amina Mwangi Northroom',
                'tax_amount' => 1981.00,
                'condition_note' => 'School Accounting record 4 · Amina Mwangi Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1981.00 MAD. It belongs on the School Accounting book and is not reused by another application.'
            ]
        );
        SchoolAccountingParty::query()->updateOrCreate(
            ['learner_name' => 'School Accounting party 1 · Jelani Okeke Northroom · Northroom'],
            [
                'learner_name' => 'School Accounting party 1 · Jelani Okeke Northroom · Northroom',
                'guardian_name' => 'Jelani Okeke Northroom',
                'attendance_pct' => 83,
                'enrolled_on' => '2026-12-01',
                'open_balance' => 1920.00,
                'credit_ok' => true
            ]
        );
        SchoolAccountingParty::query()->updateOrCreate(
            ['learner_name' => 'School Accounting party 2 · Zuri Mwangi Northroom · Northroom'],
            [
                'learner_name' => 'School Accounting party 2 · Zuri Mwangi Northroom · Northroom',
                'guardian_name' => 'Zuri Mwangi Northroom',
                'attendance_pct' => 88,
                'enrolled_on' => '2026-12-02',
                'open_balance' => 1944.00,
                'credit_ok' => false
            ]
        );
        SchoolAccountingParty::query()->updateOrCreate(
            ['learner_name' => 'School Accounting party 3 · Kofi Okeke Northroom · Northroom'],
            [
                'learner_name' => 'School Accounting party 3 · Kofi Okeke Northroom · Northroom',
                'guardian_name' => 'Kofi Okeke Northroom',
                'attendance_pct' => 3,
                'enrolled_on' => '2026-12-03',
                'open_balance' => 1968.00,
                'credit_ok' => true
            ]
        );
        SchoolAccountingParty::query()->updateOrCreate(
            ['learner_name' => 'School Accounting party 4 · Ayo Mwangi Northroom · Northroom'],
            [
                'learner_name' => 'School Accounting party 4 · Ayo Mwangi Northroom · Northroom',
                'guardian_name' => 'Ayo Mwangi Northroom',
                'attendance_pct' => 8,
                'enrolled_on' => '2026-12-04',
                'open_balance' => 1992.00,
                'credit_ok' => false
            ]
        );
        SchoolAccountingCash::query()->updateOrCreate(
            ['reference_code' => 'School Accounting cash 1 · Imani Okeke Northroom · Northroom'],
            [
                'reference_code' => 'School Accounting cash 1 · Imani Okeke Northroom · Northroom',
                'receipt_sent' => true,
                'currency_code' => 'Casablanca Currency 1',
                'approved_flag' => true,
                'issued_on' => '2026-12-01',
                'method_name' => 'cash'
            ]
        );
        SchoolAccountingCash::query()->updateOrCreate(
            ['reference_code' => 'School Accounting cash 2 · Thabo Mwangi Northroom · Northroom'],
            [
                'reference_code' => 'School Accounting cash 2 · Thabo Mwangi Northroom · Northroom',
                'receipt_sent' => false,
                'currency_code' => 'Casablanca Currency 2',
                'approved_flag' => false,
                'issued_on' => '2026-12-02',
                'method_name' => 'card'
            ]
        );
        SchoolAccountingCash::query()->updateOrCreate(
            ['reference_code' => 'School Accounting cash 3 · Nia Okeke Northroom · Northroom'],
            [
                'reference_code' => 'School Accounting cash 3 · Nia Okeke Northroom · Northroom',
                'receipt_sent' => true,
                'currency_code' => 'Casablanca Currency 3',
                'approved_flag' => true,
                'issued_on' => '2026-12-03',
                'method_name' => 'transfer'
            ]
        );
        SchoolAccountingCash::query()->updateOrCreate(
            ['reference_code' => 'School Accounting cash 4 · Sefu Mwangi Northroom · Northroom'],
            [
                'reference_code' => 'School Accounting cash 4 · Sefu Mwangi Northroom · Northroom',
                'receipt_sent' => false,
                'currency_code' => 'Casablanca Currency 4',
                'approved_flag' => false,
                'issued_on' => '2026-12-04',
                'method_name' => 'credit'
            ]
        );
        SchoolAccountingCrew::query()->updateOrCreate(
            ['phone_no' => 'School Accounting crew 1 · Amara Okeke Northroom · Northroom'],
            [
                'phone_no' => 'School Accounting crew 1 · Amara Okeke Northroom · Northroom',
                'hired_on' => '2026-12-01',
                'active_crew' => true,
                'review_on' => '2026-12-01',
                'crew_note' => 'School Accounting crew 1 · Amara Okeke Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1942.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'hourly_rate' => 1942.00
            ]
        );
        SchoolAccountingCrew::query()->updateOrCreate(
            ['phone_no' => 'School Accounting crew 2 · Chika Mwangi Northroom · Northroom'],
            [
                'phone_no' => 'School Accounting crew 2 · Chika Mwangi Northroom · Northroom',
                'hired_on' => '2026-12-02',
                'active_crew' => false,
                'review_on' => '2026-12-02',
                'crew_note' => 'School Accounting crew 2 · Chika Mwangi Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1966.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'hourly_rate' => 1966.00
            ]
        );
        SchoolAccountingCrew::query()->updateOrCreate(
            ['phone_no' => 'School Accounting crew 3 · Kwame Okeke Northroom · Northroom'],
            [
                'phone_no' => 'School Accounting crew 3 · Kwame Okeke Northroom · Northroom',
                'hired_on' => '2026-12-03',
                'active_crew' => true,
                'review_on' => '2026-12-03',
                'crew_note' => 'School Accounting crew 3 · Kwame Okeke Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1990.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'hourly_rate' => 1990.00
            ]
        );
        SchoolAccountingCrew::query()->updateOrCreate(
            ['phone_no' => 'School Accounting crew 4 · Amina Mwangi Northroom · Northroom'],
            [
                'phone_no' => 'School Accounting crew 4 · Amina Mwangi Northroom · Northroom',
                'hired_on' => '2026-12-04',
                'active_crew' => false,
                'review_on' => '2026-12-04',
                'crew_note' => 'School Accounting crew 4 · Amina Mwangi Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 2014.00 MAD. It belongs on the Crew · Casablanca book and is not reused by another application.',
                'hourly_rate' => 2014.00
            ]
        );
        SchoolAccountingSupply::query()->updateOrCreate(
            ['currency_code' => 'School Accounting supply 1 · Jelani Okeke Northroom · Northroom'],
            [
                'currency_code' => 'School Accounting supply 1 · Jelani Okeke Northroom · Northroom',
                'pack_qty' => 83,
                'last_cost' => 1953.00,
                'next_delivery' => '2026-12-01',
                'min_order' => 83,
                'supply_note' => 'School Accounting supply 1 · Jelani Okeke Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1953.00 MAD. It belongs on the Suppliers · School Accounting book and is not reused by another application.'
            ]
        );
        SchoolAccountingSupply::query()->updateOrCreate(
            ['currency_code' => 'School Accounting supply 2 · Zuri Mwangi Northroom · Northroom'],
            [
                'currency_code' => 'School Accounting supply 2 · Zuri Mwangi Northroom · Northroom',
                'pack_qty' => 88,
                'last_cost' => 1977.00,
                'next_delivery' => '2026-12-02',
                'min_order' => 88,
                'supply_note' => 'School Accounting supply 2 · Zuri Mwangi Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1977.00 MAD. It belongs on the Suppliers · School Accounting book and is not reused by another application.'
            ]
        );
        SchoolAccountingSupply::query()->updateOrCreate(
            ['currency_code' => 'School Accounting supply 3 · Kofi Okeke Northroom · Northroom'],
            [
                'currency_code' => 'School Accounting supply 3 · Kofi Okeke Northroom · Northroom',
                'pack_qty' => 3,
                'last_cost' => 2001.00,
                'next_delivery' => '2026-12-03',
                'min_order' => 3,
                'supply_note' => 'School Accounting supply 3 · Kofi Okeke Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 2001.00 MAD. It belongs on the Suppliers · School Accounting book and is not reused by another application.'
            ]
        );
        SchoolAccountingSupply::query()->updateOrCreate(
            ['currency_code' => 'School Accounting supply 4 · Ayo Mwangi Northroom · Northroom'],
            [
                'currency_code' => 'School Accounting supply 4 · Ayo Mwangi Northroom · Northroom',
                'pack_qty' => 8,
                'last_cost' => 2025.00,
                'next_delivery' => '2026-12-04',
                'min_order' => 8,
                'supply_note' => 'School Accounting supply 4 · Ayo Mwangi Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 2025.00 MAD. It belongs on the Suppliers · School Accounting book and is not reused by another application.'
            ]
        );
        SchoolAccountingDiary::query()->updateOrCreate(
            ['owner_name' => 'School Accounting diary 1 · Imani Okeke Northroom · Northroom'],
            [
                'owner_name' => 'School Accounting diary 1 · Imani Okeke Northroom · Northroom',
                'location_name' => 'Imani Okeke Northroom',
                'witness_name' => 'Imani Okeke Northroom',
                'cost_impact' => 1964.00,
                'next_step' => 'Casablanca Next step 1',
                'diary_note' => 'School Accounting diary 1 · Imani Okeke Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1964.00 MAD. It belongs on the Diary · Northroom book and is not reused by another application.'
            ]
        );
        SchoolAccountingDiary::query()->updateOrCreate(
            ['owner_name' => 'School Accounting diary 2 · Thabo Mwangi Northroom · Northroom'],
            [
                'owner_name' => 'School Accounting diary 2 · Thabo Mwangi Northroom · Northroom',
                'location_name' => 'Thabo Mwangi Northroom',
                'witness_name' => 'Thabo Mwangi Northroom',
                'cost_impact' => 1988.00,
                'next_step' => 'Casablanca Next step 2',
                'diary_note' => 'School Accounting diary 2 · Thabo Mwangi Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 1988.00 MAD. It belongs on the Diary · Northroom book and is not reused by another application.'
            ]
        );
        SchoolAccountingDiary::query()->updateOrCreate(
            ['owner_name' => 'School Accounting diary 3 · Nia Okeke Northroom · Northroom'],
            [
                'owner_name' => 'School Accounting diary 3 · Nia Okeke Northroom · Northroom',
                'location_name' => 'Nia Okeke Northroom',
                'witness_name' => 'Nia Okeke Northroom',
                'cost_impact' => 2012.00,
                'next_step' => 'Casablanca Next step 3',
                'diary_note' => 'School Accounting diary 3 · Nia Okeke Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 2012.00 MAD. It belongs on the Diary · Northroom book and is not reused by another application.'
            ]
        );
        SchoolAccountingDiary::query()->updateOrCreate(
            ['owner_name' => 'School Accounting diary 4 · Sefu Mwangi Northroom · Northroom'],
            [
                'owner_name' => 'School Accounting diary 4 · Sefu Mwangi Northroom · Northroom',
                'location_name' => 'Sefu Mwangi Northroom',
                'witness_name' => 'Sefu Mwangi Northroom',
                'cost_impact' => 2036.00,
                'next_step' => 'Casablanca Next step 4',
                'diary_note' => 'School Accounting diary 4 · Sefu Mwangi Northroom · Northroom is a education row for Northroom in Casablanca, Morocco. The amount on this row is 2036.00 MAD. It belongs on the Diary · Northroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'school-accounting-open'],
            [
                'title' => 'How Northroom opens School Accounting',
                'excerpt' => 'Northroom\'s School Accounting is the education record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Northroom in Casablanca runs School Accounting from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'school-accounting-monday'],
            [
                'title' => 'School Accounting Monday checklist',
                'category' => 'education',
                'body' => 'Open School Accounting, then Money · Northroom, then Diary · Northroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
