<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\LogStudentDelete;
/**
 * Description of LogStudentDeleteSearch
 *
 * @author Jaspreet Kaur
 */
class LogStudentDeleteSearch extends LogStudentDelete
{
    public $name;
    public $email;
    public $mobile;
    public $stream_code;
    public $block_code;
    public $course_code;
    public $from_date;
    public $to_date;
    
    public function rules()
    {
        return [
            [['name','email','mobile','from_date', 'to_date',], 'string'],
            [['stream_code','block_code','course_code'], 'integer'],
        ];
    }
    
    public function search($params, $isArray = false)
    {
        $query = LogStudentDelete::find();
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);
        $query->orderBy(['id' => SORT_DESC]);
        
        $this->load($params);
        $query->andFilterWhere(['or',
            ['like', 'log_student_delete.name', $this->name],
            ['like', 'log_student_delete.email', $this->email]
        ]);

        if(isset($this->mobile) && !empty($this->mobile)){
            $query->andWhere('log_student_delete.mobile = :mobile', [':mobile' => $this->mobile]);
        }
        if(isset($this->stream_code) && !empty($this->stream_code)){
            $query->andWhere('log_student_delete.stream_code = :stream_code', [':stream_code' => $this->stream_code]);
        }
        if(isset($this->block_code) && !empty($this->block_code)){
            $query->andWhere('log_student_delete.block_code = :block_code', [':block_code' => $this->block_code]);
        }
        if(isset($this->course_code) && !empty($this->course_code)){
            $query->andWhere('log_student_delete.course_code = :course_code', [':course_code' => $this->course_code]);
        }

        if(isset($this->from_date) && !empty($this->from_date)) {
            $query->andWhere('log_student_delete.registration_date >= :fromDate', [':fromDate' => date('Y-m-d', strtotime($this->from_date))] ); 
        }

        if(isset($this->to_date) && !empty($this->to_date)) {
           $query->andWhere('log_student_delete.registration_date <= :toDate', [':toDate' => date('Y-m-d', strtotime($this->to_date))]);
        }

        if (isset($isArray)&& !empty($isArray)) {
            return $query->asArray()->all();
        }
        
        return $dataProvider;
        
    }
}
