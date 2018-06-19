<?php

namespace common\models;

use Yii;
use common\models\base\StudentStudyCenter As BaseStudentStudyCenter;

/**
 * Description of StudentStudyCenter
 *
 * @author Pawan Kumar
 */
class StudentStudyCenter extends BaseStudentStudyCenter  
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
            ],
            \components\behaviors\GuidBehavior::className()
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
        
        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['studyCenterCode'])) {
            $modelAQ->andWhere($tableName . '.study_center_code =:studyCenterCode', [':studyCenterCode' => $params['studyCenterCode']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function getSelectedCenters($studentId, $params = [])
    {
        $data =  self::find()
                ->select('student_study_center.*, study_center.code, study_center.name, study_center.address1, study_center.address2, study_center.address3')
                ->leftJoin('study_center', 'student_study_center.study_center_code = study_center.code')
                ->where('student_study_center.student_id=:studentId', [':studentId' => $studentId])
                ->orderBy(['student_study_center.perference' => SORT_ASC])
                ->asArray()
                ->all();
        if (!empty($data)) {
            return $data;
        }
        return [];
    }
}
