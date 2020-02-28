<?=

$this->render('@common/views/receipt/id-card', [
    'model' => $model,
    'document' => $document,
    'subjects' => $subjects,
    'qrAction' => '/student/qrcode'
]);
?>