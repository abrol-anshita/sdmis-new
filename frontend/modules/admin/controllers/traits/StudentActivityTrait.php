<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace frontend\modules\admin\controllers\traits;

/**
 * Description of StudentActivityTrait
 *
 * @author Pawan
 */
trait StudentActivityTrait
{

    public function actionActivity($guid)
    {
        $model = $this->findByModel($guid);

        $searchModel = new StudentActivitySearch;
        $searchModel->student_id = $model->id;
        $dataProvider = $searchModel->search(\Yii::$app->request->queryParams);

        return $this->render('activity', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider
        ]);
    }

}
