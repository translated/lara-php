<?php

namespace Lara;

class Translator
{
    /**
     * @var Internal\HttpClient
     */
    protected $client;

    /**
     * @var Memories
     */
    public $memories;

    /**
     * @var Documents
     */
    public $documents;

    /**
     * @var Glossaries
     */
    public $glossaries;

    /**
     * @var Styleguides
     */
    public $styleguides;

    /**
     * @var ImageTranslator
     */
    public $images;

    /**
     * @var AudioTranslator
     */
    public $audio;

    /**
     * @var VideoTranslator
     */
    public $video;

    /**
     * @param $auth AccessKey|AuthToken
     * @param $options TranslatorOptions | null
     * @throws LaraException
     */
    public function __construct($auth, $options = null)
    {
        $serverUrl = $options ? $options->getServerUrl() : null;
        $serverUrl = $serverUrl ?: 'https://api.laratranslate.com';

        $this->client = new Internal\HttpClient(
            $serverUrl, $auth, Internal\HttpClient::DEFAULT_CONNECT_TIMEOUT_SECONDS,
            $options ? $options->getHttpTimeoutSeconds() : null
        );

        $sessionId = $options ? $options->getSessionId() : null;
        if ($sessionId !== null) {
            $this->client->setSessionId($sessionId);
        }

        $this->memories = new Memories($this->client);
        $this->documents = new Documents($this->client);
        $this->glossaries = new Glossaries($this->client);
        $this->styleguides = new Styleguides($this->client);
        $this->audio = new AudioTranslator($this->client);
        $this->video = new VideoTranslator($this->client);
        $this->images = new ImageTranslator($this->client);
    }

    /**
     * Gets the HTTP client instance for advanced configuration (e.g., setting logger or extra headers)
     * @return Internal\HttpClient
     */
    public function getHttpClient()
    {
        return $this->client;
    }

    /**
     * @param $options TranslatorOptions | null
     * @return string Login page URL
     */
    public static function getLoginUrl($options = null)
    {
        $serverUrl = $options ? $options->getServerUrl() : 'https://api.laratranslate.com';
        $ch = curl_init($serverUrl . '/v2/auth/login-page');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }

    /**
     * Evaluate named translations. A batch also returns a benchmark summary.
     * @param EvaluateSource|EvaluateSource[] $source
     * @param 'low'|'medium'|'high'|null $reasoningEffort Request-wide effort. Omit for the API default of "high".
     * @return EvaluateResponse
     * @throws LaraException
     */
    public function evaluate($source, $reasoningEffort = null)
    {
        $path = '/v2/evaluate';
        if ($reasoningEffort !== null) {
            $path .= '?' . http_build_query(['reasoning_effort' => $reasoningEffort]);
        }
        if (is_array($source)) {
            $body = array_map(function (EvaluateSource $item) {
                return $item->toParams();
            }, array_values($source));
            $response = $this->client->postList($path, $body);
        } else {
            $response = $this->client->post($path, $source->toParams());
        }
        return EvaluateResponse::fromResponse($response);
    }

    /**
     * @return string[]
     * @throws LaraException
     */
    public function getLanguages()
    {
        return $this->client->get("/v2/languages");
    }

