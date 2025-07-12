<?php

namespace result\models;

use \common\models\base\LogPlaResultApi as BaseLogPlaResultApi;
use common\models\caching\ModelCache;
use components\UllasApi;
use Exception;

/**
 * Class LogPlaResultApi
 * 
 * This class extends the base LogPlaResultApi and provides additional helper methods 
 * for querying and processing PLA result logs with business logic for approvals and rejections.
 * 
 * @author Jasbeer Singh<jasbeer@inspheresolutions.in>
 */
class LogPlaResultApi extends BaseLogPlaResultApi
{
    // Status Constants
    const STATUS_PENDING = 0;
    const STATUS_VERIFIED = 1;
    const STATUS_REJECTED = 2;
    const STATUS_APPROVED = 5;

    // Rejection Reason Constants
    const REJECT_DISCREPENCY_TOTAL_MARKS = 1;
    const REJECT_DISCREPENCY_LEARNER_ID_MISMATCH = 2;
    const REJECT_DISCREPENCY_EXAM_DATE_NOT_MATCH = 3;
    const REJECT_DISCREPENCY_OTHER = 4;

    // Result Status Constants
    const STATUS_RESULT_PASSED = 'P';
    const STATUS_RESULT_FAILED = 'F';
    const STATUS_RESULT_IMPROMVEMENT = 'I';

    // Result Gender Constants
    const GENDER_MALE = 'm';
    const GENDER_FEMALE = 'f';
    const GENDER_TRANSGENDER = 't';

    // Process status constants
    const IS_NOT_PROCESS = 0;
    const IS_PROCESSED = 1;
    const IS_READY_TO_PROCESS = 2;
    const IS_PROCESSED_FAILED = -1;
    const IS_PROCESSED_RECHECK = 3;

    /** @var string|null Error message for failed scheduler job execution. */
    public $schedulerJobError;

