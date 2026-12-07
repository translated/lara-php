<?php

namespace Lara;

class EvaluateSource
{
    private $source;
    private $sourceLanguage;
    private $targetLanguage;
    private $translations;
    private $options;

    /**
     * @param string $source
     * @param string $sourceLanguage
     * @param string $targetLanguage
     * @param array|EvaluateModels $translations One to four named candidates, or the translations from a completed result.
     * @param array $options Optional adaptTo, glossaries, styleguideId and contextDescription.
     *                       An empty adaptTo disables memory matches.
     * @param array|EvaluateModels|null $models Legacy alias for $translations.
     */
    public function __construct($source, $sourceLanguage, $targetLanguage, $translations = null, array $options = [], $models = null)
    {
        if (($translations === null) === ($models === null)) {
            throw new \InvalidArgumentException('Provide exactly one of translations or models per source');
        }
        if ($translations === null) {
            $translations = $models;
        }
        if ($translations instanceof EvaluateModels) {
            $translations = $translations->getArrayCopy();
        }
        if (!is_array($translations)) {
            throw new \InvalidArgumentException('translations must be an array or EvaluateModels');
        }
        $this->source = $source;
        $this->sourceLanguage = $sourceLanguage;
        $this->targetLanguage = $targetLanguage;
        $this->translations = $translations;
        $this->options = $options;
    }

    public function toParams()
    {
        $params = [
            'source' => $this->source,
            'source_language' => $this->sourceLanguage,
            'target_language' => $this->targetLanguage,
            'translations' => (object) array_map(function ($candidate) {
                return array_intersect_key((array) $candidate, ['translation' => true]);
            }, $this->translations)
        ];
        $listOptions = [
            'adaptTo' => 'adapt_to',
            'glossaries' => 'glossaries',
            'contextDescription' => 'context_description'
        ];
        foreach ($listOptions as $option => $key) {
            if (isset($this->options[$option])) {
                $params[$key] = array_values($this->options[$option]);
            }
        }
        if (isset($this->options['styleguideId'])) {
            $params['styleguide_id'] = $this->options['styleguideId'];
        }
        return $params;
    }
}
