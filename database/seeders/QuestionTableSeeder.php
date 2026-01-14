<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        DB::table('primary_screening_questions')->insert([
            [
                "id" => 1,
                'question' => 'Does your child have diabetes?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 2,
                'question' => 'Does your child have any allergies?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 3,
                'question' => 'Does your child have asthma?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 4,
                'question' => 'Does your child have epilepsy?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 5,
                'question' => 'Has your child had rheumatic fever?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 6,
                'question' => 'Does your child have a heart condition?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 7,
                'question' => 'Has your child been diagnosed with autism?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 8,
                'question' => 'Has your child had surgery or injury?',
                'type' => 'text',
                'options' => null,
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 9,
                'question' => 'Has your child had any infectious diseases?',
                'type' => 'multi-select',
                'options' => json_encode(['Tuberculosis', 'Chicken pox', 'Mumps', 'Rubella', 'Measles', 'Hepatitis A', 'Hepatitis B', 'Hepatitis C']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 10,
                'question' => 'Does your child use glasses?',
                'type' => 'conditional',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => json_encode([
                    ['answer' => 'Yes', 'additional_question' => 'Please mention power'],
                    ['answer' => 'No', 'additional_question' => null],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 11,
                'question' => 'Does your child use a hearing aid?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 12,
                'question' => 'Has your child received all vaccinations?',
                'type' => 'boolean',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                "id" => 13,
                'question' => 'Does your child need regular or emergency medication?',
                'type' => 'conditional',
                'options' => json_encode(['Yes', 'No']),
                'conditional_options' => json_encode([
                    ['answer' => 'Yes', 'additional_question' => 'Please specify the medication'],
                    ['answer' => 'No', 'additional_question' => null],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
