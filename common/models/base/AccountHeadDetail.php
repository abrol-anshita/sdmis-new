<?php

namespace common\models\base;

use Yii;

/**
 * NOTE: ---------------------------------- Account Head Details table does not exist in the live database.
 */

/**
 * This is the model class for table "account_head_detail".
 *
 * @property int $code
 * @property string $guid
 * @property string $title
 * @property int $account_head_code
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int $created_on
 *
 * @property AccountHead $accountHeadCode
 * @property StudentFee[] $studentFees
 */
class AccountHeadDetail extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'account_head_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'title', 'account_head_code'], 'required'],
            [['code', 'account_head_code', 'is_active', 'is_deleted', 'created_by', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['title'], 'string', 'max' => 100],
            [['code'], 'unique'],
            [['guid'], 'unique'],
            [['account_head_code', 'code'], 'unique', 'targetAttribute' => ['account_head_code', 'code']],
            [['account_head_code'], 'exist', 'skipOnError' => true, 'targetClass' => AccountHead::className(), 'targetAttribute' => ['account_head_code' => 'code']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'code' => Yii::t('app', 'Code'),
            'guid' => Yii::t('app', 'Guid'),
            'title' => Yii::t('app', 'Title'),
            'account_head_code' => Yii::t('app', 'Account Head Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccountHeadCode()
    {
        return $this->hasOne(AccountHead::className(), ['code' => 'account_head_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::className(), ['account_head_code' => 'account_head_code', 'account_sub_head' => 'code']);
    }
}
