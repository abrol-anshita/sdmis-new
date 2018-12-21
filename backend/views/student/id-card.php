<?=

$this->render('@frontend/views/registration/id-card', [
    'model' => $model,
    'document' => $document,
    'subjects' => $subjects,
    'qrAction' => '/student/qrcode'
]);
?>