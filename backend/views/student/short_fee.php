<?php

echo $this->render('/common/student/short_fee.php', [
    'model' => $model,
    'saved' => $saved,
    'backUrl' => 'student/index',
    'typeOnlyEservice' => $typeOnlyEservice
]);
?>