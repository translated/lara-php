<?php

namespace Lara;

class EvaluateSummary implements \JsonSerializable
{
    private $totalSources;
    private $completedSources;
    private $models;

    public static function fromResponse($response)
    {
        $result = new self();
        $result->totalSources = $response['total_sources'];
        $result->completedSources = $response['completed_sources'];
        $result->models = array_map([EvaluateRates::class, 'fromResponse'], $response['models']);
        return $result;
    }

    /** @return int */
    public function getTotalSources()
    {
        return $this->totalSources;
    }

    /** @return int */
    public function getCompletedSources()
    {
        return $this->completedSources;
    }

    /** @return EvaluateModels Model names mapped to EvaluateRates instances. */
    public function getModels()
    {
        return new EvaluateModels($this->models);
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        $fields = get_object_vars($this);
        if (isset($fields['models'])) {
            $fields['models'] = (object) $fields['models'];
        }
        return $fields;
    }
}
