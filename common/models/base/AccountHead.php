<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "account_head".
 *
 * @property int $code
 * @property string $guid
 * @property string $title
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_by
 * @property int $created_on
 *
 * @property AccountHeadDetail[] $accountHeadDetails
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
            [['code', 'is_active', 'is_deleted', 'created_by', 'created_on'], 'integer'],
            [['guid'], 'string', 'max' => 36],
            [['title'], 'string', 'max' => 100],
            [['guid'], 'unique'],
            [['title'], 'unique'],
            [['code'], 'unique'],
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
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_by' => Yii::t('app', 'Created By'),
            'created_on' => Yii::t('app', 'Created On'),
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAccountHeadDetails()
    {
        return $this->hasMany(AccountHeadDetail::className(), ['account_head_code' => 'code']);
    }
}
