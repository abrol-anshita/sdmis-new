<?php

use yii\db\Migration;

/**
 * Class m190701_100057_create_account_head_tbl
 */
class m190701_100057_create_account_head_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `account_head` (
            `code` int(2) NOT NULL,
            `guid` varchar(36) CHARACTER SET utf8 NOT NULL,
            `title` varchar(100) CHARACTER SET utf8 NOT NULL,
            `parent_code` int(6) DEFAULT NULL,
            `is_active` int(1) NOT NULL DEFAULT '1',
            `is_delete` int(1) NOT NULL DEFAULT '0',
            `created_by` int(1) DEFAULT NULL,
            `created_on` int(11) DEFAULT NULL,
            PRIMARY KEY (`code`),
            UNIQUE KEY `code` (`code`),
            UNIQUE KEY `guid` (`guid`),
            KEY `account_head_created_by` (`created_by`),
            KEY `account_head_parent_code` (`parent_code`),
            CONSTRAINT `account_head_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`),
            CONSTRAINT `account_head_parent_code` FOREIGN KEY (`parent_code`) REFERENCES `account_head` (`code`)
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190701_100057_create_account_head_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190701_100057_create_account_head_tbl cannot be reverted.\n";

        return false;
    }
    */
}
