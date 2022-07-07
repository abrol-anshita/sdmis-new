<?=
    $this->render('/common/student/result-summary.php', [
        'searchModel' => $searchModel,
        'dataProvider' => $dataProvider,
        'url' => 'student',
        'actionUrl' => 'student/view-details'
    ]);
?>