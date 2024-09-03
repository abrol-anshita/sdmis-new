<?php

namespace common\models;

use Yii;
use common\models\base\ExistingStudentSubjectTmaLog as BaseExistingStudentSubjectTmaLog;
/**
 * Description of ExistingStudentSubjectTmaLog
 *
 * @author Nitish
 */
class ExistingStudentSubjectTmaLog extends BaseExistingStudentSubjectTmaLog
{
    const MOBILE_DEVICE = 'Mobile';
    const DESKTOP_DEVICE = 'Desktop';
    const TAB_DEVICE = 'Tablet';
    
    const TMA_STATUS_PENDING = 0;
    const TMA_STATUS_LOCKED = 1;
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['created_on']
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['existing_student_id','subject_code','tma_marks','status','role_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'existing_student_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'tma_marks' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'role_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'existing_student_id' => 'cleanEncodeUTF8',
                        'subject_code' => 'cleanEncodeUTF8',
                        'tma_marks' => 'cleanEncodeUTF8',
                        'status' => 'cleanEncodeUTF8',
                        'role_id' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
        ];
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

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.existing_student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['subjectCode'])) {
            $modelAQ->andWhere($tableName . '.subject_code =:subjectCode', [':subjectCode' => $params['subjectCode']]);
        }

        if (isset($params['status'])) {
            $modelAQ->andWhere($tableName . '.status =:status', [':status' => $params['status']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findBySubjectCode($subjectCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['subjectCode' => $subjectCode], $params));
    }
    
    public static function findByStatus($status, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['status' => $status], $params));
    }
    /**
     * Save Action Log 
     * @param type $data
     * @return boolean
     * @throws \common\models\Exception
     */
    public function saveLog($data)
    {
        try {
            $params = \yii\helpers\ArrayHelper::merge($data, []);

            $model = new ExistingStudentSubjectTmaLog();
            $model->isNewRecord = TRUE;
            $model->setAttributes($params);

            if ($model->save()) {
                return $model->existing_student_id;
            }
        }
        catch (Exception $ex) {
            throw $ex;
        }
        return false;
    }

    public static function getTmaStatus()
    {
        return [
            self::TMA_STATUS_PENDING => 'Pending',
            self::TMA_STATUS_LOCKED => 'Locked',
        ];
    }
}
