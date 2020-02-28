<?=
$this->render('@common/views/receipt/hall-ticket', [
    'studentModel' => $model,
    'examOnDemandModel' => $examOnDemandModel,
    'photo' => $photo,
    'qrAction' => '/student/qrcode'
]);
?>