<?php

namespace Ehyiah\QuillJsBundle\DependencyInjection;

use Ehyiah\QuillJsBundle\Config\QuillConfigBuilder;
use Ehyiah\QuillJsBundle\Controller\AiAssistantController;
use Ehyiah\QuillJsBundle\DTO\Modules\Config\AiAssistantConfig;
use Ehyiah\QuillJsBundle\Form\QuillAdminField;
use Ehyiah\QuillJsBundle\Form\QuillType;
use Ehyiah\QuillJsBundle\Service\AiAssistantPromptBuilder;
use Ehyiah\QuillJsBundle\Service\SymfonyHttpClientAiAssistantClient;
use Ehyiah\QuillJsBundle\Twig\Components\QuillContent;
use Ehyiah\QuillJsBundle\Twig\QuillContentExtension;
use Symfony\Component\AssetMapper\AssetMapperInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Definition;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Extension\PrependExtensionInterface;
use Symfony\Component\DependencyInjection\Reference;
use Symfony\Contracts\Translation\TranslatorInterface;

class QuillJsExtension extends Extension implements PrependExtensionInterface
{
    public function prepend(ContainerBuilder $container): void
    {
        // Register the QuillJS form theme if TwigBundle is available
        $bundles = $container->getParameter('kernel.bundles');

        if (is_array($bundles) && isset($bundles['TwigBundle'])) {
            $container->prependExtensionConfig('twig', [
                'form_themes' => ['@QuillJs/form.html.twig'],
                'paths' => [
                    __DIR__ . '/../templates' => 'QuillJs',
                ],
            ]);
        }

        if ($this->isAssetMapperAvailable($container)) {
            $container->prependExtensionConfig('framework', [
                'asset_mapper' => [
                    'paths' => [
                        __DIR__ . '/../../assets/dist' => '@ehyiah/ux-quill/dist',
                    ],
                ],
            ]);
        }
    }

