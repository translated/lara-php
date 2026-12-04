<?php

namespace Lara;

class EvaluateSource
{
    private $source;
    private $sourceLanguage;
    private $targetLanguage;
    private $models;
    private $options;

    /**
     * @param string $source
     * @param string $sourceLanguage
     * @param string $targetLanguage
     * @param array|EvaluateModels $models One to four named candidates, or the models from a completed result.
     * @param array $options Optional adaptTo, glossaries, styleguideId and contextDescription.
     *                       An empty adaptTo disables memory matches.
     */
    public function __construct($source, $sourceLanguage, $targetLanguage, $models, array $options = [])
    {
        if ($models instanceof EvaluateModels) {
            $models = $models->getArrayCopy();
        }
        if (!is_array($models)) {
            throw new \InvalidArgumentException('models must be an array or EvaluateModels');
        }
        $this->source = $source;
        $this->sourceLanguage = $sourceLanguage;
        $this->targetLanguage = $targetLanguage;
        $this->models = $models;
        $this->options = $options;
    }

    public function toParams()
    {
        $params = [
            'source' => $this->source,
            'source_language' => $this->sourceLanguage,
            'target_language' => $this->targetLanguage,
            'models' => (object) array_map(function ($candidate) {
                return array_intersect_key((array) $candidate, ['translation' => true]);
            }, $this->models)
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
