<?=
//$this->render('/student-eservice/index.php');
$this->render('/student-eservice/index.php', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
?>

