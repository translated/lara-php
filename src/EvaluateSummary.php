<?php

namespace Lara;

class EvaluateSummary implements \JsonSerializable
{
    private $winner;
    private $winnerConfidence;
    private $totalSources;
    private $completedSources;
    private $translations;
    private $hasComparison;

    public static function fromResponse($response)
    {
        $result = new self();
        $result->hasComparison = array_key_exists('winner', $response);
        $result->winner = isset($response['winner']) ? $response['winner'] : null;
        $result->winnerConfidence = isset($response['winner_confidence']) ? $response['winner_confidence'] : null;
        $result->totalSources = $response['total_sources'];
        $result->completedSources = $response['completed_sources'];
        $result->translations = array_map([EvaluateRates::class, 'fromResponse'], $response['translations']);
        return $result;
    }

    /** @return string|null */
    public function getWinner()
    {
        return $this->winner;
    }

    /** @return float|null Z-score for the lead over the runner-up. */
    public function getWinnerConfidence()
    {
        return $this->winnerConfidence;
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
        unset($fields['hasComparison']);
        if (!$this->hasComparison) {
            unset($fields['winner'], $fields['winnerConfidence']);
        }
        if (isset($fields['translations'])) {
            $fields['translations'] = (object) $fields['translations'];
        }
        return $fields;
    }
}
