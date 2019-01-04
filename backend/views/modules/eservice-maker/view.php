<?=
//$this->render('/student-eservice/index.php');
$this->render('/student-eservice/view.php', [
            'model' => $model,
            'studentDocuments' => $studentDocuments,
            'url' => 'modules/eservice-maker',
            'actionUrl' => 'modules/maker/view-details',
            'searchUrl' => 'modules/eservice-maker/index',
            'historyUrl' => 'modules/eservice-maker/history',
        ]);
?>

