<?php

namespace common\models;

use Yii;
use common\models\base\StudentDocumentArchive as BaseStudentDocumentArchive;

/**
 * Description of StudentDocumentArchive
 *
 * @author Pawan Kumar
 */
class StudentDocumentArchive extends BaseStudentDocumentArchive
{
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

        if (isset($params['studentId'])) {
            $modelAQ->andWhere($tableName . '.student_id =:studentId', [':studentId' => $params['studentId']]);
        }
        
        if (isset($params['type'])) {
            $modelAQ->andWhere($tableName . '.type =:type', [':type' => $params['type']]);
        }
        
        if (isset($params['mediaId'])) {
            $modelAQ->andWhere($tableName . '.media_id =:mediaId', [':mediaId' => $params['mediaId']]);
        }
        
        if (isset($params['isPendingOrRejectedOrReUploadedDoc'])) {
            $modelAQ->andWhere(['IN', $tableName.'.is_approved', [self::IS_APPROVED_NO, self::IS_REJECTED_YES, self::IS_RE_UPLOADED]]);
        }
        
        if (isset($params['rejectedOnly'])) {
            $modelAQ->andWhere($tableName . '.is_approved =:rejectedOnly', [':rejectedOnly' => self::IS_REJECTED_YES]);
        }
        
        if (isset($params['pendingOnly'])) {
            $modelAQ->andWhere($tableName.'.is_approved = :pendingOnly', [':pendingOnly' => self::IS_APPROVED_NO]);
        }
        
        if (isset($params['reUploadedOnly'])) {
            $modelAQ->andWhere($tableName.'.is_approved = :reUploadedOnly', [':reUploadedOnly' => self::IS_RE_UPLOADED]);
        }
        
        if (isset($params['pending'])) {
            $modelAQ->andWhere(['IN', $tableName.'.is_approved', [self::IS_APPROVED_NO, ]]);
            $modelAQ->andWhere($tableName.'.is_approved != :noRejected ', ['noRejected' => self::IS_REJECTED_YES]);
        }
        
        if (isset($params['joinMedia'])) {
            $modelAQ->innerJoin('media', 'media.id = student_document_archive.media_id');
        }
        if (isset($params['leftJoinMedia'])) {
            $modelAQ->leftJoin('media', 'media.id = student_document_archive.media_id');
        }

        if (isset($params['modifiedBy'])) {
            $modelAQ->andWhere($tableName . '.modified_by =:modifiedBy', [':modifiedBy' => $params['modifiedBy']]);
        }
        
        if (isset($params['modifiedDate'])) {
            $modelAQ->andWhere($tableName . '.modified_date =:modifiedDate', [':modifiedDate' => $params['modifiedDate']]);
        }

        return (new caching\ModelCache(self::className(), $params))->getOrSetByParams($modelAQ, $params);
    }

    public static function findByStudentId($studentId, $params = [])
    {
        return self::findByParams(\yii\helpers\ArrayHelper::merge(['studentId' => $studentId], $params));
    }
}
