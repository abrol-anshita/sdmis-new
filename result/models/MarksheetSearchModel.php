<?php

namespace result\models;

class MarksheetSearchModel extends \yii\base\Model
{

    public $roll_number;
    public $mobile_no;
    public $captcha;
    public $state;
    public $distname;
    public $state_code;
    public $district_code;
    public $exam_year;
    public $exam_month;
    public $program_id;

    const PASS = "PASS";
    const SCENARIO_BASIC_LITERACY = 'basic-literacy';
    const BLP_PROGRAME_ID = '1';
    const NILP_PROGRAME_ID = '2'; 
    const SCENARIO_RESULT_API = 'result-api';
    const PAGE_SIZE = 10;

    public function rules()
    {
        return [
            [['roll_number'], 'required', 'except' => [self::SCENARIO_BASIC_LITERACY, self::SCENARIO_RESULT_API]],
            [['roll_number'], 'string', 'max' => 14],
            [['mobile_no'], 'string', 'max' => 10],
            [['state','distname'], 'string'],
            [['exam_year','exam_month','program_id', 'state_code', 'district_code'], 'integer'],
            [['captcha'], 'required', 'except' => self::SCENARIO_RESULT_API],
            [['captcha'], 'captcha',
                'captchaAction' => \yii\helpers\Url::toRoute('literacy-program/captcha'),
                'message' => 'The captcha code is incorrect.', 'except' => self::SCENARIO_RESULT_API],
        ];
    }

    public function getData()
    {
        $resultPlaModel = \result\models\ResultPla::find()->where('roll=:roll', [':roll' => $this->roll_number])
        ->andWhere('program_id =:program_id',[':program_id' => $this->program_id])
        ->andWhere('exam_year=:exam_year',[':exam_year' => $this->exam_year])
        ->andWhere('exam_month=:exam_month',[':exam_month' => $this->exam_month])
        ->one();
        // echo $resultPlaModel->createCommand()->getRawSql();;die;
        return $resultPlaModel;
    }

    public function getDataV2()
    {
        $query = \result\models\LogPlaResultApi::find();
        if (!empty($this->mobile_no)) {
            $query->where('mobile=:mobileNo', [':mobileNo' => $this->mobile_no]);
        } elseif (!empty($this->roll_number)) {
            $query->where('enrollment_no=:rollNumber', [':rollNumber' => $this->roll_number]);
        } else {
            return false;
        }
        
        // ->andWhere('program_id =:program_id',[':program_id' => $this->program_id])
        $resultPlaModel = $query->andWhere('exam_year=:exam_year',[':exam_year' => $this->exam_year])
        ->andWhere('exam_month=:exam_month',[':exam_month' => $this->exam_month])
        ->one();
        // echo $resultPlaModel->createCommand()->getRawSql();;die;
        return $resultPlaModel;
    }
    

    public function getDataWithPagination($params)
    {
        $modelAQ = \result\models\ResultPla::find();
        $tableName = \result\models\ResultPla::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($this->program_id)) {
            $modelAQ->andWhere('program_id=:program_id',[':program_id' => $this->program_id]);
        }

        if (isset($this->exam_year)) {
            $modelAQ->andWhere('exam_year=:exam_year',[':exam_year' => $this->exam_year]);
        }

        if (isset($this->state)) {
            $modelAQ->andWhere('state=:state',[':state' => $this->state]);
        }

        // if (isset($this->distname)) {
        //     $modelAQ->andWhere('distt=:distname',[':distname' => $this->distname]);
        // }

        // if (isset($this->exam_month)) {
        //     $modelAQ->andWhere('exam_month=:exam_month',[':exam_month' => $this->exam_month]); 
        // }

        if (isset($this->state_code)) {
            $modelAQ->andWhere('state_code=:stateCode',[':stateCode' => $this->state_code]);
        }

