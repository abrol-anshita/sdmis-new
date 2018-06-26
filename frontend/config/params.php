<?php
$domain =  (isset($_SERVER) && isset($_SERVER['HTTP_HOST']))  ? $_SERVER['HTTP_HOST'] : '';

return [
    'staticHttpPath' => 'http://'.$domain.'/static',
    'bodyClass' => '',
    'brand' => 'National Institute of Open Schooling',
    'adminSidebar' => [
        'dashboard' => [
            'icon' => 'fa fa-tachometer',
            'url' => '/admin/home/index',
            'name' => 'Dashboard'
        ],
        'user' => [
            'icon' => 'fa fa-users',
            'url' => '',
            'name' => 'Users',
            'children' => [
                [
                    'icon' => 'fa fa-recycle',
                    'url' => '/admin/user/index',
                    'name' => 'Summary',
                ],
                [
                    'icon' => 'fa fa fa-key',
                    'url' => '/admin/role',
                    'name' => 'User Groups'
                ]
            ]
        ],
        'location' => [
            'icon' => 'fa fa-location-arrow',
            'url' => 'javascript:void()',
            'name' => 'Location',
            'children' => [
                [
                    'icon' => 'fa fa-map',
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
        'master' => [
            'icon' => 'fa fa-server',
            'url' => 'javascript:void()',
            'name' => 'Masters',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/course',
                    'name' => 'Course'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/course-group',
                    'name' => 'Course Group'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/subject',
                    'name' => 'Subject'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/course-group-subject',
                    'name' => 'Course Group Subject'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/course-medium',
                    'name' => 'Course Medium'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/board',
                    'name' => 'Board'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/medium',
                    'name' => 'Medium'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/fees',
                    'name' => 'Fees'
                ],
                
            ]
        ],
        'setup' => [
            'icon' => 'fa fa-cogs',
            'url' => 'javascript:void()',
            'name' => 'Setup',
            'children' => [
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/academic-year',
                    'name' => 'Academic Year'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/stream',
                    'name' => 'Stream'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/block',
                    'name' => 'Block'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/block-date',
                    'name' => 'Block Date'
                ],
                [
                    'icon' => 'fa fa-angle-double-right',
                    'url' => '/admin/list-type',
                    'name' => 'List Type'
                ],
            ]
        ],
    ],
    'examinerSidebar' => [
        'dashboard' => [
            'icon' => 'fa fa-tachometer',
            'url' => '/admin/examiner/index',
            'name' => 'Dashboard'
        ],
        'summary' => [
            'icon' => 'fa fa-tachometer',
            'url' => '/admin/examiner/summary',
            'name' => 'Summary'
        ],
    ],
];
