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
        
         $resultModel = new \common\models\ResultBasket;
         //$resultModel->downloadAndProcessResultFile(8);
         
         $resultModel->processResultBasketToLive([
             '450086172005', '450086172005'
         ]);
        
        // $this->__tenthTheory('XYZ.DBF');
        // $this->__twelfthTheory();
        // $this->__centers();
        // $this->__tenthPractical();
        //$this->__twelfthPractical();

        echo 'done';
        die;
    }

    public function __centers($file)
    {
        $path = \Yii::getAlias('@console') . '/data/practical/' . $file;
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
                $center = (string) $record->cent;
                Yii::$app->db->createCommand("DELETE FROM hall_ticket_center WHERE CENT='$center'")->execute();

                $model->TYPE = HallTicketCenter::TYPE_PRACTICAL;
                foreach ($columns as $column) {
                    $model->{strtoupper($column)} = (string) $record->{$column};
                }
            }
        }
    }

    private function __tenthTheory($file)
    {
        $path = \Yii::getAlias('@console') . '/data/theory/' . $file;
        $table = new \common\components\xbase\Table($path);

        $i = 0;
        $lists = [];
        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        while ($record = $table->nextRecord()) {

            // Delete Exist Record
            $rollNumber = $record->rollno_n;
            Yii::$app->db->createCommand("DELETE FROM theory_hall_ticket WHERE ROLLNO_N='$rollNumber'")->execute();

            $lists[$i]['COURSE_CODE'] = \common\models\Course::SECONDARY;
            foreach ($columns as $column) {
                $lists[$i][strtoupper($column)] = (string) $record->{$column};
            }
            $i++;
        }

        $processList = array_chunk($lists, 100);
        if (count($processList) > 0) {
            foreach ($processList as $list) {
                \Yii::$app->db->createCommand()->batchInsert('theory_hall_ticket', array_merge(['COURSE_CODE'], $columns), $list)->execute();
            }
        }
    }

    private function __tenthPractical($file)
    {
        $path = \Yii::getAlias('@console') . '/data/practical/' . $file;
        $table = new \common\components\xbase\Table($path);

        $i = 0;
        $lists = [];
        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        while ($record = $table->nextRecord()) {

            // Delete Exist Record
            $rollNumber = $record->rollno_n;
            Yii::$app->db->createCommand("DELETE FROM practical_hall_ticket WHERE ROLLNO_N='$rollNumber'")->execute();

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

    private function __twelfthPractical($file)
    {
        $path = \Yii::getAlias('@console') . '/data/practical/' . $file;
        $table = new \common\components\xbase\Table($path);

        $i = 0;
        $lists = [];
        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        while ($record = $table->nextRecord()) {

            // Delete Exist Record
            $rollNumber = $record->rollno_n;
            Yii::$app->db->createCommand("DELETE FROM practical_hall_ticket WHERE ROLLNO_N='$rollNumber'")->execute();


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
    }

    private function __twelfthTheory($file)
    {
        $path = \Yii::getAlias('@console') . '/data/theory/' . $file;
        $table = new \common\components\xbase\Table($path);

        $i = 0;
        $lists = [];
        $tableColumns = $table->getColumns();
        $columns = array_keys($tableColumns);
        while ($record = $table->nextRecord()) {

            // Delete Exist Record
            $rollNumber = $record->rollno_n;
            Yii::$app->db->createCommand("DELETE FROM theory_hall_ticket WHERE ROLLNO_N='$rollNumber'")->execute();

            $lists[$i]['COURSE_CODE'] = \common\models\Course::SENIOR_SECONDARY;
            foreach ($columns as $column) {
                $lists[$i][strtoupper($column)] = (string) $record->{$column};
            }

            $i++;
        }

        $processList = array_chunk($lists, 100);
        if (count($processList) > 0) {
            foreach ($processList as $list) {
                \Yii::$app->db->createCommand()->batchInsert('theory_hall_ticket', array_merge(['COURSE_CODE'], $columns), $list)->execute();
            }
        }
    }

}
