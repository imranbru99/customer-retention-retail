<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerRetentionRetailRecord;
use App\Models\CustomerRetentionRetailParty;
use App\Models\CustomerRetentionRetailCash;
use App\Models\CustomerRetentionRetailCrew;
use App\Models\CustomerRetentionRetailSupply;
use App\Models\CustomerRetentionRetailDiary;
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
                'name' => 'Pioneerworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000070',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-retention-retail.test'],
            [
                'name' => 'Omar Saleh Pioneerworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000000701',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-retention-retail.test'],
            [
                'name' => 'Layla Mansour Pioneerworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000000702',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pioneerworks',
            'legal_name' => 'Pioneerworks Customer Retention Retail',
            'tagline' => 'Customer Retention Retail in Istanbul',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '170 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000070',
            'company_email' => 'hello@customer-retention-retail.test',
            'whatsapp' => '9000000070',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'PION-0070',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerRetentionRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Retention Retail record 1 · Omar Saleh · Pioneerworks'],
            [
                'counter_name' => 'Customer Retention Retail record 1 · Omar Saleh · Pioneerworks',
                'sku_code' => 'Istanbul SKU 1',
                'aisle_code' => 'Istanbul Aisle 1',
                'reference_code' => 'Istanbul Reference 1',
                'owner_name' => 'Omar Saleh',
                'external_ref' => 'Istanbul External reference 1'
            ]
        );
        CustomerRetentionRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Retention Retail record 2 · Layla Mansour · Pioneerworks'],
            [
                'counter_name' => 'Customer Retention Retail record 2 · Layla Mansour · Pioneerworks',
                'sku_code' => 'Istanbul SKU 2',
                'aisle_code' => 'Istanbul Aisle 2',
                'reference_code' => 'Istanbul Reference 2',
                'owner_name' => 'Layla Mansour',
                'external_ref' => 'Istanbul External reference 2'
            ]
        );
        CustomerRetentionRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Retention Retail record 3 · Hassan Saleh · Pioneerworks'],
            [
                'counter_name' => 'Customer Retention Retail record 3 · Hassan Saleh · Pioneerworks',
                'sku_code' => 'Istanbul SKU 3',
                'aisle_code' => 'Istanbul Aisle 3',
                'reference_code' => 'Istanbul Reference 3',
                'owner_name' => 'Hassan Saleh',
                'external_ref' => 'Istanbul External reference 3'
            ]
        );
        CustomerRetentionRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Customer Retention Retail record 4 · Yara Mansour · Pioneerworks'],
            [
                'counter_name' => 'Customer Retention Retail record 4 · Yara Mansour · Pioneerworks',
                'sku_code' => 'Istanbul SKU 4',
                'aisle_code' => 'Istanbul Aisle 4',
                'reference_code' => 'Istanbul Reference 4',
                'owner_name' => 'Yara Mansour',
                'external_ref' => 'Istanbul External reference 4'
            ]
        );
        CustomerRetentionRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Retention Retail party 1 · Karim Saleh · Pioneerworks'],
            [
                'shopper_name' => 'Customer Retention Retail party 1 · Karim Saleh · Pioneerworks',
                'loyalty_code' => 'Istanbul Loyalty code 1',
                'visit_count' => 72,
                'last_visit_on' => '2026-12-17',
                'channel_name' => 'Karim Saleh',
                'sequence_no' => 72
            ]
        );
        CustomerRetentionRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Retention Retail party 2 · Hiba Mansour · Pioneerworks'],
            [
                'shopper_name' => 'Customer Retention Retail party 2 · Hiba Mansour · Pioneerworks',
                'loyalty_code' => 'Istanbul Loyalty code 2',
                'visit_count' => 77,
                'last_visit_on' => '2026-12-18',
                'channel_name' => 'Hiba Mansour',
                'sequence_no' => 77
            ]
        );
        CustomerRetentionRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Retention Retail party 3 · Samir Saleh · Pioneerworks'],
            [
                'shopper_name' => 'Customer Retention Retail party 3 · Samir Saleh · Pioneerworks',
                'loyalty_code' => 'Istanbul Loyalty code 3',
                'visit_count' => 82,
                'last_visit_on' => '2026-12-19',
                'channel_name' => 'Samir Saleh',
                'sequence_no' => 82
            ]
        );
        CustomerRetentionRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Customer Retention Retail party 4 · Dina Mansour · Pioneerworks'],
            [
                'shopper_name' => 'Customer Retention Retail party 4 · Dina Mansour · Pioneerworks',
                'loyalty_code' => 'Istanbul Loyalty code 4',
                'visit_count' => 87,
                'last_visit_on' => '2026-12-20',
                'channel_name' => 'Dina Mansour',
                'sequence_no' => 87
            ]
        );
        CustomerRetentionRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Retention Retail cash 1 · Rashid Saleh · Pioneerworks'],
            [
                'money_title' => 'Customer Retention Retail cash 1 · Rashid Saleh · Pioneerworks',
                'issued_on' => '2026-12-17',
                'tax_amount' => 1392.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-17',
                'receipt_sent' => true
            ]
        );
        CustomerRetentionRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Retention Retail cash 2 · Salma Mansour · Pioneerworks'],
            [
                'money_title' => 'Customer Retention Retail cash 2 · Salma Mansour · Pioneerworks',
                'issued_on' => '2026-12-18',
                'tax_amount' => 1416.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-18',
                'receipt_sent' => false
            ]
        );
        CustomerRetentionRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Retention Retail cash 3 · Farid Saleh · Pioneerworks'],
            [
                'money_title' => 'Customer Retention Retail cash 3 · Farid Saleh · Pioneerworks',
                'issued_on' => '2026-12-19',
                'tax_amount' => 1440.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-19',
                'receipt_sent' => true
            ]
        );
        CustomerRetentionRetailCash::query()->updateOrCreate(
            ['money_title' => 'Customer Retention Retail cash 4 · Amira Mansour · Pioneerworks'],
            [
                'money_title' => 'Customer Retention Retail cash 4 · Amira Mansour · Pioneerworks',
                'issued_on' => '2026-12-20',
                'tax_amount' => 1464.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-20',
                'receipt_sent' => false
            ]
        );
        CustomerRetentionRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Retention Retail crew 1 · Omar Saleh Pioneerworks · Pioneerworks'],
            [
                'crew_name' => 'Customer Retention Retail crew 1 · Omar Saleh Pioneerworks · Pioneerworks',
                'shift_name' => 'open',
                'hours_week' => 72,
                'skill_name' => 'Omar Saleh Pioneerworks',
                'badge_code' => 'Istanbul Badge 1',
                'language_name' => 'Omar Saleh Pioneerworks'
            ]
        );
        CustomerRetentionRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Retention Retail crew 2 · Layla Mansour Pioneerworks · Pioneerworks'],
            [
                'crew_name' => 'Customer Retention Retail crew 2 · Layla Mansour Pioneerworks · Pioneerworks',
                'shift_name' => 'mid',
                'hours_week' => 77,
                'skill_name' => 'Layla Mansour Pioneerworks',
                'badge_code' => 'Istanbul Badge 2',
                'language_name' => 'Layla Mansour Pioneerworks'
            ]
        );
        CustomerRetentionRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Retention Retail crew 3 · Hassan Saleh Pioneerworks · Pioneerworks'],
            [
                'crew_name' => 'Customer Retention Retail crew 3 · Hassan Saleh Pioneerworks · Pioneerworks',
                'shift_name' => 'close',
                'hours_week' => 82,
                'skill_name' => 'Hassan Saleh Pioneerworks',
                'badge_code' => 'Istanbul Badge 3',
                'language_name' => 'Hassan Saleh Pioneerworks'
            ]
        );
        CustomerRetentionRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Retention Retail crew 4 · Yara Mansour Pioneerworks · Pioneerworks'],
            [
                'crew_name' => 'Customer Retention Retail crew 4 · Yara Mansour Pioneerworks · Pioneerworks',
                'shift_name' => 'night',
                'hours_week' => 87,
                'skill_name' => 'Yara Mansour Pioneerworks',
                'badge_code' => 'Istanbul Badge 4',
                'language_name' => 'Yara Mansour Pioneerworks'
            ]
        );
        CustomerRetentionRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Retention Retail supply 1 · Karim Saleh Pioneerworks · Pioneerworks'],
            [
                'supplier_name' => 'Customer Retention Retail supply 1 · Karim Saleh Pioneerworks · Pioneerworks',
                'sku_code' => 'Istanbul Supplier SKU 1',
                'min_order' => 72,
                'warehouse_name' => 'Karim Saleh Pioneerworks',
                'supply_note' => 'Customer Retention Retail supply 1 · Karim Saleh Pioneerworks · Pioneerworks is a retail row for Pioneerworks in Istanbul, Turkey. The amount on this row is 1414.00 TRY. It belongs on the Suppliers · Customer Retention Retail book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 1'
            ]
        );
        CustomerRetentionRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Retention Retail supply 2 · Hiba Mansour Pioneerworks · Pioneerworks'],
            [
                'supplier_name' => 'Customer Retention Retail supply 2 · Hiba Mansour Pioneerworks · Pioneerworks',
                'sku_code' => 'Istanbul Supplier SKU 2',
                'min_order' => 77,
                'warehouse_name' => 'Hiba Mansour Pioneerworks',
                'supply_note' => 'Customer Retention Retail supply 2 · Hiba Mansour Pioneerworks · Pioneerworks is a retail row for Pioneerworks in Istanbul, Turkey. The amount on this row is 1438.00 TRY. It belongs on the Suppliers · Customer Retention Retail book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 2'
            ]
        );
        CustomerRetentionRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Retention Retail supply 3 · Samir Saleh Pioneerworks · Pioneerworks'],
            [
                'supplier_name' => 'Customer Retention Retail supply 3 · Samir Saleh Pioneerworks · Pioneerworks',
                'sku_code' => 'Istanbul Supplier SKU 3',
                'min_order' => 82,
                'warehouse_name' => 'Samir Saleh Pioneerworks',
                'supply_note' => 'Customer Retention Retail supply 3 · Samir Saleh Pioneerworks · Pioneerworks is a retail row for Pioneerworks in Istanbul, Turkey. The amount on this row is 1462.00 TRY. It belongs on the Suppliers · Customer Retention Retail book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 3'
            ]
        );
        CustomerRetentionRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Retention Retail supply 4 · Dina Mansour Pioneerworks · Pioneerworks'],
            [
                'supplier_name' => 'Customer Retention Retail supply 4 · Dina Mansour Pioneerworks · Pioneerworks',
                'sku_code' => 'Istanbul Supplier SKU 4',
                'min_order' => 87,
                'warehouse_name' => 'Dina Mansour Pioneerworks',
                'supply_note' => 'Customer Retention Retail supply 4 · Dina Mansour Pioneerworks · Pioneerworks is a retail row for Pioneerworks in Istanbul, Turkey. The amount on this row is 1486.00 TRY. It belongs on the Suppliers · Customer Retention Retail book and is not reused by another application.',
                'tax_number' => 'Istanbul Tax number 4'
            ]
        );
        CustomerRetentionRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Retention Retail diary 1 · Rashid Saleh Pioneerworks · Pioneerworks'],
            [
                'entry_title' => 'Customer Retention Retail diary 1 · Rashid Saleh Pioneerworks · Pioneerworks',
                'owner_name' => 'Rashid Saleh Pioneerworks',
                'location_name' => 'Rashid Saleh Pioneerworks',
                'severity' => 'info',
                'witness_name' => 'Rashid Saleh Pioneerworks',
                'public_flag' => true
            ]
        );
        CustomerRetentionRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Retention Retail diary 2 · Salma Mansour Pioneerworks · Pioneerworks'],
            [
                'entry_title' => 'Customer Retention Retail diary 2 · Salma Mansour Pioneerworks · Pioneerworks',
                'owner_name' => 'Salma Mansour Pioneerworks',
                'location_name' => 'Salma Mansour Pioneerworks',
                'severity' => 'watch',
                'witness_name' => 'Salma Mansour Pioneerworks',
                'public_flag' => false
            ]
        );
        CustomerRetentionRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Retention Retail diary 3 · Farid Saleh Pioneerworks · Pioneerworks'],
            [
                'entry_title' => 'Customer Retention Retail diary 3 · Farid Saleh Pioneerworks · Pioneerworks',
                'owner_name' => 'Farid Saleh Pioneerworks',
                'location_name' => 'Farid Saleh Pioneerworks',
                'severity' => 'act',
                'witness_name' => 'Farid Saleh Pioneerworks',
                'public_flag' => true
            ]
        );
        CustomerRetentionRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Retention Retail diary 4 · Amira Mansour Pioneerworks · Pioneerworks'],
            [
                'entry_title' => 'Customer Retention Retail diary 4 · Amira Mansour Pioneerworks · Pioneerworks',
                'owner_name' => 'Amira Mansour Pioneerworks',
                'location_name' => 'Amira Mansour Pioneerworks',
                'severity' => 'stop',
                'witness_name' => 'Amira Mansour Pioneerworks',
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-retention-retail-open'],
            [
                'title' => 'How Pioneerworks opens Customer Retention Retail',
                'excerpt' => 'Istanbul is where Pioneerworks put Customer Retention Retail. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Pioneerworks in Istanbul runs Customer Retention Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-retention-retail-monday'],
            [
                'title' => 'Customer Retention Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Customer Retention Retail, then Money · Pioneerworks, then Diary · Pioneerworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
