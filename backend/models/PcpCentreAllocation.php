<?php

namespace backend\models;

use Yii;
use common\models\Block;
use yii\base\Model;
use common\models\StudyCenter;
use common\models\PcpStudyCentreAllocation;
use common\models\Course;
use common\models\Stream;

class PcpCentreAllocation extends Model
{
    public $sec_type;
    public $sec_district;
    public $sec_ai;
    public $sr_sec_type;
    public $sr_sec_district;
    public $sr_sec_ai;
    public $same_as_sec;
    public $district_code;
    public $study_centre_id;
    public $url;

    public function rules()
    {
        return [
//            [['district_code', 'study_centre_id'], 'required'],
            [['district_code', 'study_centre_id', 'sec_type', 'sec_district', 'sec_ai',
            'sr_sec_type', 'sr_sec_district', 'sr_sec_ai', 'same_as_sec'], 'integer'],
            [['url'], 'safe'],
            [['sec_district', 'sec_ai'], 'required', 'when' => function($model) {
                    return $model->sec_type == 2;
                }, 'whenClient' => "function (attribute, value) {
                return $('#pcpcentreallocation-sec_type').val() === '2';
                }"
            ],
            [['sr_sec_district', 'sr_sec_ai'], 'required', 'when' => function($model) {
                    return $model->sr_sec_type == 2;
                }, 'whenClient' => "function (attribute, value) {
                return $('#pcpcentreallocation-sr_sec_type').val() === '2';
                }"
            ]
        ];
    }

    public function bulkSave($params)
    {
        if(!Yii::$app->user->hasAdminRole()){
            $blockDateData = \common\models\Block::getActiveBlockDate(Stream::STREAM_1CODE);
            
            if(empty($blockDateData)){
                throw new \components\exceptions\AppException("There is no acive Block");
            }
        }
        $queryParams = [
            'academic_year_code' => \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE),
            'block_code' => Block::getActiveBlock(Stream::STREAM_1CODE)
        ];
        $model = new PcpStudyCentreAllocation();

        //10th formative
        $sec = $queryParams;
        if ($this->sec_type == 1) {
            $sec['study_centre_id'] = $params['studyCentreId'];
            $sec['pcp_centre_id'] = $params['studyCentreId'];
            $sec['course_code'] = Course::SECONDARY;
        }
        else {
            $sec['study_centre_id'] = $params['studyCentreId'];
            $sec['pcp_centre_id'] = $this->sec_ai;
            $sec['course_code'] = Course::SECONDARY;
        }
        $model->saveRecord($sec);

        // 12th formative
        $srSecFormative = $queryParams;
        if ($this->same_as_sec == 1) {
            $srSecFormative['study_centre_id'] = $params['studyCentreId'];
            $srSecFormative['pcp_centre_id'] = $sec['pcp_centre_id'];
            $srSecFormative['course_code'] = Course::SENIOR_SECONDARY;
        }
        else {
            if ($this->sr_sec_type == 1) {
                $srSecFormative['study_centre_id'] = $params['studyCentreId'];
                $srSecFormative['pcp_centre_id'] = $params['studyCentreId'];
                $srSecFormative['course_code'] = Course::SENIOR_SECONDARY;
            }
            else {
                $srSecFormative['study_centre_id'] = $params['studyCentreId'];
                $srSecFormative['pcp_centre_id'] = $this->sr_sec_ai;
                $srSecFormative['course_code'] = Course::SENIOR_SECONDARY;
            }
        }
        $model->saveRecord($srSecFormative);

        
        return true;
    }
}