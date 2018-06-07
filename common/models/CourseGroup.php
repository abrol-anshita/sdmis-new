<?php

namespace common\models;

use Yii;
use common\models\base\CourseGroup as BaseCourseGroup;

/**
 * Description of CourseGroup
 *
 * @author Azam
 */
class CourseGroup extends BaseCourseGroup {

    public $subject_code;

    public function rules() {
        $baseRules = parent::rules();
        $myRules = [
            [['subject_code'], 'integer'],
        ];

        return \yii\helpers\ArrayHelper::merge($baseRules, $myRules);
    }

    /**
     * @inheritdoc
     */
    public function behaviors() {
        return [
            [
                'class' => \yii\behaviors\TimestampBehavior::className(),
                'attributes' => [
                    \yii\db\ActiveRecord::EVENT_BEFORE_INSERT => ['modified_on', 'created_on'],
                    \yii\db\ActiveRecord::EVENT_BEFORE_UPDATE => ['modified_on'],
                ],
            ],
            \components\behaviors\GuidBehavior::className()
        ];
    }

    public function afterSave($insert, $changedAttributes) {
        if (!empty($this->subject_code) && is_array($this->subject_code)) {
            foreach ($this->subject_code as $value) {
                $courseGroupSubject = new \common\models\CourseGroupSubject;
                $courseGroupSubject->course_group_id = $this->id;
                $courseGroupSubject->subject_code = $value;
                $courseGroupSubject->save();
            }
        }
        parent::afterSave($insert, $changedAttributes);
    }

    private static function findByParams($params = []) {
        $modelAQ = self::find();
        $tableName = self::tableName();

        if (isset($params['selectCols']) && !empty($params['selectCols'])) {
            $modelAQ->select($params['selectCols']);
        } else {
            $modelAQ->select($tableName . '.*');
        }

        if (isset($params['id'])) {
            $modelAQ->andWhere($tableName . '.id =:id', [':id' => $params['id']]);
        }

        if (isset($params['guid'])) {
            $modelAQ->andWhere($tableName . '.guid =:guid', [':guid' => $params['guid']]);
        }

        return (new caching\ModelCache)->getOrSetByParams($modelAQ, $params);
    }

    public static function findById($id, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['id' => $id], $params));
    }

    public static function findByGuid($guid, $params = []) {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['guid' => $guid], $params));
    }

    public static function getParentCourseListDropdown() {
        $parentList = self::findByParams([
                    'isDeleted' => caching\ModelCache::IS_DELETED_NO,
                    'status' => caching\ModelCache::IS_ACTIVE_YES,
                    'resultCount' => caching\ModelCache::RETURN_ALL
        ]);

        $courseGroup = [];
        foreach ($parentList as $list) {
            $courseGroup[$list['id']] = $list['name'];
        }

        return $courseGroup;
    }

}
