<?php

use yii\db\Migration;

/**
 * Class m180521_124810_alter_fee_detail_tbl
 */
class m180521_124810_alter_fee_detail_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `fee_detail`   
            CHANGE `created_on` `created_on` INT(11) NULL,
            CHANGE `created_by` `created_by` INT(11) NULL,
            CHANGE `modified_on` `modified_on` INT(11) NULL,
            CHANGE `modified_by` `modified_by` INT(11) NULL;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180521_124810_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180521_124810_alter_fee_detail_tbl cannot be reverted.\n";

        return false;
    }
    */
}
