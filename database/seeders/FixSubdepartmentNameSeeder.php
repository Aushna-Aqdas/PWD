<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subdepartment;


class FixSubdepartmentNameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
   {
    Subdepartment::where('id', 107)->update([
        'name' => 'Directorate Public Instructions (Colleges), Punjab Directorate Public Libraries, Punjab'
    ]);
}
}
