<?php

namespace frontend\modules\admin\controllers\traits;

use Yii;
use common\models\search\AttendanceViewSearch;
use common\models\AttendanceView;

/**
 * Description of Student Attendance Trait
 * @author Nitish Mallick 
 */
trait StudentAttendanceTrait
{
    public function actionAttendance()
    {
        try {
            $model = new AttendanceViewSearch;
            $model->is_freezed = AttendanceView::ATTENDANCE_FREEZED_YES;
            if(Yii::$app->user->hasMakerRole()){
                $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
                if ($userConnectionModel == NULL || empty($userConnectionModel['regional_code'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $model->regional_code = $userConnectionModel['regional_code'];   
            }
            
            if(Yii::$app->user->hasPublicExamCenterRole()){
                $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
                if ($userConnectionModel == NULL || empty($userConnectionModel['public_exam_center_code'])) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
                $model->public_exam_center = $userConnectionModel['public_exam_center_code'];   
            }
            
            $dataProvider = $model->search(\Yii::$app->request->queryParams);
            
            return $this->render('attendance', [
                        'searchModel' => $model,
                        'dataProvider' => $dataProvider
            ]);
        }
        catch (\Exception $ex) { 
            throw new \components\exceptions\AppException($ex->getMessage());
        }
    }
    
}
