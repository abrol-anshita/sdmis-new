<?php

namespace common\models\base;

use Yii;

/**
 * This is the model class for table "center_registration_document".
 *
 * @property int $id
 * @property int $center_registration_id
 * @property int $media_id
 * @property int $type
 * @property int $is_approved
 * @property int $modified_by
 * @property int $modified_on
 *
 * @property User $modifiedBy
 * @property CenterRegistration $centerRegistration
 * @property Media $media
 */
class CenterRegistrationDocument extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'center_registration_document';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['center_registration_id', 'media_id'], 'required'],
            [['center_registration_id', 'media_id', 'type', 'is_approved', 'modified_by', 'modified_on'], 'integer'],
            [['modified_by'], 'exist', 'skipOnError' => true, 'targetClass' => User::className(), 'targetAttribute' => ['modified_by' => 'id']],
            [['center_registration_id'], 'exist', 'skipOnError' => true, 'targetClass' => CenterRegistration::className(), 'targetAttribute' => ['center_registration_id' => 'id']],
            [['media_id'], 'exist', 'skipOnError' => true, 'targetClass' => Media::className(), 'targetAttribute' => ['media_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'center_registration_id' => 'Center Registration ID',
            'media_id' => 'Media ID',
            'type' => 'Type',
            'is_approved' => 'Is Approved',
            'modified_by' => 'Modified By',
            'modified_on' => 'Modified On',
        ];
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getModifiedBy()
    {
        return $this->hasOne(User::className(), ['id' => 'modified_by']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCenterRegistration()
    {
        return $this->hasOne(CenterRegistration::className(), ['id' => 'center_registration_id']);
    }

    /**
     * @return \yii\db\ActiveQuery
     */
    public function getMedia()
    {
        return $this->hasOne(Media::className(), ['id' => 'media_id']);
    }
}
