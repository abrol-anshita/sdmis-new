<?php

namespace common\models;

use Yii;
use common\models\base\BulkTransactionDetail as BaseBulkTransactionDetail;
/**
 * Description of BulkTransactionDetail
 *
 * @author Nitish
 */
class BulkTransactionDetail extends BaseBulkTransactionDetail
{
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
            [
                'class' => \components\behaviors\PurifyStringBehavior::className(),
                'attributes' => ['study_centre_id','student_id','student_fee_id','bulk_transaction_id']
            ],
            [
                'class' => \components\behaviors\PurifyValidateBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => [
                        'study_centre_id' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'student_fee_id' => 'cleanEncodeUTF8',
                        'bulk_transaction_id' => 'cleanEncodeUTF8',
                    ],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => [
                        'study_centre_id' => 'cleanEncodeUTF8',
                        'student_id' => 'cleanEncodeUTF8',
                        'student_fee_id' => 'cleanEncodeUTF8',
                        'bulk_transaction_id' => 'cleanEncodeUTF8',
                    ]
                ]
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

        if (isset($params['joinBulkTransaction'])) {
            $modelAQ->{$params['joinBulkTransaction']}('bulk_transaction', 'bulk_transaction.id = bulk_transaction_detail.bulk_transaction_id');
            if (isset($params['payStatus'])) {
                if (is_array($params['payStatus'])) {
                    $modelAQ->andWhere(['in', 'bulk_transaction.status', $params['payStatus']]);
                } else {
                    $modelAQ->andWhere('bulk_transaction.status =:payStatus', [':payStatus' => $params['payStatus']]);
                }
            }
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }
        
        if (isset($params['studyCentreId'])) {
            $modelAQ->andWhere($tableName . '.study_centre_id =:studyCentreId', [':studyCentreId' => $params['studyCentreId']]);
        }
        
        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['studentFeeId'])) {
            $modelAQ->andWhere($tableName . '.student_fee_id =:studentFeeId', [':studentFeeId' => $params['studentFeeId']]);
        }

        if (isset($params['greaterCreatedOn'])) {
            $modelAQ->andWhere(['>=', $tableName . '.created_on', $params['greaterCreatedOn']]);
        }

        // echo $modelAQ->createCommand()->getRawSql();die;
        
        if (isset($params['bulkTransactionId'])) {
            $modelAQ->andWhere($tableName . '.bulk_transaction_id =:bulkTransactionId', [':bulkTransactionId' => $params['bulkTransactionId']]);
        }
        
        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }
    
    public static function findByStudyCentreId($studyCentreId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studyCentreId' => $studyCentreId], $params));
    }
    
    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
    
    public static function findByStudentFeeId($studentFeeId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentFeeId' => $studentFeeId], $params));
    }
    
    public static function findByBulkTransactionId($bulkTransactionId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['bulkTransactionId' => $bulkTransactionId], $params));
    }
    
    public function createTransaction($data)
    {
        try {
            $model = new BulkTransactionDetail;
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
