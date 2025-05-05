<?php

namespace result\models;

use Yii;
use yii\helpers\ArrayHelper;
use common\models\base\ResultBasket as BaseResultBasket;
use common\models\ListType;
use common\models\Student;
use Exception;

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
        try {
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
            $cdnPath = Yii::$app->amazons3->getDownloadMediaUrl($media['cdn_path'], $media['filename']);
            \components\Helper::DownloadRemoteFile($cdnPath, $imgAbsoluteLocalPath);

            $table = new \common\components\xbase\Table($imgAbsoluteLocalPath);
            $columns = [];
            $resultBasketColumns = array_keys($this->attributes);
            $tableColumns = $table->getColumns();
            foreach (array_keys($tableColumns) as $column) {
                $columns[] = strtolower($column);
            }
            $i = 0;
            $list = [];
            // delete all records from ResultBasket table
            ResultBasket::deleteAll();
            while ($record = $table->nextRecord()) {

                //build prebuid array
                foreach ($resultBasketColumns as $cols) {
                    $list[$i][$cols] = NULL;
                }

                $list[$i]['result_stats_id'] = $resultStatsId;
                foreach ($columns as $column) {
                    $columUpperCase = trim(strtoupper($column));
                    //Avoid extra column in uploaded file
                    if (\yii\helpers\ArrayHelper::isIn($columUpperCase, $resultBasketColumns)) {
                        // $list[$i][$column] = (string) $record->{strtolower($column)};
                        $list[$i][$columUpperCase] = (string) $record->{strtolower($column)};
                    }
                }
                $i++;
            }
            // print_r($list[0]); die;

            $records = array_chunk($list, 100);
            // print_r($records);die;
            if (count($records) > 0) {
                $transaction = \Yii::$app->db->beginTransaction();
                foreach ($records as $record) {
                    try {
                        Yii::$app->db->createCommand()->batchInsert(self::tableName(), $resultBasketColumns, $record)->execute();
                    }
                    catch (\Exception $ex) {
                        // echo $ex->getMessage();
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
        } catch (Exception $e) {
            echo $e->getMessage();
        }
        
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
                // print_r($resultBasket);die;
                if (empty($resultBasket)) {
                    throw new \components\exceptions\AppException('Record not found.');
                }
                
                $resultStats = ResultStats::findById($resultBasket['result_stats_id']);
                if (empty($resultStats)) {
                    throw new \components\exceptions\AppException('Result stats record not found.');
                }
                
                $resultStatsArr[] = $resultStats['id'];
                
                $studyCenterCode = NULL;
                if (ArrayHelper::isIn($resultBasket['OLAI_N'], $studyCenterCodeList)) {
                    $studyCenterCode = $resultBasket['OLAI_N'];
                }
                
                $examCenterCode = NULL;
                if (ArrayHelper::isIn($resultBasket['OLCENT'], $examCenterCodeList)) {
                    $examCenterCode = $resultBasket['OLCENT'];
                }

                if (empty($resultBasket['REGION'])) {
                    throw new \components\exceptions\AppException('Region cannot be empty.');
                }

                $regionalCode = null;
                if (!empty($resultBasket['REGION'])) {
                    $regional = substr($resultBasket['REGION'], -2);
                    $regionalCode = '1' . $regional;

                    if (!ArrayHelper::isIn($regionalCode, $regionalCodeList)) {
                        throw new \components\exceptions\AppException("Regional center($regionalCode) not found.");
                    }
                }

                $examYear = $examMonth = $academicYearCode = null;
                if (!empty($resultBasket['EX_YR'])) {

                    $examYear = NULL;
                    if (strpos($resultBasket['EX_YR'], '-') !== FALSE) {
                        $examYearArr = explode('-', trim($resultBasket['EX_YR']));
                        $examMonth = trim($examYearArr[0]);
                        $examYear = trim($examYearArr[1]);
                    }
                    else {
                        $examYearArr = explode(' ', trim($resultBasket['EX_YR']));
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

                if ($examYear < 2000) {
                    throw new \components\exceptions\AppException("Exam Year is invalid.");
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
                if (!empty($resultBasket['ODE_MONTH'])) {
                    $odeMonth = preg_replace('/\\s/', '', trim($resultBasket['ODE_MONTH']));
                    $resultExamMonth = isset($mappingOnDemandMonthList[$odeMonth]) ? $mappingOnDemandMonthList[$odeMonth] : null;
                    if (empty($resultExamMonth)) {
                        throw new \components\exceptions\AppException("Invalid ODE_MONTH: " . $resultBasket['ODE_MONTH']);
                    }
                }
                else {
                    $resultExamMonth = isset($mappingPublicExamMonthList[$mappingExamMonth]) ? (int) $mappingPublicExamMonthList[$mappingExamMonth] : null;
                }

                if ($resultExamMonth != $resultStats['exam_block']) {
                    throw new \components\exceptions\AppException("Invalid result exam month");
                }

                $finalResult = null;
                if (!empty($resultBasket['OLTRES']) && !empty($finalResultMappingConst)) {
                    foreach ($finalResultMappingConst as $mapping) {
                        if (trim(strtolower($resultBasket['OLTRES'])) == trim(strtolower($mapping['name']))) {
                            $finalResult = Result::mappListTypeResult($mapping['type']);
                            break;
                        }
                    }
                }

                // echo '<pre>'; print_r($resultBasket); die;
                $bdate = \DateTime::createFromFormat('d/m/Y', $resultBasket['BDATE']);

                $loadData = [
                    'type' => $resultStats['result_type'],
                    'academic_year_code' => $academicYearCode,
                    'regional_code' => $regionalCode,
                    'exam_center_code' => $examCenterCode,
                    'study_center_code' => $studyCenterCode,
                    'enrollment_no' => $resultBasket['OLROLL'],
                    'student_name' => $resultBasket['NAME'],
                    'father_name' => $resultBasket['FNAME'],
                    'mother_name' => $resultBasket['MNAME'],
                    // 'guardian_name' => $resultBasket['gname'],
                    'date_of_birth' => ($bdate)?$bdate->format('Y-m-d'):'',
                    'final_result' => empty($finalResult) ? Result::RESULT_FAILED : $finalResult,
                    'exam_year' => (int) $examYear,
                    // 'exam_month' => $resultExamMonth,
                    'exam_month' => $resultStats['exam_block'],
                    'penalty_tag' => $resultBasket['OLTAG'],
                    'is_improvement' => $resultBasket['OLIND'],
                    'result_date' => $resultStats['result_date']
                ];
                
                //Check Enrollment number is exist or not
                $resultModel = Result::findByEnrollment($resultBasket['OLROLL'], ['resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);
                if (!empty($resultModel)) {
                    ResultSubject::deleteAll("result_id=:result_id", [':result_id' => $resultModel->id]);
                    $resultModel->delete();
                }

                //Pick Record & insert into result table
                $model = new Result;
                $model->mediaId = $resultStats['media_id'];
                if ($model->load(['Result' => $loadData]) && $model->validate() && $model->save()) {
                    // Update Result subjects
                    $this->captureResultSubject($model, $resultBasket);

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
                        ], 'id=:id', [':id' => $statsId]);
            }
        }

        return true;
    }

    public function captureResultSubject($resultModel, $resultBasket, $update = false)
    {
        if ($update) {
            ResultSubject::deleteAll('result_id = :resultId', [':resultId' => $resultModel->id]);
        }

        $passResultFlag = ResultSubject::getResultPassFlags();
        $absentResultFlag = ResultSubject::getResultAbsentFlags();
        $failResultFlag = ResultSubject::getResultFailFlags();
        $prevAttempt = ResultSubject::getResultPrevAttemptExamFlags();
        for ($i = 1; $i <= 7; $i++) {
            try {

                $column = "OLSUB$i";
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
                        'resultId' => $resultModel->id,
                        'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT
                ]);
                if ($model === null) {
                    $model = new ResultSubject;
                    $model->isNewRecord = true;
                    $model->result_id = $resultModel->id;
                }

                $model->subject_code = (int) $columnData;
                $model->theory_marks = (int) $resultBasket["TH$i"];
                $model->tma_marks = (int) $resultBasket["TMA$i"];
                $model->practical_marks = (int) $resultBasket["PR$i"];
                $model->total_marks = (int) $resultBasket["OLTOT$i"];

                $flag = strtoupper(trim($resultBasket["OLRES$i"]));
                $result_category = null;
                $result_type = null;
                if (ArrayHelper::isIn($flag, $passResultFlag)) {
                    $result_category = ResultSubject::PASS;
                    $result_type = ListType::RESULT_SUBJECT_PASS;
                }
                else if (ArrayHelper::isIn($flag, $absentResultFlag)) {
                    $result_category = ResultSubject::ABSENT;
                    $result_type = ListType::RESULT_SUBJECT_ABSENT;
                }
                else if (ArrayHelper::isIn($flag, $failResultFlag)) {
                    $result_category = ResultSubject::FAIL;
                    $result_type = ListType::RESULT_SUBJECT_FAIL;
                }

                $listTypeId = ListType::getListTypeIdByName($flag, ['type' => $result_type]);

                $model->is_result = $listTypeId;
                $model->result_val = $flag;

                $isSubExamAttempt = 1;
                // if (isset($resultBasket["olach$i"]) && !empty($resultBasket["olach$i"]) && ArrayHelper::isIn($resultBasket["olach$i"], $prevAttempt)) {
                //     $isSubExamAttempt = 0;
                // }
                // check if it is 1 or null in exam_on_demand table
                // if TH 1 to 7 is AB then is_sub_exam_attempt should be 0

                $resp = $this->updateStudentSubjectResult($resultModel, $model->subject_code, $result_category);
                if ($resultModel->type == Result::RESULT_TYPE_ONDEMAND) {
                    
                }

                $model->is_sub_exam_attempt = $isSubExamAttempt;
                if (!$model->save(true)) {
                    throw new \components\exceptions\AppException(\components\Helper::convertModelErrorsToString($model->errors));
                }
                
                // $this->updateStudentSubjectResult($resultModel, $model->subject_code, $result_category);
            
            }
            catch (\Exception $ex) {
                throw new \components\exceptions\AppException($ex->getMessage());
            }
        }
    }

    public function updateProcessedResult($id)
    {
        self::updateAll(['is_processed' => self::IS_PROCESSED, 'pros_error' => ''], 'id=:id', [':id' => $id]);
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
        $student = \common\models\Student::findByEnrollment($enrollment);
        if ($student !== null) {
            $finalResult = $result == Result::RESULT_PASS ? Student::IS_RESULT_PASS : Student::IS_RESULT_FAIL;
            \common\models\Student::updateAll(['is_result' => $finalResult], 'id=:id', [':id' => $student['id']]);
        }
    }

    public function updateStudentSubjectResult($resultModel, $subjectCode, $result)
    {
        if (empty($resultModel) || empty($subjectCode)) {
            return false;
        }
        $student = \common\models\Student::findByEnrollment($resultModel->enrollment_no);
        if (!$student) {
            return false;
        }
        $studentSubject = \common\models\StudentSubject::findByStudentId($student['id'], ['subjectCode' => $subjectCode]);
        if ($studentSubject !== null) {
            \common\models\StudentSubject::updateAll(['result' => $result], 'id=:id', [':id' => $studentSubject['id']]);
        }

        if ($resultModel->type == Result::RESULT_TYPE_PUBLIC) {
            $blockCode = \common\models\Block::BLOCK_1CODE;
            if ($resultModel->exam_month == \common\models\Block::EXAM_BLOCK_1CODE) {
                $blockCode = \common\models\Block::BLOCK_1CODE;
            } elseif ($resultModel->exam_month == \common\models\Block::EXAM_BLOCK_2CODE) {
                $blockCode = \common\models\Block::BLOCK_2CODE;
            }
            
            $studentExamSubject = \common\models\StudentExamSubject::findByStudentId($student['id'], ['subjectCode' => $subjectCode, 'academicYearCode' => $resultModel->exam_year, 'blockCode' => $blockCode, 'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);

            if ($studentExamSubject) {
                $studentExamSubject->is_appear = 1;
                $studentExamSubject->save();
            }

            return $studentExamSubject;

        } elseif ($resultModel->type == Result::RESULT_TYPE_ONDEMAND) {
            if ($resultModel->exam_month == \common\models\Block::EXAM_BLOCK_1CODE) {
                $blockCode = \common\models\Block::BLOCK_1CODE;
            } elseif ($resultModel->exam_month == \common\models\Block::EXAM_BLOCK_2CODE) {
                $blockCode = \common\models\Block::BLOCK_2CODE;
            }
            list($confirmFromDate, $confirmToDate) = self::getOnDemandDateRange($resultModel->exam_year, $resultModel->exam_month);
            
            // attendance column should be 1 or null
            $examOnDemand = \common\models\ExamOnDemand::findByStudentId($student['id'], ['subjectCode' => $subjectCode, 'academicYearCode' => $resultModel->exam_year, 'confirmFromDate' => $confirmFromDate, 'confirmToDate' => $confirmToDate, 'resultFormat' => \common\models\caching\ModelCache::RETURN_TYPE_OBJECT]);

            if ($examOnDemand) {
                $examOnDemand->is_appear = 1;
                $examOnDemand->save();
            }

            return $examOnDemand;
            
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
            $list["FEB-{$year}A"] = 102;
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

    public static function getOnDemandDateRange($examYear, $examMonth) {
        $startDate = $examYear;
        $endDate = $examYear;
        switch($examMonth) {
            case 101:
                $startDate .= '-01-01';
                $endDate .= '-01-15';
                break;
            case 201:
                $startDate .= '-01-16';
                $endDate .= '-01-31';
                break;
            case 102:
                $startDate .= '-02-01';
                $endDate .= '-02-15';
                break;
            case 202:
                $startDate .= '-02-16';
                $endDate .= '-02-29';
                break;
            case 103:
                $startDate .= '-03-01';
                $endDate .= '-03-15';
                break;
            case 203:
                $startDate .= '-03-16';
                $endDate .= '-03-31';
                break;
            case 106:
                $startDate .= '-06-01';
                $endDate .= '-06-15';
                break;
            case 206:
                $startDate .= '-06-16';
                $endDate .= '-06-30';
                break;
            case 107:
                $startDate .= '-07-01';
                $endDate .= '-07-15';
                break;
            case 207:
                $startDate .= '-07-16';
                $endDate .= '-07-31';
                break;
            case 108:
                $startDate .= '-08-01';
                $endDate .= '-08-15';
                break;
            case 208:
                $startDate .= '-08-16';
                $endDate .= '-08-31';
                break;
            case 109:
                $startDate .= '-09-01';
                $endDate .= '-09-15';
                break;
            case 209:
                $startDate .= '-09-16';
                $endDate .= '-09-30';
                break;
            case 112:
                $startDate .= '-12-01';
                $endDate .= '-12-15';
                break;
            case 212:
                $startDate .= '-12-16';
                $endDate .= '-12-31';
                break;
            default:
                $startDate = '';
                $endDate = '';
        }
        return [$startDate, $endDate];
    }

}
