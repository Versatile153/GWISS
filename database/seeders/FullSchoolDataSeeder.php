<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\ResultColumn;
use Illuminate\Support\Facades\Hash;

class FullSchoolDataSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. ROLES
        // ============================================================
        $roles = [
            ['name' => 'admin',   'label' => 'Administrator'],
            ['name' => 'staff',   'label' => 'Staff'],
            ['name' => 'student', 'label' => 'Student'],
            ['name' => 'parent',  'label' => 'Parent'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }

        $staffRole   = Role::where('name', 'staff')->first();
        $studentRole = Role::where('name', 'student')->first();

        $this->command->info('✅ Roles ready');

        // ============================================================
        // 2. CLASSES — JSS1–3 and SSS1–3, streams A/B/C
        // ============================================================
        $classNames = [
            ['name' => 'JSS 1A', 'level' => 'JSS'],
            ['name' => 'JSS 1B', 'level' => 'JSS'],
            ['name' => 'JSS 1C', 'level' => 'JSS'],
            ['name' => 'JSS 2A', 'level' => 'JSS'],
            ['name' => 'JSS 2B', 'level' => 'JSS'],
            ['name' => 'JSS 2C', 'level' => 'JSS'],
            ['name' => 'JSS 3A', 'level' => 'JSS'],
            ['name' => 'JSS 3B', 'level' => 'JSS'],
            ['name' => 'JSS 3C', 'level' => 'JSS'],
            ['name' => 'SSS 1A', 'level' => 'SSS'],
            ['name' => 'SSS 1B', 'level' => 'SSS'],
            ['name' => 'SSS 1C', 'level' => 'SSS'],
            ['name' => 'SSS 2A', 'level' => 'SSS'],
            ['name' => 'SSS 2B', 'level' => 'SSS'],
            ['name' => 'SSS 2C', 'level' => 'SSS'],
            ['name' => 'SSS 3A', 'level' => 'SSS'],
            ['name' => 'SSS 3B', 'level' => 'SSS'],
            ['name' => 'SSS 3C', 'level' => 'SSS'],
        ];

        $classes = [];
        foreach ($classNames as $c) {
            $classes[$c['name']] = SchoolClass::firstOrCreate(
                ['name' => $c['name']],
                ['level' => $c['level']]
            );
        }
        $this->command->info('✅ ' . count($classes) . ' classes ready');

        // ============================================================
        // 3. RESULT COLUMNS — Nigerian secondary school standard
        // ============================================================
        $columns = [
            ['key' => 'kick_off',  'label' => 'KICK-OFF (5%)',  'max_score' => 5,  'order' => 1],
            ['key' => 'weekly',    'label' => 'WEEKLY (5%)',    'max_score' => 5,  'order' => 2],
            ['key' => 'assign',    'label' => 'ASSIGN (5%)',    'max_score' => 5,  'order' => 3],
            ['key' => 'project',   'label' => 'PROJECT (5%)',   'max_score' => 5,  'order' => 4],
            ['key' => 'mid_term',  'label' => 'MID-TERM (20%)', 'max_score' => 20, 'order' => 5],
            ['key' => 'exam',      'label' => 'EXAM (60%)',     'max_score' => 60, 'order' => 6],
        ];

        foreach ($columns as $c) {
            ResultColumn::firstOrCreate(['key' => $c['key']], $c);
        }
        $this->command->info('✅ ' . count($columns) . ' result columns ready');

        // ============================================================
        // 4. SUBJECTS — Nigerian secondary school curriculum (JSS + SSS)
        // ============================================================
        $allSubjects = [
            // JSS Subjects
            ['name' => 'English Language',              'code' => 'ENG', 'level' => 'Both'],
            ['name' => 'Mathematics',                   'code' => 'MTH', 'level' => 'Both'],
            ['name' => 'Basic Science',                 'code' => 'BSC', 'level' => 'JSS'],
            ['name' => 'Basic Technology',              'code' => 'BTE', 'level' => 'JSS'],
            ['name' => 'Business Studies',              'code' => 'BUS', 'level' => 'JSS'],
            ['name' => 'Christian Religious Studies',   'code' => 'CRS', 'level' => 'Both'],
            ['name' => 'Civic Education',               'code' => 'CIV', 'level' => 'Both'],
            ['name' => 'Computer Studies',              'code' => 'CMP', 'level' => 'JSS'],
            ['name' => 'Cultural and Creative Arts',    'code' => 'CCA', 'level' => 'JSS'],
            ['name' => 'History',                       'code' => 'HIS', 'level' => 'JSS'],
            ['name' => 'Igbo Language',                 'code' => 'IGB', 'level' => 'Both'],
            ['name' => 'Agricultural Science',          'code' => 'AGR', 'level' => 'Both'],
            ['name' => 'Physical and Health Education', 'code' => 'PHE', 'level' => 'Both'],
            ['name' => 'Home Economics',                'code' => 'HEC', 'level' => 'JSS'],

            // SSS Subjects
            ['name' => 'Further Mathematics',           'code' => 'FMT', 'level' => 'SSS'],
            ['name' => 'Physics',                       'code' => 'PHY', 'level' => 'SSS'],
            ['name' => 'Chemistry',                     'code' => 'CHM', 'level' => 'SSS'],
            ['name' => 'Biology',                       'code' => 'BIO', 'level' => 'SSS'],
            ['name' => 'Economics',                     'code' => 'ECO', 'level' => 'SSS'],
            ['name' => 'Government',                    'code' => 'GOV', 'level' => 'SSS'],
            ['name' => 'Literature-in-English',         'code' => 'LIT', 'level' => 'SSS'],
            ['name' => 'Computer Science',              'code' => 'CSC', 'level' => 'SSS'],
            ['name' => 'Geography',                     'code' => 'GEO', 'level' => 'SSS'],
            ['name' => 'Commerce',                      'code' => 'COM', 'level' => 'SSS'],
            ['name' => 'Financial Accounting',          'code' => 'ACC', 'level' => 'SSS'],
        ];

        $subjectModels = [];
        foreach ($allSubjects as $subj) {
            $subjectModels[$subj['name']] = Subject::firstOrCreate(
                ['name' => $subj['name']],
                array_merge($subj, ['is_active' => true])
            );
        }
        $this->command->info('✅ ' . count($subjectModels) . ' subjects ready');

        // ============================================================
        // 5. LINK SUBJECTS TO CLASSES (via class_subject pivot)
        // ============================================================
        $jssSubjectNames = [
            'English Language', 'Mathematics', 'Basic Science', 'Basic Technology',
            'Business Studies', 'Christian Religious Studies', 'Civic Education',
            'Computer Studies', 'Cultural and Creative Arts', 'History',
            'Igbo Language', 'Agricultural Science', 'Physical and Health Education',
            'Home Economics',
        ];

        $sssSubjectNames = [
            'English Language', 'Mathematics', 'Further Mathematics', 'Physics',
            'Chemistry', 'Biology', 'Agricultural Science', 'Economics', 'Government',
            'Literature-in-English', 'Christian Religious Studies', 'Civic Education',
            'Computer Science', 'Geography', 'Igbo Language', 'Commerce', 'Financial Accounting',
        ];

        $linkCount = 0;
        foreach ($classes as $className => $classModel) {
            $subjectList = $classModel->level === 'JSS' ? $jssSubjectNames : $sssSubjectNames;
            $subjectIds = [];
            foreach ($subjectList as $subjName) {
                if (isset($subjectModels[$subjName])) {
                    $subjectIds[] = $subjectModels[$subjName]->id;
                }
            }
            $classModel->subjects()->syncWithoutDetaching($subjectIds);
            $linkCount += count($subjectIds);
        }
        $this->command->info("✅ Linked {$linkCount} subject-class pairs");

        // ============================================================
        // 6. STAFF — ensure at least one exists
        // ============================================================
        $staff = User::where('role_id', $staffRole->id)->first();

        if (!$staff) {
            $staff = User::create([
                'name'     => 'Celestine Eze',
                'email'    => 'staff@gwiss.edu.ng',
                'password' => Hash::make('password'),
                'role_id'  => $staffRole->id,
                'status'   => 'active',
                'phone'    => '+2349021802484',
            ]);
            $this->command->info('✅ Created demo staff: staff@gwiss.edu.ng / password');
        } else {
            $this->command->info("✅ Staff user found: {$staff->name}");
        }

        // Assign staff to representative classes
        $staff->staffClasses()->syncWithoutDetaching([
            $classes['JSS 1A']->id => ['subject' => 'Mathematics'],
            $classes['JSS 2A']->id => ['subject' => 'Mathematics'],
            $classes['JSS 3A']->id => ['subject' => 'Mathematics'],
            $classes['SSS 1A']->id => ['subject' => 'Further Mathematics'],
            $classes['SSS 2A']->id => ['subject' => 'Further Mathematics'],
            $classes['SSS 3A']->id => ['subject' => 'Further Mathematics'],
        ]);
        $this->command->info("✅ Assigned 6 classes to {$staff->name}");

        // ============================================================
        // 7. STUDENTS — distribute across all classes
        // ============================================================
        $firstNames = [
            'Ade', 'Bola', 'Chidi', 'Damilola', 'Emeka', 'Folake', 'Gbenga', 'Halima',
            'Ibrahim', 'Jumoke', 'Kelechi', 'Lola', 'Musa', 'Ngozi', 'Obi', 'Patience',
            'Quadri', 'Rita', 'Segun', 'Tola', 'Uche', 'Vivian', 'Wale', 'Yemi', 'Zainab',
            'Ada', 'Buchi', 'Chiamaka', 'Daniel', 'Esther', 'Femi', 'Grace', 'Henry',
            'Ifeoma', 'Joseph', 'Kemi', 'Lekan', 'Mary', 'Nkem', 'Olamide', 'Peter',
            'Ruth', 'Samuel', 'Titi', 'Ugo', 'Victoria', 'Williams', 'Yusuf', 'Zara', 'Michael',
        ];

        $lastNames = [
            'Johnson', 'Adeyemi', 'Okonkwo', 'Okafor', 'Nwosu', 'Bello', 'Adebayo',
            'Yusuf', 'Musa', 'Adesina', 'Obi', 'Williams', 'Ibrahim', 'Okoro',
            'Eze', 'Olu', 'Balogun', 'Ogun', 'Chukwu', 'Mensah', 'Abubakar',
        ];

        $studentCount = 0;
        $classAssignments = [];

        // 5 students per class
        $i = 0;
        foreach ($classes as $className => $classModel) {
            for ($j = 0; $j < 5; $j++) {
                $first = $firstNames[$i % count($firstNames)];
                $last  = $lastNames[($i + $j) % count($lastNames)];
                $name  = "{$first} {$last}";
                $email = strtolower("{$first}.{$last}." . $i . "@student.gwiss.edu.ng");

                $student = User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name'     => $name,
                        'password' => Hash::make('password'),
                        'role_id'  => $studentRole->id,
                        'status'   => 'active',
                    ]
                );

                $classAssignments[$classModel->id][] = $student;
                $i++;
                $studentCount++;
            }
        }

        foreach ($classAssignments as $classId => $students) {
            $classModel = SchoolClass::find($classId);
            if ($classModel) {
                $studentIds = collect($students)->pluck('id')->toArray();
                $classModel->students()->syncWithoutDetaching($studentIds);
            }
        }

        $this->command->info("✅ Created and linked {$studentCount} students across " . count($classes) . " classes");

        // ============================================================
        // 8. SEED SAMPLE SCORES
        // ============================================================
        $scoreClasses = [
            $classes['JSS 1A'],
            $classes['JSS 2A'],
            $classes['SSS 1A'],
        ];

        $scoreCount = 0;
        foreach ($scoreClasses as $classModel) {
            $students = $classModel->students;
            $subjects = $classModel->level === 'JSS' ? $jssSubjectNames : $sssSubjectNames;

            foreach ($students as $student) {
                foreach ($subjects as $subject) {
                    $ca1     = rand(2, 5);
                    $ca2     = rand(2, 5);
                    $assign  = rand(2, 5);
                    $project = rand(2, 5);
                    $midTerm = rand(8, 20);
                    $exam    = rand(15, 60);

                    $total = $ca1 + $ca2 + $assign + $project + $midTerm + $exam;

                    \App\Models\Score::firstOrCreate(
                        [
                            'school_class_id' => $classModel->id,
                            'student_id'      => $student->id,
                            'subject'         => $subject,
                            'term'            => 'Third Term',
                            'session'         => '2025/2026',
                        ],
                        [
                            'staff_id' => $staff->id,
                            'ca1'      => $ca1,
                            'ca2'      => $ca2,
                            'exam'     => $exam,
                            'total'    => $total,
                        ]
                    );
                    $scoreCount++;
                }
            }
        }
        $this->command->info("✅ Created {$scoreCount} sample score records");

        // ============================================================
        // 9. SUMMARY
        // ============================================================
        $this->command->info('');
        $this->command->info('════════════════════════════════════════════');
        $this->command->info('  🎓 FULL SEED COMPLETE');
        $this->command->info('════════════════════════════════════════════');
        $this->command->info("  Classes:         " . count($classes));
        $this->command->info("  Subjects:        " . count($subjectModels));
        $this->command->info("  Result Columns:  " . count($columns));
        $this->command->info("  Students:        {$studentCount}");
        $this->command->info("  Sample Scores:   {$scoreCount}");
        $this->command->info("");
        $this->command->info("  Staff Login:     staff@gwiss.edu.ng / password");
        $this->command->info("  Student Login:   [any-seeded-student-email] / password");
        $this->command->info('════════════════════════════════════════════');
    }
}