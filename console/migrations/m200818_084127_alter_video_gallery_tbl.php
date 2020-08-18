<?php

use yii\db\Migration;

/**
 * Class m200818_084127_alter_video_gallery_tbl
 */
class m200818_084127_alter_video_gallery_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `video_gallery`   
            ADD COLUMN `subject_code` SMALLINT(10) NULL AFTER `medium_code`,
            ADD CONSTRAINT `video_gallery_subject_code` FOREIGN KEY (`subject_code`) REFERENCES `subject`(`code`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200818_084127_alter_video_gallery_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200818_084127_alter_video_gallery_tbl cannot be reverted.\n";

        return false;
    }
    */
}
