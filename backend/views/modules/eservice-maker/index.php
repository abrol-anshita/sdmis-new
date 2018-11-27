<?=
//$this->render('/student-eservice/index.php');
$this->render('/student-eservice/index.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'url' => 'modules/maker',
            'actionUrl' => 'modules/eservice-maker/view',
            'printUrl' => 'modules/eservice-maker/print-form',
            'searchUrl' => 'modules/eservice-maker/index',
        ]);
?>

