<?=
$this->render('/student-eservice/history.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionUrl' => 'modules/eservice-verifier/view',
            'studentModel' => $studentModel
           
        ]);
?>

