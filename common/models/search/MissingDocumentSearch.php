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

/**
 * Description of MissingDocumentSearch
 *
 * UPDATE existing_student_document SET is_photo = 1 WHERE existing_student_document.enrollment_no IN(
SELECT student.enrollment_no FROM student 
INNER JOIN student_document ON student_document.`student_id` = student.`id` WHERE student_document.`type` = 4)
 * 
 * UPDATE lookup_student_document SET is_existing_student = 1 WHERE lookup_student_document.enrollment_no IN(
SELECT student.enrollment_no FROM student WHERE student.`existing_learner` = 1)
 * 
 * 
 * 
 * 
 * @author ispl
 */
class MissingDocumentSearch extends Model
{
    public $enrollment_no;
    public $type;

    
    /** 
     * @inheritdoc
    */
    public function rules()
    {
        return [
            [['enrollment_no', 'type'], 'safe'],
        ];
    }
    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = \common\models\Student::find();

        $subQuery = \common\models\StudentDocument::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 1000,
            ]
        ]);

        $this->load($params);

        $subQuery->andWhere("student.id = student_document.student_id");

        $type = !empty($this->type) ? $this->type : \common\models\StudentDocument::PHOTO;
        $this->type = $type;
        $subQuery->andWhere("student_document.type != :type", [':type' => $type]);

        $query->andWhere(['NOT EXISTS', $subQuery]);
        $query->andWhere('enrollment_no IS NOT NULL');

        $query->andFilterWhere([
            'enrollment_no' => $this->enrollment_no
        ]);


        return $dataProvider;
    }

}
