<?=
//$this->render('/student-eservice/index.php');
$this->render('/student-eservice/view.php', [
            'model' => $model,
            'studentDocuments' => $studentDocuments,
            'url' => 'modules/eservice-verifier',
            'actionUrl' => 'ondemand/checker/view-details',
            'searchUrl' => 'ondemand/eservice-checker/index',
            'historyUrl' => 'ondemand/eservice-checker/history',
            'existMastername' => $existMastername,
            'existStudentModel' => $existStudentModel
        ]);
?>

