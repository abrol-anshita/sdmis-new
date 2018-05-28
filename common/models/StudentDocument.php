<?php

namespace common\models;

use Yii;
use common\models\base\StudentDocument as BaseStudentDocument;

/**
 * Description of StudentDocument
 *
 * @author Pawan Kumar
 */
class StudentDocument extends BaseStudentDocument
{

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

        if (isset($params['mediaId'])) {
            $modelAQ->andWhere($tableName . '.media_id =:mediaId', [':mediaId' => $params['mediaId']]);
        }

        if (isset($params['approvedBy'])) {
            $modelAQ->andWhere($tableName . '.approved_by =:approvedBy', [':approvedBy' => $params['approvedBy']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }

}
