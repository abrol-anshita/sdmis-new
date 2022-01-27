<?php

namespace backend\controllers\modules;

use Yii;
use backend\controllers\common\StudentController;

/**
 * Description of VerifierController
 *
 * @author Pawan Kumar
 */
class SubjectExpertController extends StudentController
{
    public function beforeAction($action)
    {
        if (!Yii::$app->user->hasSubjectExpertRole()) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $subjectExpertModel = \common\models\SubjectExpert::findByUserId(Yii::$app->user->id);
        if ($subjectExpertModel == NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        $this->subjectExpertId = $subjectExpertModel['id'];
        return parent::beforeAction($action);
    }
    
    public function actionTmaListing()
    {
        $searchModel = new \common\models\search\TmaSearch();
        $searchModel->subject_expert_id = $this->subjectExpertId;
       
        $dataProvider = $searchModel->subject_expert_search(\Yii::$app->request->queryParams);
        return $this->render('tma_list', [
                    'searchModel' => $searchModel,
                    'dataProvider' => $dataProvider,
        ]);
    }
    
}
