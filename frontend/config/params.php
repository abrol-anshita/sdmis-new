<?php
$domain =  (isset($_SERVER) && isset($_SERVER['HTTP_HOST']))  ? $_SERVER['HTTP_HOST'] : '';

return [
    'staticHttpPath' => 'http://'.$domain.'/static',
    //'staticHttpPath' => 'd39vpsp5tn2021.cloudfront.net/static',
    'bodyClass' => '',
    'brand' => 'National Institute of Open Schooling',
];
