<?php

use yii\db\Migration;

/**
 * Class m180514_175446_add_study_medium_tbl
 */
class m180514_175446_add_study_medium_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `study_medium` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `guid` varchar(40) NOT NULL,
                `name` varchar(100) NOT NULL,
                `is_active` tinyint(1) DEFAULT '1',
                `is_deleted` tinyint(1) DEFAULT '0',
                `created_on` int(11) DEFAULT NULL,
                `created_by` int(11) DEFAULT NULL,
                `modified_on` int(11) DEFAULT NULL,
                `modified_by` int(11) DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `study_medium_guid` (`guid`),
                UNIQUE KEY `study_medium_name` (`name`),
                KEY `study_medium_created_by` (`created_by`),
                KEY `study_medium_modified_by` (`modified_by`),
                CONSTRAINT `study_medium_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
                CONSTRAINT `study_medium_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION
        ); ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180514_175446_add_study_medium_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180514_175446_add_study_medium_tbl cannot be reverted.\n";

        return false;
    }
    */
}
