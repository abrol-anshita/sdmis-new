<?=
//$this->render('/student-eservice/index.php');
$this->render('/student-eservice/view.php', [
            'model' => $model,
            'studentDocuments' => $studentDocuments,
            'url' => 'modules/eservice-verifier',
            'actionUrl' => 'modules/verifier/view-details',
            'searchUrl' => 'modules/eservice-verifier/index',
            'historyUrl' => 'modules/eservice-verifier/history',
        ]);
?>

