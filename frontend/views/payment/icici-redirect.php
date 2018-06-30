<?php
$paramsJoined = [];
//foreach ($paramList as $param => $value) {
//    $paramsJoined[] = "$param=$value";
//}
//$merchantData = implode('&', $paramsJoined);
$actionUrl = $action .'?'. $paramList;
//var_dump($actionUrl);die;
?>
<center><h1>Please do not refresh this page...</h1></center>
<form method="post" action="<?= $actionUrl ?>" name="f1">
    <table border="1">
        <tbody>
            
        </tbody>
    </table>
</form>
<script>
    document.f1.submit();
</script>