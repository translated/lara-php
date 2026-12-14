<?php

namespace Lara;

class DocumentTranslateOptions
{
    private $adaptTo = null;
    private $outputFormat = null;
    private $noTrace = null;
    private $glossaries = null;
    private $styleguideId = null;
    private $styleguideExplanationLanguage = null;
    private $style = null;
    private $password = null;
    private $extractionParameters = null;
    private $reasoning = null;
    private $reasoningEffort = null;

    public function __construct($options = [])
    {
        if (isset($options['adaptTo']))
            $this->setAdaptTo($options['adaptTo']);
        if (isset($options['outputFormat']))
            $this->setOutputFormat($options['outputFormat']);
        if (isset($options['noTrace']))
            $this->setNoTrace($options['noTrace']);
        if (isset($options['glossaries']))
            $this->setGlossaries($options['glossaries']);
        if (isset($options['styleguideId']))
            $this->setStyleguideId($options['styleguideId']);
        if (isset($options['styleguideExplanationLanguage']))
            $this->setStyleguideExplanationLanguage($options['styleguideExplanationLanguage']);
        if (isset($options['style']))
            $this->setStyle($options['style']);
        if (isset($options['password']))
            $this->setPassword($options['password']);
        if (isset($options['extractionParameters']))
            $this->setExtractionParameters($options['extractionParameters']);
        if (isset($options['reasoning']))
            $this->setReasoning($options['reasoning']);
        if (isset($options['reasoningEffort']))
            $this->setReasoningEffort($options['reasoningEffort']);
    }

    /**
     * @param $adaptTo string[]|null
     */
    public function setAdaptTo($adaptTo)
    {
        $this->adaptTo = $adaptTo;
    }

    /**
     * @return string[]|null
     */
    public function getAdaptTo()
    {
        return $this->adaptTo;
    }

    /**
     * @param $outputFormat string|null
     */
    public function setOutputFormat($outputFormat)
    {
        $this->outputFormat = $outputFormat;
    }

    /**
     * @return string|null
     */
    public function getOutputFormat()
    {
        return $this->outputFormat;
    }

    /**
     * @param $noTrace bool|null
     */
    public function setNoTrace($noTrace)
    {
        $this->noTrace = $noTrace;
    }

    /**
     * @return bool|null
     */
    public function isNoTrace()
    {
        return $this->noTrace;
    }

    /**
     * @param $glossaries string[]|null
     */
    public function setGlossaries($glossaries)
    {
        $this->glossaries = $glossaries;
    }

    /**
     * @return string[]|null
     */
    public function getGlossaries()
    {
        return $this->glossaries;
    }

    public function setStyleguideId($styleguideId)
    {
        $this->styleguideId = $styleguideId;
    }

    public function getStyleguideId()
    {
        return $this->styleguideId;
    }

    public function setStyleguideExplanationLanguage($styleguideExplanationLanguage)
    {
        $this->styleguideExplanationLanguage = $styleguideExplanationLanguage;
    }

    public function getStyleguideExplanationLanguage()
    {
        return $this->styleguideExplanationLanguage;
    }

    /**
     * @param $style string|null
     */
    public function setStyle($style)
    {
        $this->style = $style;
    }

    /**
     * @return string|null
     */
    public function getStyle()
    {
        return $this->style;
    }

    /**
     * @param $password string|null
     */
    public function setPassword($password)
    {
        $this->password = $password;
    }

    /**
     * @return string|null
     */
    public function getPassword()
    {
        return $this->password;
    }
  
    /**
     * @param $extractionParameters DocumentExtractionParams|null
     */
    public function setExtractionParameters($extractionParameters)
    {
        $this->extractionParameters = $extractionParameters;
    }

    /**
     * @return DocumentExtractionParams|null
     */
    public function getExtractionParameters()
    {
        return $this->extractionParameters;
    }

    /**
     * @param $reasoning bool|null
     */
    public function setReasoning($reasoning)
    {
        $this->reasoning = $reasoning;
    }

    /**
     * @return bool|null
     */
    public function isReasoning()
    {
        return $this->reasoning;
    }

    /**
     * Reasoning effort: "low", "medium", or "high". Requires reasoning=true.
     * Pass null to use the server default. Validation is performed by the API.
     * @param $reasoningEffort string|null
     */
    public function setReasoningEffort($reasoningEffort)
    {
        $this->reasoningEffort = $reasoningEffort;
    }

    /** @return string|null */
    public function getReasoningEffort()
    {
        return $this->reasoningEffort;
    }

    /**
     * @return array
     */
    public function toParams() {
        $params = [];
        if ($this->adaptTo) {
            $params['adapt_to'] = $this->adaptTo;
        }
        if ($this->outputFormat) {
            $params['output_format'] = $this->outputFormat;
        }
        if ($this->glossaries) {
            $params['glossaries'] = $this->glossaries;
        }
        if ($this->styleguideId !== null) {
            $params['styleguide_id'] = $this->styleguideId;
        }
        if ($this->styleguideExplanationLanguage !== null) {
            $params['styleguide_explanation_language'] = $this->styleguideExplanationLanguage;
        }
        if ($this->style) {
            $params['style'] = $this->style;
        }
        if ($this->password) {
            $params['password'] = $this->password;
        }
        if ($this->extractionParameters) {
            $params['extraction_params'] = $this->extractionParameters->toParams();
        }
        if ($this->reasoning !== null) {
            $params['reasoning'] = $this->reasoning;
        }
        if ($this->reasoningEffort !== null) {
            $params['reasoning_effort'] = $this->reasoningEffort;
        }
        return $params;
    }
}