<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SyllabusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $class9 = \App\Models\SyllabusClass::firstOrCreate(['name' => 'Class 9']);
        $physics9 = \App\Models\Subject::firstOrCreate(['syllabus_class_id' => $class9->id, 'name' => 'Physics']);
        $motion = \App\Models\Chapter::firstOrCreate(['subject_id' => $physics9->id, 'name' => 'Motion']);
        \App\Models\Topic::firstOrCreate(['chapter_id' => $motion->id, 'name' => 'Distance & Displacement']);
        \App\Models\Topic::firstOrCreate(['chapter_id' => $motion->id, 'name' => 'Speed & Velocity']);
        \App\Models\Topic::firstOrCreate(['chapter_id' => $motion->id, 'name' => 'Acceleration']);

        $class10 = \App\Models\SyllabusClass::firstOrCreate(['name' => 'Class 10']);
        $physics10 = \App\Models\Subject::firstOrCreate(['syllabus_class_id' => $class10->id, 'name' => 'Physics']);
        $light = \App\Models\Chapter::firstOrCreate(['subject_id' => $physics10->id, 'name' => 'Light - Reflection & Refraction']);
        \App\Models\Topic::firstOrCreate(['chapter_id' => $light->id, 'name' => 'Reflection of Light']);
    }
}
