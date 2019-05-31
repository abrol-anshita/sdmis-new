<?php

namespace result\models;

use Yii;
use yii\helpers\ArrayHelper;
use result\models\base\ResultBasket as BaseResultBasket;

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

        if (isset($params['id'])) {
            $modelAQ->andWhere(self::tableName() . '.id =:id', [':id' => (int) $params['id']]);
        }

        if (isset($params['enrollment'])) {
            $modelAQ->andWhere(self::tableName() . '.olroll =:enrollment', [':enrollment' => $params['enrollment']]);
        }

        if (isset($params['isProcessed'])) {
            $modelAQ->andWhere(self::tableName() . '.is_processed =:isProcessed OR is_processed IS NULL', [':isProcessed' => $params['isProcessed']]);
        }
        
        if (isset($params['failedRecord'])) {
            $modelAQ->andWhere(self::tableName() . '.is_processed =:isProcessed', [':isProcessed' => self::IS_PROCESSED_FAILED]);
        }
      
        if (isset($params['processingRecord'])) {
            $modelAQ->andWhere(self::tableName() . '.is_processed =:processingRecord', [':processingRecord' => self::IS_READY_TO_PROCESS]);
        }

        if (isset($params['resultStatsId'])) {
            $modelAQ->andWhere(self::tableName() . '.result_stats_id =:resultStatsId', [':resultStatsId' => $params['resultStatsId']]);
        }

        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByEnrollment($enrollment, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['enrollment' => $enrollment], $params));
    }
    public static function findByResultStatsId($resultStatsId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['resultStatsId' => $resultStatsId], $params));
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public function createSchedulerJob()
    {
        try {
            $params = [
                'selectCols' => 'id',
                'isProcessed' => self::IS_NOT_PROCESS,
                'limit' => self::LIMIT,
                'orderBy' => [
                    'id' => SORT_ASC
                ],
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ];

            $model = self::findByParams($params);
            if ($model == NULL) {
                return FALSE;
            }

            $resultData = ArrayHelper::getColumn($model, 'id');
            $beanstalkJobId = \common\models\BeanstalkJob::createResultJob(['resultData' => $resultData]);

            //update flag for processing
            foreach ($resultData as $olroll) {
                self::updateAll([
                    'is_processed' => self::IS_READY_TO_PROCESS,
                    'beanstalk_job_id' => $beanstalkJobId
                        ], 'id=:id', [':id' => $olroll]);
            }
        }
        catch (\Exception $ex) {
            \Yii::error('Result Basket Job Error - ' . $ex->getMessage());
        }
        return TRUE;
    }

    public function downloadAndProcessResultFile($resultStatsId)
    {

        $resultStats = ResultStats::findById($resultStatsId);
        if (empty($resultStats)) {
            return false;
        }

        $media = ResultMedia::findById($resultStats['media_id']);
        if (empty($media)) {
            return false;
        }

        $uploadDir = @Yii::getAlias('@result') . "/web/uploads/temp";
        $imgAbsoluteLocalPath = $uploadDir . "/" . $media['filename'];

        //Download File Locally
        \components\Helper::DownloadRemoteFile($media['cdn_path'], $imgAbsoluteLocalPath);

        $table = new \common\components\xbase\Table($imgAbsoluteLocalPath);

        $columns = [];
        $resultBasketColumns = array_keys($this->attributes);
        $tableColumns = $table->getColumns();
        foreach (array_keys($tableColumns) as $column) {
            $columns[] = strtolower($column);
        }

        $i = 0;
        $list = [];
        while ($record = $table->nextRecord()) {

            //build prebuid array
            foreach ($resultBasketColumns as $cols) {
                $list[$i][$cols] = NULL;
            }

            $list[$i]['result_stats_id'] = $resultStatsId;
            foreach ($columns as $column) {
                //Avoid extra column in uploaded file
                if (\yii\helpers\ArrayHelper::isIn($column, $resultBasketColumns)) {
                    $list[$i][$column] = (string) $record->{strtolower($column)};
                }
            }
            $i++;
        }

        $records = array_chunk($list, 100);
        if (count($records) > 0) {
            $transaction = \Yii::$app->db->beginTransaction();
            foreach ($records as $record) {
                try {
                    Yii::$app->db->createCommand()->batchInsert(self::tableName(), $resultBasketColumns, $record)->execute();
                }
                catch (\Exception $ex) {
                    Yii::error('PROCESS RESULT BASKET ERROR - ' . $ex->getMessage());
                }
            }

            $transaction->commit();

            //Find total Record Against this file
            $totalRecord = ResultBasket::findByParams([
                        'resultStatsId' => $resultStatsId,
                        'countOnly' => true
            ]);

            ResultStats::updateAll(['total' => $totalRecord], 'id=:id', [':id' => $resultStatsId]);
        }

        @unlink($imgAbsoluteLocalPath); // remove file

        return true;
    }

    public function processResultBasketToLive($resultData = [])
    {
        $regionals = \common\models\Regional::getRegionalCenterDropdown();
        $regionalCodeList = array_keys($regionals);

        $studyCenters = \common\models\StudyCenter::getStudyCenterDropdown();
        $studyCenterCodeList = array_keys($studyCenters);

        $examCenters = \common\models\ExamCenter::getExamCenterDropdown();
        $examCenterCodeList = array_keys($examCenters);

        $mappingPublicExamMonthList = self::publicExamMonthCodeList();
        $mappingOnDemandMonthList = self::onDemandExamMonthCodeList();
        $finalResultMappingConst = Result::getFinalResultMapping();

        $resultStatsArr = [];
        foreach ($resultData as $resultId) {

            $transaction = \Yii::$app->db->beginTransaction();
            try {

                $resultBasket = ResultBasket::findById($resultId);
                if (empty($resultBasket)) {
                    throw new \components\exceptions\AppException('Record not found.');
                }
                
                $resultStats = ResultStats::findById($resultStatsId);
                if (empty($resultStats)) {
                    throw new \components\exceptions\AppException('Result stats record not found.');
                }
                
                $resultStatsArr[] = $resultStats['id'];

                $studyCenterCode = NULL;
                if (ArrayHelper::isIn($resultBasket['aino'], $studyCenterCodeList)) {
                    $studyCenterCode = $resultBasket['aino'];
                }

                $examCenterCode = NULL;
                if (ArrayHelper::isIn($resultBasket['olcent'], $examCenterCodeList)) {
                    $examCenterCode = $resultBasket['olcent'];
                }

                if (empty($resultBasket['region'])) {
                    throw new \components\exceptions\AppException('Region cannot be empty.');
                }

                $regionalCode = null;
                if (!empty($resultBasket['region'])) {
                    $regional = substr($resultBasket['region'], 3);
                    $regionalCode = '1' . $regional;

                    if (!ArrayHelper::isIn($regionalCode, $regionalCodeList)) {
                        throw new \components\exceptions\AppException("Regional center($regionalCode) not found.");
                    }
                }

                $examYear = $examMonth = $academicYearCode = null;
                if (!empty($resultBasket['ex_yr'])) {

                    $examYear = NULL;
                    if (strpos($resultBasket['ex_yr'], '-') !== FALSE) {
                        $examYearArr = explode('-', trim($resultBasket['ex_yr']));
                        $examMonth = trim($examYearArr[0]);
                        $examYear = trim($examYearArr[1]);
                    }
                    else {
                        $examYearArr = explode(' ', trim($resultBasket['ex_yr']));
                        $examMonth = trim($examYearArr[0]);
                        $examYear = trim($examYearArr[1]);
                    }

                    if (!empty($examYear)) {
                        $mappingStartYr = $examYear;
                        $mappingEndYr = ($examYear + 1);

                        $academicYear = \common\models\AcademicYear::find()
                                ->where("from_date LIKE '$mappingStartYr-%'")
                                ->andWhere("to_date LIKE '$mappingEndYr-%'")
                                ->asArray()
                                ->one();
                        if (!empty($academicYear)) {
                            $academicYearCode = $academicYear['code'];
                        }
                    }
                }

                if (empty($examYear)) {
                    throw new \components\exceptions\AppException("Exam Year cannot be empty.");
                }

                if (empty($examMonth)) {
                    throw new \components\exceptions\AppException("Exam Month cannot be empty.");
                }

                if (empty($academicYearCode)) {
                    throw new \components\exceptions\AppException("Academic Year cannot be empty.");
                }

                //Exam months
                $mappingExamMonth = strtoupper(trim($examMonth)) . '-' . $examYear;

                $resultExamMonth = null;
                if (!empty($resultBasket['ode_month'])) {
                    $odeMonth = preg_replace('/\\s/', '', trim($resultBasket['ode_month']));
                    $resultExamMonth = isset($mappingOnDemandMonthList[$odeMonth]) ? $mappingOnDemandMonthList[$odeMonth] : null;
                }
                else {
                    $resultExamMonth = isset($mappingPublicExamMonthList[$mappingExamMonth]) ? (int) $mappingPublicExamMonthList[$mappingExamMonth] : null;
                }


                $finalResult = null;
                if (!empty($resultBasket['oltres']) && !empty($finalResultMappingConst)) {
                    foreach ($finalResultMappingConst as $mapping) {
                        if (trim(strtolower($resultBasket['oltres'])) == trim(strtolower($mapping['name']))) {
                            $finalResult = Result::mappListTypeResult($mapping['type']);
                            break;
                        }
                    }
                }

                $loadData = [
                    'academic_year_code' => $academicYearCode,
                    'regional_code' => $regionalCode,
                    'exam_center_code' => $examCenterCode,
                    'study_center_code' => $studyCenterCode,
                    'enrollment_no' => $resultBasket['olroll'],
                    'student_name' => $resultBasket['name'],
                    'father_name' => $resultBasket['fname'],
                    'mother_name' => $resultBasket['mname'],
                    'guardian_name' => $resultBasket['gname'],
                    'date_of_birth' => $resultBasket['bdate'],
                    'final_result' => empty($finalResult) ? Result::RESULT_FAILED : $finalResult,
                    'exam_year' => (int) $examYear,
                    'exam_month' => $resultExamMonth,
                    'penalty_tag' => $resultBasket['oltag'],
                    'is_improvement' => $resultBasket['olind']
                ];
                
                //Check Enrollment number is exist or not
                $resultModel = Result::findByEnrollment($resultBasket['olroll'], ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
                if (!empty($resultModel)) {
                    $resultModel->delete();
                }

                //Pick Record & insert into result table
                $model = new Result;
                $model->mediaId = $resultStats['media_id'];
                if ($model->load(['Result' => $loadData]) && $model->validate() && $model->save()) {

                    // Update Result subjects
                    $this->captureResultSubject($model->id, $resultBasket);

                    //update flag on student Table
                    $this->updateStudentResult($model->enrollment_no, $model->final_result);
                }
                else {
                    throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
                }
                $transaction->commit();
                $this->updateProcessedResult($resultId);
                //ResultBasket::deleteAll("id=:id", [':id' => $resultId]);
            }
            catch (\Exception $ex) {
                $transaction->rollBack();
                $this->updateRetryFailedResult($resultId, $ex->getMessage());
            }
        }
        
        if (!empty($resultStatsArr)) {
            $statsData = array_filter($resultStatsArr);
            foreach ($statsData As $statsId) {
                // Result Stats Counter Updation
                $failedRecord = ResultBasket::findByResultStatsId($statsId, [
                            'failedRecord' => TRUE,
                            'countOnly' => TRUE
                ]);

                $retryRecord = ResultBasket::findByResultStatsId($statsId, [
                            'retryRecord' => TRUE,
                            'countOnly' => TRUE
                ]);

                $totalFailed = $failedRecord + $retryRecord;
                ResultStats::updateAll([
                    'success' => new \yii\db\Expression("total-$totalFailed"),
                    'failed' => $totalFailed,
                    'processed' => new \yii\db\Expression("success+$totalFailed"),
                ], 'id=:id', [':id' => $resultStatsId]);
            }
        }

        return true;
    }

//    public function processResultUpdateData($resultData = [])
//    {
//        $regionals = \common\models\Regional::getRegionalCenterDropdown();
//        $regionalCodeList = array_keys($regionals);
//
//        $studyCenters = \common\models\StudyCenter::getStudyCenterDropdown();
//        $studyCenterCodeList = array_keys($studyCenters);
//
//        $examCenters = \common\models\ExamCenter::getExamCenterDropdown();
//        $examCenterCodeList = array_keys($examCenters);
//
//        $mappingPublicExamMonthList = self::publicExamMonthCodeList();
//        $mappingOnDemandMonthList = self::onDemandExamMonthCodeList();
//        $finalResultMappingConst = Result::getFinalResultMapping();
//
//        foreach ($resultData as $resultId) {
//
//            $transaction = \Yii::$app->db->beginTransaction();
//            try {
//
//                $resultBasket = ResultBasket::findById($resultId);
//                if (empty($resultBasket)) {
//                    throw new \components\exceptions\AppException('Record not found.');
//                }
//
//                $studyCenterCode = NULL;
//                if (ArrayHelper::isIn($resultBasket['aino'], $studyCenterCodeList)) {
//                    $studyCenterCode = $resultBasket['aino'];
//                }
//
//                $examCenterCode = NULL;
//                if (ArrayHelper::isIn($resultBasket['olcent'], $examCenterCodeList)) {
//                    $examCenterCode = $resultBasket['olcent'];
//                }
//
//                if (empty($resultBasket['region'])) {
//                    throw new \components\exceptions\AppException('Region cannot be empty.');
//                }
//
//                $regionalCode = null;
//                if (!empty($resultBasket['region'])) {
//                    $regional = substr($resultBasket['region'], 3);
//                    $regionalCode = '1' . $regional;
//
//                    if (!ArrayHelper::isIn($regionalCode, $regionalCodeList)) {
//                        throw new \components\exceptions\AppException("Regional center($regionalCode) not found.");
//                    }
//                }
//
//                $examYear = $examMonth = $academicYearCode = null;
//                if (!empty($resultBasket['ex_yr'])) {
//
//                    $examYear = NULL;
//                    if (strpos($resultBasket['ex_yr'], '-') !== FALSE) {
//                        $examYearArr = explode('-', trim($resultBasket['ex_yr']));
//                        $examMonth = trim($examYearArr[0]);
//                        $examYear = trim($examYearArr[1]);
//                    }
//                    else {
//                        $examYearArr = explode(' ', trim($resultBasket['ex_yr']));
//                        $examMonth = trim($examYearArr[0]);
//                        $examYear = trim($examYearArr[1]);
//                    }
//
//                    if (!empty($examYear)) {
//                        $mappingStartYr = $examYear;
//                        $mappingEndYr = ($examYear + 1);
//
//                        $academicYear = \common\models\AcademicYear::find()
//                                ->where("from_date LIKE '%-$mappingStartYr'")
//                                ->andWhere("to_date LIKE '%-$mappingEndYr'")
//                                ->asArray()
//                                ->one();
//                        if (!empty($academicYear)) {
//                            $academicYearCode = $academicYear['code'];
//                        }
//                    }
//                }
//
//                if (empty($examYear)) {
//                    throw new \components\exceptions\AppException("Exam Year cannot be empty.");
//                }
//
//                if (empty($examMonth)) {
//                    throw new \components\exceptions\AppException("Exam Month cannot be empty.");
//                }
//
//                if (empty($academicYear)) {
//                    throw new \components\exceptions\AppException("Academic Year cannot be empty.");
//                }
//
//                //Exam months
//                $mappingExamMonth = strtoupper(trim($examMonth)) . '-' . $examYear;
//
//                $resultExamMonth = null;
//                if ($resultBasket['exam_type'] == ResultStats::EXAM_TYPE_PUBLIC) {
//                    $resultExamMonth = isset($mappingPublicExamMonthList[$mappingExamMonth]) ? (int) $mappingPublicExamMonthList[$mappingExamMonth] : null;
//                }
//                else {
//                    if (!empty($resultBasket['ode_month'])) {
//                        $odeMonth = preg_replace('/\\s/', '', trim($resultBasket['ode_month']));
//                        $resultExamMonth = isset($mappingOnDemandMonthList[$odeMonth]) ? $mappingOnDemandMonthList[$odeMonth] : null;
//                    }
//                }
//
//                $finalResult = null;
//                if (!empty($resultBasket['oltres']) && !empty($finalResultMappingConst)) {
//                    foreach ($finalResultMappingConst as $mapping) {
//                        if (trim(strtolower($resultBasket['oltres'])) == trim(strtolower($mapping['name']))) {
//                            $finalResult = Result::mappListTypeResult($mapping['type']);
//                            break;
//                        }
//                    }
//                }
//
//                $loadData = [
//                    //'type' => $resultBasket['exam_type'],
//                    'regional_code' => $regionalCode,
//                    'exam_center_code' => $examCenterCode,
//                    'study_center_code' => $studyCenterCode,
//                    'student_name' => $resultBasket['name'],
//                    'father_name' => $resultBasket['fname'],
//                    'mother_name' => $resultBasket['mname'],
//                    'guardian_name' => $resultBasket['gname'],
//                    'date_of_birth' => $resultBasket['bdate'],
//                    'final_result' => empty($finalResult) ? Result::RESULT_FAILED : $finalResult,
//                    'penalty_tag' => $resultBasket['oltag'],
//                    'is_improvement' => $resultBasket['olind']
//                ];
//
//                //Pick Record & insert into result table
//                $model = Result::findByEnrollment($resultBasket['olroll'], [
//                    'academicYearCode' => $academicYearCode,
//                    'examYear' => $examYear,
//                    'examMonth' => $resultExamMonth,
//                    'resultFormat' => caching\ModelCache::RETURN_TYPE_OBJECT, 
//                ]);
//                if($model === null) {
//                    throw new \components\exceptions\AppException("Enrollment - ".$resultBasket['olroll']." result doesn't exist or deleted.");
//                }
//                
//                if ($model->load(['Result' => $loadData]) && $model->validate() && $model->save()) {
//                    
//                    // Update Result subjects
//                    $this->captureResultSubject($model->id, $resultBasket, TRUE);
//
//                    //update flag on student Table
//                    $this->updateStudentResult($model->enrollment_no, $model->final_result);
//                }
//                else {
//                    throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
//                }
//                $transaction->commit();
//
//                ResultBasket::deleteAll("id=:id", [':id' => $resultId]);
//            }
//            catch (\Exception $ex) {
//                $transaction->rollBack();
//                print_r($ex->getMessage());
//                die;
//                $this->updateRetryFailedResult($resultId, $ex->getMessage());
//            }
//        }
//
//        return true;
//    }

    public function captureResultSubject($resultId, $resultBasket, $update = false)
    {
        if ($update) {
            ResultSubject::deleteAll('result_id = :resultId', [':resultId' => $resultId]);
        }

        $passResultFlag = ResultSubject::getResultPassFlags();
        $absentResultFlag = ResultSubject::getResultAbsentFlags();
        $failResultFlag = ResultSubject::getResultFailFlags();
        $prevAttempt = ResultSubject::getResultPrevAttemptExamFlags();
        for ($i = 1; $i <= 7; $i++) {
            try {

                $column = "olsub$i";
                $columnData = $resultBasket[$column];
                if (empty($columnData)) {
                    continue;
                }

                //validate subject code exist in system or nor
                $subject = \common\models\Subject::findByCode($columnData);
                if (empty($subject)) {
                    continue;
                }

                $model = ResultSubject::findBySubjectCode($columnData, [
                            'resultId' => $resultId
                ]);
                if ($model === null) {
                    $model = new ResultSubject;
                    $model->isNewRecord = true;
                    $model->result_id = $resultId;
                }

                $model->subject_code = (int) $columnData;
                $model->theory_marks = (int) $resultBasket["olmr1$i"];
                $model->tma_marks = (int) $resultBasket["olmr2$i"];
                $model->practical_marks = (int) $resultBasket["olmr3$i"];
                $model->total_marks = (int) $resultBasket["oltot$i"];

                $flag = strtoupper(trim($resultBasket["olres$i"]));
                if (ArrayHelper::isIn($flag, $passResultFlag)) {
                    $model->is_result = ResultSubject::PASS;
                }
                else if (ArrayHelper::isIn($flag, $absentResultFlag)) {
                    $model->is_result = ResultSubject::ABSENT;
                }
                else if (ArrayHelper::isIn($flag, $failResultFlag)) {
                    $model->is_result = ResultSubject::FAIL;
                }

                $isSubExamAttempt = 1;
                if (!empty($resultBasket["olach$i"]) && ArrayHelper::isIn($resultBasket["olach$i"], $prevAttempt)) {
                    $isSubExamAttempt = 0;
                }

                $model->is_sub_exam_attempt = $isSubExamAttempt;
                if (!$model->save(true)) {
                    throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
                }
            }
            catch (\Exception $ex) {
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
    }

    public function updateProcessedResult($id)
    {
        self::updateAll(['is_processed' => self::IS_PROCESSED], 'id=:id', [':id' => $id]);
    }

    public function updateFailedResult($id, $message = NULL)
    {
        self::updateAll([
            'is_processed' => self::IS_PROCESSED_FAILED,
            'pros_error' => $message], 'id=:id', [':id' => $id]);
    }

    public function updateRetryFailedResult($id, $message = NULL)
    {
        self::updateAll([
            'is_processed' => self::RETRY_IS_PROCESSED_FAILED,
            'pros_error' => $message], 'id=:id', [':id' => $id]);
    }

    public function updateStudentResult($enrollment, $result)
    {
        $student = Student::findByEnrollment($enrollment);
        if ($student !== null) {
            Student::updateAll(['is_result' => $result], 'id=:id', [':id' => $student['id']]);
        }
    }

    public static function publicExamMonthCodeList($value = null)
    {
        $currentYear = date('Y');
        $nextYear = date("Y", strtotime("+1 year"));

        $years = [$currentYear, $nextYear];
        for ($i = 1; $i <= 19; $i++) {
            $years[] = date("Y", strtotime("-$i year"));
        }

        $list = [];
        foreach ($years as $year) {
            $list["APR-{$year}"] = 104;
            $list["APRIL-{$year}"] = 104;
            $list["MAY-{$year}"] = 104;
            $list["OCTOBER-{$year}"] = 110;
            $list["OCT-{$year}"] = 110;
            $list["NOVEMBER-{$year}"] = 110;
            $list["NOV-{$year}"] = 110;
        }
        
        if(!empty($value)) {
            return (ArrayHelper::isIn($value, $list)) ? array_search($value, $list) : null;
        }
        
        return $list;
    }

    public static function onDemandExamMonthCodeList($value = null)
    {
        $currentYear = date('y');

        $years = [$currentYear];
        for ($i = 1; $i <= 19; $i++) {
            $years[] = date("y", strtotime("-$i year"));
        }

        //$prevYear = date("y", strtotime("-1 year"));
        $nextYear = date("y", strtotime("+1 year"));

        $list = [];
        $years[] = $nextYear;
        foreach ($years as $year) {

            $list["JAN-{$year}A"] = 101;
            $list["JAN-{$year}B"] = 201;
            $list["FEB-{$year}A"] = 201;
            $list["FEB-{$year}B"] = 202;
            $list["MAR-{$year}A"] = 103;
            $list["MAR-{$year}B"] = 203;
            $list["JUL-{$year}A"] = 107;
            $list["JUL-{$year}B"] = 207;
            $list["AUG-{$year}A"] = 108;
            $list["AUG-{$year}B"] = 208;
            $list["SEP-{$year}A"] = 109;
            $list["SEP-{$year}B"] = 209;
            $list["DEC-{$year}A"] = 112;
            $list["DEC-{$year}B"] = 212;
        }
        
        if(!empty($value)) {
            return (ArrayHelper::isIn($value, $list)) ? array_search($value, $list) : null;
        }

        return $list;
    }

    public static function getMonthList()
    {
        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[strtoupper(date("F", strtotime(date('Y-m-01') . " -$i months")))] = date("m", strtotime(date('Y-m-01') . " -$i months"));
        }
        return $months;
    }

}
