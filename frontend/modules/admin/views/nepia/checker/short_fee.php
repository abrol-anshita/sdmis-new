<?php

echo $this->render('/common/student/short_fee.php', [
    'model' => $model,
    'saved' => $saved,
    'backUrl' => 'nepia/checker/index'
]);
?>