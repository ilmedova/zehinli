<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    /**
     * The settings to add.
     */
    protected $settings = [
        [
            'key'         => 'MAIL_MAILER',
            'name'        => 'MAIL_MAILER',
            'description' => 'Mail driver: smtp, mailer or any other',
            'value'       => 'smtp',
            'field'       => '{"name":"value", "label":"Value", "type":"checkbox"}',
            'active'      => 1,
        ],
        [
            'key'         => 'MAIL_HOST',
            'name'        => 'MAIL_HOST',
            'description' => 'Mail host address',
            'value'       => 'smtp.gmail.com',
            'field'       => '{"name":"value", "label":"Value", "type":"text"}',
            'active'      => 1,
        ],
        [
            'key'         => 'MAIL_PORT',
            'name'        => 'MAIL_PORT',
            'description' => 'Mail port',
            'value'       => 587,
            'field'       => '{"name":"value","label":"Value","type":"number"}',
            'active'      => 1,
        ],
        [
            'key'         => 'MAIL_ENCRYPTION',
            'name'        => 'MAIL_ENCRYPTION',
            'description' => 'Mail encryption',
            'value'       => 'tls',
            'field'       => '{"name":"value","label":"Value","type":"text"}',
            'active'      => 1,
        ],
        [
            'key'         => 'MAIL_USERNAME',
            'name'        => 'MAIL_USERNAME',
            'description' => 'Mail username or login',
            'value'       => 'test@mail.ru',
            'field'       => '{"name":"value","label":"Value","type":"text"}',
            'active'      => 1,
        ],
        [
            'key'         => 'MAIL_PASSWORD',
            'name'        => 'MAIL_PASSWORD',
            'description' => 'Mail password',
            'value'       => 'Test123!',
            'field'       => '{"name":"value","label":"Value","type":"text"}',
            'active'      => 1,
        ]
    ];

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach ($this->settings as $index => $setting) {
            $result = DB::table(config('backpack.settings.table_name'))->insert($setting);

            if (!$result) {
                $this->command->info("Insert failed at record $index.");

                return;
            }
        }

        $this->command->info('Inserted '.count($this->settings).' records.');
    }

}
