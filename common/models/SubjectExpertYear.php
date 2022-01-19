<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models;

use Yii;
use common\models\base\SubjectExpertYear as BaseSubjectExpertYear;

class SubjectExpertYear extends BaseSubjectExpertYear
{
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on', 'modified_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }  

    public function beforeSave($insert)
    {
        if (!$insert && Yii::$app->id === "app-backend") {

            if (!Yii::$app->user->isGuest) {
                $logParams = [
                    'subject_expert_year' => $this->subject_expert_year,
                    'subject_expert_block' => $this->subject_expert_block,
                    'subject_expert_id' => $this->subject_expert_id,
                    'action_by' => Yii::$app->user->id
                ];

                $oldSubjectExpertYearData = SubjectExpertYear::findById($this->id);
                //                if ($oldSubjectExpertData['capacity'] != $this->capacity) {
                //                    $logParams['old_value'] = (string)$oldSubjectExpertData['capacity'];
                //                    $logParams['current_value'] = (string)$this->capacity;
                //                    $logParams['activity_type'] = SubjectExpertActivity::ACTIVITY_TYPE_CAPACITY;
                //                    (new SubjectExpertActivity)->saveLog($logParams);
                //                }
                //
                //                if ($oldSubjectExpertData['priority'] != $this->priority) {
                //                    $logParams['old_value'] = (string)$oldSubjectExpertData['priority'];
                //                    $logParams['current_value'] = (string)$this->priority;
                //                    $logParams['activity_type'] = SubjectExpertActivity::ACTIVITY_TYPE_PRIORITY;
                //                    (new SubjectExpertActivity)->saveLog($logParams);
                //                }
                //
                //                if ($oldSubjectExpertData['latitude'] != $this->latitude || $oldSubjectExpertData['longitude'] != $this->longitude) {
                //                    $logParams['old_value'] = $oldSubjectExpertData['latitude'] . ',' . $oldSubjectExpertData['longitude'];
                //                    $logParams['current_value'] = $this->latitude . ',' . $this->longitude;
                //                    $logParams['activity_type'] = SubjectExpertActivity::ACTIVITY_TYPE_GEOLOCATION;
                //                    (new SubjectExpertActivity)->saveLog($logParams);
                //                }

                if ($oldSubjectExpertYearData['application_status'] != $this->application_status) {
                    // $logParams['old_value'] = (string) $oldSubjectExpertYearData['application_status'];
                    // $logParams['current_value'] = (string) $this->application_status;
                    // $logParams['activity_type'] = SubjectExpertActivity::ACTIVITY_TYPE_STATUS;
                    // $logParams['subject_expert_year_id'] = $this->id;
                    // (new SubjectExpertActivity)->saveLog($logParams);
                }
            }
        }
        return parent::beforeSave($insert);
    }
    
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['subjectExpertId'])) {
            $modelAQ->andWhere($tableName . '.subject_expert_id =:subjectExpertId', [':subjectExpertId' => $params['subjectExpertId']]);
        }

        if (isset($params['subjectExpertYear'])) {
            $modelAQ->andWhere($tableName . '.subject_expert_year =:subjectExpertYear', [':subjectExpertYear' => $params['subjectExpertYear']]);
        }

        if (isset($params['subjectExpertBlock'])) {
            $modelAQ->andWhere($tableName . '.subject_expert_block=:subjectExpertBlock', [':subjectExpertBlock' => $params['subjectExpertBlock']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findBySubjectExpertId($subjectExpertId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectExpertId' => $subjectExpertId], $params));
    }

    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }


}