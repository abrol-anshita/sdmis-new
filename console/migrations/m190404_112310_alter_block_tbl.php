<?php

use yii\db\Migration;

/**
 * Class m190404_112310_alter_block_tbl
 */
class m190404_112310_alter_block_tbl extends Migration
{

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        Yii::$app->db->createCommand("ALTER TABLE `block`   
            CHANGE `code` `code` SMALLINT(2) NOT NULL,
            CHANGE `stream_code` `stream_code` TINYINT(1) NOT NULL,
            CHANGE `name` `name` VARCHAR(30) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
            CHANGE `reference_code` `reference_code` VARCHAR(1) CHARSET latin1 COLLATE latin1_swedish_ci NOT NULL,
           DROP FOREIGN KEY `block_stream_code`;")->execute();
        
        Yii::$app->db->createCommand("ALTER TABLE `block`  
            ADD CONSTRAINT `block_stream_code` FOREIGN KEY (`stream_code`) REFERENCES `stream`(`code`) ON UPDATE NO ACTION;")->execute();
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m190404_112310_alter_block_tbl cannot be reverted.\n";

        return false;
    }

    /*
      // Use up()/down() to run migration code without a transaction.
      public function up()
      {

      }

      public function down()
      {
      echo "m190404_112310_alter_block_tbl cannot be reverted.\n";

      return false;
      }
     */
}
