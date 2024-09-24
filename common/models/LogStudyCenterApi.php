<?php

namespace common\models;

use common\models\base\Country;
use Yii;
use common\models\base\LogStudyCenterApi as BaseLogStudyCenterApi;
use common\models\caching\ModelCache;
use components\Helper;
use Exception;

class LogStudyCenterApi extends BaseLogStudyCenterApi
{
    const SOURCE_PM_VIKAS_STUDY_CENTER_API = 'SOURCE_PM_VIKAS_STUDY_CENTER_API';

    const STATUS_PENDING = 0;
    const STATUS_PASSED = 1;
    const STATUS_FAILED = 2;

    const DEFAULT_SEATS_COUNT = 25;
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on'],
                ]
            ]
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['statusVal'])) {
            if(is_array($params['statusVal'])){
                $modelAQ->andWhere(['IN', $tableName . '.status', $params['statusVal']]);
            } else {
                $modelAQ->andWhere($tableName . '.status =:statusVal', [':statusVal' => $params['statusVal']]);
            }            
        }

        // echo $modelAQ->createCommand()->getRawSql(); die;

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function syncData()
    {

        try {
            $LogApiModels = self::findByParams([
                'statusVal' => [
                    self::STATUS_PENDING
                ],
                'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                'resultCount' => ModelCache::RETURN_ALL
            ]);


            foreach ($LogApiModels as $studyCenterData) {                
                $transaction = Yii::$app->db->beginTransaction();
                $studyCenterCode = $studyCenterData->code;
                $existingStudyCenter = StudyCenter::findByCode($studyCenterCode, [
                    'resultCount' => ModelCache::RETURN_ONE
                ]);
                $errorMessage = null;
                $logStatus = self::STATUS_PENDING;
                if ($existingStudyCenter) {
                    $errorMessage = 'Study Center Code: ' . $studyCenterCode . ' already exist';
                } else {
                    $model = new StudyCenter;
                    $model->created_by = Yii::$app->user->id;
                    $model->modified_by = Yii::$app->user->id;
                    $model->school = $studyCenterData->name;
                    $model->seat = self::DEFAULT_SEATS_COUNT;
                    $model->type = StudyCenter::TYPE_3;
                    try {
                        if($model->save()){
                            $logStatus = self::STATUS_PASSED;
                        }
                    } catch (Exception $e) {
                        $errorMessage = $e->getMessage();
                    }
                }

                if ($errorMessage === null) {
                    $transaction->commit();
                  
                }

                // updating 
                $studyCenterData->error = $errorMessage;
                $studyCenterData->status = $logStatus;
                $studyCenterData->save(false, [ 'error', 'status']);
            }           
            return true;
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
