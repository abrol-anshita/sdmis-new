<?php

namespace common\models;

use Yii;
use common\models\base\BlockDate as BaseBlockDate;

/**
 * This is the model class for table "block_date".
 *
 * @property int $stream_code
 * @property int $block_code
 * @property int $academic_year_code
 * @property string $start_date
 * @property string $end_date
 * @property string $extension_date
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property AcademicYear $academicYearCode
 * @property Block $blockCode
 * @property Stream $streamCode
 */
class BlockDate extends BaseBlockDate
{

    const ON_DEMAND_END_MONTH = '03';
    const MAX_MONTH = 12;
    const ON_DEMAND_CALENDAR_START_MONTH = '02';
    const ON_DEMAND_CALENDAR_START_YEAR = 2025;

    // for BannerSearch 
    public $academicYearCodeText;

    public static function primaryKey()
    {
        return ['stream_code', 'block_code', 'academic_year_code'];
    }

    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            ['start_date', 'validateDates'],
            ['extension_date', 'validateExtensionDate'],
            ['exam_fee_start_date', 'validateExamDates'],
            ['exam_fee_extended_date', 'validateExamFeeExtensionDate'],
            [['stream_code', 'block_code', 'academic_year_code'], 'unique', 'targetAttribute' => ['stream_code', 'block_code',
                    'academic_year_code'], 'comboNotUnique' => 'The combination of Stream Code, Block Code and Academic Year Code has already been taken.'],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

    public function validateDates()
    {
        $startDate = new \DateTime($this->start_date);
        $endDate = new \DateTime($this->end_date);
        if ($startDate > $endDate) {
            $this->addError('start_date', 'Please give correct Start and End dates');
            $this->addError('end_date', 'Please give correct Start and End dates');
        }
    }

    public function validateExtensionDate()
    {
        $extensionDate = new \DateTime($this->extension_date);
        $endDate = new \DateTime($this->end_date);
        if ($endDate > $extensionDate) {
            $this->addError('extension_date', 'Please give correct End and Extension dates');
        }
    }

    public function validateExamDates()
    {
        $examFreeStartDate = new \DateTime($this->exam_fee_start_date);
        $examFreeEndDate = new \DateTime($this->exam_fee_end_date);
        if ($examFreeStartDate > $examFreeEndDate) {
            $this->addError('exam_fee_start_date', 'Please give correct Start and End dates');
            $this->addError('exam_fee_end_date', 'Please give correct Start and End dates');
        }
    }

