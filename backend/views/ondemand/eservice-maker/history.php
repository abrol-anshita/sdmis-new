<?=
$this->render('/student-eservice/history.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionUrl' => 'ondemand/eservice-maker/view',
            'studentModel' => $studentModel
           
        ]);
?>