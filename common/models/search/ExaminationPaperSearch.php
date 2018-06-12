<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ExaminationPaper;

/**
 * Description of ExaminationPaperSearch
 *
 * @author Pawan Kumar
 */
class ExaminationPaperSearch extends ExaminationPaper
{

     /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['course_code', 'subject_code'], 'integer'],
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
        $query = ExaminationPaper::find()
                ->innerJoin('course', 'course.code = examination_paper.course_code')
                ->innerJoin('subject', 'subject.code = examination_paper.subject_code');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        $query->andFilterWhere([
            'course_code' => $this->course_code
        ]);
        $query->andFilterWhere([
            'subject_code' => $this->subject_code
        ]);


        $query->orderBy(['examination_paper.created_on' => SORT_DESC]);

        return $dataProvider;
    }

}
