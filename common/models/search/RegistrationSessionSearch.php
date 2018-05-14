<?php
namespace common\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\RegistrationSession;
/**
 * Description of RegistrationSessionSearch
 *
 * @author Azam
 */
class RegistrationSessionSearch extends RegistrationSession
{    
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
        $query = RegistrationSession::find()
                ->where('registration_session.is_deleted = :isDeleted', [':isDeleted' => \common\models\caching\ModelCache::IS_DELETED_NO]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);
        
        $query->andFilterWhere(['like', 'registration_session.name', $this->name]);
        $query->orderBy(['registration_session.created_on' => SORT_DESC]);

        return $dataProvider;
    }
}
