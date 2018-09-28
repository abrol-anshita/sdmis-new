<?php

$this->title = 'Email Template';
echo $this->render('/common/template/index.php', [
    'searchModel' => $searchModel,
    'dataProvider' => $dataProvider,
    'source' => 'email',
]);