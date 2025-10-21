<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $users = [
            ['id' => 1, 'name' => 'Administrateur', 'email' => 'admin@election-ci.ci', 'email_verified_at' => null, 'password' => '$2y$12$2Iy7jZf0nfEqiulGxykYduZHv0uZ726PhG4.wqdcGo5vU2SrhJNZW', 'remember_token' => null, 'created_at' => '2025-10-09 23:47:40', 'updated_at' => '2025-10-19 15:14:35', 'phone' => '+225 20 30 40 50', 'is_active' => 1, 'last_login_at' => '2025-10-19 15:14:35'],
            ['id' => 15, 'name' => 'AdminZedia', 'email' => 'admin-zedia@election-ci.ci', 'email_verified_at' => null, 'password' => '$2y$12$2Iy7jZf0nfEqiulGxykYduZHv0uZ726PhG4.wqdcGo5vU2SrhJNZW', 'remember_token' => null, 'created_at' => null, 'updated_at' => '2025-10-12 11:22:35', 'phone' => null, 'is_active' => 1, 'last_login_at' => '2025-10-12 11:22:35'],
            ['id' => 16, 'name' => 'superviseur lv boundiali', 'email' => 'superviseur-lv-boundiali@election-ci.ci', 'email_verified_at' => null, 'password' => '$2y$12$TzPRiPfoF695vtsFFNmryuPi08sUiMvZu.hr1Ewzd8gCu71Sn8wUm', 'remember_token' => null, 'created_at' => '2025-10-11 14:09:23', 'updated_at' => '2025-10-11 16:14:24', 'phone' => '07078988989', 'is_active' => 0, 'last_login_at' => null],
            ['id' => 17, 'name' => 'superviseur bv boundiali', 'email' => 'superviseur1-bv-ganaoni@election-ci.ci', 'email_verified_at' => null, 'password' => '$2y$12$TzPRiPfoF695vtsFFNmryuPi08sUiMvZu.hr1Ewzd8gCu71Sn8wUm', 'remember_token' => null, 'created_at' => '2025-10-11 14:09:23', 'updated_at' => '2025-10-11 16:14:28', 'phone' => '07078988989', 'is_active' => 0, 'last_login_at' => null],
            ['id' => 18, 'name' => 'sp commune boundiali', 'email' => 'sp-commune-boundiali@election-ci.ci', 'email_verified_at' => null, 'password' => '$2y$12$G/aTPf41K8k6UcbjaOsNNOjxHUpw6MN3qYSywJ1OhlCkIed4KX.ue', 'remember_token' => null, 'created_at' => '2025-10-11 14:47:36', 'updated_at' => '2025-10-12 05:58:50', 'phone' => '0102030425', 'is_active' => 0, 'last_login_at' => '2025-10-11 14:54:32'],
            ['id' => 19, 'name' => 'sp sous prefecture boundiali', 'email' => 'sp-sous-boundiali@election-ci.ci', 'email_verified_at' => null, 'password' => '$2y$12$0m48OsBLn.nmFnJTqtuZ1OAxKDTTRJorLNcyi28dz0LoSyeksHX4O', 'remember_token' => null, 'created_at' => '2025-10-11 14:49:27', 'updated_at' => '2025-10-12 05:58:46', 'phone' => '+2250102030427', 'is_active' => 0, 'last_login_at' => '2025-10-11 15:23:47'],
            ['id' => 20, 'name' => 'superviseur de lieu de vote', 'email' => 'sp-gssk01@election-ci.ci', 'email_verified_at' => null, 'password' => '$2y$12$rRXomIQP1uxUgQBNtH4ipukRhzoqaMSH2EN59AXErqRO.1IN/tTga', 'remember_token' => null, 'created_at' => '2025-10-12 06:03:33', 'updated_at' => '2025-10-19 15:03:18', 'phone' => '020202020202', 'is_active' => 1, 'last_login_at' => '2025-10-19 15:03:18'],
            ['id' => 21, 'name' => 'sp boundiali comune', 'email' => 'sp-boundiali-comune@election-ci.ci', 'email_verified_at' => null, 'password' => '$2y$12$viVzvLjJWvWncJE6dyVE6.SdRDLDbXDkDqbJNnrh021FDlL662.OK', 'remember_token' => null, 'created_at' => '2025-10-12 06:45:19', 'updated_at' => '2025-10-12 06:50:29', 'phone' => '0233333333', 'is_active' => 1, 'last_login_at' => '2025-10-12 06:50:29'],
        ];

        DB::table('users')->insert($users);
    }
}

