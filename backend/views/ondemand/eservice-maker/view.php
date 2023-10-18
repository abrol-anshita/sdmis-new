<?=
//$this->render('/student-eservice/index.php');
$this->render('/student-eservice/view.php', [
            'model' => $model,
            'studentDocuments' => $studentDocuments,
            'url' => 'modules/eservice-maker',
            'actionUrl' => 'ondemand/maker/view-details',
            'searchUrl' => 'ondemand/eservice-maker/index',
            'historyUrl' => 'ondemand/eservice-maker/history',
            'existMastername' => $existMastername,
            'existStudentModel' => $existStudentModel
        ]);
?>

