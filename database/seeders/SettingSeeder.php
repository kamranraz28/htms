<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $propertyId = DB::table('properties')->first()->id;

        $settings = [
            ['group' => 'general', 'key' => 'site_name', 'value' => 'SKS INN Resort & Spa', 'type' => 'text', 'description' => 'Site / Resort name'],
            ['group' => 'general', 'key' => 'site_email', 'value' => 'info@sksinn.com', 'type' => 'text', 'description' => 'Default site email'],
            ['group' => 'general', 'key' => 'site_phone', 'value' => '+880-2-1234567', 'type' => 'text', 'description' => 'Default site phone'],
            ['group' => 'general', 'key' => 'site_address', 'value' => '123 Coxs Bazar Beach Road, Coxs Bazar, Bangladesh', 'type' => 'text', 'description' => 'Default site address'],
            ['group' => 'general', 'key' => 'timezone', 'value' => 'Asia/Dhaka', 'type' => 'text', 'description' => 'Default timezone'],
            ['group' => 'general', 'key' => 'currency', 'value' => 'BDT', 'type' => 'text', 'description' => 'Default currency'],
            ['group' => 'general', 'key' => 'currency_symbol', 'value' => 'Tk', 'type' => 'text', 'description' => 'Currency symbol'],
            ['group' => 'general', 'key' => 'date_format', 'value' => 'd/m/Y', 'type' => 'text', 'description' => 'Date display format'],
            ['group' => 'general', 'key' => 'time_format', 'value' => 'h:i A', 'type' => 'text', 'description' => 'Time display format'],
            ['group' => 'pms', 'key' => 'check_in_time', 'value' => '14:00', 'type' => 'text', 'description' => 'Default check-in time'],
            ['group' => 'pms', 'key' => 'check_out_time', 'value' => '12:00', 'type' => 'text', 'description' => 'Default check-out time'],
            ['group' => 'pms', 'key' => 'early_check_in_charge', 'value' => '50', 'type' => 'number', 'description' => 'Early check-in charge percentage'],
            ['group' => 'pms', 'key' => 'late_check_out_charge', 'value' => '50', 'type' => 'number', 'description' => 'Late check-out charge percentage'],
            ['group' => 'pms', 'key' => 'max_adults_per_room', 'value' => '4', 'type' => 'number', 'description' => 'Maximum adults per room'],
            ['group' => 'pms', 'key' => 'max_children_per_room', 'value' => '2', 'type' => 'number', 'description' => 'Maximum children per room'],
            ['group' => 'pms', 'key' => 'auto_assign_room', 'value' => 'true', 'type' => 'boolean', 'description' => 'Auto-assign rooms on reservation'],
            ['group' => 'pms', 'key' => 'hold_unpaid_reservation_minutes', 'value' => '60', 'type' => 'number', 'description' => 'Hold unpaid reservation time in minutes'],
            ['group' => 'pms', 'key' => 'default_booking_source', 'value' => 'direct', 'type' => 'text', 'description' => 'Default booking source'],
            ['group' => 'restaurant', 'key' => 'service_charge_percent', 'value' => '10', 'type' => 'number', 'description' => 'Service charge percentage'],
            ['group' => 'restaurant', 'key' => 'default_tax_percent', 'value' => '5', 'type' => 'number', 'description' => 'Default tax percentage for menu items'],
            ['group' => 'restaurant', 'key' => 'kot_auto_send_kitchen', 'value' => 'true', 'type' => 'boolean', 'description' => 'Auto-send KOT to kitchen'],
            ['group' => 'restaurant', 'key' => 'enable_table_management', 'value' => 'true', 'type' => 'boolean', 'description' => 'Enable table management'],
            ['group' => 'housekeeping', 'key' => 'auto_assign_on_checkout', 'value' => 'true', 'type' => 'boolean', 'description' => 'Auto-assign housekeeping on checkout'],
            ['group' => 'housekeeping', 'key' => 'default_priority', 'value' => 'medium', 'type' => 'text', 'description' => 'Default task priority'],
            ['group' => 'accounting', 'key' => 'fiscal_year_start', 'value' => '01-07', 'type' => 'text', 'description' => 'Fiscal year start date (MM-DD)'],
            ['group' => 'accounting', 'key' => 'fiscal_year_end', 'value' => '30-06', 'type' => 'text', 'description' => 'Fiscal year end date (MM-DD)'],
            ['group' => 'accounting', 'key' => 'default_vat_percent', 'value' => '5', 'type' => 'number', 'description' => 'Default VAT percentage'],
            ['group' => 'accounting', 'key' => 'enable_auto_journal', 'value' => 'true', 'type' => 'boolean', 'description' => 'Auto-create journal entries'],
            ['group' => 'hr', 'key' => 'probation_period_months', 'value' => '3', 'type' => 'number', 'description' => 'Employee probation period in months'],
            ['group' => 'hr', 'key' => 'overtime_rate_multiplier', 'value' => '1.5', 'type' => 'number', 'description' => 'Overtime rate multiplier'],
        ];

        foreach ($settings as $setting) {
            DB::table('system_settings')->insert(array_merge($setting, [
                'property_id' => $propertyId,
                'is_system' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Tax Settings
        $taxes = [
            ['name' => 'VAT (Standard)', 'code' => 'VAT-STD', 'rate' => 5.00, 'type' => 'tax'],
            ['name' => 'VAT (Restaurant)', 'code' => 'VAT-REST', 'rate' => 5.00, 'type' => 'tax'],
            ['name' => 'Service Charge', 'code' => 'SVC-CHG', 'rate' => 10.00, 'type' => 'service'],
            ['name' => 'Tourism Tax', 'code' => 'TOUR-TAX', 'rate' => 2.00, 'type' => 'tax'],
            ['name' => 'Municipal Tax', 'code' => 'MUN-TAX', 'rate' => 1.00, 'type' => 'tax'],
        ];

        foreach ($taxes as $tax) {
            DB::table('tax_settings')->insert(array_merge($tax, [
                'property_id' => $propertyId,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Email Templates
        $templates = [
            [
                'name' => 'Booking Confirmation',
                'slug' => 'booking-confirmation',
                'subject' => 'Booking Confirmed - {reservation_number} - SKS INN Resort & Spa',
                'content' => '<h2>Dear {guest_name},</h2><p>Your booking at <strong>SKS INN Resort & Spa</strong> has been confirmed.</p><p><strong>Reservation Number:</strong> {reservation_number}<br><strong>Check-in:</strong> {check_in_date}<br><strong>Check-out:</strong> {check_out_date}<br><strong>Room Type:</strong> {room_type}<br><strong>Total Amount:</strong> {total_amount}</p><p>We look forward to welcoming you!</p><p>Best regards,<br><strong>SKS INN Resort & Spa</strong></p>',
                'variables' => json_encode(['guest_name', 'reservation_number', 'check_in_date', 'check_out_date', 'room_type', 'total_amount']),
            ],
            [
                'name' => 'Booking Reminder',
                'slug' => 'booking-reminder',
                'subject' => 'Reminder - Upcoming Stay at SKS INN Resort & Spa',
                'content' => '<h2>Dear {guest_name},</h2><p>This is a friendly reminder about your upcoming stay at <strong>SKS INN Resort & Spa</strong>.</p><p><strong>Reservation Number:</strong> {reservation_number}<br><strong>Check-in:</strong> {check_in_date}<br><strong>Check-out:</strong> {check_out_date}</p><p>Please contact us if you need any assistance.</p><p>Best regards,<br><strong>SKS INN Resort & Spa</strong></p>',
                'variables' => json_encode(['guest_name', 'reservation_number', 'check_in_date', 'check_out_date']),
            ],
            [
                'name' => 'Booking Cancellation',
                'slug' => 'booking-cancellation',
                'subject' => 'Booking Cancelled - {reservation_number} - SKS INN Resort & Spa',
                'content' => '<h2>Dear {guest_name},</h2><p>Your booking <strong>{reservation_number}</strong> at SKS INN Resort & Spa has been cancelled.</p><p>If you have any questions, please contact us.</p><p>Best regards,<br><strong>SKS INN Resort & Spa</strong></p>',
                'variables' => json_encode(['guest_name', 'reservation_number']),
            ],
            [
                'name' => 'Check-in Instructions',
                'slug' => 'checkin-instructions',
                'subject' => 'Check-in Instructions - SKS INN Resort & Spa',
                'content' => '<h2>Dear {guest_name},</h2><p>We are excited to welcome you to <strong>SKS INN Resort & Spa</strong>!</p><p><strong>Check-in Time:</strong> 2:00 PM<br><strong>Check-out Time:</strong> 12:00 PM<br><strong>Address:</strong> 123 Coxs Bazar Beach Road, Coxs Bazar, Bangladesh</p><p>Please bring a valid photo ID for check-in.</p><p>Safe travels!</p><p><strong>SKS INN Resort & Spa</strong></p>',
                'variables' => json_encode(['guest_name']),
            ],
            [
                'name' => 'Post-Stay Thank You',
                'slug' => 'post-stay-thankyou',
                'subject' => 'Thank You - SKS INN Resort & Spa',
                'content' => '<h2>Dear {guest_name},</h2><p>Thank you for staying with us at <strong>SKS INN Resort & Spa</strong>. We hope you had a wonderful experience.</p><p>We would love to hear your feedback. Please take a moment to share your experience.</p><p>We look forward to welcoming you again!</p><p>Best regards,<br><strong>SKS INN Resort & Spa</strong></p>',
                'variables' => json_encode(['guest_name']),
            ],
            [
                'name' => 'Invoice',
                'slug' => 'invoice',
                'subject' => 'Invoice - {invoice_number} - SKS INN Resort & Spa',
                'content' => '<h2>Dear {guest_name},</h2><p>Please find your invoice attached.</p><p><strong>Invoice Number:</strong> {invoice_number}<br><strong>Amount:</strong> {total_amount}<br><strong>Status:</strong> {payment_status}</p><p>Thank you for your business.</p><p>Best regards,<br><strong>SKS INN Resort & Spa</strong></p>',
                'variables' => json_encode(['guest_name', 'invoice_number', 'total_amount', 'payment_status']),
            ],
        ];

        foreach ($templates as $template) {
            DB::table('email_templates')->insert(array_merge($template, [
                'property_id' => $propertyId,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
