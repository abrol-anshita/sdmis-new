<?php

namespace common\models;

use Yii;
use common\models\base\StudentFreeExamSubject as BaseStudentFreeExamSubject;
use common\models\caching\ModelCache;
use common\models\StudentFee;
use common\models\Student;
use common\models\Stream;
use common\models\Block;

/**
 * Description of StudentFreeExamSubject
 *
 * @author Anshita
 */
class StudentFreeExamSubject extends BaseStudentFreeExamSubject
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
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }

        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName . '.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }

        if (isset($params['examBlock'])) {
            $modelAQ->andWhere($tableName . '.exam_block =:examBlock', [':examBlock' => $params['examBlock']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

}
