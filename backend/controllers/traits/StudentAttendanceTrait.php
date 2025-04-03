<?php

namespace backend\controllers\traits;

use Yii;
use common\models\search\AttendanceViewSearch;
use common\models\AttendanceView;
use common\models\AuthItem;

/**
 * Description of Student Attendance Trait
 * @author Nitish Mallick 
 */
trait StudentAttendanceTrait
{
    public function actionAttendance()
    {
        if (!Yii::$app->user->can(AuthItem::STUDENT_ATTENDANCE)) {
            throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
        }
        
        try {
            $model = new AttendanceViewSearch;
            $model->is_freezed = AttendanceView::ATTENDANCE_FREEZED_YES;
            if(Yii::$app->user->hasMakerRole() || Yii::$app->user->hasPublicExamCenterRole()) {
                if(isset($this->userConnectionModel) && !empty($this->userConnectionModel)){
                    $userConnectionModel = $this->userConnectionModel;
                } else {
                    $userConnectionModel = \common\models\UserConnection::findByUserId(Yii::$app->user->id);
                }
                if (empty($userConnectionModel) || (empty($userConnectionModel['regional_code']) && empty($userConnectionModel['public_exam_center_code'])) ) {
                    throw new \components\exceptions\AppException(Yii::t('app', 'forbidden.access'));
                }
            }
            
            if(Yii::$app->user->hasMakerRole()){
                $model->regional_code = $userConnectionModel['regional_code'];   
            }
            
            if(Yii::$app->user->hasPublicExamCenterRole()){
                if(isset($this->publicExamCenterModel) && !empty($this->publicExamCenterModel)){
                    $publicExamCenterModel = $this->publicExamCenterModel;
                } else {
                    $publicExamCenterModel = \common\models\PublicExamCenter::findByCode($userConnectionModel['public_exam_center_code'], [
                        'examYear' => Yii::$app->params['examYear']
                    ]);
                }
                if(empty($publicExamCenterModel)){
                    throw new \components\exceptions\AppException('Invalid Public exam center code');
                }
                $model->public_exam_center_id = $publicExamCenterModel['id'];   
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
