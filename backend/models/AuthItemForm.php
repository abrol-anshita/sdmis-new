<?php

namespace backend\models;

use Yii;
use common\models\AuthItem;
use common\models\caching\ModelCache;
use yii\base\Model;

/**
 * Description of AuthItemForm
 *
 * @author Kawal 
 */
class AuthItemForm extends Model
{

    public $guid;
    public $name;
    public $description;
    public $type;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['name', 'type'], 'required'],
            [['guid', 'name', 'description'], 'string'],
            [['type'], 'integer'],
        ];
    }

    public function save()
    {
        $roleGuid = $this->guid;
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if (!empty($roleGuid)) {
                $model = AuthItem::findByGuid($roleGuid, ['resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new \components\exceptions\AppException("Oops! You trying to access this role doesn't exist or deleted.");
                }
            } else {
                $model = new AuthItem;
                $model->loadDefaultValues(TRUE);
            }
            $model->attributes = $this->attributes;
            if (!$model->save()) {
                $this->addErrors($model->getErrors());
                return FALSE;
            }

            $transaction->commit();
            return TRUE;
        } catch (\Exception $ex) {

            $transaction->rollBack();
            throw $ex;
        }
    }
}
