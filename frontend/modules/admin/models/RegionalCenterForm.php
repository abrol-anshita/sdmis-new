<?php

namespace frontend\modules\admin\models;

use Yii;
use common\models\RegionalCenter;
use common\models\caching\ModelCache;
/**
 * Description of RegionalCenterForm
 *
 * @author Pawan Kumar
 */
class RegionalCenterForm extends \yii\base\Model
{
    public $id;
    public $guid;
    public $name;
    public $is_active;
    public $modified_by;
    public $created_by;

    public function rules()
    {
        return [
            [['name'], 'required'],
            [['id', 'is_active', 'modified_by', 'created_by'], 'integer'],
            [['name'], 'string', 'max' => 255],
            [['guid'], 'string', 'max' => 36],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\base\User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\base\User::className(), 'targetAttribute' => ['created_by' => 'id']],
        ];
    }
    
    public function save()
    {
        $transaction = \Yii::$app->db->beginTransaction();
        try {
            if ($this->id > 0) {
                $model = RegionalCenter::findById($this->id, ['guid' => $this->guid, 'resultFormat' => ModelCache::RETURN_TYPE_OBJECT]);
                if ($model === NULL) {
                    throw new Exception("Forbidden access.");
                }
            }
            else {
                $model = new RegionalCenter;
                $model->loadDefaultValues(TRUE);
            }

            $model->setAttributes($this->attributes);
            if (empty($model->created_by)) {
                $model->setAttribute('created_by', Yii::$app->user->id);
            }

            if (!empty($this->name)) {
                $model->setAttribute('name', preg_replace("/\s+/", " ", $this->name));
            }

            if (!$model->save()) {
                $this->addErrors($model->getErrors());
                $transaction->rollBack();
                return FALSE;
            }

            $transaction->commit();

            return TRUE;
        }
        catch (\Exception $ex) {
            $transaction->rollBack();
            throw $ex;
        }
    }

}
