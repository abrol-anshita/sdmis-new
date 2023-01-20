<?= $this->render('/student-result-correction/index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'actionUrl' => 'student-result-correction/view',
                    'printUrl' => 'student-result-correction/print-form'
        ]);

?>