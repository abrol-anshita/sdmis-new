<?=
//$this->render('/student-eservice/index.php');
$this->render('/student-eservice/index.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'url' => 'modules/verifier',
            'actionUrl' => 'modules/eservice-verifier/view',
            'printUrl' => 'modules/eservice-verifier/print-form',
            'searchUrl' => 'modules/eservice-verifier/index',
        ]);
?>

