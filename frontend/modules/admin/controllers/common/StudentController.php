<?php

namespace frontend\modules\admin\controllers\common;

use Yii;
use common\models\caching\ModelCache;
/**
 * Description of StudentController
 *
 * @author Pawan Kumar
 */
class StudentController extends \frontend\modules\admin\controllers\AdminController
{

    protected $type = NULL;
    protected $role = NULL;
    protected $regionalCode = NULL;
    protected $studyCenterId = NULL;
    protected $onDemand = FALSE;

    public function actionIndex()
    {
        try {
            $model = new \common\models\search\StudentSearch;
            $model->type = $this->type;
            $model->role = $this->role;
            $model->regional_code = $this->regionalCode;
            $model->study_center_id = $this->studyCenterId;
            $model->onDemand = $this->onDemand;
            $dataProvider = $model->search(\Yii::$app->request->queryParams);

            return $this->render('index', [
                        'searchModel' => $model,
                        'type' => $this->type,
                        'role' => $this->role,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            print_r($ex->getTraceAsString()); die;
            //throw new \components\exceptions\AppException($ex->getMessage());
        }
    }

    public function actionViewDetails($guid)
    {
        $model = \common\models\Student::findByGuid($guid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
        if ($model === NULL) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }

        return $this->render('view_details', [
                    'model' => $model,
                    'type' => $this->type,
                    'role' => $this->role
        ]);
    }
    
   

}