    /**
     * Finds records by various parameters using ActiveQuery with optional caching.
     *
     * @param array $params Key-value pairs for filtering records.
     * @return array|object|null Result of the query, possibly from cache.
     */
    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        // Select specific columns or default to all
        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName.'.*');
        }

        // Dynamically add where clauses based on parameters
        if (isset($params['id'])) {
            if (is_array($params['id'])) {
                $modelAQ->andWhere(['IN', $tableName . '.id', $params['id']]);
            } else {
                $modelAQ->andWhere($tableName.'.id =:id', [':id' => $params['id']]);
            }
        }

        // Additional filters
        if (isset($params['nicResultId'])) {
            $modelAQ->andWhere($tableName.'.nic_result_id =:nicResultId', [':nicResultId' => $params['nicResultId']]);
        }

        if (isset($params['learnerId'])) {
            $modelAQ->andWhere($tableName.'.learner_id =:learnerId', [':learnerId' => $params['learnerId']]);
        }

        if (isset($params['mobileNo'])) {
            $modelAQ->andWhere($tableName.'.mobile =:mobileNo', [':mobileNo' => $params['mobileNo']]);
        }

        if (isset($params['examYear'])) {
            $modelAQ->andWhere($tableName.'.exam_year =:examYear', [':examYear' => $params['examYear']]);
        }

        if (isset($params['examMonth'])) {
            $modelAQ->andWhere($tableName.'.exam_month =:examMonth', [':examMonth' => $params['examMonth']]);
        }

        if (isset($params['examDate'])) {
            $modelAQ->andWhere($tableName.'.exam_date =:examDate', [':examDate' => $params['examDate']]);
        }

        if (isset($params['state'])) {
            $modelAQ->andWhere($tableName.'.state =:state', [':state' => $params['state']]);
        }

        if (isset($params['statusValue'])) {
            $modelAQ->andWhere($tableName.'.status =:statusValue', [':statusValue' => $params['statusValue']]);
        }

        if (isset($params['district'])) {
            $modelAQ->andWhere($tableName.'.district =:district', [':district' => $params['district']]);
        }

        if (isset($params['statusNotIn'])) {
            $modelAQ->andWhere(['NOT IN', $tableName . '.status', $params['statusNotIn']]);
        }

        if (isset($params['statusIn'])) {
            $modelAQ->andWhere(['IN', $tableName . '.status', $params['statusIn']]);
        }

        if (isset($params['mhtNoIn'])) {
            $modelAQ->andWhere(['IN', $tableName . '.mhtno', $params['mhtNoIn']]);
        }

        if (isset($params['likeMhtNo'])) {
            $modelAQ->andWhere(['LIKE', $tableName . '.mhtno', $params['likeMhtNo']]);
        }

        if (isset($params['isProcessed'])) {
            $modelAQ->andWhere($tableName . '.is_processed =:isProcessed', [':isProcessed' => $params['isProcessed']]);
        }

        // Debug: print the final SQL query
        // echo $modelAQ->createCommand()->getRawSql();

        // Use ModelCache for performance
        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    // === Various shortcut methods to fetch records by specific keys ===

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByMasterName($masterName, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['masterName' => $masterName], $params));
    }

    public static function findByNicResultId($nicResultId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['nicResultId' => $nicResultId], $params));
    }

    public static function findByLearnerId($learnerId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['learnerId' => $learnerId], $params));
    }

    public static function findByMobileNo($mobileNo, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['mobileNo' => $mobileNo], $params));
    }

    public static function findByExamYear($examYear, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['examYear' => $examYear], $params));
    }

    /**
     * Returns a list of available status values and their titles.
     *
     * @return array Status code to title mapping.
     */
    public static function getLogResultPlaStatusArr() 
    {
        return [
            self::STATUS_PENDING => 'Pending',
            // self::STATUS_VERIFIED => 'Verified',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_APPROVED => 'Approved',
        ];
    }

    /**
     * Returns the display title for a specific status code.
     *
     * @param int|bool $status Status code.
     * @return string Human-readable title.
     */
    public static function getLogResultPlaStatusTitle($status = false) 
    {
        $statusArr = self::getLogResultPlaStatusArr();
        return $statusArr[$status] ?? '';
    }

    /**
     * Returns rejection reasons with corresponding descriptions.
     *
     * @return array Reason code to description mapping.
     */
    public static function getLogResultPlaRejectReasonArr() 
    {
        return [
            self::REJECT_DISCREPENCY_TOTAL_MARKS => 'The total marks are incorrect.',
            self::REJECT_DISCREPENCY_LEARNER_ID_MISMATCH => 'The learner ID is mismatched.',
            self::REJECT_DISCREPENCY_EXAM_DATE_NOT_MATCH => 'Exam date does not match the record.',
            self::REJECT_DISCREPENCY_OTHER => 'Any other reason'
        ];
    }

    /**
     * Returns the message for a specific rejection reason code.
     *
     * @param int|bool $reason Reason code.
     * @return string Description message.
     */
    public static function getLogResultPlaRejectReason($reason = false) 
    {
        $reasonArr = self::getLogResultPlaRejectReasonArr();
        return $reasonArr[$reason] ?? '';
    }

    /**
     * Generates a new MHT number based on state, year, and month for a result model.
     *
     * @param object $resultModel The result model instance.
     * @return string The generated MHT number.
     * @throws Exception If generation fails.
     */
    public static function generateMhtNo($resultModel) 
    {
        $queryParams = [
            'state' => $resultModel->state,
            'examYear' => $resultModel->exam_year,
            'examMonth' => $resultModel->exam_month
        ];

        $buildStr = str_pad($resultModel->state, 2, '0', STR_PAD_LEFT) . $resultModel->exam_year % 100 . str_pad($resultModel->exam_month, 2, '0', STR_PAD_LEFT);
        $queryParams['likeMhtNo'] = $buildStr;
        $queryParams['selectCols'] = [
            new \yii\db\Expression("CONCAT('$buildStr', LPAD(IFNULL(SUBSTRING(MAX(mhtno), 7, 6), 0) + 1, 6, '0')) AS newMhtNo"),
        ];
        
        $resultData = self::findByParams($queryParams);
        if (empty($resultData) || empty($resultData['newMhtNo'])) {
            throw new Exception('Not able generate MHTNO');
        }

        // echo $resultData['newMhtNo'] . '<br>';

        $resultModel->mhtno = $resultData['newMhtNo'];
        $resultModel->save(true, ['mhtno']);
        // echo 'updated ' . $resultModel->mhtno. '<br>';

        return $resultData['newMhtNo'];
    }

    /**
     * Returns a simple mapping of months.
     *
     * @return array Month number to itself.
     */
    public static function getMonthArr() 
    {
        return [
            '01' => '01',
            '02' => '02',
            '03' => '03',
            '04' => '04',
            '05' => '05',
            '06' => '06',
            '07' => '07',
            '08' => '08',
            '09' => '09',
            '10' => '10',
            '11' => '11',
            '12' => '12'
        ];
    }

    /**
     * Returns a simple mapping of months.
     *
     * @return array Month number to itself.
     */
    public static function getMonthNameArr($month = null) 
    {
        $months = [
            '01' => 'January',
            '02' => 'February',
            '03' => 'March',
            '04' => 'April',
            '05' => 'May',
            '06' => 'June',
            '07' => 'July',
            '08' => 'August',
            '09' => 'September',
            '10' => 'October',
            '11' => 'November',
            '12' => 'December'
        ];

        if ($month) {
            return $months[$month];
        }

        return $months;
    }

    public static function getGenderArr($gender = '') 
    {
        $genderArr = [
            self::GENDER_MALE => 'Male',
            self::GENDER_FEMALE => 'Female',
            self::GENDER_TRANSGENDER => 'TRANSGENDER'
        ];

        if ($gender) {
            if (isset($genderArr[$gender])) {
                return $genderArr[$gender];
            }
            return '';
        }

        return $genderArr;
    }

    /**
     * Processes pending PLA result records and updates their status via external API.
     *
     * @param array $resultData Parameters for filtering and processing results.
     * @return bool True on success, false on failure.
     */
    public function processLogPlaResultApiScheduler($resultData = []) 
    {
        ini_set('memory_limit', '-1');
        set_time_limit(0);
        try {
            if (!is_array($resultData) || !isset($resultData['examYear']) ||  !isset($resultData['examMonth']) || !isset($resultData['examDate']) || !isset($resultData['state']) || !isset($resultData['district']) || !isset($resultData['status']) || !isset($resultData['message'])) {
                throw new Exception('Invalid data for result api update');
            }

            $status = $resultData['status'];
            $message = $resultData['message'];
            $limit = 100;
            $offset = 0;

            do {
                // Fetch a batch of pending records
                $models = self::findByParams([
                    'examYear' => $resultData['examYear'],
                    'examMonth' => str_pad($resultData['examMonth'], 2, '0', STR_PAD_LEFT),
                    'examDate' => $resultData['examDate'],
                    'state' => str_pad($resultData['state'], 2, '0', STR_PAD_LEFT),
                    'district' => $resultData['district'],
                    'statusValue' => self::STATUS_PENDING,
                    'resultCount' => ModelCache::RETURN_ALL,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'limit' => $limit,
                    'offset' => $offset
                ]);
    
                if ($models === NULL) {
                    throw new \yii\web\HttpException("Invalid Learner ID!");
                }

                $count = count($models);
                $apiData = ["ackRecords" => []];

                // Prepare API data
                foreach($models as $model) {
                    if ($status == self::STATUS_APPROVED) {
                        $apiData["ackRecords"][] = [
                            "nic_result_id" => (int) $model->nic_result_id,
                            "nios_status" => self::STATUS_APPROVED,
                            "mhtno" => !empty($model->mhtno) ? $model->mhtno : self::generateMhtNo($model)
                        ];
                    } else {
                        $apiData["ackRecords"][] = [
                            "nic_result_id" => (int) $model->nic_result_id,
                            "nios_status" => self::STATUS_REJECTED,
                            "discrepancy_details" => $message
                        ];
                    }
                }

                // Send acknowledgement to external API
                $ullasApiObj = new UllasApi();
                $ullasApiObj->acknowledgeRecords($apiData);

            } while($count == $limit);
            return true;
        } catch (Exception $e) {
            // echo $e->getMessage();die;
            return false;
        }
    }

    /**
     * Processes pending PLA result records and updates their status via external API/ Cronjob.
     *
     * @param array $resultData Parameters for filtering and processing results.
     * @return bool True on success, false on failure.
     */
    public function processLogPlaResultApi() 
    {
        exit;
        ini_set('memory_limit', '-1');
        set_time_limit(0);
        try {
            
                // Fetch a batch of pending records
                $models = self::findByParams([
                    'statusIn' => [self::STATUS_APPROVED, self::STATUS_REJECTED],
                    'isProcessed' => self::IS_NOT_PROCESS,
                    'resultCount' => ModelCache::RETURN_ALL,
                    'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
                    'limit' => 1000,
                    'offset' => 0,
                    'orderBy' => ['id' => SORT_ASC],
                ]);
    
                if ($models === NULL) {
                    throw new \yii\web\HttpException("Invalid Learner ID!");
                }

                $apiData = ["ackRecords" => []];

                // Prepare API data
                $ids = [];
                foreach($models as $model) {
                    $ids[] = $model->id;
                    if ($model->status == self::STATUS_APPROVED) {
                        $apiData["ackRecords"][] = [
                            "nic_result_id" => (int) $model->nic_result_id,
                            "nios_status" => self::STATUS_APPROVED,
                            "mhtno" => !empty($model->mhtno) ? $model->mhtno : self::generateMhtNo($model),
                            "result_date" => $model->result_date
                        ];
                    } else {
                        $apiData["ackRecords"][] = [
                            "nic_result_id" => (int) $model->nic_result_id,
                            "nios_status" => self::STATUS_REJECTED,
                            "discrepancy_details" => !empty($model->discrepancy_details) ? $model->discrepancy_details : 'Discrepancy in record'
                        ];
                    }
                }

                LogPlaResultApi::updateAll(['is_processed' => LogPlaResultApi::IS_READY_TO_PROCESS], ['in', 'id', $ids]);

                // Send acknowledgement to external API
                $ullasApiObj = new UllasApi();
                $ullasApiObj->acknowledgeRecords($apiData);

        } catch (Exception $e) {
            // echo $e->getMessage();die;
            return false;
        }
    }

    public static function getExamDateDropdown() 
    {
        $examDates = self::findByParams([
            'selectCols' => ['distinct(exam_date) as unique_exam_date'],
            'resultCount' => ModelCache::RETURN_ALL
        ]);
        $dropDownArr = [];
        foreach($examDates as $examDate) {
            $dropDownArr[$examDate['unique_exam_date']] = date('d-M-Y', strtotime($examDate['unique_exam_date']));
        }
        return $dropDownArr;
    }

    public static function getResultPlaDashboardData($params = []) 
    {

        $params['selectCols'] = ['SUM(status='.LogPlaResultApi::STATUS_APPROVED.') as approved', 'SUM(status='.LogPlaResultApi::STATUS_REJECTED.') as rejected', 'SUM(status='.LogPlaResultApi::STATUS_PENDING.') as pending'];
        return self::findByParams($params);
    }
}
