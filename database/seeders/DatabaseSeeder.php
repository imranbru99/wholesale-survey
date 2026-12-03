<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WholesaleSurveyRecord;
use App\Models\WholesaleSurveyParty;
use App\Models\WholesaleSurveyCash;
use App\Models\WholesaleSurveyCrew;
use App\Models\WholesaleSurveySupply;
use App\Models\WholesaleSurveyDiary;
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
                'name' => 'Copperdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97100000807',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@wholesale-survey.test'],
            [
                'name' => 'Omar Rahal Copperdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+971000008071',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@wholesale-survey.test'],
            [
                'name' => 'Layla Farouk Copperdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+971000008072',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Copperdock',
            'legal_name' => 'Copperdock Wholesale Survey',
            'tagline' => 'Wholesale Survey in Dubai',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'currency' => 'AED',
            'address' => '907 Sheikh Zayed Road, Dubai, United Arab Emirates',
            'timezone' => 'Asia/Dubai',
            'locale' => 'en_AE',
            'company_phone' => '+97100000807',
            'company_email' => 'hello@wholesale-survey.test',
            'whatsapp' => '97100000807',
            'service_area' => 'Dubai, United Arab Emirates',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'COPP-0807',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WholesaleSurveyRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Survey record 1 · Omar Rahal Copperdock · Copperdock'],
            [
                'order_no' => 'Wholesale Survey record 1 · Omar Rahal Copperdock · Copperdock',
                'account_name' => 'Omar Rahal Copperdock',
                'channel_name' => 'Omar Rahal Copperdock',
                'quantity_count' => 89,
                'tax_amount' => 973.00,
                'approved_flag' => true
            ]
        );
        WholesaleSurveyRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Survey record 2 · Layla Farouk Copperdock · Copperdock'],
            [
                'order_no' => 'Wholesale Survey record 2 · Layla Farouk Copperdock · Copperdock',
                'account_name' => 'Layla Farouk Copperdock',
                'channel_name' => 'Layla Farouk Copperdock',
                'quantity_count' => 4,
                'tax_amount' => 997.00,
                'approved_flag' => false
            ]
        );
        WholesaleSurveyRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Survey record 3 · Hassan Rahal Copperdock · Copperdock'],
            [
                'order_no' => 'Wholesale Survey record 3 · Hassan Rahal Copperdock · Copperdock',
                'account_name' => 'Hassan Rahal Copperdock',
                'channel_name' => 'Hassan Rahal Copperdock',
                'quantity_count' => 9,
                'tax_amount' => 1021.00,
                'approved_flag' => true
            ]
        );
        WholesaleSurveyRecord::query()->updateOrCreate(
            ['order_no' => 'Wholesale Survey record 4 · Yara Farouk Copperdock · Copperdock'],
            [
                'order_no' => 'Wholesale Survey record 4 · Yara Farouk Copperdock · Copperdock',
                'account_name' => 'Yara Farouk Copperdock',
                'channel_name' => 'Yara Farouk Copperdock',
                'quantity_count' => 14,
                'tax_amount' => 1045.00,
                'approved_flag' => false
            ]
        );
        WholesaleSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Survey party 1 · Karim Rahal Copperdock · Copperdock'],
            [
                'account_name' => 'Wholesale Survey party 1 · Karim Rahal Copperdock · Copperdock',
                'contact_name' => 'Karim Rahal Copperdock',
                'channel_name' => 'Karim Rahal Copperdock',
                'window_start' => '2026-12-25 08:15:00',
                'window_end' => '2026-12-25 08:15:00',
                'condition_note' => 'Wholesale Survey party 1 · Karim Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 984.00 AED. It belongs on the Accounts · Wholesale Survey book and is not reused by another application.'
            ]
        );
        WholesaleSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Survey party 2 · Hiba Farouk Copperdock · Copperdock'],
            [
                'account_name' => 'Wholesale Survey party 2 · Hiba Farouk Copperdock · Copperdock',
                'contact_name' => 'Hiba Farouk Copperdock',
                'channel_name' => 'Hiba Farouk Copperdock',
                'window_start' => '2026-12-26 09:15:00',
                'window_end' => '2026-12-26 09:15:00',
                'condition_note' => 'Wholesale Survey party 2 · Hiba Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1008.00 AED. It belongs on the Accounts · Wholesale Survey book and is not reused by another application.'
            ]
        );
        WholesaleSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Survey party 3 · Samir Rahal Copperdock · Copperdock'],
            [
                'account_name' => 'Wholesale Survey party 3 · Samir Rahal Copperdock · Copperdock',
                'contact_name' => 'Samir Rahal Copperdock',
                'channel_name' => 'Samir Rahal Copperdock',
                'window_start' => '2026-12-27 10:15:00',
                'window_end' => '2026-12-27 10:15:00',
                'condition_note' => 'Wholesale Survey party 3 · Samir Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1032.00 AED. It belongs on the Accounts · Wholesale Survey book and is not reused by another application.'
            ]
        );
        WholesaleSurveyParty::query()->updateOrCreate(
            ['account_name' => 'Wholesale Survey party 4 · Dina Farouk Copperdock · Copperdock'],
            [
                'account_name' => 'Wholesale Survey party 4 · Dina Farouk Copperdock · Copperdock',
                'contact_name' => 'Dina Farouk Copperdock',
                'channel_name' => 'Dina Farouk Copperdock',
                'window_start' => '2026-12-01 11:15:00',
                'window_end' => '2026-12-01 11:15:00',
                'condition_note' => 'Wholesale Survey party 4 · Dina Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1056.00 AED. It belongs on the Accounts · Wholesale Survey book and is not reused by another application.'
            ]
        );
        WholesaleSurveyCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Survey cash 1 · Rashid Rahal Copperdock · Copperdock'],
            [
                'currency_code' => 'Wholesale Survey cash 1 · Rashid Rahal Copperdock · Copperdock',
                'money_note' => 'Wholesale Survey cash 1 · Rashid Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 995.00 AED. It belongs on the Money · Copperdock book and is not reused by another application.',
                'issued_on' => '2026-12-25',
                'tax_amount' => 995.00,
                'method_name' => 'cash',
                'chase_on' => '2026-12-25'
            ]
        );
        WholesaleSurveyCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Survey cash 2 · Salma Farouk Copperdock · Copperdock'],
            [
                'currency_code' => 'Wholesale Survey cash 2 · Salma Farouk Copperdock · Copperdock',
                'money_note' => 'Wholesale Survey cash 2 · Salma Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1019.00 AED. It belongs on the Money · Copperdock book and is not reused by another application.',
                'issued_on' => '2026-12-26',
                'tax_amount' => 1019.00,
                'method_name' => 'card',
                'chase_on' => '2026-12-26'
            ]
        );
        WholesaleSurveyCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Survey cash 3 · Farid Rahal Copperdock · Copperdock'],
            [
                'currency_code' => 'Wholesale Survey cash 3 · Farid Rahal Copperdock · Copperdock',
                'money_note' => 'Wholesale Survey cash 3 · Farid Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1043.00 AED. It belongs on the Money · Copperdock book and is not reused by another application.',
                'issued_on' => '2026-12-27',
                'tax_amount' => 1043.00,
                'method_name' => 'transfer',
                'chase_on' => '2026-12-27'
            ]
        );
        WholesaleSurveyCash::query()->updateOrCreate(
            ['currency_code' => 'Wholesale Survey cash 4 · Amira Farouk Copperdock · Copperdock'],
            [
                'currency_code' => 'Wholesale Survey cash 4 · Amira Farouk Copperdock · Copperdock',
                'money_note' => 'Wholesale Survey cash 4 · Amira Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1067.00 AED. It belongs on the Money · Copperdock book and is not reused by another application.',
                'issued_on' => '2026-12-01',
                'tax_amount' => 1067.00,
                'method_name' => 'credit',
                'chase_on' => '2026-12-01'
            ]
        );
        WholesaleSurveyCrew::query()->updateOrCreate(
            ['badge_code' => 'Wholesale Survey crew 1 · Omar Rahal Copperdock · Copperdock'],
            [
                'badge_code' => 'Wholesale Survey crew 1 · Omar Rahal Copperdock · Copperdock',
                'emergency_name' => 'Omar Rahal Copperdock',
                'shift_name' => 'open',
                'hours_week' => 89,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        WholesaleSurveyCrew::query()->updateOrCreate(
            ['badge_code' => 'Wholesale Survey crew 2 · Layla Farouk Copperdock · Copperdock'],
            [
                'badge_code' => 'Wholesale Survey crew 2 · Layla Farouk Copperdock · Copperdock',
                'emergency_name' => 'Layla Farouk Copperdock',
                'shift_name' => 'mid',
                'hours_week' => 4,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        WholesaleSurveyCrew::query()->updateOrCreate(
            ['badge_code' => 'Wholesale Survey crew 3 · Hassan Rahal Copperdock · Copperdock'],
            [
                'badge_code' => 'Wholesale Survey crew 3 · Hassan Rahal Copperdock · Copperdock',
                'emergency_name' => 'Hassan Rahal Copperdock',
                'shift_name' => 'close',
                'hours_week' => 9,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        WholesaleSurveyCrew::query()->updateOrCreate(
            ['badge_code' => 'Wholesale Survey crew 4 · Yara Farouk Copperdock · Copperdock'],
            [
                'badge_code' => 'Wholesale Survey crew 4 · Yara Farouk Copperdock · Copperdock',
                'emergency_name' => 'Yara Farouk Copperdock',
                'shift_name' => 'night',
                'hours_week' => 14,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        WholesaleSurveySupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Survey supply 1 · Karim Rahal Copperdock · Copperdock'],
            [
                'sku_code' => 'Wholesale Survey supply 1 · Karim Rahal Copperdock · Copperdock',
                'preferred' => true,
                'min_order' => 89,
                'warehouse_name' => 'Karim Rahal Copperdock',
                'supply_note' => 'Wholesale Survey supply 1 · Karim Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1017.00 AED. It belongs on the Suppliers · Wholesale Survey book and is not reused by another application.',
                'currency_code' => 'Dubai Currency 1'
            ]
        );
        WholesaleSurveySupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Survey supply 2 · Hiba Farouk Copperdock · Copperdock'],
            [
                'sku_code' => 'Wholesale Survey supply 2 · Hiba Farouk Copperdock · Copperdock',
                'preferred' => false,
                'min_order' => 4,
                'warehouse_name' => 'Hiba Farouk Copperdock',
                'supply_note' => 'Wholesale Survey supply 2 · Hiba Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1041.00 AED. It belongs on the Suppliers · Wholesale Survey book and is not reused by another application.',
                'currency_code' => 'Dubai Currency 2'
            ]
        );
        WholesaleSurveySupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Survey supply 3 · Samir Rahal Copperdock · Copperdock'],
            [
                'sku_code' => 'Wholesale Survey supply 3 · Samir Rahal Copperdock · Copperdock',
                'preferred' => true,
                'min_order' => 9,
                'warehouse_name' => 'Samir Rahal Copperdock',
                'supply_note' => 'Wholesale Survey supply 3 · Samir Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1065.00 AED. It belongs on the Suppliers · Wholesale Survey book and is not reused by another application.',
                'currency_code' => 'Dubai Currency 3'
            ]
        );
        WholesaleSurveySupply::query()->updateOrCreate(
            ['sku_code' => 'Wholesale Survey supply 4 · Dina Farouk Copperdock · Copperdock'],
            [
                'sku_code' => 'Wholesale Survey supply 4 · Dina Farouk Copperdock · Copperdock',
                'preferred' => false,
                'min_order' => 14,
                'warehouse_name' => 'Dina Farouk Copperdock',
                'supply_note' => 'Wholesale Survey supply 4 · Dina Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1089.00 AED. It belongs on the Suppliers · Wholesale Survey book and is not reused by another application.',
                'currency_code' => 'Dubai Currency 4'
            ]
        );
        WholesaleSurveyDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Survey diary 1 · Rashid Rahal Copperdock · Copperdock'],
            [
                'owner_name' => 'Wholesale Survey diary 1 · Rashid Rahal Copperdock · Copperdock',
                'location_name' => 'Rashid Rahal Copperdock',
                'follow_up_on' => '2026-12-25',
                'entry_body' => 'Wholesale Survey diary 1 · Rashid Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1028.00 AED. It belongs on the Diary · Copperdock book and is not reused by another application.',
                'minutes_spent' => 89,
                'diary_note' => 'Wholesale Survey diary 1 · Rashid Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1028.00 AED. It belongs on the Diary · Copperdock book and is not reused by another application.'
            ]
        );
        WholesaleSurveyDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Survey diary 2 · Salma Farouk Copperdock · Copperdock'],
            [
                'owner_name' => 'Wholesale Survey diary 2 · Salma Farouk Copperdock · Copperdock',
                'location_name' => 'Salma Farouk Copperdock',
                'follow_up_on' => '2026-12-26',
                'entry_body' => 'Wholesale Survey diary 2 · Salma Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1052.00 AED. It belongs on the Diary · Copperdock book and is not reused by another application.',
                'minutes_spent' => 4,
                'diary_note' => 'Wholesale Survey diary 2 · Salma Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1052.00 AED. It belongs on the Diary · Copperdock book and is not reused by another application.'
            ]
        );
        WholesaleSurveyDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Survey diary 3 · Farid Rahal Copperdock · Copperdock'],
            [
                'owner_name' => 'Wholesale Survey diary 3 · Farid Rahal Copperdock · Copperdock',
                'location_name' => 'Farid Rahal Copperdock',
                'follow_up_on' => '2026-12-27',
                'entry_body' => 'Wholesale Survey diary 3 · Farid Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1076.00 AED. It belongs on the Diary · Copperdock book and is not reused by another application.',
                'minutes_spent' => 9,
                'diary_note' => 'Wholesale Survey diary 3 · Farid Rahal Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1076.00 AED. It belongs on the Diary · Copperdock book and is not reused by another application.'
            ]
        );
        WholesaleSurveyDiary::query()->updateOrCreate(
            ['owner_name' => 'Wholesale Survey diary 4 · Amira Farouk Copperdock · Copperdock'],
            [
                'owner_name' => 'Wholesale Survey diary 4 · Amira Farouk Copperdock · Copperdock',
                'location_name' => 'Amira Farouk Copperdock',
                'follow_up_on' => '2026-12-01',
                'entry_body' => 'Wholesale Survey diary 4 · Amira Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1100.00 AED. It belongs on the Diary · Copperdock book and is not reused by another application.',
                'minutes_spent' => 14,
                'diary_note' => 'Wholesale Survey diary 4 · Amira Farouk Copperdock · Copperdock is a wholesale row for Copperdock in Dubai, United Arab Emirates. The amount on this row is 1100.00 AED. It belongs on the Diary · Copperdock book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'wholesale-survey-open'],
            [
                'title' => 'How Copperdock opens Wholesale Survey',
                'excerpt' => 'Copperdock\'s Wholesale Survey is the wholesale record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Copperdock in Dubai runs Wholesale Survey from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'wholesale-survey-monday'],
            [
                'title' => 'Wholesale Survey Monday checklist',
                'category' => 'wholesale',
                'body' => 'Open Wholesale Survey, then Money · Copperdock, then Diary · Copperdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
