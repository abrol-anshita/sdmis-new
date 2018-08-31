<?php

echo $this->render('/common/student/admin-comment.php', [
    'comments' => $comments,
    'backUrl' => 'student/index'
]);
?>
