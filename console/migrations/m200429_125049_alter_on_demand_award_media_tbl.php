<?php

use yii\db\Migration;

/**
 * Class m200429_125049_alter_on_demand_award_media_tbl
 */
class m200429_125049_alter_on_demand_award_media_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `ondemand_award_media` DROP FOREIGN KEY `ondemand_award_media_created_by`;
            ALTER TABLE `ondemand_award_media` ADD CONSTRAINT `ondemand_award_media_created_by` FOREIGN KEY (`created_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION;
            ALTER TABLE `ondemand_award_media` DROP FOREIGN KEY `ondemand_award_media_modified_by`;
            ALTER TABLE `ondemand_award_media` ADD CONSTRAINT `ondemand_award_media_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user`(`id`) ON UPDATE NO ACTION;")
        ->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200429_125049_alter_on_demand_award_media_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200429_125049_alter_on_demand_award_media_tbl cannot be reverted.\n";

        return false;
    }
    */
}
