<?php

namespace Lara;

class TranslatorOptions
{
    private $serverUrl;
    private $sessionId;
    private $httpTimeoutSeconds;

    public function __construct($options = [])
    {
        if (isset($options['serverUrl']))
            $this->setServerUrl($options['serverUrl']);
        if (isset($options['sessionId']))
            $this->setSessionId($options['sessionId']);
        if (isset($options['httpTimeoutSeconds']))
            $this->setHttpTimeoutSeconds($options['httpTimeoutSeconds']);
    }

    /**
     * @param $serverUrl string|null
     */
    public function setServerUrl($serverUrl)
    {
        $this->serverUrl = $serverUrl;
    }

    /**
     * @return string|null
     */
    public function getServerUrl()
    {
        return $this->serverUrl;
    }

    /**
     * @param $sessionId string|null
     */
    public function setSessionId($sessionId)
    {
        $this->sessionId = $sessionId;
    }

    /**
     * @return string|null
     */
    public function getSessionId()
    {
        return $this->sessionId;
    }

    /** @param int|null $seconds Total Lara API transfer timeout; 0 disables it, null uses the request default. */
    public function setHttpTimeoutSeconds($seconds)
    {
        if ($seconds !== null && (!is_int($seconds) || $seconds < 0)) {
            throw new \InvalidArgumentException('httpTimeoutSeconds must be a non-negative integer or null');
        }
        $this->httpTimeoutSeconds = $seconds;
    }

    /** @return int|null */
    public function getHttpTimeoutSeconds()
    {
        return $this->httpTimeoutSeconds;
    }
}
