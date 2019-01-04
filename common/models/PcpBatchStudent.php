<?php

namespace common\models;

use Yii;
use common\models\base\PcpBatchStudent as BasePcpBatchStudent;
/**
 * Description of PcpBatchStudent
 *
 * @author Amit Handa
 */
class PcpBatchStudent extends BasePcpBatchStudent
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

        if (isset($params['pcpBatchId'])) {
            $modelAQ->andWhere($tableName . '.pcp_batch_id =:pcpBatchId', [':pcpBatchId' => $params['pcpBatchId']]);
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public function saveConnection($data)
    {
        try {
            $model = new PcpBatchStudent;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            if ($model->save()) {
                return TRUE;
            }
        }
        catch (\Exception $ex) {
            throw $ex;
        }
        return FALSE;
    }

    public static function findByStudentId($studentId, $params=[])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
}
