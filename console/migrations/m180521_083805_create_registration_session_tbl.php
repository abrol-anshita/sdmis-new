<?php

use yii\db\Migration;

/**
 * Class m180521_083805_create_registration_session_tbl
 */
class m180521_083805_create_registration_session_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `registration_session` (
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
            UNIQUE KEY `guid_UNIQUE` (`guid`),
            UNIQUE KEY `name_UNIQUE` (`name`)
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180521_083805_create_registration_session_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180521_083805_create_registration_session_tbl cannot be reverted.\n";

        return false;
    }
    */
}
