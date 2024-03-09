<?php

namespace common\models;

use Yii;
use common\models\base\PcpCalendar as BasePcpCalendar;
use common\models\Block;
use common\models\caching\ModelCache;

/**
 * Description of PcpCalendar
 *
 * @author Amit Handa
 */
class PcpCalendar extends BasePcpCalendar
{
    public $batchDates = '';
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
                'attributes' => ['start_time', 'end_time', 'tutor_name']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'start_time' => 'cleanEncodeUTF8',
                        'end_time' => 'cleanEncodeUTF8',
                        'tutor_name' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'start_time' => 'cleanEncodeUTF8',
                        'end_time' => 'cleanEncodeUTF8',
                        'tutor_name' => 'cleanEncodeUTF8',
                    ]
                ]
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }
    
    public function rules()
    {
        $baseRules = parent::rules();
        $myRules = [
            [['batchDates'], 'safe'],
        ];
        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName.'.*');
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName.'.guid =:guid', [':guid' => $params['guid']]);
        }
        
        if (isset($params['pcpBatchId'])) {
            $modelAQ->andWhere($tableName.'.pcp_batch_id =:pcpBatchId', [':pcpBatchId' => $params['pcpBatchId']]);
        }
        
        if (isset($params['greaterDate'])) {
            $modelAQ->andWhere($tableName.'.date > :greaterDate', [':greaterDate' => date('Y-m-d', strtotime($params['greaterDate']))]);
        }
        
        if (isset($params['date'])) {
            $modelAQ->andWhere($tableName.'.date = :date', [':date' => $params['date']]);
        }
        
        if(isset($params['joinPcpBatch'])){
            $modelAQ->{$params['joinPcpBatch']}('pcp_batch', 'pcp_batch.id = pcp_calendar.pcp_batch_id');
            if (isset($params['studyCenterId'])) {
                $modelAQ->andWhere('pcp_batch.study_center_id = :studyCenterId', [':studyCenterId' => $params['studyCenterId']]);
            }
            if (isset($params['subjectCode'])) {
                $modelAQ->andWhere('pcp_batch.subject_code = :subjectCode', [':subjectCode' => $params['subjectCode']]);
            }

            if (isset($params['blockCode'])) {
                $modelAQ->andWhere('pcp_batch.block_code =:blockCode', [':blockCode' => $params['blockCode']]);
            }

            if (isset($params['academicYearCode'])) {
                $modelAQ->andWhere('pcp_batch.academic_year_code =:academicYearCode', [':academicYearCode' => $params['academicYearCode']]);
            }
        }

        if (isset($params['joinPcpBatchStudent']) && in_array($params['joinPcpBatchStudent'],['innerJoin','leftJoin','rightJoin'])) {
            $modelAQ->{$params['joinPcpBatchStudent']}('pcp_batch_student', 'pcp_batch_student.pcp_batch_id = pcp_calendar.pcp_batch_id');

            if (isset($params['pcpBatchStudentId']) && !empty($params['pcpBatchStudentId'])) {
                $modelAQ->andWhere('pcp_batch_student.student_id =:pcpBatchStudentId', [':pcpBatchStudentId' => $params['pcpBatchStudentId']]);
            }

            if (isset($params['joinStudent']) && in_array($params['joinStudent'],['innerJoin','leftJoin','rightJoin'])) {
                $modelAQ->{$params['joinStudent']}('student', 'pcp_batch_student.student_id = student.id');
            }
        }
// echo $modelAQ->createCommand()->rawSql; die;
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByGuid($guid, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }
    
    public static function findByPcpBatchId($pcpBatchId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['pcpBatchId' => $pcpBatchId], $params));
    }
    
    public static function findByDate($date, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['date' => $date], $params));
    }

    public static function hallTicket($model)
    {
        if (!$model) {
            throw new \components\exceptions\AppException('Sorry, Invalid request.');
        }

        $option['type'] = StudentDocument::PHOTO;
        $photo = StudentDocument::getStudentPhotoForAttendance($model->id, $option, false);
        if (!\components\Helper::isUrlExist($photo)) {
            throw new \components\exceptions\AppException('Hall ticket can not be printed as no photo found');
        }
       
        // $activeBlock = Block::getActiveBlockDate(Stream::STREAM_1CODE);
        // $activeBlockCode = isset($activeBlock['block_code']) ? $activeBlock['block_code'] : $activeBlock;
        // $blockCode = ($activeBlockCode == Block::STREAM_1BLOCK_2_CODE) ?  Block::STREAM_1BLOCK_1_CODE : Block::STREAM_1BLOCK_2_CODE;
        // if($blockCode == Block::STREAM_1BLOCK_2_CODE){
        //     $academicYear = $activeBlock['academic_year_code'] - 1;
        // }else{
        //     $academicYear = $activeBlock['academic_year_code'];
        // }
        $queryParams = [
            'selectCols' => [
                'pcp_calendar.*',
                new \yii\db\Expression('GROUP_CONCAT( DATE_FORMAT(`date`, "%d-%m-%Y") SEPARATOR ", ") as batchDates ') 
            ],
            'joinPcpBatchStudent' => 'innerJoin',
            'academicYearCode' => $model->academic_year_code,
            'blockCode' => $model->block_code,
            'joinPcpBatch' => 'innerJoin',
            'pcpBatchStudentId' => $model->id,
            'sortBy' => [
                'pcp_calendar.date' => SORT_ASC 
            ],
            'groupBy' => [
                'pcp_batch.subject_code' 
            ],
            'resultFormat' => ModelCache::RETURN_TYPE_OBJECT,
            'resultCount' => ModelCache::RETURN_ALL,
            // 'print' => $model['id'],
        ];
      // print_r($queryParams);die;
        $list = self::findByParams($queryParams);
        if (empty ($list)) {
            // throw new \components\exceptions\AppException('Sorry, Your Batch Is Not Created By Your Study Centre Till Yet.');
        }
        return [
            'modal' => $model,
            'photo' => $photo,
            'list' => $list,
           

        ];
    }
    
}
