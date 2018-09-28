<?=
$this->render('/common/student/hall-ticket.php', [
    'studentModel' => $studentModel,
    'examOnDemandModel' => $examOnDemandModel,
    'photo' => $photo
]);
?>