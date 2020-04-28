<?php

use yii\db\Migration;

/**
 * Class m200428_132302_alter_ondemandaward_tbl
 */
class m200428_132302_alter_ondemandaward_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `ondemand_award`   
  CHANGE `fictitious_rllno` `fictitious_rollno` INT(11) NOT NULL,
  ADD COLUMN `marks` FLOAT(5,2) NULL AFTER `fictitious_rollno`;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m200428_132302_alter_ondemandaward_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m200428_132302_alter_ondemandaward_tbl cannot be reverted.\n";

        return false;
    }
    */
}
