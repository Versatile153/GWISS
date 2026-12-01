<?php

return [
    // Role is read from the roles table via User::role()->name (see HasMessaging).
    // Roles in your app: admin, staff, parent, student.
    'role_aliases' => [
        'teacher'             => 'staff',
        'teachers'            => 'staff',
        'employee'            => 'staff',
        'students'            => 'student',
        'pupil'               => 'student',
        'parents'             => 'parent',
        'guardian'            => 'parent',
        'administrator'       => 'admin',
        'superadmin'          => 'super_admin',
        'super_administrator' => 'super_admin',
    ],

    // Who each role is allowed to START a conversation with.
    // Safeguarding note: remove 'student' from the student list to stop student-to-student chat.
    'can_message' => [
        'student'     => ['admin', 'super_admin', 'staff', 'student'],
        'staff'       => ['admin', 'super_admin', 'staff', 'student', 'parent'],
        'parent'      => ['admin', 'super_admin', 'staff'],
        'admin'       => ['super_admin', 'admin', 'staff', 'student', 'parent'],
        'super_admin' => ['admin', 'super_admin', 'staff', 'student', 'parent'],
    ],

    // Who may use "All users / All staff / ..." broadcast options
    'broadcast_roles' => ['admin', 'super_admin'],

    // Maximum recipients in a single broadcast
    'max_broadcast' => 500,

    // Layout each role's pages extend
    'layouts' => [
        'student'     => 'layouts.student',
        'staff'       => 'layouts.dashboard',
        'admin'       => 'layouts.admin',
        'super_admin' => 'layouts.admin',
    ],

    // Used if a user's role is not listed above (e.g. parent)
    'default_layout' => 'layouts.dashboard',

    'max_attachment_kb' => 5120,
];