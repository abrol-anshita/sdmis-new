<?=
//$this->render('/student-eservice/index.php');
$this->render('/student-eservice/index.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'url' => 'ondemand/eservice-maker',
            'actionUrl' => 'ondemand/eservice-maker/view',
            'printUrl' => 'ondemand/eservice-maker/print-form',
            'searchUrl' => 'ondemand/eservice-maker/index',
        ]);
?>

