<?php

namespace Ehyiah\QuillJsBundle\Tests\DependencyInjection;

use Ehyiah\QuillJsBundle\Config\QuillConfigBuilder;
use Ehyiah\QuillJsBundle\DependencyInjection\QuillJsExtension;
use Ehyiah\QuillJsBundle\DTO\Modules\Config\AiAssistantConfig;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Dumper\PhpDumper;

/**
 * @covers \Ehyiah\QuillJsBundle\DependencyInjection\QuillJsExtension
 */
final class QuillJsExtensionTest extends TestCase
{
    private const AI_ENV_VARS = [
        'QUILL_AI_MAX_TOKENS',
        'QUILL_AI_TEMPERATURE',
        'QUILL_AI_TIMEOUT',
        'QUILL_AI_MAX_TEXT_CHARS',
    ];

    public function testQuillConfigBuilderIsAliasedForAutowiring(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.bundles', []);
        $extension = new QuillJsExtension();

        $extension->load([], $container);

        $this->assertTrue($container->hasAlias(QuillConfigBuilder::class));
        $this->assertSame('quill_js.config_builder', (string)$container->getAlias(QuillConfigBuilder::class));
    }

    /**
     * The numeric AI settings use "%env(int:default:param:VAR)%". Without the
     * parameter-based fallback the "default" processor returns null, which the
     * int processor casts to 0 (a maxTextChars of 0 rejects every request).
     */
    public function testAiAssistantConfigUsesDocumentedDefaultsWhenEnvVarsAreUnset(): void
    {
        $backup = $this->unsetAiEnvVars();

        try {
            $container = new ContainerBuilder();
            $container->setParameter('kernel.bundles', []);
            (new QuillJsExtension())->load([], $container);

            $config = $this->resolveAiAssistantConfig($container);

            $this->assertSame(4096, $config->maxTokens);
            $this->assertSame(0.7, $config->temperature);
            $this->assertSame(120, $config->timeout);
            $this->assertSame(8000, $config->maxTextChars);
            $this->assertSame('gpt-4o-mini', $config->model);
            $this->assertSame('https://api.openai.com/v1/chat/completions', $config->apiUrl);
        } finally {
            $this->restoreAiEnvVars($backup);
        }
    }

    public function testAiAssistantConfigUsesEnvVarsWhenDefined(): void
    {
        $backup = $this->unsetAiEnvVars();

        try {
            $_ENV['QUILL_AI_MAX_TOKENS'] = '512';
            $_ENV['QUILL_AI_TEMPERATURE'] = '1.2';
            $_ENV['QUILL_AI_TIMEOUT'] = '30';
            $_ENV['QUILL_AI_MAX_TEXT_CHARS'] = '1200';

            $container = new ContainerBuilder();
            $container->setParameter('kernel.bundles', []);
            (new QuillJsExtension())->load([], $container);

            $config = $this->resolveAiAssistantConfig($container);

            $this->assertSame(512, $config->maxTokens);
            $this->assertSame(1.2, $config->temperature);
            $this->assertSame(30, $config->timeout);
            $this->assertSame(1200, $config->maxTextChars);
        } finally {
            $this->restoreAiEnvVars($backup);
        }
    }

    /**
     * Resolves the real AiAssistantConfig definition (with the parameters set by
     * the extension) through a dumped container, so the env processors run for
     * real instead of being asserted as raw placeholders.
     */
    private function resolveAiAssistantConfig(ContainerBuilder $source): AiAssistantConfig
    {
        $probe = new ContainerBuilder();

        foreach (['quill_ai.default_max_tokens', 'quill_ai.default_temperature', 'quill_ai.default_timeout', 'quill_ai.default_max_text_chars'] as $name) {
            $probe->setParameter($name, $source->getParameter($name));
        }

        $definition = new Definition(AiAssistantConfig::class);
        foreach ($source->getDefinition(AiAssistantConfig::class)->getArguments() as $name => $argument) {
            $definition->setArgument($name, $argument);
        }
        $definition->setPublic(true);
        $probe->setDefinition('quill_ai.config_probe', $definition);
        $probe->compile();

        $dumpFile = tempnam(sys_get_temp_dir(), 'quill_ai_config_');
        if (false === $dumpFile) {
            $this->fail('Unable to create a temporary file for the dumped container.');
        }

        $className = 'QuillAiConfigProbeContainer' . bin2hex(random_bytes(4));

        try {
            file_put_contents($dumpFile, (new PhpDumper($probe))->dump(['class' => $className]));
            require $dumpFile;

            /** @var AiAssistantConfig $config */
            $config = (new $className())->get('quill_ai.config_probe');

            return $config;
        } finally {
            @unlink($dumpFile);
        }
    }

    /**
     * @return array<string, array{env: string|false, server: bool, server_value: string|null, env_set: bool, env_value: string|null}>
     */
    private function unsetAiEnvVars(): array
    {
        $backup = [];

        foreach (self::AI_ENV_VARS as $name) {
            $backup[$name] = [
                'env' => getenv($name),
                'server' => array_key_exists($name, $_SERVER),
                'server_value' => $_SERVER[$name] ?? null,
                'env_set' => array_key_exists($name, $_ENV),
                'env_value' => $_ENV[$name] ?? null,
            ];

            putenv($name);
            unset($_ENV[$name], $_SERVER[$name]);
        }

        return $backup;
    }

    /**
     * @param array<string, array{env: string|false, server: bool, server_value: string|null, env_set: bool, env_value: string|null}> $backup
     */
    private function restoreAiEnvVars(array $backup): void
    {
        foreach ($backup as $name => $values) {
            if (false !== $values['env']) {
                putenv(sprintf('%s=%s', $name, $values['env']));
            }

            if ($values['env_set']) {
                $_ENV[$name] = $values['env_value'];
            }

            if ($values['server']) {
                $_SERVER[$name] = $values['server_value'];
            }
        }
    }
}
