<?= $this->render('/student-result-correction/view', [
                    'model' => $model,
                    'studentDocuments' => $studentDocuments,
                    'historyUrl' => "/modules/result-correction/".$historyUrl,
        ]);
?>