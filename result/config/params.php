<?php

$domain = (isset($_SERVER) && isset($_SERVER['HTTP_HOST'])) ? $_SERVER['HTTP_HOST'] : '';
$isHttps = (isset($_SERVER) && ((isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') || (isset($_SERVER['HTTPS']) && !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on'))) ? TRUE : FALSE;
if (!$isHttps && isset($_SERVER) && isset($_SERVER['HTTP_CF_VISITOR']) && strpos($_SERVER['HTTP_CF_VISITOR'], 'https') !== false) {
    $isHttps = TRUE;
}

$httpProtocol = ($isHttps) ? 'https' : 'http';

return [
    //Upload Settings
    'upload.dir' => dirname(__FILE__) . '/../../result/web/uploads',
    'upload.dir.tempFolderName' => 'temp',
    'upload.baseHttpPath' => $httpProtocol . '://' . $domain . '/uploads',
    'upload.baseHttpPath.relative' => '/uploads',
    'upload.deletelocalfile.afterUploadToS3' => true,
    'upload.uploadToS3' => true,
    'staticHttpPath' => $httpProtocol . '://' . $domain . '/static',

    'amazons3.key' => 'AKIAIOH3WGARUAXXFU6A',
    'amazons3.secret' => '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',
    'amazons3.bucket' => 'nios-result',
    'amazons3.region' => 'ap-south-1',
];
