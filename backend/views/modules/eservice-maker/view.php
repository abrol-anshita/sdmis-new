<?php
$actionUrl = '';
 if(Yii::$app->user->hasMakerRole()){
     $actionUrl = 'modules/maker/view-details';
 }
 if(Yii::$app->user->hasStudentEserviceMakerRole() || Yii::$app->user->hasStudentEserviceApproverRole()){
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
        ]);
?>

