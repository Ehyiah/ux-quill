<?php

namespace Ehyiah\QuillJsBundle\Tests\DTO\Modules;

use Ehyiah\QuillJsBundle\DTO\Modules\AiAssistantModule;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * @coversDefaultClass \Ehyiah\QuillJsBundle\DTO\Modules\AiAssistantModule
 */
final class AiAssistantModuleTest extends TestCase
{
    /**
     * @covers ::__construct
     */
    public function testDefaultOptions(): void
    {
        $module = new AiAssistantModule();
        $this->assertEquals('aiAssistant', $module->name);
        $this->assertEquals([
            AiAssistantModule::FEATURE_REWRITE,
            AiAssistantModule::FEATURE_TRANSLATE,
            AiAssistantModule::FEATURE_GRAMMAR,
            AiAssistantModule::FEATURE_GENERATE,
            AiAssistantModule::FEATURE_SUMMARIZE,
            AiAssistantModule::FEATURE_TOC,
            AiAssistantModule::FEATURE_SYNONYM,
        ], $module->options['features']);
        $this->assertEquals(['fr', 'en', 'es', 'de', 'it', 'pt'], $module->options['translate']['target_languages']);
        $this->assertEquals(3, $module->options['toc']['depth']);
        $this->assertEquals(5, $module->options['synonym']['count']);
        $this->assertEquals(['key' => 'Space', 'ctrlKey' => true, 'shiftKey' => false, 'altKey' => false, 'metaKey' => false], $module->options['keyboardShortcut']);
    }

    /**
     * @covers ::__construct
     */
    public function testCustomOptions(): void
    {
        $module = new AiAssistantModule(options: [
            'features' => ['rewrite', 'translate'],
            'translate' => [
                'target_languages' => ['fr', 'en', 'de'],
                'default_language' => 'de',
            ],
            'toc' => [
                'depth' => 2,
            ],
            'synonym' => [
                'count' => 10,
            ],
        ]);
        $this->assertEquals(['rewrite', 'translate'], $module->options['features']);
        $this->assertEquals(['fr', 'en', 'de'], $module->options['translate']['target_languages']);
        $this->assertEquals('de', $module->options['translate']['default_language']);
        $this->assertEquals(2, $module->options['toc']['depth']);
        $this->assertEquals(10, $module->options['synonym']['count']);
    }

    /**
     * @covers ::__construct
     */
    public function testCustomKeyboardShortcut(): void
    {
        $module = new AiAssistantModule(options: [
            'keyboardShortcut' => [
                'key' => 'a',
                'ctrlKey' => true,
                'shiftKey' => true,
            ],
        ]);
        $this->assertEquals(['key' => 'a', 'ctrlKey' => true, 'shiftKey' => true, 'altKey' => false, 'metaKey' => false], $module->options['keyboardShortcut']);
    }

    /**
     * @covers ::__construct
     */
    public function testDisabledKeyboardShortcut(): void
    {
        $module = new AiAssistantModule(options: [
            'keyboardShortcut' => false,
        ]);
        $this->assertFalse($module->options['keyboardShortcut']);
    }

    /**
     * @covers ::__construct
     */
    public function testGlobalModelOptionIsAccepted(): void
    {
        $module = new AiAssistantModule(options: [
            'provider' => 'wllama',
            'model' => 'Qwen/Qwen2.5-1.5B-Instruct-GGUF/qwen2.5-1.5b-instruct-q4_k_m.gguf',
        ]);

        $this->assertSame('Qwen/Qwen2.5-1.5B-Instruct-GGUF/qwen2.5-1.5b-instruct-q4_k_m.gguf', $module->options['model']);
    }

    /**
     * @covers ::__construct
     */
    public function testEmptyModelThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('AiAssistantModule model must be a non-empty string.');

        new AiAssistantModule(options: ['model' => '   ']);
    }

    /**
     * @covers ::withEndpoint
     */
    public function testWithEndpointReturnsACopyWithoutMutatingTheOriginal(): void
    {
        $module = new AiAssistantModule(options: ['provider' => 'api']);

        $resolved = $module->withEndpoint('/app/_ux/quill/ai-assistant');

        $this->assertNotSame($module, $resolved);
        $this->assertArrayNotHasKey(AiAssistantModule::ENDPOINT_OPTION, $module->options);
        $this->assertSame('/app/_ux/quill/ai-assistant', $resolved->options[AiAssistantModule::ENDPOINT_OPTION]);
        $this->assertSame(AiAssistantModule::NAME, $resolved->name);
    }

    /**
     * @covers ::__construct
     */
    public function testEndpointOptionIsAccepted(): void
    {
        $module = new AiAssistantModule(options: [
            AiAssistantModule::ENDPOINT_OPTION => '/custom/ai',
        ]);

        $this->assertSame('/custom/ai', $module->options[AiAssistantModule::ENDPOINT_OPTION]);
    }

    /**
     * @covers ::__construct
     */
    public function testEmptyEndpointThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('AiAssistantModule endpoint must be a non-empty string.');

        new AiAssistantModule(options: ['endpoint' => '  ']);
    }

    /**
     * @covers ::__construct
     */
    public function testInvalidKeyboardShortcutThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('keyboardShortcut must contain a non-empty string "key"');

        new AiAssistantModule(options: [
            'keyboardShortcut' => ['ctrlKey' => true],
        ]);
    }
}
