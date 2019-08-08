<?php

use yii\db\Migration;

/**
 * Class m190808_051321_alter_block_date_tbl
 */
class m190808_051321_alter_block_date_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `block_date`   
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
        echo "m190808_051321_alter_block_date_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m190808_051321_alter_block_date_tbl cannot be reverted.\n";

        return false;
    }
    */
}
