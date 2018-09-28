<?=
$this->render('/common/student/id-card.php', [
    'model' => $model,
    'document' => $document,
    'subjects' => $subjects
]);
?>