        if (isset($this->district_code)) {
            $modelAQ->andWhere('district_code=:districtCode',[':districtCode' => $this->district_code]);
        }

        if (isset($params['startWith'])) {
            $modelAQ->andWhere('name like :startWith',[':startWith' => $params['startWith']. '%']); 
        }

        // echo $modelAQ->createCommand()->getRawSql();;die;
        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
     
    }

    public function getDataWithPaginationUllas($params)
    {
        $modelAQ = \result\models\LogPlaResultApi::find();
        $tableName = \result\models\LogPlaResultApi::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($this->program_id)) {
            // $modelAQ->andWhere('program_id=:program_id',[':program_id' => $this->program_id]);
        }

        if (isset($this->exam_year)) {
            $modelAQ->andWhere('exam_year=:exam_year',[':exam_year' => $this->exam_year]);
        }

        if (isset($this->state_code)) {
            $modelAQ->andWhere('nios_state_code=:stateCode',[':stateCode' => $this->state_code]);
        }

        if (isset($this->district_code)) {
            $modelAQ->andWhere('nios_district_code=:districtCode',[':districtCode' => $this->district_code]);
        }

        if (isset($this->exam_month)) {
            $modelAQ->andWhere('exam_month=:exam_month',[':exam_month' => $this->exam_month]); 
        }

        if (isset($params['startWith'])) {
            $modelAQ->andWhere('first_name like :startWith',[':startWith' => $params['startWith']. '%']); 
        }

        // echo $modelAQ->createCommand()->getRawSql();;die;
        return (new \common\models\caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
     
    }

    public function getStateData()
    {
        $stateName = (new \yii\db\Query())->select('state')->distinct()->from('pla_statedist')->all();
        $list = \yii\helpers\ArrayHelper::map($stateName, 'state', 'state');
        return $list;
    }
    public function getExamYearData($program_id)
    {
        $exam_year = (new \yii\db\Query())->select('exam_year')->distinct()->from('result_pla')->where('program_id =:program_id',[':program_id' => $program_id])->all();
        $list = \yii\helpers\ArrayHelper::map($exam_year, 'exam_year', 'exam_year');
        return $list;
    }

    public function getExamMonthData($program_id)
    {
        $months = self::getMonths();
        $exam_month = (new \yii\db\Query())->select('exam_month')->distinct()->from('result_pla')->where('program_id =:program_id',[':program_id' => $program_id])->all();
        $list = \yii\helpers\ArrayHelper::map($exam_month, 'exam_month', 'exam_month');
        $returnList = [];
        foreach($list as $value){
            if(empty($value) || empty($months[$value])){
                continue;
            }
            $returnList[$value] = $months[$value];
        }
        return $returnList;
    }

    public static function getMonths() 
    {
        $months = [
            1 => 'January',
            2 => 'February',
            3 => 'March',
            4 => 'April',
            5 => 'May',
            6 => 'June',
            7 => 'July',
            8 => 'August',
            9 => 'September',
            10 => 'October',
            11 => 'November',
            12 => 'December'
        ];
        return $months;
    }

    public static function getMonthCode($month)
    {
        $months = self::getMonths();
        $months = array_flip($months);
        if (isset($months[$month])) {
            return $months[$month];
        }
        return '';
    }

    public function getDistrictData()
    {
        
        $districtName = (new \yii\db\Query())->select('distname')->from('pla_statedist')->where('state =:state', [':state' => $this->state])->all();
        return $districtName;
    }

    public function getDataStateDistrictWise()
    {
        $resultPlaModel = \result\models\ResultPla::find()->where('distt=:distt', [':distt' => $this->distname])
        ->andWhere('exam_year=:exam_year',[':exam_year' => $this->exam_year])
        ->andWhere('exam_month=:exam_month',[':exam_month' => $this->exam_month])
        ->andWhere('program_id =:program_id',[':program_id' => $this->program_id])
        ->all();
        return $resultPlaModel;
    }
}
