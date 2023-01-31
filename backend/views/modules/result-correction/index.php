<?= $this->render('/student-result-correction/index', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
                    'actionUrl' => '/modules/result-correction/view',
                    'printUrl' => '/modules/result-correction/print-form'
        ]);

?>