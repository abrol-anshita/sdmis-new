<?php
use yii\helpers\Url;

$documents = [];
if (!empty($model->id)) {
    $memberDocument = \common\models\SubjectExpertDocument::findBySubjectExpertId($model->id, [
                'selectCols' => [
                    'media.id AS mediaId', 'media.filename', 'media.cdn_path', 'media.media_type', 'subject_expert_document.*'
                ],
                'joinMedia' => 'innerJoin',
                'resultCount' => \common\models\caching\ModelCache::RETURN_ALL]);
    if (!empty($memberDocument)) {
        foreach ($memberDocument as $docs) {
            $documents[] = [
                'id' => $docs['id'],
                'mediaType' => $docs['media_type'],
                'type' => $docs['type'],
                'mediaId' => $docs['mediaId'],
                'fileName' => $docs['filename'],
                'cdnPath' => Yii::$app->amazons3->getPrivateMediaUrl($docs['cdn_path'] ),
                'modified_date' => $docs['created_on']
            ];
        }
    }
}
?>

<section class="widget__wrapper">
    <div class="is__review-container">

        <div class="is__review-section has-margin-top-20">
            
                <div class="is__review-section--title">
                    <span class="text">DOCUMENTS</span>
                    <a class="icon" href="<?=\yii\helpers\Url::toRoute(['subject-expert/upload-document', 'guid' => $model->guid])?>"><span class="fa fa-pencil"></span></a>
                </div>
                <?php if (!empty($documents)): ?>
                    <ul class="is__review-section__img-wrap">
                        <?php foreach ($documents as $value): ?>
                            
                            <li class="danger">
                                <figure  data-fancybox="gallery" href="<?= Yii::$app->amazons3->getPrivateMediaUrl($value['cdnPath']) ?>">
                                    <img src="<?= Yii::$app->amazons3->getPrivateMediaUrl($value['cdnPath']) ?>" alt="image">
                                </figure>
                                <div class="content-section">
                                    
                                    <div class="content-section--title">
                                        <?= \common\models\SubjectExpertDocument::getTypeName($value['type']) ?>
                                        <small>
                                            Doc Upload/Re-upload On:<?= (!empty($value['created_on']) && $value['created_on'] <= time()) ? '(' . date('d-F-Y h:i A', $value['created_on']) . ')' : '' ?>
                                        </small>
                                        <small>
                                            <?= (!empty($value['modified_date']) && $value['modified_date'] <= time()) ? 'Doc commented On (' . date('d-F-Y h:i A', $value['modified_date']) . ')' : '' ?>
                                        </small>
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-center no-data  top-padding" style="padding: 20px;">No Document(s) found.</p>
                <?php endif; ?>
            
        </div>
    </div>
</section>
