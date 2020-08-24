<?php

use yii\db\Migration;

/**
 * Class m200824_115503_alter_video_gallery_tbl
 */
class m200824_115503_alter_video_gallery_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `video_gallery`   
            ADD COLUMN `type` TINYINT(1) DEFAULT 1  NOT NULL AFTER `subject_code`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200824_115503_alter_video_gallery_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200824_115503_alter_video_gallery_tbl cannot be reverted.\n";

        return false;
    }
    */
}
