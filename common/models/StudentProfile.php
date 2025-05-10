<?php

namespace common\models;

use common\models\base\StudentProfile as BaseStudentProfile;
use common\models\caching\ModelCache;
use Yii;

class StudentProfile extends BaseStudentProfile
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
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
            if (is_array($params['id'])) {
                $modelAQ->andWhere(['IN', $tableName . '.id', $params['id']]);
            } else {
                $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
            }
        }

        if (isset($params['studentId'])) {
            if (is_array($params['studentId'])) {
                $modelAQ->andWhere(['IN', $tableName . '.student_id', $params['studentId']]);
            } else {
                $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
            }
        }

        if (isset($params['createdOn'])) {
            $modelAQ->andWhere(['>=', $tableName . '.created_on', $params['createdOn']]);
        }

        if (isset($params['isNotNullAgniveerBatchId'])) {
            $modelAQ->andWhere($tableName . '.agniveer_batch_id IS NOT NULL');
        }

        $rawSql = $modelAQ->createCommand()->getRawSql();
        if ($rawSql == 'SELECT `student_profile`.* FROM `student_profile`') {
            throw new \components\exceptions\AppException('Student Profile Model parameter empty case.');
        }

       // echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

    public static function updateLastLogin($studentId) 
    {
        return true;
        // die('ooo');
        if (empty($studentId)) {
            return false;
        }
        $studentProfileModel = self::findByStudentId($studentId, [
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT
        ]);

        if (empty($studentProfileModel)) {
            $studentProfileModel = new StudentProfile();
            $studentProfileModel->student_id = $studentId;
            $studentProfileModel->last_login = time();
            $studentProfileModel->save();
        } else {
            $studentProfileModel->last_login = time();
            $studentProfileModel->save(true, ['last_login', 'modified_on']);
        }
        Yii::$app->session->set('lastLoginTime', $studentProfileModel->last_login);
    }


}
