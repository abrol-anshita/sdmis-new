<?php
$domain = (isset($_SERVER) && isset($_SERVER['HTTP_HOST'])) ? $_SERVER['HTTP_HOST'] : '';
return [
    
    'staticHttpPath' => 'http://'.$domain.'/static',
    
    'amazons3.key' => 'AKIAIOH3WGARUAXXFU6A',
    'amazons3.secret' => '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',
    'amazons3.bucket' => 'nios-result',
    'amazons3.region' => 'ap-south-1',
];
