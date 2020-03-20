<?=
$this->render('/common/student/obe_result_entry.php', [
    'model' => $model,
    'student' => $student,
    'result' => $result,
    'selectedGrades' => $selectedGrades
]);
?>