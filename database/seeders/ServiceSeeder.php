<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'id' => 1,
                'category_id' => 1,
                'service_type_id' => 1,
                'name' => 'bKash Personal Cashout (Sent)',
                'service_uid' => 'bkash_personal_cashout',
                'ussd' => '*247#',
                'pin' => null,
                'is_active' => true,
                'is_hidden' => false,
                'json_instruction' => ['step1' => 'Dial *247#', 'step2' => 'Select Cash Out'],
                'json_data' => ['fee' => '1.85%', 'limit' => '25000'],
                'logo' => 'images/bkashp.png',
            ],
            [
                'id' => 2,
                'category_id' => 1,
                'service_type_id' => 1,
                'name' => 'bKash Agent Cashout (Received)',
                'service_uid' => 'bkash_agent_cashout',
                'ussd' => '*247#',
                'pin' => null,
                'is_active' => true,
                'is_hidden' => false,
                'json_instruction' => ['step1' => 'Dial *247#', 'step2' => 'Select Agent Cashout'],
                'json_data' => ['fee' => '1.50%', 'limit' => '25000'],
                'logo' => 'images/bkashp.png',
            ],
           
            // [
            //     'id' => 5,
            //     'category_id' => 5,
            //     'service_type_id' => 5,
            //     'name' => 'Robi Recharge',
            //     'service_uid' => 'robi_recharge',
            //     'ussd' => '*777*1*1#',
            //     'pin' => null,
            //     'is_active' => true,
            //     'is_hidden' => false,
            //     'json_instruction' => ['step1' => 'Dial *777*1*1#', 'step2' => 'Enter amount'],
            //     'json_data' => ['fee' => '0%'],
            //     'logo' => 'images/robi.png',
            // ],
            // [
            //     'id' => 6,
            //     'category_id' => 8,
            //     'service_type_id' => 6,
            //     'name' => 'DPDC Bill',
            //     'service_uid' => 'dpdc_bill',
            //     'ussd' => '*729*1#',
            //     'pin' => null,
            //     'is_active' => true,
            //     'is_hidden' => false,
            //     'json_instruction' => ['step1' => 'Dial *729*1#', 'step2' => 'Enter consumer number'],
            //     'json_data' => ['fee' => '0%', 'limit' => '30-day'],
            //     'logo' => 'images/dpdc.png',
            // ],
            // [
            //     'id' => 7,
            //     'category_id' => 9,
            //     'service_type_id' => 7,
            //     'name' => 'DESCO Bill',
            //     'service_uid' => 'desco_bill',
            //     'ussd' => '*167*6#',
            //     'pin' => null,
            //     'is_active' => true,
            //     'is_hidden' => false,
            //     'json_instruction' => ['step1' => 'Dial *167*6#', 'step2' => 'Enter customer number'],
            //     'json_data' => ['fee' => '0%','limit' => '30-day'],
            //     'logo' => 'images/desco.png',
            // ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['id' => $service['id']],
                $service
            );
        }
    }
}
