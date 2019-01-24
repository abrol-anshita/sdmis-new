<?php

namespace common\models;

use Yii;
use common\models\base\ResultBasket as BaseResultBasket;


/**
 * Description of ResultBasket
 *
 * @author Pawan Kumar
 */
class ResultBasket extends BaseResultBasket
{
    
    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    const RETRY_IS_PROCESSED_FAILED = -2;
    
    const LIMIT = 200;
    
    public $schedulerJobError;

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select(self::tableName() . '.*');
        }

        if (isset($params['enrollment'])) {
            $modelAQ->andWhere(self::tableName() . '.OLROLL =:enrollment', [':enrollment' => $params['enrollment']]);
        }
        
        if (isset($params['isProcessed'])) {
            $modelAQ->andWhere(self::tableName() . '.IS_PROCESSED =:isProcessed', [':isProcessed' => $params['isProcessed']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByEnrollment($enrollment, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollment' => $enrollment], $params));
    }
    
    public function createSchedulerJob()
    {
        try {

            $params = [
                'selectCols' => 'OLROLL',
                'isProcessed' => self::IS_NOT_PROCESS,
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_ASC
                ],
                'resultCount' => caching\ModelCache::RETURN_ALL
            ];

            $model = self::findByParams($params);
            if ($model == NULL) {
                return FALSE;
            }

            $resultData = ArrayHelper::getColumn($model, 'OLROLL');
            $beanstalkJobId = \common\models\BeanstalkJob::createResultJob(['resultData' => $resultData]);

            //update flag for processing
            foreach ($resultData as $olroll) {
                self::updateAll([
                    'IS_PROCESSED' => self::IS_READY_TO_PROCESS,
                    'BEANSTALK_JOB_ID' => $beanstalkJobId
                        ], 'OLROLL=:OLROLL', [':OLROLL' => $olroll]);
            }
        }
        catch (\Exception $ex) {
            \Yii::error('Result Basket Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }

    public function downloadAndProcessResultFile($resultStatsId, $mediaId)
    {
        
        $resultStats = ResultStats::findById($resultStatsId);
        if (empty($resultStats)) {
            return false;
        }

        $media = Media::findById($mediaId, ['isResult' => Media::IS_RESULT_YES]);
        if (empty($media)) {
            return false;
        }

        if (!Media::downloadRemoteMedia($media)) {
            return false;
        }

        $path = \Yii::getAlias('@result') . '/web/uploads/downloads/' . $media['filename'];
        $table = new \common\components\xbase\Table($path);

        $columns = [];
        $resultBasketColumns = array_keys($this->attributes);
        $tableColumns = $table->getColumns();
        foreach (array_keys($tableColumns) as $column) {
            $columns[] = strtoupper($column);
        }
        

        $i = 0;
        $list = [];
        while ($record = $table->nextRecord()) {
            $j = 0;
            foreach ($columns as $column) {
                //Avoid extra column in uploaded file
                if (\yii\helpers\ArrayHelper::isIn($column, $resultBasketColumns)) {
                    $list[$i][$j] = (string) $record->{strtolower($column)};
                    $j++;
                }
            }
            $i++;
        }
        
        $records = array_chunk($list, 100);
        if (count($records) > 0) {
            $transaction = \Yii::$app->db->beginTransaction();
            foreach ($records as $record) {
                try {
                    \Yii::$app->db->createCommand()->batchInsert(self::tableName(), $resultBasketColumns, $record)->execute();
                }
                catch (\Exception $ex) {
                    Yii::error('RESULT BASKET ERROR - ' . $ex->getMessage());
                }
            }

            ResultStats::updateAll(['total' => count($records)], 'id=:id', [':id' => $resultStats['id']]);
            
            $transaction->commit();
        }

        return true;
    }
    
    public function processResultBasketToLive($resultData = [])
    {
        if (empty($resultData)) {
            return false;
        }

        foreach ($resultData as $resultId) {

            $resultBasket = ResultBasket::findByEnrollment($resultId);
            if (empty($resultBasket)) {
                //Failed Record
                $this->updateRetryFailedResult($resultId, 'Record not found.');
                continue;
            }

            $loadData = [
                'enrollment_no' => $resultBasket['OLROLL'],
                'student_name' => $resultBasket['NAME'],
                'father_name' => $resultBasket['FNAME'],
                'mother_name' => $resultBasket['MNAME'],
                'date_of_birth' => $resultBasket['BDATE'],
                'regional_code' => $resultBasket['REGION'],
                'exam_center_code' => $resultBasket['OLCENT'],
                'study_center_code' => $resultBasket['OLAI_N'],
                'result' => $resultBasket['BDATE1'],
                'exam_year' => $resultBasket['EX_YR'],
                'exam_month' => $resultBasket['ODE_MONTH'],
                'penalty_tag' => Result::getPenalitytMapping($resultBasket['PTAG']),
                'is_improvement' => $resultBasket['OLIND']
            ];

            //Pick Record & insert into result table
            $model = new Result;
            if ($model->load(['Result' => $loadData]) && $model->validate() && $model->save()) {
                $this->captureResultSubject($model->id, $resultBasket);
            }
            else {
                $this->updateFailedResult($resultId, "Insertion Failed.");
            }
        }

        return true;
    }

    public function captureResultSubject($resultId, $resultBasket)
    {
        for ($i = 1; $i <= 7; $i++) {
            try {
                
                $subjectCode = "OLSUB$i";
                $model = ResultSubject::findBySubjectCode($subjectCode, [
                            'resultId' => $resultId
                ]);
                if ($model == null) {
                    $model = new ResultSubject;
                    $model->isNewRecord = true;
                }

                $model->subject_code = $resultBasket[$subjectCode];
                $model->theory_marks = $resultBasket["TH$i"];
                $model->practical_marks = $resultBasket["PR$i"];
                $model->tma_marks = $resultBasket["TMA$i"];
                $model->total_marks = $resultBasket["OLTOT$i"];
                $model->is_result = ResultSubject::constantMapping($resultBasket["OLRES$i"]);
                $model->save(true);
            }
            catch (\Exception $ex) {
               \Yii::error('Processed Result Subject Error - '. $ex->getMessage()); 
            }
        }
    }

    public function updateProcessedResult($id)
    {
        self::updateAll(['IS_PROCESSED' => self::IS_PROCESSED], 'OLROLL=:OLROLL', [':OLROLL' => $id]);
    }

    public function updateFailedResult($id, $message = NULL)
    {
        self::updateAll([
        'IS_PROCESSED' => self::IS_PROCESSED_FAILED,
        'PROS_ERROR' => $message], 'OLROLL=:OLROLL', [':OLROLL' => $id]);
    }

    public function updateRetryFailedResult($id, $message = NULL)
    {
        self::updateAll([
        'IS_PROCESSED' => self::RETRY_IS_PROCESSED_FAILED,
        'PROS_ERROR' => $message], 'OLROLL=:OLROLL', [':OLROLL' => $id]);
    }

}
