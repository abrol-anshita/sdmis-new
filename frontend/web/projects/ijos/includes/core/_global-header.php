<?php
function emailMasking($email)
    {
        $maskEmail = '';
        if (!empty($email)) {      
            $splitEmail = explode('@', trim($email));
            $emailDomain = preg_replace('/\./', '[dot]', isset($splitEmail[1])?$splitEmail[1]:null, 1);
            $maskEmail = $splitEmail[0] . '[at]' . $emailDomain;
        }
        return $maskEmail;
    }
    $pageTitle = isset($pageTitle) ? $pageTitle : '';
?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
	<!-- Bootstrap CSS -->
    <link type="text/css" rel="stylesheet" href="../dist/css/vendors.css" />
    <link type="text/css" rel="stylesheet" href="../dist/css/default.css" media="screen" />
    <link type="text/css" rel="stylesheet" href="../dist/plugins/cropper/dist/cropper.css" media="screen" />
    <title><?=$pageTitle?></title>
</head>