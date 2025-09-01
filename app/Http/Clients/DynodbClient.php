<?php
namespace App\Http\Clients;

use Aws\DynamoDb\DynamoDbClient;

class DynodbClient
{
    protected DynamoDbClient $client;

    public function __construct(DynamoDbClient $client)
    {

        $this->client = $client;
    }

    public function query(string $tableName, $key)
    {
        $expressionAttributeValues = [];
        $expressionAttributeNames = [];
        $keyConditionExpression = "";
        $index = 1;

        // Build DynamoDB filter clause which we are going to use to get our record matches
        foreach ($key as $name => $value) {
            $keyConditionExpression .= "#" . array_key_first($value) . " = :v$index,";
            $expressionAttributeNames["#" . array_key_first($value)] = array_key_first($value);
            $hold = array_pop($value);
            $expressionAttributeValues[":v$index"] = [
                array_key_first($hold) => array_pop($hold),
            ];
        }
        $keyConditionExpression = substr($keyConditionExpression, 0, -1);
        $query = [
            'ExpressionAttributeValues' => $expressionAttributeValues,
            'ExpressionAttributeNames' => $expressionAttributeNames,
            'KeyConditionExpression' => $keyConditionExpression,
            'TableName' => $tableName,
        ];

        // Use the AWS DynamoDB engine to get out data for onward processing in mysql
        return $this->client->query($query);
    }


    public function queryRanged(string $tableName, $key, $range)
    {
        $rangeend = time();
        switch ($range) {
            case '1month':
                $rangestart = strtotime('-1 month', $rangeend);
                break;
            case '3months':
                $rangestart = strtotime('-3 month', $rangeend);
                break;
            case '6months':
                $rangestart = strtotime('-6 month', $rangeend);
                break;
            case '1year':
                $rangestart = strtotime('-12 month', $rangeend);
                break;
            default:
                // Handle default case
        }

        // Build DynamoDB filter clause which we are going to use to get our record matches
        // Slightly more complex version as we are including a date range that we want included with the DynamoD filter.
        $expressionAttributeValues = [];
        $expressionAttributeNames = [];
        $keyConditionExpression = "";
        $index = 1;
        foreach ($key as $name => $value) {
            // Apply the range filter to the DynamoDB query
            $keyConditionExpression .= "#" . array_key_first($value) . " = :v$index and epochtime between :rangestart and :rangeend";
            $expressionAttributeNames["#" . array_key_first($value)] = array_key_first($value);
            //$expressionAttributeNames["#epochtime"]  = "epochtime";

            $hold = array_pop($value);
            $expressionAttributeValues[":v$index"] = [
                array_key_first($hold) => array_pop($hold),
            ];
            //Apply the range filter to the DynamoDB query
            $expressionAttributeValues[":rangestart"] = array("N" => (string)$rangestart);
            $expressionAttributeValues[":rangeend"] = array("N" => (string)$rangeend);
        }

        $query = [
            'ExpressionAttributeValues' => $expressionAttributeValues,
            'ExpressionAttributeNames' => $expressionAttributeNames,
            'KeyConditionExpression' => $keyConditionExpression,
            'TableName' => $tableName,
        ];

        if ($tableName == config('app.aws.Analytics_tableset') . '_lms_instance_participation') {
            $query['IndexName'] = 'tenancyidnumber-index';
        } elseif ($tableName == config('app.aws.Analytics_tableset') . '_lms_instance_completions') {
            $query['IndexName']= 'tenancyidnumber-index';
        }

        return $this->client->query($query);
    }


}