    /**
     * @param $text string|string[]|TextBlock[]
     * @param $source string|null
     * @param $target string
     * @param $options TranslateOptions | null
     * @param $callback callable|null Callback for streaming partial results (result) => void
     * @return TextResult
     * @throws LaraException
     */
    public function translate($text, $source, $target, $options = null, $callback = null)
    {
        $data = ["q" => $text, "target" => $target];
        $headers = [];

        if ($source) $data["source"] = $source;

        if ($options) {
            if ($options->isStrictLanguages() !== null) $data["strict_languages"] = $options->isStrictLanguages();
            if ($options->getSourceHint() !== null) $data["source_hint"] = $options->getSourceHint();
            if ($options->getContentType() !== null) $data["content_type"] = $options->getContentType();
            if ($options->isMultiline() !== null) $data["multiline"] = $options->isMultiline();
            if ($options->getAdaptTo() !== null) $data["adapt_to"] = $options->getAdaptTo();
            if ($options->getInstructions() !== null) $data["instructions"] = $options->getInstructions();
            if ($options->getGlossaries() !== null) $data["glossaries"] = $options->getGlossaries();
            if ($options->getTimeoutInMillis() !== null) $data["timeout"] = $options->getTimeoutInMillis();
            if ($options->getPriority() !== null) $data["priority"] = $options->getPriority();
            if ($options->getUseCache() !== null) $data["use_cache"] = $options->getUseCache();
            if ($options->getCacheTTLSeconds() !== null) $data["cache_ttl"] = $options->getCacheTTLSeconds();
            if ($options->isVerbose() !== null) $data["verbose"] = $options->isVerbose();
            if ($options->getStyle() !== null) $data["style"] = $options->getStyle();
            if ($options->isReasoning() !== null) $data["reasoning"] = $options->isReasoning();
            if ($options->getReasoningEffort() !== null) $data["effort"] = $options->getReasoningEffort();
            if ($options->getImageContext() !== null) $data["image_context"] = $options->getImageContext();
            if ($options->getMetadata() !== null) $data["metadata"] = $options->getMetadata();
            if ($options->getProfanitiesDetect() !== null) $data["profanities_detect"] = $options->getProfanitiesDetect();
            if ($options->getProfanitiesHandling() !== null) $data["profanities_handling"] = $options->getProfanitiesHandling();
            if ($options->getStyleguideId() !== null) $data["styleguide_id"] = $options->getStyleguideId();
            if ($options->isStyleguideReasoning() !== null) $data["styleguide_reasoning"] = $options->isStyleguideReasoning();
            if ($options->getStyleguideExplanationLanguage() !== null) $data["styleguide_explanation_language"] = $options->getStyleguideExplanationLanguage();

            if ($options->getHeaders() !== null) {
                foreach ($options->getHeaders() as $name => $value) {
                    $headers[$name] = $value;
                }
            }

            if ($options->isNoTrace() !== null) $headers["X-No-Trace"] = "true";
        }

        $wrappedCallback = null;
        if ($callback !== null) {
            $wrappedCallback = function ($chunk) use ($callback) {
                call_user_func($callback, TextResult::fromResponse($chunk));
            };
        }

        return TextResult::fromResponse($this->client->postStream("/v2/translate", $data, null, $headers, $wrappedCallback));
    }

    /**
     * @param $text string
     * @param $hint string|null
     * @param $passlist string[]|null
     * @return DetectResult
     * @throws LaraException
     */
    public function detect($text, $hint = null, $passlist = null)
    {
        $data = ["q" => $text];
        if ($hint) $data["hint"] = $hint;
        if ($passlist) $data["passlist"] = $passlist;

        return DetectResult::fromResponse($this->client->post("/v2/detect/language", $data));
    }

    /**
     * @param $text string
     * @param $language string
     * @param $contentType string
     * @return ProfanityDetectResult
     * @throws LaraException
     */
    public function detectProfanities($text, $language, $contentType)
    {
        $data = [
            "text" => $text,
            "language" => $language,
            "content_type" => $contentType,
        ];

        return ProfanityDetectResult::fromResponse($this->client->post("/v2/detect/profanities", $data));
    }

    /**
     * @param $source string
     * @param $target string
     * @param $sentence string|string[]
     * @param $translation string|string[]
     * @return QualityEstimationResult|QualityEstimationResult[]
     * @throws LaraException
     */
    public function qualityEstimation($source, $target, $sentence, $translation)
    {
        $data = [
            "source" => $source,
            "target" => $target,
            "sentence" => $sentence,
            "translation" => $translation,
        ];

        $response = $this->client->post("/v2/detect/quality-estimation", $data);

        if (isset($response["score"])) {
            return QualityEstimationResult::fromResponse($response);
        }
        return array_map(function ($r) {
            return QualityEstimationResult::fromResponse($r);
        }, $response);
    }

}