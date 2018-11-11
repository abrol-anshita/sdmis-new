<?php
$domain = (isset($_SERVER) && isset($_SERVER['HTTP_HOST'])) ? $_SERVER['HTTP_HOST'] : '';
return [
     'staticHttpPath' => 'http://'.$domain.'/static/backend',
];
