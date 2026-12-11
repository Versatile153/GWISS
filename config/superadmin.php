<?php

use App\Models;

/*
|--------------------------------------------------------------------------
| Super admin model registry
|--------------------------------------------------------------------------
| Every entry becomes a sidebar link and a read-only list/detail page at
| /super-admin/records/{key}. Add a model here and it appears automatically.
|
|  columns: columns shown in the list (leave [] to guess from the first row)
|  search : columns searched by the list's search box (leave [] to hide it)
*/

return [

    // Never shown on any records page.
    'hidden_columns' => ['password', 'remember_token', 'pin_hash'],

    // Setting rows whose key matches this pattern have their value masked.
    'masked_setting_pattern' => '/(secret|password|token|api|key)/i',

    /*
    |--------------------------------------------------------------------------
    | Audit trail privileges
    |--------------------------------------------------------------------------
    | Which super admin roles may do what on the Global Audit Trails page.
    | The role is read from the super admin's `role` attribute; accounts
    | without one fall back to 'default_role'.
    |
    |  view   : see the log and entry details
    |  export : download the (filtered) log as CSV
    |  revert : roll back an update / restore a deleted record
    |  prune  : permanently delete old log entries
    */
    'default_role' => 'owner',

    'audit_roles' => [
        'view'   => ['owner', 'admin', 'auditor'],
        'export' => ['owner', 'admin'],
        'revert' => ['owner'],
        'prune'  => ['owner'],
    ],

    'models' => [

        // ---------- People ----------
        'students' => ['group' => 'People', 'label' => 'Students', 'class' => Models\Student::class, 'columns' => [], 'search' => []],
        'staff'    => ['group' => 'People', 'label' => 'Staff', 'class' => Models\Staff::class,
            'columns' => ['id', 'staff_number', 'first_name', 'last_name', 'position', 'department', 'hired_at'],
            'search'  => ['staff_number', 'first_name', 'last_name', 'position', 'department']],
        'parents'  => ['group' => 'People', 'label' => 'Parents', 'class' => Models\ParentModel::class,
            'columns' => ['id', 'first_name', 'last_name', 'relationship', 'phone', 'occupation'],
            'search'  => ['first_name', 'last_name', 'phone']],

        // ---------- Access ----------
        'roles'       => ['group' => 'Access', 'label' => 'Roles', 'class' => Models\Role::class,
            'columns' => ['id', 'name', 'label', 'description'], 'search' => ['name', 'label']],
        'permissions' => ['group' => 'Access', 'label' => 'Permissions', 'class' => Models\Permission::class,
            'columns' => ['id', 'name', 'label', 'group'], 'search' => ['name', 'label', 'group']],

        // ---------- Academics ----------
        'classes'      => ['group' => 'Academics', 'label' => 'Classes', 'class' => Models\SchoolClass::class,
            'columns' => ['id', 'name', 'level'], 'search' => ['name']],
        'subjects'     => ['group' => 'Academics', 'label' => 'Subjects', 'class' => Models\Subject::class,
            'columns' => ['id', 'name', 'code', 'level', 'is_active'], 'search' => ['name', 'code']],
        'attendance'   => ['group' => 'Academics', 'label' => 'Attendance', 'class' => Models\Attendance::class,
            'columns' => ['id', 'school_class_id', 'student_id', 'date', 'status', 'marked_by'], 'search' => ['status']],
        'assignments'  => ['group' => 'Academics', 'label' => 'Assignments', 'class' => Models\Assignment::class,
            'columns' => ['id', 'staff_id', 'school_class_id', 'title', 'due_date', 'total_marks'], 'search' => ['title']],
        'lesson-plans' => ['group' => 'Academics', 'label' => 'Lesson plans', 'class' => Models\LessonPlan::class,
            'columns' => ['id', 'staff_id', 'subject', 'topic', 'week', 'status'], 'search' => ['subject', 'topic']],
        'resources'    => ['group' => 'Academics', 'label' => 'Resources', 'class' => Models\Resource::class,
            'columns' => ['id', 'staff_id', 'title', 'subject', 'file_type'], 'search' => ['title', 'subject']],

        // ---------- Exams ----------
        'exams'          => ['group' => 'Exams', 'label' => 'Staff exams', 'class' => Models\Exam::class,
            'columns' => ['id', 'staff_id', 'title', 'subject', 'duration_minutes', 'total_marks', 'status'], 'search' => ['title', 'subject']],
        'exam-attempts'  => ['group' => 'Exams', 'label' => 'Staff exam attempts', 'class' => Models\ExamAttempt::class,
            'columns' => ['id', 'exam_id', 'student_id', 'score', 'total_questions', 'completed_at'], 'search' => []],
        'hybrid-papers'  => ['group' => 'Exams', 'label' => 'Hybrid papers', 'class' => Models\HybridExamPaper::class,
            'columns' => ['id', 'title', 'subject', 'class_level', 'term', 'session', 'status', 'opens_at', 'closes_at'], 'search' => ['title', 'subject', 'class_level']],
        'hybrid-attempts'=> ['group' => 'Exams', 'label' => 'Hybrid attempts', 'class' => Models\HybridExamAttempt::class,
            'columns' => ['id', 'hybrid_exam_paper_id', 'user_id', 'status', 'total_score', 'started_at', 'submitted_at', 'ip_address'], 'search' => ['status', 'ip_address']],
        'hybrid-audit'   => ['group' => 'Exams', 'label' => 'Proctoring log', 'class' => Models\HybridExamAuditLog::class,
            'columns' => ['id', 'hybrid_exam_attempt_id', 'event', 'ip_address', 'created_at'], 'search' => ['event', 'ip_address']],
        'entrance-exams' => ['group' => 'Exams', 'label' => 'Entrance exams', 'class' => Models\EntranceExam::class,
            'columns' => ['id', 'name', 'exam_date', 'duration_minutes', 'max_score', 'venue', 'is_active'], 'search' => ['name', 'venue']],
        'cbt-attempts'   => ['group' => 'Exams', 'label' => 'CBT attempts', 'class' => Models\CbtAttempt::class, 'columns' => [], 'search' => []],

        // ---------- Results ----------
        'result-sheets'    => ['group' => 'Results', 'label' => 'Result sheets', 'class' => Models\ResultSheet::class,
            'columns' => ['id', 'student_id', 'school_class_id', 'term', 'session'], 'search' => ['term', 'session']],
        'result-entries'   => ['group' => 'Results', 'label' => 'Result entries', 'class' => Models\ResultEntry::class,
            'columns' => ['id', 'result_sheet_id', 'subject', 'total', 'grade', 'source', 'updated_by'], 'search' => ['subject', 'grade']],
        'midterm-results'  => ['group' => 'Results', 'label' => 'Mid-term results', 'class' => Models\MidTermResult::class,
            'columns' => ['id', 'student_id', 'subject', 'session', 'term', 'total', 'percentage', 'grade'], 'search' => ['subject', 'session']],
        'result-cards'     => ['group' => 'Results', 'label' => 'Result cards', 'class' => Models\ResultCard::class,
            'columns' => ['id', 'serial', 'student_id', 'used_count', 'max_uses', 'expires_at', 'last_used_at'], 'search' => ['serial']],
        'grade-boundaries' => ['group' => 'Results', 'label' => 'Grade boundaries', 'class' => Models\GradeBoundary::class,
            'columns' => ['id', 'grade', 'min_score', 'max_score', 'remark'], 'search' => ['grade']],
        'result-columns'   => ['group' => 'Results', 'label' => 'Result columns', 'class' => Models\ResultColumn::class,
            'columns' => ['id', 'key', 'label', 'max_score', 'weight', 'order'], 'search' => ['key', 'label']],

        // ---------- Content ----------
        'videos'   => ['group' => 'Content', 'label' => 'Videos', 'class' => Models\VideoResource::class,
            'columns' => ['id', 'title', 'category', 'level', 'subject', 'status', 'views', 'likes', 'published_at'], 'search' => ['title', 'subject', 'category']],
        'messages' => ['group' => 'Content', 'label' => 'Contact messages', 'class' => Models\ContactMessage::class,
            'columns' => ['id', 'name', 'email', 'department', 'subject', 'is_read', 'created_at'], 'search' => ['name', 'email', 'subject']],
        'pages'    => ['group' => 'Content', 'label' => 'Page content', 'class' => Models\PageContent::class,
            'columns' => ['id', 'page', 'key', 'label'], 'search' => ['page', 'key', 'label']],
        'settings' => ['group' => 'Content', 'label' => 'Settings', 'class' => Models\Setting::class,
            'columns' => ['id', 'key', 'value'], 'search' => ['key']],
    ],
];