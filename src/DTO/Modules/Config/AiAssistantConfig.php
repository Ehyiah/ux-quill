<?php

namespace Ehyiah\QuillJsBundle\DTO\Modules\Config;

final class AiAssistantConfig
{
    public const DEFAULT_MAX_TEXT_CHARS = 8000;

    public readonly string $apiUrl;
    public readonly string $model;
    public readonly int $maxTokens;
    public readonly float $temperature;
    public readonly int $timeout;
    public readonly int $maxTextChars;

    public function __construct(
        public readonly ?string $apiKey = null,
        ?string $apiUrl = null,
        ?string $model = null,
        ?int $maxTokens = null,
        ?float $temperature = null,
        ?int $timeout = null,
        ?int $maxTextChars = null,
    ) {
        $this->apiUrl = $apiUrl ?? 'https://api.openai.com/v1/chat/completions';
        $this->model = $model ?? 'gpt-4o-mini';
        // Defensive clamps: an env misconfiguration must never disable the
        // endpoint (a maxTextChars of 0 rejects every request).
        $this->maxTokens = null !== $maxTokens && $maxTokens > 0 ? $maxTokens : 4096;
        $this->temperature = null !== $temperature && $temperature >= 0.0 ? $temperature : 0.7;
        $this->timeout = null !== $timeout && $timeout > 0 ? $timeout : 120;
        $this->maxTextChars = null !== $maxTextChars && $maxTextChars > 0 ? $maxTextChars : self::DEFAULT_MAX_TEXT_CHARS;
    }
}
