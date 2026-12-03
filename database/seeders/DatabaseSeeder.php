<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessInventoryRecord;
use App\Models\BusinessInventoryParty;
use App\Models\BusinessInventoryCash;
use App\Models\BusinessInventoryCrew;
use App\Models\BusinessInventorySupply;
use App\Models\BusinessInventoryDiary;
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
                'name' => 'Kindredpoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+100000926',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-inventory.test'],
            [
                'name' => 'Mateo Pereira Kindredpoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+1000009261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-inventory.test'],
            [
                'name' => 'Sofia Silva Kindredpoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+1000009262',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kindredpoint',
            'legal_name' => 'Kindredpoint Business Inventory',
            'tagline' => 'Business Inventory in Austin',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United States',
            'city' => 'Austin',
            'currency' => 'USD',
            'address' => '1026 Congress Avenue, Austin, United States',
            'timezone' => 'America/Chicago',
            'locale' => 'en_US',
            'company_phone' => '+100000926',
            'company_email' => 'hello@business-inventory.test',
            'whatsapp' => '100000926',
            'service_area' => 'Austin, United States',
            'tax_name' => 'Sales tax',
            'tax_rate' => '8.25',
            'invoice_prefix' => 'KIND-0926',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Business Inventory record 1 · Mateo Pereira Kindredpoint · Kindredpoint'],
            [
                'sku_code' => 'Business Inventory record 1 · Mateo Pereira Kindredpoint · Kindredpoint',
                'bin_code' => 'Austin Bin 1',
                'expiry_on' => '2026-12-09',
                'due_on' => '2026-12-09',
                'priority_band' => 'low',
                'window_end' => '2026-12-09 08:15:00'
            ]
        );
        BusinessInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Business Inventory record 2 · Sofia Silva Kindredpoint · Kindredpoint'],
            [
                'sku_code' => 'Business Inventory record 2 · Sofia Silva Kindredpoint · Kindredpoint',
                'bin_code' => 'Austin Bin 2',
                'expiry_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'priority_band' => 'normal',
                'window_end' => '2026-12-10 09:15:00'
            ]
        );
        BusinessInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Business Inventory record 3 · Camila Pereira Kindredpoint · Kindredpoint'],
            [
                'sku_code' => 'Business Inventory record 3 · Camila Pereira Kindredpoint · Kindredpoint',
                'bin_code' => 'Austin Bin 3',
                'expiry_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'priority_band' => 'high',
                'window_end' => '2026-12-11 10:15:00'
            ]
        );
        BusinessInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Business Inventory record 4 · Andre Silva Kindredpoint · Kindredpoint'],
            [
                'sku_code' => 'Business Inventory record 4 · Andre Silva Kindredpoint · Kindredpoint',
                'bin_code' => 'Austin Bin 4',
                'expiry_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'priority_band' => 'urgent',
                'window_end' => '2026-12-12 11:15:00'
            ]
        );
        BusinessInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Business Inventory party 1 · Lucia Pereira Kindredpoint · Kindredpoint'],
            [
                'account_name' => 'Business Inventory party 1 · Lucia Pereira Kindredpoint · Kindredpoint',
                'phone_no' => 'Austin Phone 1',
                'city_name' => 'Lucia Pereira Kindredpoint',
                'reference_code' => 'Austin Reference 1',
                'opened_on' => '2026-12-09',
                'quantity_count' => 28
            ]
        );
        BusinessInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Business Inventory party 2 · Diego Silva Kindredpoint · Kindredpoint'],
            [
                'account_name' => 'Business Inventory party 2 · Diego Silva Kindredpoint · Kindredpoint',
                'phone_no' => 'Austin Phone 2',
                'city_name' => 'Diego Silva Kindredpoint',
                'reference_code' => 'Austin Reference 2',
                'opened_on' => '2026-12-10',
                'quantity_count' => 33
            ]
        );
        BusinessInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Business Inventory party 3 · Valentina Pereira Kindredpoint · Kindredpoint'],
            [
                'account_name' => 'Business Inventory party 3 · Valentina Pereira Kindredpoint · Kindredpoint',
                'phone_no' => 'Austin Phone 3',
                'city_name' => 'Valentina Pereira Kindredpoint',
                'reference_code' => 'Austin Reference 3',
                'opened_on' => '2026-12-11',
                'quantity_count' => 38
            ]
        );
        BusinessInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Business Inventory party 4 · Noah Silva Kindredpoint · Kindredpoint'],
            [
                'account_name' => 'Business Inventory party 4 · Noah Silva Kindredpoint · Kindredpoint',
                'phone_no' => 'Austin Phone 4',
                'city_name' => 'Noah Silva Kindredpoint',
                'reference_code' => 'Austin Reference 4',
                'opened_on' => '2026-12-12',
                'quantity_count' => 43
            ]
        );
        BusinessInventoryCash::query()->updateOrCreate(
            ['currency_code' => 'Business Inventory cash 1 · Isabella Pereira Kindredpoint · Kindredpoint'],
            [
                'currency_code' => 'Business Inventory cash 1 · Isabella Pereira Kindredpoint · Kindredpoint',
                'late_fee' => 3256.00,
                'approved_flag' => true,
                'money_note' => 'Business Inventory cash 1 · Isabella Pereira Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3256.00 USD. It belongs on the Money · Kindredpoint book and is not reused by another application.',
                'method_name' => 'cash',
                'receipt_sent' => true
            ]
        );
        BusinessInventoryCash::query()->updateOrCreate(
            ['currency_code' => 'Business Inventory cash 2 · Leo Silva Kindredpoint · Kindredpoint'],
            [
                'currency_code' => 'Business Inventory cash 2 · Leo Silva Kindredpoint · Kindredpoint',
                'late_fee' => 3280.00,
                'approved_flag' => false,
                'money_note' => 'Business Inventory cash 2 · Leo Silva Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3280.00 USD. It belongs on the Money · Kindredpoint book and is not reused by another application.',
                'method_name' => 'card',
                'receipt_sent' => false
            ]
        );
        BusinessInventoryCash::query()->updateOrCreate(
            ['currency_code' => 'Business Inventory cash 3 · Maya Pereira Kindredpoint · Kindredpoint'],
            [
                'currency_code' => 'Business Inventory cash 3 · Maya Pereira Kindredpoint · Kindredpoint',
                'late_fee' => 3304.00,
                'approved_flag' => true,
                'money_note' => 'Business Inventory cash 3 · Maya Pereira Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3304.00 USD. It belongs on the Money · Kindredpoint book and is not reused by another application.',
                'method_name' => 'transfer',
                'receipt_sent' => true
            ]
        );
        BusinessInventoryCash::query()->updateOrCreate(
            ['currency_code' => 'Business Inventory cash 4 · Owen Silva Kindredpoint · Kindredpoint'],
            [
                'currency_code' => 'Business Inventory cash 4 · Owen Silva Kindredpoint · Kindredpoint',
                'late_fee' => 3328.00,
                'approved_flag' => false,
                'money_note' => 'Business Inventory cash 4 · Owen Silva Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3328.00 USD. It belongs on the Money · Kindredpoint book and is not reused by another application.',
                'method_name' => 'credit',
                'receipt_sent' => false
            ]
        );
        BusinessInventoryCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Inventory crew 1 · Mateo Pereira Kindredpoint · Kindredpoint'],
            [
                'crew_name' => 'Business Inventory crew 1 · Mateo Pereira Kindredpoint · Kindredpoint',
                'role_title' => 'Austin Role title 1',
                'shift_name' => 'open',
                'phone_no' => 'Austin Phone 1',
                'skill_name' => 'Mateo Pereira Kindredpoint',
                'badge_code' => 'Austin Badge 1'
            ]
        );
        BusinessInventoryCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Inventory crew 2 · Sofia Silva Kindredpoint · Kindredpoint'],
            [
                'crew_name' => 'Business Inventory crew 2 · Sofia Silva Kindredpoint · Kindredpoint',
                'role_title' => 'Austin Role title 2',
                'shift_name' => 'mid',
                'phone_no' => 'Austin Phone 2',
                'skill_name' => 'Sofia Silva Kindredpoint',
                'badge_code' => 'Austin Badge 2'
            ]
        );
        BusinessInventoryCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Inventory crew 3 · Camila Pereira Kindredpoint · Kindredpoint'],
            [
                'crew_name' => 'Business Inventory crew 3 · Camila Pereira Kindredpoint · Kindredpoint',
                'role_title' => 'Austin Role title 3',
                'shift_name' => 'close',
                'phone_no' => 'Austin Phone 3',
                'skill_name' => 'Camila Pereira Kindredpoint',
                'badge_code' => 'Austin Badge 3'
            ]
        );
        BusinessInventoryCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Inventory crew 4 · Andre Silva Kindredpoint · Kindredpoint'],
            [
                'crew_name' => 'Business Inventory crew 4 · Andre Silva Kindredpoint · Kindredpoint',
                'role_title' => 'Austin Role title 4',
                'shift_name' => 'night',
                'phone_no' => 'Austin Phone 4',
                'skill_name' => 'Andre Silva Kindredpoint',
                'badge_code' => 'Austin Badge 4'
            ]
        );
        BusinessInventorySupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Inventory supply 1 · Lucia Pereira Kindredpoint · Kindredpoint'],
            [
                'supplier_name' => 'Business Inventory supply 1 · Lucia Pereira Kindredpoint · Kindredpoint',
                'item_name' => 'Lucia Pereira Kindredpoint',
                'sku_code' => 'Austin Supplier SKU 1',
                'contact_name' => 'Lucia Pereira Kindredpoint',
                'min_order' => 28,
                'supply_note' => 'Business Inventory supply 1 · Lucia Pereira Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3278.00 USD. It belongs on the Suppliers · Business Inventory book and is not reused by another application.'
            ]
        );
        BusinessInventorySupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Inventory supply 2 · Diego Silva Kindredpoint · Kindredpoint'],
            [
                'supplier_name' => 'Business Inventory supply 2 · Diego Silva Kindredpoint · Kindredpoint',
                'item_name' => 'Diego Silva Kindredpoint',
                'sku_code' => 'Austin Supplier SKU 2',
                'contact_name' => 'Diego Silva Kindredpoint',
                'min_order' => 33,
                'supply_note' => 'Business Inventory supply 2 · Diego Silva Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3302.00 USD. It belongs on the Suppliers · Business Inventory book and is not reused by another application.'
            ]
        );
        BusinessInventorySupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Inventory supply 3 · Valentina Pereira Kindredpoint · Kindredpoint'],
            [
                'supplier_name' => 'Business Inventory supply 3 · Valentina Pereira Kindredpoint · Kindredpoint',
                'item_name' => 'Valentina Pereira Kindredpoint',
                'sku_code' => 'Austin Supplier SKU 3',
                'contact_name' => 'Valentina Pereira Kindredpoint',
                'min_order' => 38,
                'supply_note' => 'Business Inventory supply 3 · Valentina Pereira Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3326.00 USD. It belongs on the Suppliers · Business Inventory book and is not reused by another application.'
            ]
        );
        BusinessInventorySupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Inventory supply 4 · Noah Silva Kindredpoint · Kindredpoint'],
            [
                'supplier_name' => 'Business Inventory supply 4 · Noah Silva Kindredpoint · Kindredpoint',
                'item_name' => 'Noah Silva Kindredpoint',
                'sku_code' => 'Austin Supplier SKU 4',
                'contact_name' => 'Noah Silva Kindredpoint',
                'min_order' => 43,
                'supply_note' => 'Business Inventory supply 4 · Noah Silva Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3350.00 USD. It belongs on the Suppliers · Business Inventory book and is not reused by another application.'
            ]
        );
        BusinessInventoryDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Inventory diary 1 · Isabella Pereira Kindredpoint · Kindredpoint'],
            [
                'entry_title' => 'Business Inventory diary 1 · Isabella Pereira Kindredpoint · Kindredpoint',
                'happened_on' => '2026-12-09',
                'owner_name' => 'Isabella Pereira Kindredpoint',
                'follow_up_on' => '2026-12-09',
                'severity' => 'info',
                'diary_note' => 'Business Inventory diary 1 · Isabella Pereira Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3289.00 USD. It belongs on the Diary · Kindredpoint book and is not reused by another application.'
            ]
        );
        BusinessInventoryDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Inventory diary 2 · Leo Silva Kindredpoint · Kindredpoint'],
            [
                'entry_title' => 'Business Inventory diary 2 · Leo Silva Kindredpoint · Kindredpoint',
                'happened_on' => '2026-12-10',
                'owner_name' => 'Leo Silva Kindredpoint',
                'follow_up_on' => '2026-12-10',
                'severity' => 'watch',
                'diary_note' => 'Business Inventory diary 2 · Leo Silva Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3313.00 USD. It belongs on the Diary · Kindredpoint book and is not reused by another application.'
            ]
        );
        BusinessInventoryDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Inventory diary 3 · Maya Pereira Kindredpoint · Kindredpoint'],
            [
                'entry_title' => 'Business Inventory diary 3 · Maya Pereira Kindredpoint · Kindredpoint',
                'happened_on' => '2026-12-11',
                'owner_name' => 'Maya Pereira Kindredpoint',
                'follow_up_on' => '2026-12-11',
                'severity' => 'act',
                'diary_note' => 'Business Inventory diary 3 · Maya Pereira Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3337.00 USD. It belongs on the Diary · Kindredpoint book and is not reused by another application.'
            ]
        );
        BusinessInventoryDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Inventory diary 4 · Owen Silva Kindredpoint · Kindredpoint'],
            [
                'entry_title' => 'Business Inventory diary 4 · Owen Silva Kindredpoint · Kindredpoint',
                'happened_on' => '2026-12-12',
                'owner_name' => 'Owen Silva Kindredpoint',
                'follow_up_on' => '2026-12-12',
                'severity' => 'stop',
                'diary_note' => 'Business Inventory diary 4 · Owen Silva Kindredpoint · Kindredpoint is a local business row for Kindredpoint in Austin, United States. The amount on this row is 3361.00 USD. It belongs on the Diary · Kindredpoint book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-inventory-open'],
            [
                'title' => 'How Kindredpoint opens Business Inventory',
                'excerpt' => 'Austin is where Kindredpoint put Business Inventory. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Kindredpoint in Austin runs Business Inventory from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-inventory-monday'],
            [
                'title' => 'Business Inventory Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Inventory, then Money · Kindredpoint, then Diary · Kindredpoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
