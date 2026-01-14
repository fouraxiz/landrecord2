<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $now = date("Y-m-d H:i:s");

        DB::table("roles")->insert([
            [
                "id" => 1,
                "name" => "System Engineer",
                "user_type" => "admin",
                "guard_name" => "web",
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "id" => 2,
                "name" => "Super Admin",
                "user_type" => "lighthouse",
                "guard_name" => "web",
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "id" => 3,
                "name" => "School Admin",
                "user_type" => "school",
                "guard_name" => "web",
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "id" => 4,
                "name" => "Class Coordinator",
                "user_type" => "school",
                "guard_name" => "web",
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "id" => 5,
                "name" => "Doctor",
                "user_type" => "doctor",
                "guard_name" => "web",
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "id" => 6,
                "name" => "Parent",
                "user_type" => "parent",
                "guard_name" => "web",
                "created_at" => $now,
                "updated_at" => $now,
            ],
            [
                "id" => 7,
                "name" => "Student",
                "user_type" => "student",
                "guard_name" => "web",
                "created_at" => $now,
                "updated_at" => $now,
            ],
        ]);
    }
}
