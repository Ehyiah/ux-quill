<?php

namespace Ehyiah\QuillJsBundle\Form;

use Ehyiah\QuillJsBundle\Config\QuillConfigBuilder;
use Ehyiah\QuillJsBundle\DTO\Modules\AiAssistantModule;
use Ehyiah\QuillJsBundle\DTO\Modules\ModuleInterface;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\OptionsResolver\OptionsResolver;

class QuillType extends AbstractType
{
    public function __construct(
        private readonly QuillConfigBuilder $configBuilder,
        private readonly ?RequestStack $requestStack = null,
    ) {
    }

    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $config = $this->configBuilder->build(
            fields: $options['quill_options'],
            modules: $this->resolveAiAssistantEndpoints($options['modules']),
            extraOptions: $options['quill_extra_options'],
        );

        $view->vars['attr']['quill_options'] = json_encode($config->toolbarConfig);
        $view->vars['attr']['quill_extra_options'] = json_encode($config->extraOptions);
        $view->vars['attr']['quill_modules_options'] = json_encode($config->modules);
        $view->vars['quill_assets'] = $config->assets;
    }

    /**
     * Injects the backend endpoint (base path included) into the AI Assistant
     * module so the browser never hardcodes a root-relative URL. An explicit
     * `endpoint` option always wins.
     *
     * @param array<int, object> $modules
     *
     * @return array<int, object>
     */
    private function resolveAiAssistantEndpoints(array $modules): array
    {
        $endpoint = $this->aiAssistantEndpoint();

        return array_map(
            static fn (object $module): object => $module instanceof AiAssistantModule
                && !isset($module->options[AiAssistantModule::ENDPOINT_OPTION])
                    ? $module->withEndpoint($endpoint)
                    : $module,
            $modules,
        );
    }

    private function aiAssistantEndpoint(): string
    {
        $basePath = $this->requestStack?->getMainRequest()?->getBasePath() ?? '';

        return $basePath . AiAssistantModule::DEFAULT_ENDPOINT;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'label' => false,
            'error_bubbling' => true,
            'quill_options' => [['bold', 'italic']],
            'modules' => [],
        ]);
        QuillConfigBuilder::defineNestedOptions($resolver, 'quill_extra_options', function (OptionsResolver $extraResolver): void {
            $this->configBuilder->configureExtraOptions($extraResolver);
        });

        $resolver->setAllowedTypes('quill_options', ['array']);
        $resolver->setAllowedTypes('quill_extra_options', ['array', 'callable']);
        $resolver->setAllowedTypes('modules', ['array']);
        $resolver->setAllowedValues('modules', static function (array $values) {
            foreach ($values as $value) {
                if (!$value instanceof ModuleInterface) {
                    return false;
                }
            }

            return true;
        });
    }

    public function getBlockPrefix(): string
    {
        return 'quill';
    }

    public function getParent(): string
    {
        return TextareaType::class;
    }
}
