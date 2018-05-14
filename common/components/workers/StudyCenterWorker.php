<?php
namespace common\components\workers;

/**
 * Description of StudyCenterWorker
 *
 * @author Ravi Sikarwar
 */
class StudyCenterWorker
{

    private $filePath;

    public function __construct($filePath)
    {
        $this->filePath = $filePath;
    }

    public function import()
    {
        $row = 1;

        try {
            $errors = [];
            $successRecords = 0;
            $failedRecords = 0;

            if (($handle = fopen($this->filePath, "r")) !== FALSE) {
                while (($data = fgetcsv($handle, 1000, ",")) !== false)
                {
                    if ($row == 1) { // skip first column name row
                        $row++;
                        continue;
                    }
                    
                    //echo '<pre>';print_r($data);
                    
                    
                }
                die;
                
            }
        }
        catch (Exception $ex) {
            // continue
        }
        return [
            'errors' => $errors,
            'failedRecords' => $failedRecords,
            'successRecords' => $successRecords
        ];
    }

}
