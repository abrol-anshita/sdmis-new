<?php

echo $this->render('/common/student/basic_detail.php', [
    'model' => $model,
    'saved' => $saved,
    'backUrl' => 'student/index'
]);
?>

