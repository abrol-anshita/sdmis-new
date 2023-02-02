<?= $this->render('/student-result-correction/view', [
                    'model' => $model,
                    'verificationDocuments' => $verificationDocuments,
                    'finalDocuments' => $finalDocuments,
                    'historyUrl' => "/modules/result-correction/".$historyUrl,
                    'actionUrl' => "/modules/result-correction/".$actionUrl,
    
        ]);
?>