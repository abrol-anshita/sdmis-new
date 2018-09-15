<?php

$this->title = 'Reason Template';
echo $this->render('/common/template/index.php', [
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider
]);