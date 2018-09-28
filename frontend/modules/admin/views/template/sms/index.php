<?php

$this->title = 'Sms Template';
echo $this->render('/common/template/index.php', [
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider
]);