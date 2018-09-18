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
        ini_set('memory_limit', '-1');
        // $this->__tenthTheory();
        // $this->__twelfthTheory();
       // $this->__centers();
        $this->__tenthPractical();
     //$this->__twelfthPractical();

        echo 'done';
        die;
    }

    public function __centers()
    {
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
                   $model->{strtoupper($column)} = (string) $record->{$column};
                }
            }
            else {
                $model->TYPE = HallTicketCenter::TYPE_PRACTICAL;
                foreach ($columns as $column) {
                    $model->{strtoupper($column)} = (string)$record->{$column};
                }
            }
            if(!$model->save()) {
                print_r($model->errors); die;
            }
        }
        echo 'DONE';
        die;
    }

    private function __tenthTheory()
    {
        $path = \Yii::getAlias('@console') . '/data/theory/INTH10.DBF';
        $table = new \common\components\xbase\Table($path);

        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        while ($record = $table->nextRecord()) {

            $model = new \common\models\TheoryHallTicket;
            $model->isNewRecord = TRUE;
            $model->COURSE_CODE = \common\models\Course::SECONDARY;
            foreach ($columns as $column) {
                $model->{strtoupper($column)} = (string) $record->{$column};
            }
            $model->save();
        }
    }

    private function __tenthPractical()
    {
        $path = \Yii::getAlias('@console') . '/data/practical/INPR10.DBF';
        $table = new \common\components\xbase\Table($path);

        $i = 0;
        $lists = [];
        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        while ($record = $table->nextRecord()) {
            $lists[$i]['COURSE_CODE'] = \common\models\Course::SECONDARY;
            foreach ($columns as $column) {
                $lists[$i][strtoupper($column)] = (string) $record->{$column};
            }
            $i++;
        }
        $processList = array_chunk($lists, 100);
        if (count($processList) > 0) {
            foreach ($processList as $list) {
                \Yii::$app->db->createCommand()->batchInsert('practical_hall_ticket', array_merge(['COURSE_CODE'], $columns), $list)->execute();
            }
        }
    }

    private function __twelfthPractical()
    {
        $path = \Yii::getAlias('@console') . '/data/practical/INPR12.DBF';
        $table = new \common\components\xbase\Table($path);

        $i = 0;
        $lists = [];
        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        while ($record = $table->nextRecord()) {
            $lists[$i]['COURSE_CODE'] = \common\models\Course::SENIOR_SECONDARY;
            foreach ($columns as $column) {
                $lists[$i][strtoupper($column)] = (string) $record->{$column};
            }
            $i++;
        }

        $processList = array_chunk($lists, 100);
        if (count($processList) > 0) {
            foreach ($processList as $list) {
                \Yii::$app->db->createCommand()->batchInsert('practical_hall_ticket', array_merge(['COURSE_CODE'], $columns), $list)->execute();
            }
        }
        echo 'DONE';
    }

    private function __twelfthTheory()
    {
        $path = \Yii::getAlias('@console') . '/data/theory/INTH12.DBF';
        $table = new \common\components\xbase\Table($path);

        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        while ($record = $table->nextRecord()) {
            $model = new \common\models\TheoryHallTicket;
            $model->isNewRecord = TRUE;
            $model->COURSE_CODE = \common\models\Course::SENIOR_SECONDARY;
            foreach ($columns as $column) {
                $model->{strtoupper($column)} = (string) $record->{$column};
            }
            if(!$model->save()) {
                print_r($model->getErrors()); die;
            }
        }
    }

}
