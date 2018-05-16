<?php

use yii\db\Migration;

/**
 * Class m180516_115230_alter_country_tbl
 */
class m180516_115230_alter_country_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `country`   
          ADD COLUMN `code` VARCHAR(2) NOT NULL AFTER `name`, 
          DROP PRIMARY KEY,
          ADD PRIMARY KEY (`code`),
          ADD  UNIQUE INDEX `unique_id` (`id`);
        ")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180516_115230_alter_country_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180516_115230_alter_country_tbl cannot be reverted.\n";

        return false;
    }
    */
}
