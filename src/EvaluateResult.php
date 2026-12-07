<?php

namespace Lara;

class EvaluateResult implements \JsonSerializable
{
    private $id;
    private $source;
    private $sourceLanguage;
    private $targetLanguage;
    private $status;
    private $translations;
    private $explanation;

    public static function fromResponse($response)
    {
        $result = new self();
        $result->id = $response['id'];
        $result->source = $response['source'];
        $result->sourceLanguage = $response['source_language'];
        $result->targetLanguage = $response['target_language'];
        $result->status = $response['status'];
        if (isset($response['translations'])) {
            $result->translations = $response['translations'];
        }
        if (isset($response['explanation'])) {
            $result->explanation = $response['explanation'];
        }
        return $result;
    }

    /** @return string */
    public function getId()
    {
        return $this->id;
    }

    /** @return string */
    public function getSource()
    {
        return $this->source;
    }

    /** @return string */
    public function getSourceLanguage()
    {
        return $this->sourceLanguage;
    }

    /** @return string */
    public function getTargetLanguage()
    {
        return $this->targetLanguage;
    }

    /** @return string */
    public function getStatus()
    {
        return $this->status;
    }

    /** @return EvaluateModels|null Model names mapped to arrays containing translation and verdict. */
    public function getTranslations()
    {
        return $this->translations === null ? null : new EvaluateModels($this->translations);
    }

    /** @return string|null */
    public function getExplanation()
    {
        return $this->explanation;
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
