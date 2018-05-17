<?php

use yii\db\Migration;

/**
 * Class m180516_120335_alter_country_table
 */
class m180516_120335_alter_country_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `country`   
  DROP INDEX `unique_id`,
  ADD  INDEX `country_id` (`id`);
")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180516_120335_alter_country_table cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180516_120335_alter_country_table cannot be reverted.\n";

        return false;
    }
    */
}
