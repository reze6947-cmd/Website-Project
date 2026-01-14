<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentTypesSeeder extends Seeder
{
    public function run(): void
    {
        $paymentTypes = [
            ['payment_key' => 'downpayment', 'label' => 'Downpayment', 'due_date' => 'NOV 25, 2025', 'display_order' => 1, 'is_misc_fee' => false],
            ['payment_key' => '1st', 'label' => '1st Payment (DEC 2025)', 'due_date' => 'DEC 2025', 'display_order' => 2, 'is_misc_fee' => false],
            ['payment_key' => '2nd', 'label' => '2nd Payment (JAN 2026)', 'due_date' => 'JAN 2026', 'display_order' => 3, 'is_misc_fee' => false],
            ['payment_key' => '3rd', 'label' => '3rd Payment (FEB 2026)', 'due_date' => 'FEB 2026', 'display_order' => 4, 'is_misc_fee' => false],
            ['payment_key' => '4th', 'label' => '4th Payment (MAR 2026)', 'due_date' => 'MAR 2026', 'display_order' => 5, 'is_misc_fee' => false],
            ['payment_key' => '5th', 'label' => '5th Payment (APR 2026)', 'due_date' => 'APR 2026', 'display_order' => 6, 'is_misc_fee' => false],
            ['payment_key' => '6th', 'label' => '6th Payment (MAY 2026)', 'due_date' => 'MAY 2026', 'display_order' => 7, 'is_misc_fee' => false],
            ['payment_key' => 'misc_fee', 'label' => 'Miscellaneous Fee', 'due_date' => 'AS APPLICABLE', 'display_order' => 8, 'is_misc_fee' => true],
        ];

        foreach ($paymentTypes as $type) {
            DB::table('acc_payment_types')->updateOrInsert(
                ['payment_key' => $type['payment_key']],
                $type
            );
        }
    }
}