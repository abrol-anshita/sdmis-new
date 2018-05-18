<?php

use yii\db\Migration;

/**
 * Class m180518_024913_alter_country_tbl
 */
class m180518_024913_alter_country_tbl extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->db->createCommand("ALTER TABLE `country`   
  CHANGE `code` `code` SMALLINT NOT NULL;
")->execute();

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m180518_024913_alter_country_tbl cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m180518_024913_alter_country_tbl cannot be reverted.\n";

        return false;
    }
    */
}
