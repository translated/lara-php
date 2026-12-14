<?php

namespace Lara;

class ImageTranslationOptions
{
    private $adaptTo = null;
    private $glossaries = null;
    private $style = null;
    private $textRemoval = null;
    private $model = null;
    private $noTrace = null;
    private $reasoning = null;
    private $reasoningEffort = null;

    public function __construct($options = [])
    {
        if (isset($options['adaptTo']))
            $this->setAdaptTo($options['adaptTo']);
        if (isset($options['glossaries']))
            $this->setGlossaries($options['glossaries']);
        if (isset($options['style']))
            $this->setStyle($options['style']);
        if (isset($options['textRemoval']))
            $this->setTextRemoval($options['textRemoval']);
        if (isset($options['model']))
            $this->setModel($options['model']);
        if (isset($options['noTrace']))
            $this->setNoTrace($options['noTrace']);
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
     * @deprecated Use setModel() instead.
     * @param $textRemoval string|null "overlay" or "inpainting"
     */
    public function setTextRemoval($textRemoval)
    {
        $this->textRemoval = $textRemoval;
    }

    /**
     * @return string|null
     */
    public function getTextRemoval()
    {
        return $this->textRemoval;
    }

    /**
     * @param $model string|null "overlay", "inpainting", "generative" or "generative_fast"
     */
    public function setModel($model)
    {
        $this->model = $model;
    }

    /**
     * @return string|null
     */
    public function getModel()
    {
        return $this->model;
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
}
