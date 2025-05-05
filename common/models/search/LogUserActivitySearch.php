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
use common\models\LogUserActivity;

/**
 * Description of LogUserActivitySearch
 *
 * @author HP
 */
class LogUserActivitySearch extends LogUserActivity
{
    public $enrollment_no;
    public $name;
    public $username;
    public $ip_address;

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function rules()
    {
        return [
            [['enrollment_no', 'name', 'username', 'ip_address'], 'string'],
        ];
    }

    public function search($params)
    {
        $this->load($params);
        
        $selectCols = [
            'log_user_activity.*',
            'student.name as studentName', 
            'user.username as userUsername'
        ];
        $query = LogUserActivity::find()
                ->select($selectCols)
                ->leftJoin('user','user.id=log_user_activity.user_id')
                ->leftJoin('student','student.id=log_user_activity.student_id')
                ->where('log_user_activity.status = :isSuccess', [':isSuccess' => LogUserActivity::SUCCESS]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ],
            'sort' => [
                'attributes' => [
                    'username',
                    'name',
                    'created_on',
                ]
            ]
        ]);

        $query->innerJoin('student', 'student.id = log_user_activity.student_id');

        if (!empty($this->enrollment_no)) {
            $query->andWhere('student.enrollment_no =:enrollmentNo', [':enrollmentNo' => $this->enrollment_no]);
        }
        if (!empty($this->name)) {
            $query->andWhere('student.name =:studentName', [':studentName' => $this->name]);
        }
        if (!empty($this->username)) {
            $query->innerJoin('user', 'user.id = log_user_activity.user_id');
            $query->andWhere(['like', 'user.username',  $this->username]);
        }

        $query->andFilterWhere(['like', 'log_user_activity.ip_address', $this->ip_address]);
        $query->orderBy(['log_user_activity.id' => SORT_DESC]);
        return $dataProvider;
    }
}
