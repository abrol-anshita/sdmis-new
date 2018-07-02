<?php

namespace common\models\search;

use Yii;
use common\models\Student;
use yii\data\ActiveDataProvider;

/**
 * Description of StudentSearch
 *
 * @author Pawan Kumar
 */
class StudentSearch extends \common\models\Student
{
    public $name;
    public $course_code;
    public $stream_code;
    public $type;
    public $admissionStatus;
    public $bookStatus;
    public $fromDate;
    public $toDate;
    public $existingLearner;
    public $toc;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name'], 'string'],
            [['course_code', 'stream_code'], 'integer']
        ];
    }

//    /**
//     * @inheritdoc
//     */
//    public function scenarios()
//    {
//        // bypass scenarios() implementation in the parent class
//        return Model::scenarios();
//    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = Student::find()
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (isset($this->type) && !empty($this->type)) {
            $paystatus = ($this->type == Student::TYPE_PAID) ? 1 : 0;
            $query->andFilterWhere(['student.pay_status' => $paystatus]);
        }
        
        $query->andFilterWhere([
            'academic_year_code' => $this->academic_year_code,
            'course_code' => $this->course_code,
            'stream_code' => $this->stream_code,
            'block_code' => $this->block_code,
            'state_code' => $this->state_code,
        ]);

        $query->andFilterWhere(['or',
            ['like', 'student.name', $this->name],
            ['like', 'student.enrollment_no', $this->enrollment_no],
            ['like', 'student.email', $this->email]
        ]);

        $query->orderBy(['student.created_on' => SORT_DESC]);

        echo $query->createCommand()->rawSql;die;
        return $dataProvider;
    }
    
    public function searchForVerifier($params)
    {
      
        $query = Student::find()
                ->where('student.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        $query->andFilterWhere(['like', 'student.name', $this->name]);
        $query->orderBy(['student.created_on' => SORT_DESC]);

        return $dataProvider;
    }

}
