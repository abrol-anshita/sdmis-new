<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "log_study_center_api".
 *
 * @property int $id
 * @property string $source
 * @property string|null $request
 * @property string|null $response
 * @property int|null $created_by
 * @property int|null $created_on
 *
 * @property User $createdBy
 */
class LogStudyCenterApi extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'log_study_center_api';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['source'], 'required'],
            [['created_by', 'created_on'], 'integer'],
            [['source'], 'string', 'max' => 32],
            [['request'], 'string', 'max' => 512],
            [['response'], 'string', 'max' => 2048],
            [['created_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['created_by' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'source' => 'Source',
            'request' => 'Request',
            'response' => 'Response',
            'created_by' => 'Created By',
            'created_on' => 'Created On',
        ];
    }

    /**
     * Gets query for [[CreatedBy]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }
}
