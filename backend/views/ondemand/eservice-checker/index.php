<?=
$this->render('/student-eservice/index.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'url' => 'ondemand/eservice-checker',
            'actionUrl' => 'ondemand/eservice-checker/view',
            'printUrl' => 'ondemand/eservice-checker/print-form',
            'searchUrl' => 'ondemand/eservice-checker/index',
        ]);
?>

