<?php

namespace common\models;

use Yii;
use common\models\base\StudentEdmingle as BaseStudentEdmingle;
use common\models\caching\ModelCache;

/**
 * Description of StudentAddress
 * 
 * @author Jasbeer Singh
 */
class StudentEdmingle extends BaseStudentEdmingle
{
    const COURSE_SECONDARY_PACKAGE_ID = 22687;
    const COURSE_SR_SECONDARY_PACKAGE_ID = 22684;
    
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
                ],
            ],
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['edmingle_id', 'package_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'edmingle_id' => 'cleanEncodeUTF8',
                        'package_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'edmingle_id' => 'cleanEncodeUTF8',
                        'package_id' => 'cleanEncodeUTF8',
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
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['edmingleId'])) {
            $modelAQ->andWhere($tableName.'.edmingle_id =:edmingleId', [':edmingleId' => $params['edmingleId']]);
        }
        
        if (isset($params['packageId'])) {
            $modelAQ->andWhere($tableName.'.package_id =:packageId', [':packageId' => $params['packageId']]);
        }
        
        $rawSql = $modelAQ->createCommand()->getRawSql();
        if($rawSql == 'SELECT `student_edmingle`.* FROM `student_edmingle`'){
            throw new \components\exceptions\AppException('StudentEdmingle Model parameter empty case.');
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function checkIfAlreadyEnrolled($studentId, $params = []) {
        return self::find()->where(\yii\helpers\ArrayHelper::merge(['student_id' => $studentId], $params));
    }

    public static function getPackageIdByCourse($courseId) {
        if ($courseId == Course::SECONDARY) {
            return self::COURSE_SECONDARY_PACKAGE_ID;
        } elseif($courseId == Course::SENIOR_SECONDARY) {
            return self::COURSE_SR_SECONDARY_PACKAGE_ID;
        }
    }
}
