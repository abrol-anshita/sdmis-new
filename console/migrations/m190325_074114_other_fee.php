<?php

use yii\db\Migration;

/**
 * Class m190325_074114_other_fee
 */
class m190325_074114_other_fee extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("CREATE TABLE `other_fee` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `reference_type` tinyint(1) NOT NULL,
            `reference_id` int(11) NOT NULL,
            `module` enum('RENEWAL_FEES') DEFAULT NULL,
            `total_fee` decimal(10,2) DEFAULT NULL,
            `status` tinyint(4) DEFAULT '0',
            `created_on` int(11) DEFAULT NULL,
            `created_by` int(11) DEFAULT NULL,
            `modified_on` int(11) DEFAULT NULL,
            `modified_by` int(11) DEFAULT NULL,
            PRIMARY KEY (`id`),
            KEY `other_fees_created_by` (`created_by`),
            KEY `other_fees_modified_by` (`modified_by`),
            CONSTRAINT `other_fees_created_by` FOREIGN KEY (`created_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION,
            CONSTRAINT `other_fees_modified_by` FOREIGN KEY (`modified_by`) REFERENCES `user` (`id`) ON UPDATE NO ACTION
          ) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190325_074114_other_fee cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190325_074114_other_fee cannot be reverted.\n";

        return false;
    }
    */
}
