<?php
$actionUrl = '';
 if(Yii::$app->user->hasMakerRole()){
     $actionUrl = 'modules/maker/view-details';
 }
 if(Yii::$app->user->hasStudentEserviceMakerRole() || Yii::$app->user->hasStudentEserviceApproverRole()
         || Yii::$app->user->hasAsstSSSRole()
         || Yii::$app->user->hasSOSSSRole()
         || Yii::$app->user->hasJDSSSRole()){
     $actionUrl = 'student/view-details';
 }
?>
<?=
$this->render('/student-eservice/view.php', [
            'model' => $model,
            'studentDocuments' => $studentDocuments,
            'url' => 'modules/eservice-maker',
            'actionUrl' => $actionUrl,
            'searchUrl' => 'modules/eservice-maker/index',
            'historyUrl' => 'modules/eservice-maker/history',
             'existMastername' => $existMastername,
             'existStudentModel' => $existStudentModel
        ]);
?>

