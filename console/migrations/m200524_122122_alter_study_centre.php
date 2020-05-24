<?php

use yii\db\Migration;

/**
 * Class m200524_122122_alter_study_centre
 */
class m200524_122122_alter_study_centre extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `nios_v5`.`study_center`
            ADD COLUMN `media_id1` INT(11) NULL AFTER `ifsc_code`,
            ADD COLUMN `media_id2` INT(11) NULL AFTER `media_id1`,
            ADD CONSTRAINT `study_center_media_id1` FOREIGN KEY (`media_id1`) REFERENCES `nios_v5`.`media`(`id`),
            ADD CONSTRAINT `study_center_media_id2` FOREIGN KEY (`media_id2`) REFERENCES `nios_v5`.`media`(`id`);")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200524_122122_alter_study_centre cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200524_122122_alter_study_centre cannot be reverted.\n";

        return false;
    }
    */
}
