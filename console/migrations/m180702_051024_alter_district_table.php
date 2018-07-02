<?php

use yii\db\Migration;

/**
 * Class m180702_051024_alter_district_table
 */
class m180702_051024_alter_district_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("DELETE FROM district WHERE code IN (912931,912934)")->execute();
        $this->db->createCommand("ALTER TABLE `district`   
  ADD  UNIQUE INDEX `unique_composite_name_state_code` (`state_code`, `name`);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180702_051024_alter_district_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180702_051024_alter_district_table cannot be reverted.\n";

        return false;
    }
    */
}
