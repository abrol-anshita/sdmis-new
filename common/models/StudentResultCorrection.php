<?php

namespace common\models;

use Yii;
use common\models\base\StudentResultCorrection as BaseStudentResultCorrection;
use common\models\caching\ModelCache;
use common\models\StudentResultCorrection;

class StudentResultCorrection extends BaseStudentResultCorrection
{
    const IS_NOT_PROCESS = 0;
    const STATUS_VERIFIED = 1;
    
    /**
     * @inheritdoc
     */
    
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['verified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['verified_on'],
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['document', 'previous_details', 'updated_details', 'comments', 'request_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'document' => 'cleanEncodeUTF8',
                        'previous_details' => 'cleanEncodeUTF8',
                        'updated_details' => 'cleanEncodeUTF8',
                        'comments' => 'cleanEncodeUTF8',
                        'request_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'document' => 'cleanEncodeUTF8',
                        'previous_details' => 'cleanEncodeUTF8',
                        'updated_details' => 'cleanEncodeUTF8',
                        'comments' => 'cleanEncodeUTF8',
                        'request_id' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        $modelAQ->select($tableName . '.*');
        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['resultCorrectionId'])) {
            $modelAQ->andWhere($tableName . '.result_correction_id =:resultCorrectionId', [':resultCorrectionId' => $params['resultCorrectionId']]);
        }

        if (isset($params['studentFeeId'])) {
            $modelAQ->andWhere($tableName . '.student_fee_id =:studentFeeId', [':studentFeeId' => $params['studentFeeId']]);
        }

        if (isset($params['requestStatus'])) {
            $modelAQ->andWhere($tableName . '.status =:requestStatus', [':requestStatus' => $params['requestStatus']]);
        }

        if (isset($params['inRequestStatus'])) {
            $modelAQ->andWhere(['IN', $tableName . '.status', $params['inRequestStatus']]);
        }

        if (isset($params['joinStudent'])) {
            $modelAQ->innerJoin('student', 'student.id = result_correction_id.student_id');
        }

        if (isset($params['joinResultCorrection'])) {
            $modelAQ->innerJoin('result_correction', 'result_correction.id = student_result_correction.result_correction_id');
        }

        if (isset($params['updatedDetails'])) {
            $modelAQ->andWhere($tableName . '.updated_details =:updatedDetails', [':updatedDetails' => $params['updatedDetails']]);
        }

        if (isset($params['createdOn'])) {
            $modelAQ->andWhere($tableName . '.created_on >=:createdOn', [':createdOn' => $params['createdOn']]);
        }

        if (isset($params['studentFeeIdIsNull'])) {
            $modelAQ->andWhere($tableName . '.student_fee_id IS NULL');
        }

        $rawSql = $modelAQ->createCommand()->getRawSql();
        if ($rawSql == 'SELECT `student_result_correction`.* FROM `student_result_correction`') {
            throw new \components\exceptions\AppException('Student Result Correction Model parameter empty case.');
        }

//       echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }


    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    public static function getStatus()
    {
        return [
            self::IS_NOT_PROCESS => 'Pending',
            self::STATUS_VERIFIED => 'Verified'
        ];
    }
}
