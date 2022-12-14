<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace backend\models;

use common\models\AcademicYear;
use common\models\Block;
use Yii;
use common\models\ExamCentreStudyCentreAllocation;
use common\models\PcpStudyCentreAllocation;
use common\models\ExamStudent;
use common\models\Course;
use common\models\StudyCenter;
use common\models\Stream;

/**
 * Description of NotificationForm
 *
 * @author HP
 */
class NotificationForm extends \yii\base\Model
{

    public $regional_center_code;
    public $pcp_centre_id;
    public $type;
    public $academic_year_code;
    public $block_code;
    
    const TYPE_FORMATIVE = 1;
    const TYPE_SUMMATIVE = 2;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['regional_center_code'], 'required'],
            [['regional_center_code', 'pcp_centre_id', 'type','academic_year_code','block_code'], 'integer'],
        ];
    }

    
    public function searchPcpCentre($params)
    {
        $this->load($params);
        
        $modelAQ = PcpStudyCentreAllocation::find();
        $modelAQ->select([
            'pcp_study_centre_allocation.*',
            new \yii\db\Expression("concat(study_center.code, '-', study_center.name) name"),
            'study_center.address1',
            'study_center.address2',
            'study_center.address3',
            'state.name state',
            'district.name district',
            'study_center.pincode',
            'study_center.phone_no',
            'study_center.mobile_no',
            'study_center.std_code',
            'study_center.head_name',
            'study_center.designation',
            'study_center.designation',
        ]);
        $modelAQ->innerJoin('study_center', 'study_center.id = pcp_study_centre_allocation.pcp_centre_id');
        $modelAQ->innerJoin('state', 'study_center.state_code = state.code');
        $modelAQ->innerJoin('district', 'study_center.district_code = district.code');
        $modelAQ->orderBy(['district' => SORT_ASC]);
        $modelAQ->groupBy('pcp_study_centre_allocation.pcp_centre_id');
        
        
        
        if (!empty($this->regional_center_code)) {
            $modelAQ->andWhere('study_center.regional_center_code =:regionalCode', [':regionalCode' => $this->regional_center_code]);
        }
        
        if (!empty($this->pcp_centre_id)) {
            $modelAQ->andWhere('pcp_study_centre_allocation.pcp_centre_id =:pcpCentreId', [':pcpCentreId' => $this->pcp_centre_id]);
        }

        $academicYearCode = \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
        $activeBlock = \common\models\Block::getActiveBlock(Stream::STREAM_1CODE);
        if ($activeBlock == Block::STREAM_1BLOCK_2_CODE) {
                $blockCode = Block::STREAM_1BLOCK_1_CODE;
        }else{
             $blockCode = Block::STREAM_1BLOCK_2_CODE;
             $academicYearCode = $academicYearCode - 1;
        }
        
        if (!empty($this->academic_year_code)) {
            $academicYearCode = $this->academic_year_code;
            $modelAQ->andWhere('pcp_study_centre_allocation.academic_year_code =:academicYearCode', [':academicYearCode' => $this->academic_year_code]);
        }else{
            $this->academic_year_code = $academicYearCode;
            $modelAQ->andWhere('pcp_study_centre_allocation.academic_year_code =:academicYearCode', [':academicYearCode' => $academicYearCode]);
        }
        
        if (!empty($this->block_code)) {
            $blockCode = $this->block_code;
            $modelAQ->andWhere('pcp_study_centre_allocation.block_code =:blockCode', [':blockCode' => $this->block_code]);
        }else{
            $this->block_code = $blockCode;
            $modelAQ->andWhere('pcp_study_centre_allocation.block_code =:blockCode', [':blockCode' => $blockCode]);
        }
           
        // echo $modelAQ->createCommand()->getRawSql(); die();
        $studyCenterRecords = $modelAQ->asArray()->all();
        
        return $this->_buildPCPReport($studyCenterRecords,$academicYearCode, $blockCode);
    }
    
    private function _buildPCPReport($records, $academicYearCode, $blockCode)
    {
//        $academicYearCode = \common\models\AcademicYear::getActiveAcademicYearCode(Stream::STREAM_1CODE);
//        $activeBlock = \common\models\Block::getActiveBlock(Stream::STREAM_1CODE);
//        if ($activeBlock == Block::STREAM_1BLOCK_2_CODE) {
//                $blockCode = Block::STREAM_1BLOCK_1_CODE;
//        }else{
//             $blockCode = Block::STREAM_1BLOCK_2_CODE;
//             $academicYearCode = $academicYearCode - 1;
//        }
        foreach ($records as $key => $record) {
            $queryParams = [
                'selectCols' => [
                    'pcp_study_centre_allocation.study_centre_id',
                    'pcp_study_centre_allocation.pcp_centre_id' ,
                    'pcp_study_centre_allocation.course_code' ,
                    'study_center.code'
                ],
                'joinStudyCentre' => 'innerJoin',
                'academicYearCode' => $academicYearCode,
                'blockCode' => $blockCode,
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL
            ];
            
            $allocations = PcpStudyCentreAllocation::findByPcpCentreId($record['pcp_centre_id'], $queryParams);
           // print_r($allocations);exit;
            $studyCentres = [];
            if(!empty($allocations)){
                $secStudyCentres = [];
                $srSecStudyCentres = [];
                foreach ($allocations as $allocation) {
                    if($allocation['course_code'] == Course::SECONDARY){
                        $secStudyCentres[] = $allocation['study_centre_id'];
                    }else{
                        $srSecStudyCentres[] = $allocation['study_centre_id'];
                    }
                }
                
                $secCount = 0;
                if(!empty($secStudyCentres)){
                    foreach ($secStudyCentres as $secStudyCentre) {
                        $count = \common\models\Student::getCountForStudyCentre(['studyCenterId' => $secStudyCentre, 'courseCode' => Course::SECONDARY]);
                        if($count > 0){
                            $secCount += $count;
                        }
                    }
                }
                
                $srSecCount = 0;
                if(!empty($srSecStudyCentres)){
                    foreach ($srSecStudyCentres as $srSecStudyCentre) {
//                        $studyCentre = \common\models\StudyCenter::findById($srSecStudyCentre, [
//                            'courseCode' => Course::SENIOR_SECONDARY,
//                            
//                        ]);
                        $count = \common\models\Student::getCountForStudyCentre(['studyCenterId' => $srSecStudyCentre, 'courseCode' => Course::SENIOR_SECONDARY]);
                        if($count > 0){
                            $srSecCount += $count;
                        }
                    }
                }
               
                if($secCount == 0 && $srSecCount == 0){
                    unset($records[$key]);
                }else{
                    $subjectParams = [
                        'academicYearCode' => $academicYearCode,
                        'blockCode' => $blockCode,
                       
                    ];
                    //print_r($allocations);exit;
                    $studyCenterList = array_unique(\yii\helpers\ArrayHelper::getColumn($allocations, 'study_centre_id'));
                    $getSubjectWiseCount = \common\models\Student::getSubjectWiseCount($studyCenterList[0],$subjectParams );
                    $records[$key]['subjectCount'] = $getSubjectWiseCount;
//                    if($this->type == self::TYPE_FORMATIVE){
//                        $formativeMarkedCount = \common\models\ExamStudentSubjectFormative::getSubjectWiseMarkedCount($studyCenterList);
//                        $records[$key]['formativeMarkedCount'] = $formativeMarkedCount;
//                    }
//
//                    if($this->type == self::TYPE_SUMMATIVE){
//                        $sumativeMarkedCount = \common\models\ExamStudentSubjectSummative::getSubjectWiseMarkedCount($studyCenterList);
//                        $records[$key]['sumativeMarkedCount'] = $sumativeMarkedCount;
//                    }
                    
                    $records[$key]['secCount'] = $secCount;
                    $records[$key]['srSecCount'] = $srSecCount;
                    foreach ($allocations as $allocation) {
                        $scount = \common\models\Student::getCountForStudyCentre(['studyCenterId' => $allocation['study_centre_id'], 'courseCode' => Course::SECONDARY]);
                        $sscount = \common\models\Student::getCountForStudyCentre(['studyCenterId' => $allocation['study_centre_id'], 'courseCode' => Course::SENIOR_SECONDARY]);
                        $studyCentres[$allocation['code']] = [
                            'totalSecondary' => $scount,
                            'totalSrSecondary' => $sscount
                        ];
                    }
                    $records[$key]['studyCentres'] = $studyCentres;
                }
            }
        }
        return $records;
    }

}
