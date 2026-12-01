<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JobpostName;

class JobPostNameSeeder extends Seeder
{
    public function run()
    {
        $posts = [
                // Non-Teaching Posts
            'Accountant',
            'Accounts Officer',
            'Additional Secretary A&G',
            'Addl. Secretary (Boards)',
            'Assistant demonstrator',
            'Assistant Director (Non-Teaching only)',
            'Assistant Librarian',
            'Assistant/Head Clerk',
            'Aya',
            'Boatman',
            'Bulavi',
            'Bursar',
            'Bus Cleaner',
            'Bus Conductor',
            'Care Taker',
            'Carpenter',
            'Chief Librarian',
            'Child Care Worker',
            'Class-IV',
            'Computer Technician',
            'Cook',
            'Daftari',
            'Data Entry Operator',
            'Demonstrator',
            'Deputy Chief Librarian',
            'Director Physical Education',
            'Dishwasher',
            'Dispenser',
            'Electrician',
            'Extra Assistant Director',
            'Gardener',
            'Gasman',
            'Gatekeeper',
            'Groundman',
            'Hostel Warden',
            'Imam Masjid',
            'Instrument Maker',
            'Lab Superintendent',
            'Lab Supervisor',
            'Librarian',
            'Library Assistant',
            'Library Attendant',
            'Library Clerk',
            'Machine Attendant',
            'Nurse',
            'Officer Clerk',
            'Physical Education Trainer',
            'Physical Training Instructor',
            'Qari',
            'Qasid',
            'Registrar',
            'Security Guard',
            'Senior Bursar',
            'Senior Director Physical Education',
            'Senior Lecture Assistant',
            'Senior Scale Stenographer',
            'Shop attendant',
            'Sports Coolie',
            'Store Keeper',
            'Superintendent',
            'Tennis Marker',
            'Test',
            'Tubewell operator',
            'Typist',
            'Waterman',

            // Teaching Posts
            'Assistant Professor',
            'Chief Instructor',
            'Instructor',
            'Junior Instructor',
            'Senior Chief Instructor',
            'Senior Instructor',
            'Senior Librarian',
            'Vice Principal',
        ];

        foreach ($posts as $post) {
            JobpostName::updateOrCreate(
                ['postname' => $post],  
                [
                    'postname' => $post,
                    'subdepartment_id' => '',
                ]
            );
        }
    }
}