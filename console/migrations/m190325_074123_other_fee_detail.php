<?php

use yii\db\Migration;

/**
 * Class m190325_074123_other_fee_detail
 */
class m190325_074123_other_fee_detail extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("CREATE TABLE `other_fee_detail` (
                `other_fees_id` int(11) NOT NULL,
                `component_type` varchar(255) DEFAULT NULL,
                `component_amount` decimal(10,2) DEFAULT NULL,
                `unit_rate` float DEFAULT NULL,
                `no_of_unit` int(11) DEFAULT NULL,
                `created_on` int(11) DEFAULT NULL,
                `modified_on` int(11) DEFAULT NULL,
                KEY `other_fee_detail_other_fees_id_idx` (`other_fees_id`),
                CONSTRAINT `other_fee_detail_other_fees_id` FOREIGN KEY (`other_fees_id`) REFERENCES `other_fee` (`id`) ON UPDATE NO ACTION
              ) ENGINE=InnoDB DEFAULT CHARSET=latin1;
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190325_074123_other_fee_detail cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190325_074123_other_fee_detail cannot be reverted.\n";

        return false;
    }
    */
}
