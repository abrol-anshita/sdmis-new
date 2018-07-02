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
    public $pagesize;
    public $search;

    /**
     * @inheritdoc
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function rules()
    {
        $myRules = [
            [['search'], 'string'],
            [['pagesize'], 'safe']
        ];

        return $myRules;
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

        $this->load($params);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => ($this->pagesize > 0) ? $this->pagesize : Yii::$app->params['paginationLimit']
            ],
        ]);

  
        $query->andFilterWhere(['or',
            ['like', 'subject.name', $this->search],
            ['like', 'course.name', $this->search],
            ['like', 'subject.code', $this->search],
        ]);
        $query->orderBy(['examination_paper.created_on' => SORT_DESC]);

        return $dataProvider;
    }

}
