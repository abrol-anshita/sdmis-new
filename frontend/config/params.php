<?php
$domain =  (isset($_SERVER) && isset($_SERVER['HTTP_HOST']))  ? $_SERVER['HTTP_HOST'] : '';

return [
    'staticHttpPath' => 'http://'.$domain.'/static',
    'bodyClass' => '',
    'brand' => 'National Institute of Open Schooling',
    'adminSidebar' => [
        'home' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/home/index',
            'name' => 'Home'
        ],
        'academic_year' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/academic-year',
            'name' => 'Academic Year'
        ],
         'location' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => 'javascript:void()',
            'name' => 'Location',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/location/country',
                    'name' => 'Country',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/location/state',
                    'name' => 'State',
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/location/district',
                    'name' => 'District',
                ],
         
            ]
        ],
        'board' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/board',
            'name' => 'Board'
        ],
        'stream' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/stream',
            'name' => 'Stream'
        ],
        'block' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/block',
            'name' => 'Block'
        ],
        'block-date' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/block-date',
            'name' => 'Block Date'
        ],
        'medium' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/medium',
            'name' => 'Medium'
        ],
        'subject' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/subject',
            'name' => 'Subject'
        ],
        'course' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/course',
            'name' => 'Course'
        ],
        'course_group' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/course-group',
            'name' => 'Course Group'
        ],
        'course_group_subject' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/course-group-subject',
            'name' => 'Course Group Subject'
        ],
        'course' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/course',
            'name' => 'Course'
        ],
        'fees' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/fees',
            'name' => 'Fees'
        ],
        'user' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/user',
            'name' => 'Users',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/role',
                    'name' => 'Role',
                ]
            ]
        ],
        'role' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/role',
            'name' => 'User Groups'
        ],
        'list-type' => [
            'icon' => 'fa fa-angle-double-right',
            'url' => '/admin/list-type',
            'name' => 'List Type'
        ],
//        'permission' => [
//            'icon' => 'fa fa-angle-double-right',
//            'url' => '/admin/permission',
//            'name' => 'Module Permission'
//        ],
    ],
];
