<?php

$searchUrl = Yii::$app->controller->id . '/' . Yii::$app->controller->action->id;
?>
            <?=
            $this->render('/student-result/pdf-export.php', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'title' => $this->title,
                'searchUrl' => $searchUrl,
            ]);
            ?>
