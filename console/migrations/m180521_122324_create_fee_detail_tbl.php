<?php

use yii\db\Migration;

/**
 * Class m180521_122324_create_fee_detail_tbl
 */
class m180521_122324_create_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("CREATE TABLE `fee_detail` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `guid` varchar(40) NOT NULL,
            `fee_id` int(11) NOT NULL,
            `fee_type_id` int(3) NOT NULL,
            `amount` double NOT NULL,
            `is_active` tinyint(1) NOT NULL,
            `created_on` int(11) NOT NULL,
            `created_by` int(11) NOT NULL,
            `modified_on` int(11) NOT NULL,
            `modified_by` int(11) NOT NULL,
            KEY `fee_details_id` (`id`),
            KEY `fee_details_fee_type_id` (`fee_type_id`),
            KEY `fee_details_fee_id_id` (`fee_id`),
            CONSTRAINT `fee_details_fee_id` FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`) ON UPDATE NO ACTION ON DELETE RESTRICT
          ) ENGINE=InnoDB DEFAULT CHARSET=latin1
          ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180521_122324_create_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180521_122324_create_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
