<?=
$this->render('/student-result-correction/history', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'actionUrl' => 'student-result-correction/view',
                    'studentModel' => $studentModel
 ]);
?>