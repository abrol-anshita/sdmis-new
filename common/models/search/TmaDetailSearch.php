<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\TmaDetail;
/**
 * Description of TmaDetailSearch
 *
 * @author Jaspreet
 */
class TmaDetailSearch extends TmaDetail
{

    
    public $subject_code;
    public $academic_year_code;
    public $status;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['subject_code','academic_year_code','status'], 'integer']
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
        $query = TmaDetail::find();
        $query->select([
            'tma_detail.*',
            new \yii\db\Expression('CONCAT(tma_detail.subject_code,"-", subject.name) as subjectName')
        ]);
        $query->leftJoin('subject','subject.code=tma_detail.subject_code');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        $query->andFilterWhere([
            'subject_code' => $this->subject_code,
            'academic_year_code' => $this->academic_year_code,
            'status' => $this->status,
        ]);

        $query->groupBy(['subject_code', 'academic_year_code','status']);

        return $dataProvider;
    }
}
