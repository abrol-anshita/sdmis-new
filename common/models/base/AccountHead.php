<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "account_head".
 *
 * @property int $code
 * @property string $guid
 * @property string $title
 * @property int $parent_code
 * @property int $is_active
 * @property int $is_delete
 * @property int $created_by
 * @property int $created_on
 *
 * @property User $createdBy
 * @property AccountHead $parentCode
 * @property AccountHead[] $accountHeads
 * @property StudentFee[] $studentFees
 */
class AccountHead extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'account_head';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['code', 'guid', 'title'], 'required'],
            [['code', 'parent_code', 'is_active', 'is_delete', 'created_by', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['title'], 'string', 'max' => 100],
            [['code'], 'unique'],
            [['guid'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['parent_code'], 'exist', 'skipOnError' => true, 'targetClass' => AccountHead::className(), 'targetAttribute' => ['parent_code' => 'code']],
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
            'parent_code' => Yii::t('app', 'Parent Code'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_delete' => Yii::t('app', 'Is Delete'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'created_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getParentCode()
    {
        return $this->hasOne(AccountHead::className(), ['code' => 'parent_code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccountHeads()
    {
        return $this->hasMany(AccountHead::className(), ['parent_code' => 'code']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStudentFees()
    {
        return $this->hasMany(StudentFee::className(), ['account_head' => 'parent_code', 'account_sub_head' => 'code']);
    }
}
