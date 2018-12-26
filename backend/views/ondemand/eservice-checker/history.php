<?=
$this->render('/student-eservice/history.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'actionUrl' => 'ondemand/eservice-checker/view',
            'studentModel' => $studentModel
           
        ]);
?>