    public function load(array $configs, ContainerBuilder $container): void
    {
        $builderDefinition = new Definition(QuillConfigBuilder::class);
        $builderDefinition->setArgument('$translator', new Reference(TranslatorInterface::class));
        $builderDefinition->setPublic(false);
        $container->setDefinition('quill_js.config_builder', $builderDefinition);
        $container->setAlias(QuillConfigBuilder::class, 'quill_js.config_builder')->setPublic(false);

        $typeDefinition = new Definition(QuillType::class);
        $typeDefinition->setArgument('$configBuilder', new Reference('quill_js.config_builder'));
        $typeDefinition->setArgument('$requestStack', new Reference('request_stack', ContainerBuilder::IGNORE_ON_INVALID_REFERENCE));
        $typeDefinition->addTag('form.type');
        $typeDefinition->setPublic(false);
        $container->setDefinition('form.ux-quill-js', $typeDefinition);

        if (class_exists('Symfony\UX\TwigComponent\Attribute\AsTwigComponent')) {
            $definition = new Definition(QuillContent::class);
            $definition->addTag('twig.component', [
                'key' => 'QuillContent',
                'template' => '@QuillJs/components/QuillContent.html.twig',
            ]);
            $container->setDefinition('quill_js.twig_component.quill_content', $definition);
        }

        $extensionDefinition = new Definition(QuillContentExtension::class);
        $extensionDefinition->addTag('twig.extension');
        $extensionDefinition->setPublic(false);
        if (interface_exists(AssetMapperInterface::class)) {
            $extensionDefinition->setArgument('$assetMapper', new Reference(AssetMapperInterface::class, ContainerBuilder::IGNORE_ON_INVALID_REFERENCE));
        }
        $container->setDefinition('quill_js.twig_extension.quill_content', $extensionDefinition);

        $bundles = $container->getParameter('kernel.bundles');

        if (is_array($bundles) && isset($bundles['EasyAdminBundle'])) {
            $container
                ->setDefinition('form.ux-quill-js-admin', new Definition(QuillAdminField::class))
                ->addTag('form.type_admin')
                ->setPublic(false)
            ;
        }

        // Register the AI Assistant config DTO from environment variables.
        // The numeric defaults must be container parameters: the "default" env
        // processor expects a parameter name and returns null otherwise, which
        // the int/float processors would cast to 0 (and a maxTextChars of 0
        // rejects every request).
        $container->setParameter('quill_ai.default_max_tokens', 4096);
        $container->setParameter('quill_ai.default_temperature', 0.7);
        $container->setParameter('quill_ai.default_timeout', 120);
        $container->setParameter('quill_ai.default_max_text_chars', AiAssistantConfig::DEFAULT_MAX_TEXT_CHARS);

        $container->setDefinition(AiAssistantConfig::class, (new Definition(AiAssistantConfig::class))
            ->setArgument('$apiKey', '%env(default::QUILL_AI_API_KEY)%')
            ->setArgument('$apiUrl', '%env(default::QUILL_AI_API_URL)%')
            ->setArgument('$model', '%env(default::QUILL_AI_MODEL)%')
            ->setArgument('$maxTokens', '%env(int:default:quill_ai.default_max_tokens:QUILL_AI_MAX_TOKENS)%')
            ->setArgument('$temperature', '%env(float:default:quill_ai.default_temperature:QUILL_AI_TEMPERATURE)%')
            ->setArgument('$timeout', '%env(int:default:quill_ai.default_timeout:QUILL_AI_TIMEOUT)%')
            ->setArgument('$maxTextChars', '%env(int:default:quill_ai.default_max_text_chars:QUILL_AI_MAX_TEXT_CHARS)%')
        );

        // Register the prompt builder (pure PHP, always available).
        $container->setDefinition(AiAssistantPromptBuilder::class, (new Definition(AiAssistantPromptBuilder::class))
            ->setPublic(false)
        );

        // Register the optional Symfony HttpClient integration when available.
        $clientReference = null;
        if (class_exists('Symfony\Component\HttpClient\HttpClient')) {
            $httpClient = (new Definition('Symfony\Contracts\HttpClient\HttpClientInterface'))
                ->setFactory(['Symfony\Component\HttpClient\HttpClient', 'create'])
            ;

            $container->setDefinition(SymfonyHttpClientAiAssistantClient::class, (new Definition(SymfonyHttpClientAiAssistantClient::class))
                ->setArgument('$httpClient', $httpClient)
                ->setArgument('$logger', new Reference('logger', ContainerBuilder::IGNORE_ON_INVALID_REFERENCE))
                ->setPublic(false)
            );
            $clientReference = new Reference(SymfonyHttpClientAiAssistantClient::class);
        }

        // Register the AI Assistant controller even without HttpClient so it can
        // return a clear installation error when the endpoint is used.
        $controllerDefinition = (new Definition(AiAssistantController::class))
            ->setArgument('$config', new Reference(AiAssistantConfig::class))
            ->setArgument('$promptBuilder', new Reference(AiAssistantPromptBuilder::class))
            ->addTag('controller.service_arguments')
        ;
        if (null !== $clientReference) {
            $controllerDefinition->setArgument('$client', $clientReference);
        }
        $container->setDefinition(AiAssistantController::class, $controllerDefinition);
    }

    private function isAssetMapperAvailable(ContainerBuilder $container): bool
    {
        if (!interface_exists(AssetMapperInterface::class)) {
            return false;
        }
        $bundlesMetadata = $container->getParameter('kernel.bundles_metadata');
        if (!is_array($bundlesMetadata)) {
            return false;
        }

        // check that FrameworkBundle 6.3 or higher is installed
        if (!isset($bundlesMetadata['FrameworkBundle'])) {
            return false;
        }

        // From Symfony 8.2, AssetMapper has its own bundle
        return isset($bundlesMetadata['AssetMapperBundle'])
            || is_file($bundlesMetadata['FrameworkBundle']['path'] . '/Resources/config/asset_mapper.php');
    }
}
