<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "board".
 *
 * @property int $id
 * @property string $guid
 * @property string $name
 * @property int $toc_min_year_limit
 * @property int $toc_max_year_limit
 * @property int $toc_subjects_limit
 * @property int $is_active
 * @property int $is_deleted
 * @property int $created_on
 * @property int $created_by
 * @property int $modified_on
 * @property int $modified_by
 *
 * @property User $createdBy
 * @property User $modifiedBy
 */
class Board extends \yii\db\ActiveRecord
{
    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'board';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['guid', 'name', 'toc_min_year_limit', 'toc_max_year_limit', 'toc_subjects_limit', 'code'], 'required'],
            [['is_active', 'is_deleted', 'toc_min_year_limit', 'toc_max_year_limit', 'toc_subjects_limit', 'created_on', 'created_by', 'modified_on', 'modified_by'], 'integer'],
            [['guid'], 'string', 'max' => 40],
            [['code'], 'string', 'max' => 10],
            [['name'], 'string', 'max' => 255],
            [['guid', 'code'], 'unique'],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['created_by' => 'id']],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => Yii::t('app', 'ID'),
            'guid' => Yii::t('app', 'Guid'),
            'name' => Yii::t('app', 'Name'),
            'toc_min_year_limit' => Yii::t('app', 'Toc Min Year Limit'),
            'toc_max_year_limit' => Yii::t('app', 'Toc Max Year Limit'),
            'toc_subjects_limit' => Yii::t('app', 'Toc Subjects Limit'),
            'is_active' => Yii::t('app', 'Is Active'),
            'is_deleted' => Yii::t('app', 'Is Deleted'),
            'created_on' => Yii::t('app', 'Created On'),
            'created_by' => Yii::t('app', 'Created By'),
            'modified_on' => Yii::t('app', 'Modified On'),
            'modified_by' => Yii::t('app', 'Modified By'),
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
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }
}
