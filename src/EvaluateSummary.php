<?php

namespace Lara;

class EvaluateSummary implements \JsonSerializable
{
    private $totalSources;
    private $completedSources;
    private $translations;

    public static function fromResponse($response)
    {
        $result = new self();
        $result->totalSources = $response['total_sources'];
        $result->completedSources = $response['completed_sources'];
        $result->translations = array_map([EvaluateRates::class, 'fromResponse'], $response['translations']);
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
    public function getTranslations()
    {
        return new EvaluateModels($this->translations);
    }

    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
        $fields = get_object_vars($this);
        if (isset($fields['translations'])) {
            $fields['translations'] = (object) $fields['translations'];
        }
        return $fields;
    }
}