    public function validateExamFeeExtensionDate()
    {
        $examFeeExtensionDate = new \DateTime($this->exam_fee_extended_date);
        $examFeeEndDate = new \DateTime($this->exam_fee_end_date);

        if ($examFeeEndDate > $examFeeExtensionDate) {
            $this->addError('exam_fee_extended_date', 'Please give correct End and Extension dates');
        }
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        (new caching\ModelCache(self::className(), ['forceCache' => true]))->removeModelCache();
        return parent::afterSave($insert, $changedAttributes);
    }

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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['stream_code', 'block_code', 'academic_year_code', 'start_date', 'end_date', 'extension_date', 'last_confirm_date', 'last_payment_date', 'last_verification_date', 'ondemand_start_date', 'ondemand_end_date', 'exam_fee_start_date', 'exam_fee_end_date', 'exam_fee_extended_date', 'exam_data_download_date', 'last_document_upload_date', 'tma_fee_start_date', 'tma_fee_end_date', 'tma_fee_extended_date', 'exam_year', 'exam_month','exam_valid_from', 'exam_valid_upto', 'is_active', 'is_deleted', 'created_on','created_by', 'modified_on','modified_by', 'tma_start_date_ai', 'tma_end_date_ai', 'tma_start_date_rc', 'tma_end_date_rc']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'stream_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8',
                        'extension_date' => 'cleanEncodeUTF8',
                        'last_confirm_date' => 'cleanEncodeUTF8',
                        'last_payment_date' => 'cleanEncodeUTF8',
                        'last_verification_date' => 'cleanEncodeUTF8',
                        'ondemand_start_date' => 'cleanEncodeUTF8',
                        'ondemand_end_date' => 'cleanEncodeUTF8',
                        'exam_fee_start_date' => 'cleanEncodeUTF8',
                        'exam_fee_end_date' => 'cleanEncodeUTF8',
                        'exam_fee_extended_date' => 'cleanEncodeUTF8',
                        'exam_data_download_date' => 'cleanEncodeUTF8',
                        'last_document_upload_date' => 'cleanEncodeUTF8',
                        'tma_fee_start_date' => 'cleanEncodeUTF8',
                        'tma_fee_end_date' => 'cleanEncodeUTF8',
                        'tma_fee_extended_date' => 'cleanEncodeUTF8',
                        'exam_year' => 'cleanEncodeUTF8',
                        'exam_month' => 'cleanEncodeUTF8',
                        'exam_valid_from' => 'cleanEncodeUTF8',
                        'exam_valid_upto' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                        'created_on' => 'cleanEncodeUTF8',
                        'created_by' => 'cleanEncodeUTF8',
                        'modified_on' => 'cleanEncodeUTF8',
                        'modified_by' => 'cleanEncodeUTF8',
                        'tma_start_date_ai' => 'cleanEncodeUTF8',
                        'tma_end_date_ai' => 'cleanEncodeUTF8',
                        'tma_start_date_rc' => 'cleanEncodeUTF8',
                        'tma_end_date_rc' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'stream_code' => 'cleanEncodeUTF8',
                        'block_code' => 'cleanEncodeUTF8',
                        'academic_year_code' => 'cleanEncodeUTF8',
                        'start_date' => 'cleanEncodeUTF8',
                        'end_date' => 'cleanEncodeUTF8',
                        'extension_date' => 'cleanEncodeUTF8',
                        'last_confirm_date' => 'cleanEncodeUTF8',
                        'last_payment_date' => 'cleanEncodeUTF8',
                        'last_verification_date' => 'cleanEncodeUTF8',
                        'ondemand_start_date' => 'cleanEncodeUTF8',
                        'ondemand_end_date' => 'cleanEncodeUTF8',
                        'exam_fee_start_date' => 'cleanEncodeUTF8',
                        'exam_fee_end_date' => 'cleanEncodeUTF8',
                        'exam_fee_extended_date' => 'cleanEncodeUTF8',
                        'exam_data_download_date' => 'cleanEncodeUTF8',
                        'last_document_upload_date' => 'cleanEncodeUTF8',
                        'tma_fee_start_date' => 'cleanEncodeUTF8',
                        'tma_fee_end_date' => 'cleanEncodeUTF8',
                        'tma_fee_extended_date' => 'cleanEncodeUTF8',
                        'exam_year' => 'cleanEncodeUTF8',
                        'exam_month' => 'cleanEncodeUTF8',
                        'exam_valid_from' => 'cleanEncodeUTF8',
                        'exam_valid_upto' => 'cleanEncodeUTF8',
                        'is_active' => 'cleanEncodeUTF8',
                        'is_deleted' => 'cleanEncodeUTF8',
                        'created_on' => 'cleanEncodeUTF8',
                        'created_by' => 'cleanEncodeUTF8',
                        'modified_on' => 'cleanEncodeUTF8',
                        'modified_by' => 'cleanEncodeUTF8',
                        'tma_start_date_ai' => 'cleanEncodeUTF8',
                        'tma_end_date_ai' => 'cleanEncodeUTF8',
                        'tma_start_date_rc' => 'cleanEncodeUTF8',
                        'tma_end_date_rc' => 'cleanEncodeUTF8',
                    ]
                ]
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

        if (isset($params['streamCode'])) {
            $modelAQ->andWhere($tableName . '.stream_code =:stream_code', [':stream_code' => $params['streamCode']]);
        }

        if (isset($params['blockCode'])) {
            $modelAQ->andWhere($tableName . '.block_code =:block_code', [':block_code' => $params['blockCode']]);
        }

        if (isset($params['isPcpActive'])) {
            $modelAQ->andWhere($tableName . '.is_pcp_active =:isPcpActive', [':isPcpActive' => $params['isPcpActive']]);
        }

        if (isset($params['academicYearCode'])) {
            $modelAQ->andWhere($tableName . '.academic_year_code =:academic_year_code', [':academic_year_code' => $params['academicYearCode']]);
        }

        if(!empty($params['currentlyActiveOnly'])){
            $currentDateTime = strtotime('now');
            $modelAQ->andWhere([
                'AND',
                ['>', $currentDateTime, new \yii\db\Expression("UNIX_TIMESTAMP($tableName.`start_date`)") ],
                ['<=', $currentDateTime, new \yii\db\Expression("UNIX_TIMESTAMP(CONCAT($tableName.`extension_date`, ' 23:59:59' ))") ],
            ]);
        }
        // echo $modelAQ->createCommand()->getRawSql();;die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStreamCode($streamCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['streamCode' => $streamCode], $params));
    }

    public static function findByBlockCode($blockCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['blockCode' => $blockCode], $params));
    }

    public static function findByAcademicYearCode($academicYearCode, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['academicYearCode' => $academicYearCode], $params));
    }

    public static function findByKeys($params = [])
    {
        return self::findByParams($params);
    }

    public static function checkConfirmDate($params = [], $blockDateModel = null)
    {
        if (empty($params)) {
            return false;
        }
        if (empty($params['streamCode']) || empty($params['blockCode'])) {
            return false;
        }
        if($blockDateModel == null){
            $blockDateModel = self::findByStreamCode($params['streamCode'], [
                        'blockCode' => $params['blockCode'],
                        'academicYearCode' => $params['academicYearCode'],
            ]);
        }

        if (empty($blockDateModel) || empty($blockDateModel['last_confirm_date'])) {
            return false;
        }

        $currentDateTime = date('Y-m-d H:i:s');
        $confirmDateTime = date('Y-m-d 24:00:00', strtotime($blockDateModel['last_confirm_date']));
        if ($currentDateTime > $confirmDateTime) {
            return false;
        }

        return true;
    }
    
    public static function checkVerificationDate($params = [], $blockDateModel = null)
    {
        if (empty($params)) {
            return false;
        }
        if (empty($params['streamCode']) || empty($params['blockCode'])) {
            return false;
        }
        if($blockDateModel == null){
            $blockDateModel = self::findByStreamCode($params['streamCode'], [
                        'blockCode' => $params['blockCode'],
                        'academicYearCode' => $params['academicYearCode'],
            ]);
        }

        if (empty($blockDateModel) || empty($blockDateModel['last_verification_date'])) {
            return false;
        }

        $currentDateTime = date('Y-m-d H:i:s');
        $confirmDateTime = date('Y-m-d 24:00:00', strtotime($blockDateModel['last_verification_date']));
        if ($currentDateTime > $confirmDateTime) {
            return false;
        }

        return true;
    }

    public static function checkExamDate()
    {
        /* $currentAcademicYear = AcademicYear::getActiveAcademicYearCode();

          $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
          if($activeBlock == Block::STREAM_1BLOCK_1_CODE){
          $blockCode = Block::STREAM_1BLOCK_2_CODE;
          $academicCode = $currentAcademicYear;
          }
          if($activeBlock == Block::STREAM_1BLOCK_2_CODE){
          $blockCode = Block::STREAM_1BLOCK_1_CODE;
          $academicCode = $currentAcademicYear + 1;
          }

          $blockDateModel = self::findByStreamCode(Stream::STREAM_1CODE, [
          'blockCode' => $blockCode,
          'academicYearCode' => $academicCode,
          ]);
          if(empty($blockDateModel) || empty($blockDateModel['exam_fee_end_date'])){
          return false;
          }
          $examLastDate = empty($blockDateModel['exam_fee_extended_date'])?  $blockDateModel['exam_fee_end_date'] : $blockDateModel['exam_fee_extended_date'];
          $currentDateTime = date('Y-m-d H:i:s');
          $lastDateTime = date('Y-m-d 24:00:00', strtotime($examLastDate));

          if($currentDateTime < $lastDateTime){
          return true;
          }

          return false; */
        return true;
    }

    public static function checkExamDataDownloadDate()
    {
        $currentAcademicYear = AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);

        $activeBlock = Block::getActiveBlock(Stream::STREAM_1CODE);
        if ($activeBlock == Block::STREAM_1BLOCK_1_CODE) {
            $blockCode = Block::STREAM_1BLOCK_2_CODE;
            $academicCode = $currentAcademicYear;
        }
        if ($activeBlock == Block::STREAM_1BLOCK_2_CODE) {
            $blockCode = Block::STREAM_1BLOCK_1_CODE;
            $academicCode = $currentAcademicYear + 1;
        }

        $blockDateModel = self::findByStreamCode(Stream::STREAM_1CODE, [
                    'blockCode' => $blockCode,
                    'academicYearCode' => $academicCode,
        ]);
        if (empty($blockDateModel) || empty($blockDateModel['exam_data_download_date'])) {
            return false;
        }
        $downloadDate = $blockDateModel['exam_data_download_date'];
        $currentDate = date('Y-m-d');
        $downloadDate = date('Y-m-d', strtotime($downloadDate));
        if ($currentDate < $downloadDate) {
            return true;
        }

        return false;
    }

    public static function getActiveExamBlock($streamCode, $params = [])
    {
        $blockData = BlockDate::findByStreamCode($streamCode, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['exam_fee_start_date']));
            $endDateTime = date('Y-m-d 24:00:00', strtotime($value['exam_fee_extended_date']));
            if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        return [
            'academicYearCode' => $activeBlock['exam_year'],
            'blockCode' => $activeBlock['block_code'],
            'examStartDate' => $activeBlock['exam_fee_start_date'],
            'examEndDate' => $activeBlock['exam_fee_end_date'],
            'examExtensionDate' => $activeBlock['exam_fee_extended_date'],
        ];
    }

     public static function getActiveFAExamBlock($streamCode, $params = [])
    {
        $blockData = BlockDate::findByStreamCode($streamCode, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['exam_fee_start_date']));
            $endDateTime = date('Y-m-d 24:00:00', strtotime($value['tma_fee_extended_date']));
            if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        return [
            'academicYearCode' => $activeBlock['exam_year'],
            'blockCode' => $activeBlock['block_code'],
            'examStartDate' => $activeBlock['exam_fee_start_date'],
            'examEndDate' => $activeBlock['tma_fee_end_date'],
            'examExtensionDate' => $activeBlock['tma_fee_extended_date'],
            'examEndDate' => $endDateTime,
            'examExtensionDate' => $endDateTime
        ];
    }

    public static function isEligibleForPayment($studentId, $params = [])
    {
        $studentModel = Student::findById($studentId);

        $blockDateModel = self::findByStreamCode($studentModel['stream_code'], [
                    'academicYearCode' => $studentModel['academic_year_code'],
                    'blockCode' => $studentModel['block_code']
        ]);
        $currentDateTime = date('Y-m-d H:i:s');
        $lastpaymentDate = date('Y-m-d 24:00:00', strtotime($blockDateModel['last_payment_date']));
        
        if($currentDateTime <= $lastpaymentDate){
            return true;
        }
        return false;
    }
    
    public static function isEligibleForDocumentUpload($studentId, $params = [])
    {
        $studentModel = Student::findById($studentId);
        return self::isBeforeLastDocumentUploadDate(
            $studentModel['stream_code'],
            $studentModel['academic_year_code'],
            $studentModel['block_code']
        );
    }

    public static function isBeforeLastDocumentUploadDate($streamCode, $academicYearCode, $blockCode)
    {
        $blockDateModel = self::findByStreamCode($streamCode, [
            'academicYearCode' => $academicYearCode,
            'blockCode' => $blockCode
        ]);
        $currentDateTime = date('Y-m-d H:i:s');
        $lastdocUploadDate = date('Y-m-d 24:00:00', strtotime($blockDateModel['last_document_upload_date']));
        if($currentDateTime <= $lastdocUploadDate){
            return true;
        }
        return false;
    }
    
    public static function getActiveTmaBlock($params = [])
    {
        $blockData = BlockDate::findByStreamCode(Stream::STREAM_1CODE, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['tma_receiving_start_date']));
            $endDateTime = date('Y-m-d 23:59:59', strtotime($value['tma_receiving_end_date']));
            if($currentDateTime >= $startDateTime && $currentDateTime < $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        return [
            'academicYearCode' => $activeBlock['academic_year_code'],
            'blockCode' => $activeBlock['block_code'],
            'tmaStartDate' => $activeBlock['tma_receiving_start_date'],
            'tmaEndDate' => $activeBlock['tma_receiving_end_date'],
            'tmaWithLateFeeEndDate' => $activeBlock['tma_end_date_rc'],
            'examYear' => $activeBlock['exam_year']
        ];
    }

    public static function getTmaReceivingStartEndDate($blockCode, $academicYear)
    {
        $blockData = BlockDate::findByAcademicYearCode($academicYear, [
            'blockCode' => $blockCode
        ]);
        if(empty($blockData)){
            return false;
        }
       
        $startDateTime =  date('Y-m-d 00:00:00', strtotime($blockData['tma_receiving_start_date']));
        $endDateTime = date('Y-m-d 24:00:00', strtotime($blockData['tma_end_date_rc']));
        
        return [
            'tmaReceivingStartDate' => $startDateTime,
            'tmaEndDateRc' => $endDateTime,
        ];
    }

    public static function getActiveTmaBlockForLateFee($params = [])
    {
        $blockData = BlockDate::findByStreamCode(Stream::STREAM_1CODE, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['tma_receiving_start_date']));
            $endDateTime = date('Y-m-d 23:59:59', strtotime($value['tma_end_date_rc']));
            if($currentDateTime >= $startDateTime && $currentDateTime <= $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        return [
            'academicYearCode' => $activeBlock['academic_year_code'],
            'blockCode' => $activeBlock['block_code'],
            'tmaStartDate' => $activeBlock['tma_receiving_start_date'],
            'tmaEndDate' => $activeBlock['tma_receiving_end_date'],
            'tmaWithLateFeeEndDate' => $activeBlock['tma_end_date_rc'],
            'examYear' => $activeBlock['exam_year']
        ];
    }
    
    public static function getAITMAValidity()
    {
        $activeBlock = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
        $activeAcademicYear = AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        $block = \common\models\BlockDate::findByBlockCode($activeBlock, ['academicYearCode' => $activeAcademicYear]);
        if(empty($block)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $startDateTime =  date('Y-m-d 00:00:00', strtotime($block['tma_start_date_ai']));
        $endDateTime = date('Y-m-d 24:00:00', strtotime($block['tma_end_date_ai']));
        if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
            return true;
        }
        return false;
        
    }
    
    public static function getRCTMAValidity()
    {
        $activeBlock = \common\models\Block::getActiveBlock(\common\models\Stream::STREAM_1CODE);
        $activeAcademicYear = AcademicYear::getActiveAcademicYearCode(\common\models\Stream::STREAM_1CODE);
        $block = \common\models\BlockDate::findByBlockCode($activeBlock, ['academicYearCode' => $activeAcademicYear]);
        if(empty($block)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $startDateTime =  date('Y-m-d 00:00:00', strtotime($block['tma_start_date_rc']));
        $endDateTime = date('Y-m-d 24:00:00', strtotime($block['tma_end_date_rc']));
       
        if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
            return true;
        }
        return false;
        
    }
    
    public static function getAITmaMarkSession($streamCode, $params = []){
        $blockData = BlockDate::findByStreamCode($streamCode, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['tma_start_date_ai']));
            $endDateTime = date('Y-m-d 24:00:00', strtotime($value['tma_end_date_ai']));
            if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        return $activeBlock;
    }
    
    public static function getRCTmaMarkSession($streamCode, $params = []){
        $blockData = BlockDate::findByStreamCode($streamCode, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['tma_start_date_rc']));
            $endDateTime = date('Y-m-d 24:00:00', strtotime($value['tma_end_date_rc']));
            if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        return $activeBlock;
    }

    public static function getRCTmaReceivingSession($streamCode, $params = []){
        $blockData = BlockDate::findByStreamCode($streamCode, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['tma_receiving_start_date_rc']));
            $endDateTime = date('Y-m-d 24:00:00', strtotime($value['tma_receiving_end_date_rc']));
            if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        return $activeBlock;
    }
    
    public static function getTmaReceivingSession($streamCode, $params = []){
        $blockData = BlockDate::findByStreamCode($streamCode, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['tma_receiving_start_date']));
            $endDateTime = date('Y-m-d 24:00:00', strtotime($value['tma_receiving_end_date']));
            if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        return $activeBlock;
    }
    
    public static function getActiveTmaFee($streamCode, $params = [])
    {
        $blockData = BlockDate::findByStreamCode($streamCode, [
            'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
        ]);
        if(empty($blockData)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $activeBlock = [];
        foreach ($blockData as $key => $value) {
            $startDateTime =  date('Y-m-d 00:00:00', strtotime($value['tma_fee_start_date']));
            $endDateTime = date('Y-m-d 24:00:00', strtotime($value['tma_fee_extended_date']));
            if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
                $activeBlock = $value;
                break;
            }
        }
        if(empty($activeBlock)){
            return false;
        }
        
        return true;
    }

    public static function getAIObeValidity()
    {
        $activeAcademicYear = AcademicYear::findOngoingAcademicYear();
        
        $block = self::findByStreamCode(\common\models\Stream::STREAM_5CODE, [
                    'academicYearCode' => $activeAcademicYear['code'],
        ]);
        if(empty($block)){
            return false;
        }
        $currentDateTime = date('Y-m-d H:i:s');
        $startDateTime =  date('Y-m-d 00:00:00', strtotime($block['exam_valid_from']));
        $endDateTime = date('Y-m-d 24:00:00', strtotime($block['exam_valid_upto']));
        if($currentDateTime > $startDateTime && $currentDateTime < $endDateTime){
            return true;
        }
        return false;
        
    }

    public static function getBlockAndAcademicYear($params = [])
    {
        if(empty($params['academicYearCode']) || empty($params['blockCode'])){
            throw new \components\exceptions\AppException("Academic Year and Block cant be empty.");
        }
        
        $activeBlock = BlockDate::findByStreamCode(Stream::STREAM_1CODE, [
            'academicYearCode' => $params['academicYearCode'],
            'blockCode' => $params['blockCode'],
        ]);
        if(empty($activeBlock)){
            return false;
        }
//        print_r($blockData);exit;
//        $paramsAcademicYearCode = $params['academicYearCode'];
//        $paramsBlockCode = $params['blockCode'];
//        $activeBlock = [];
//        foreach ($blockData as $key => $value) {
//
//            $academicYearCode =  $value['academic_year_code'];
//            $blockCode = $value['block_code'];
//            
//            if($academicYearCode == $paramsAcademicYearCode && $blockCode == $paramsBlockCode){
//                $activeBlock = $value;
//                break;
//            }
//        }
//        if(empty($activeBlock)){
//            return false;
//        }
        $tmaEndDate = !empty($activeBlock['tma_end_date_rc']) ? $activeBlock['tma_end_date_rc'] : $activeBlock['tma_receiving_end_date'];
        if(empty($tmaEndDate)){
            return false;  
        }
        return [
            'academicYearCode' => $activeBlock['academic_year_code'],
            'blockCode' => $activeBlock['block_code'],
            'tmaStartDate' => $activeBlock['tma_receiving_start_date'],
            'tmaEndDate' => $tmaEndDate
            
        ];
    }

}
