<?php

namespace console\controllers;

use Yii;
use common\models\HallTicketCenter;

/**
 * Description of FileController
 *
 * @author Pawan Kumar
 */
class FileController extends \yii\console\Controller
{

    public function actionIndex()
    {
//        $path = \Yii::getAlias('@console') . '/data/theory/CENTO18.DBF';
        $path = \Yii::getAlias('@console') . '/data/practical/CENTPALL.DBF';
        $table = new \common\components\xbase\Table($path);

        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);

        $type = HallTicketCenter::TYPE_PRACTICAL;
        $findColumn = 'cent_nox';
        if (\yii\helpers\ArrayHelper::isIn($findColumn, $columns)) {
            $type = HallTicketCenter::TYPE_THEORY;
        }

        while ($record = $table->nextRecord()) {

            $model = new HallTicketCenter;
            $model->isNewRecord = TRUE;
            if ($type == HallTicketCenter::TYPE_THEORY) {
                $model->TYPE = HallTicketCenter::TYPE_THEORY;
                foreach ($columns as $column) {
                    $model->{strtoupper($column)} = $record->{$column};
                }
            }
            else {
                $model->TYPE = HallTicketCenter::TYPE_PRACTICAL;
                foreach ($columns as $column) {
                    $model->{strtoupper($column)} = $record->{$column};
                }
            }
            $model->save();
        }
        echo 'DONE';
        die;
    }

}
