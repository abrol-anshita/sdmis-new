<?=
$this->render('/student-eservice/history.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionUrl' => 'modules/eservice-maker/view',
            'studentModel' => $studentModel
           
        ]);
?>

