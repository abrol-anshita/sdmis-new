<?php

use yii\db\Migration;

/**
 * Class m180510_192333_alter_table_district
 */
class m180510_192333_alter_table_district extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `district`   
  DROP COLUMN `is_required`;
")->execute();
        $this->db->createCommand("ALTER TABLE  `district`   
  CHANGE `is_deleted` `is_deleted` TINYINT(1) DEFAULT 0  NULL;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180510_192333_alter_table_district cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180510_192333_alter_table_district cannot be reverted.\n";

        return false;
    }
    */
}
