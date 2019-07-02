<?php

namespace sdk;
/**
 * Description of Result
 *
 * @author Pawan Kumar
 */
class Result extends \sdk\base\Result
{
    /*
     * Get List of Results data
     * 
     * @param array $params
     * @return array
     */

    public function getAll($params = [])
    {
        $results = parent::getAll($params);
        $resultsArr = [];
        if (count($results) > 0) {
            foreach ($results as $result) {
                $resultsArr[] = $this->buildArray($result);
            }
        }
   
        return $resultsArr;
    }

    /**
     * Get details of single
     * 
     * @param array $params
     * @return array
     */
    public function get($enrollment, $params = [], $throwExceptionIfNotFound = true)
    {

        $result = parent::get(\yii\helpers\ArrayHelper::merge(['enrollment' => $enrollment], $params));

        if (isset($result['id']) && $result['id'] > 0) {
            return $this->buildArray($result);
        }
        else if ($throwExceptionIfNotFound) {
            throw new \components\exceptions\AppException("Oops! You are trying to find result doesn't exist or deleted.");
        }

        return NULL;
    }

}
