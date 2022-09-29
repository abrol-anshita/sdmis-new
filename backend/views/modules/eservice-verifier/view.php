<?php
$actionUrl = '';
 if(Yii::$app->user->hasVerifierRole()){
     $actionUrl = 'modules/verifier/view-details';
 }
 if(Yii::$app->user->hasStudentEserviceVerifierRole()){
     $actionUrl = 'student/view-details';
 }
?>
<?=
$this->render('/student-eservice/view.php', [
            'model' => $model,
            'studentDocuments' => $studentDocuments,
            'url' => 'modules/eservice-verifier',
            'actionUrl' => $actionUrl,
            'searchUrl' => 'modules/eservice-verifier/index',
            'historyUrl' => 'modules/eservice-verifier/history',
            'existMastername' => $existMastername,
    'existStudentModel' => $existStudentModel
        ]);
?>

