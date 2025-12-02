<?php

namespace App\Database\Seeds;

use App\Models\UserModel;
use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;
use CodeIgniter\Test\Fabricator;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->db->transStart();

        $user = new UserModel;
        $user->insert([
            'username' => 'John Doe',
            'email' => 'john@example.com',
            'password' => password_hash('secret', PASSWORD_BCRYPT),
            'email_verified_at' => Time::now()->getTimestamp(),
        ]);

        $fabricator = new Fabricator(UserModel::class);
        $fabricator->make(10);

        $this->db->transComplete();
    }
}
