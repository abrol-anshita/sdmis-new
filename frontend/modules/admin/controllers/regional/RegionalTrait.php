<?php

namespace frontend\modules\admin\controllers\regional;

use Yii;
/**
 * Description of RegionalTrait
 *
 * @author Pawan Kumar
 */
trait RegionalTrait
{

    public function actionVerifier()
    {
        $searchModel = new \common\models\search\StudentSearch;
        $dataProvider = $searchModel->searchForVerifier(Yii::$app->request->queryParams);

        return $this->render('verifier', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }

    public function actionStudent()
    {
//        $model = \common\models\Student::findByGuid($guid);
//        if ($model === NULL) {
//            throw new AppException("Oops! You trying to access student doesn't exist or deleted.");
//        }
        return $this->render('student');
    }

}
