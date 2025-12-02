<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterUsersTableAddTwoFactorAuth extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'two_factor_secret' => [
                'type' => 'TEXT',
                'after' => 'password',
                'null' => true,
            ],
            'two_factor_recovery_codes' => [
                'type' => 'TEXT',
                'after' => 'two_factor_secret',
                'null' => true,
            ],
            'two_factor_confirmed_at' => [
                'type' => 'DATETIME',
                'after' => 'two_factor_recovery_codes',
                'null' => true,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'two_factor_secret');
        $this->forge->dropColumn('users', 'two_factor_recovery_codes');
        $this->forge->dropColumn('users', 'two_factor_confirmed_at');
    }
}
