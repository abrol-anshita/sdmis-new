<?php

namespace common\models\search;

use Yii;
use yii\base\Model;
use common\models\MstBanner;
use yii\data\ActiveDataProvider;

/**
 * Description of BannerSearch
 *
 * @author Nitish
 */
class BannerSearch extends Model
{
    public $name;
    public $status;
    
    public function rules()
    {
        return [
            ['status', 'integer'],
            ['name', 'integer']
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
        $query = MstBanner::find();
        $query->select([
            'mst_banner.*',
            'media.cdn_path as cdnPath',
            'media.filename as mediaFileName'
        ]);
        $query->leftJoin('media','media.id=mst_banner.media_id');

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Yii::$app->params['paginationLimit']
            ]
        ]);

        $this->load($params);
        
        $query->andFilterWhere([
            'is_active' => $this->status
        ]);
        $query->andFilterWhere(['like', 'mst_banner.name', $this->name]);
        
        return $dataProvider;
    }
}
