<?php

namespace common\models;

use Yii;
use common\models\base\Transaction as BaseTransaction;

/**
 * Description of Transaction
 *
 * @author Ravi
 */
class Transaction extends BaseTransaction
{

    const TYPE_PAYU = 'payu';

    private $payuPrefix = 'PU-';

    const TYPE_STATUS_PAID = 'PAID';
    const TYPE_STATUS_FAILED = 'FAILED';
    const TYPE_STATUS_PENDING = 'PENDING';
    const TYPE_STATUS_FOR_APPROVAL = 'APPROVAL';
    const TYPE_STATUS_FOR_CREATED = 'CREATED';
    const MODULE_FEE = 'FEE';
    const MODULE_REGISTRATION = 'REGISTRATION';

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
        ];
    }

    private static function findByParams($params = [])
    {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        }
        else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        if (isset($params['courseCode'])) {
            $modelAQ->andWhere($tableName . '.course_code =:courseCode', [':courseCode' => $params['courseCode']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public function createTransactionId($perfix)
    {
        while (true)
        {
            $transactionId = $perfix . '_' . rand(10000, 99999999);
            $exists = Transaction::find()->where('transaction_id = :transactionId ', [':transactionId' => $transactionId])->exists();
            if (!$exists) {
                break;
            }
        }
        return $transactionId;
    }

    public function createTransaction($data)
    {
        try {
            $model = new Transaction;
            $model->isNewRecord = TRUE;
            $model->setAttributes($data);
            if (!$model->save()) {
                return FALSE;
            }
        }
        catch (\Exception $ex) {
            return FALSE;
        }
        return $model->id;
    }

}
