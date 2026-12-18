---
outline: [1, 3]
---

# AiAssistantModule

The AiAssistantModule adds an AI-powered writing assistant to the Quill editor.
It provides seven features: reformulation, translation, grammar correction, content generation, summarization, automatic table of contents generation, and synonym suggestions.

1. Choose a provider (see [Choose a provider](#choose-a-provider))
2. Configure the module with it (see [Module configuration](#module-configuration))
3. Configure the chosen provider

# Choose a provider

The module currently supports three types of providers:

| Provider | Type | Description |
| :--- | :--- | :--- |
| **`api`** (recommended) | Backend proxy | Routes AI requests through a PHP controller (`/_ux/quill/ai-assistant`) which calls an OpenAI-compatible API. API keys stay server-side (environment variables). |
| **`wllama`** | Local browser (GGUF) | Runs models entirely in-browser via `@wllama/wllama` (llama.cpp WASM). Supports 160K+ GGUF models from HuggingFace. No API key needed. Default model: `Qwen/Qwen2.5-0.5B-Instruct-GGUF` (~350 MB Q4). |
| **`transformers`** | Local browser (ONNX) | Runs models entirely in-browser via `@huggingface/transformers` (ONNX runtime). Models are large (~800 MB each, ~1 GB for all features) and quality of responses is very limited. No API key needed. |

::: info
The recommended provider is `api`, so you can have the better responses possible and call any LLM (chatGPT, claude, gemini or self-hosted)
— configure your AI backend via environment variables (see [API configuration](#api-provider-configuration)).
:::

::: tip
Provider **`wllama`** is a great option for fully offline usage. It runs llama.cpp compiled to WebAssembly in any browser (no WebGPU required) and supports instruction-tuned GGUF models. See [Wllama provider configuration](#wllama-provider-configuration) for setup and recommended models.
:::

::: warning
Providers **`transformers`** and **`wllama`** are not recommended or for testing purpose only, because the quality of responses is quite poor, and will depend on the user computer power.
:::


When enabled, the module adds a "star" icon button to the toolbar. Clicking it opens a dropdown menu listing the enabled features. All seven features are enabled by default; pass a `features` list to select a subset, or `[]` to disable the assistant.

# Module configuration

The AiAssistantModule is configured through the standard `modules` option, like all other modules:

```php
use Ehyiah\QuillJsBundle\Form\QuillType;
use Ehyiah\QuillJsBundle\DTO\Modules\AiAssistantModule;

$builder->add('content', QuillType::class, [
    'modules' => [
        new AiAssistantModule(options: [
            'provider' => 'api',
            'features' => ['rewrite', 'translate', 'summarize'],
        ]),
    ],
]);
```

### Options

| Option | Type | Description | Default |
| :--- | :--- | :--- | :--- |
| **provider** | `string` | Provider to use: `'api'`, `'wllama'`, or `'transformers'` | `'transformers'` |
| **features** | `array` | List of enabled features. See the full list below. | `['rewrite', 'translate', 'grammar', 'generate', 'summarize', 'toc', 'synonym']` |
| **model** | `string` | Global model override for local providers (`wllama`: `REPO/FILE.gguf`, `transformers`: HF ONNX id) — single model shared by all features | — |
| **temperature** | `float` | Local provider generation temperature. The API provider uses `QUILL_AI_TEMPERATURE`. | `0.7` |
| **debug** | `bool` | Logs every request/response (and wllama internals) to the browser console. Useful while setting up a provider; keep it off in production. | `false` |
| **endpoint** | `string` | Backend proxy URL used by the `api` provider. Filled automatically with the current request base path (`/sub-dir/_ux/quill/ai-assistant`); only override it if you mount the route elsewhere. | `'/_ux/quill/ai-assistant'` |
| **keyboardShortcut** | `array\|false` | Shortcut to open the AI menu from the editor. `false` disables it. | `['key' => 'Space', 'ctrlKey' => true]` |
| **ui_language** | `string` | UI language for all labels and buttons: `'en'`, `'fr'`, `'de'`, or `'es'` | `'en'` |
| **labels** | `array` | Per-label overrides (see [Custom labels](#custom-labels)) | `[]` |
| **translate** | `array` | Translation sub-options (see [Translation options](#translation-options)) | — |
| **toc** | `array` | Table of contents sub-options (see [TOC options](#toc-options)) | — |
| **synonym** | `array` | Synonym suggestions options (see [Synonym options](#synonym-options)) | — |

### Keyboard shortcut

By default, pressing `Ctrl + Space` inside the editor opens the AI Assistant menu just below the current selection or cursor.

You can customize or disable the shortcut via the `keyboardShortcut` option:

```php
use Ehyiah\QuillJsBundle\DTO\Modules\AiAssistantModule;

new AiAssistantModule(options: [
    'keyboardShortcut' => ['key' => 'j', 'ctrlKey' => true, 'shiftKey' => true],
]),

// or disable it entirely
new AiAssistantModule(options: [
    'keyboardShortcut' => false,
]),
```

The shortcut object accepts the following keys:

| Key | Type | Description | Default |
| :--- | :--- | :--- | :--- |
| **key** | `string` | Key name. Use `'Space'` for the space bar, or any other key like `'j'`, `'Enter'`, etc. | required |
| **ctrlKey** | `bool` | Require `Ctrl` to be pressed. | `false` |
| **shiftKey** | `bool` | Require `Shift` to be pressed. | `false` |
| **altKey** | `bool` | Require `Alt`/`Option` to be pressed. | `false` |
| **metaKey** | `bool` | Require `Meta`/`Cmd` to be pressed. | `false` |

::: tip
The shortcut only works when the editor has focus.
:::

::: info AI Assistant button in the inline toolbar
When the [InlineToolbarModule](/guide/modules/inline-toolbar) is also enabled, the AI Assistant star button is automatically added to the floating toolbar. You can disable this with the `autoAddAiAssistantButton` option or fully customize the `buttons` list. See the [InlineToolbarModule options](/guide/modules/inline-toolbar#options).
:::

### Available features

| Feature key | Tooltip label | Description |
| :--- | :--- | :--- |
| `'rewrite'` | Reformulate | Rewrite selected text in a different style |
| `'translate'` | Translate | Translate selected text into another language |
| `'grammar'` | Correct grammar | Fix grammar and spelling mistakes |
| `'generate'` | Generate content | Generate new content from a prompt |
| `'summarize'` | Summarize | Summarize selected text or the full document |
| `'toc'` | Generate TOC | Generate a table of contents from headings |
| `'synonym'` | Find synonym | Suggest synonyms for the selected word |

::: info How results are inserted
Except for the TOC (which inserts a non-editable block at the top of the document) and synonyms (a popup), every feature first shows a **review modal** with the generated result:

- **Apply** (`Ctrl`/`Cmd` + `Enter`) inserts the text into the editor.
- **Regenerate** asks the provider again.
- **Cancel** / `Escape` / clicking outside the modal discards the result and leaves the document untouched.

The loading overlay is displayed while the provider works. Providers are not streaming: the full result is returned at once, so the text appears only after **Apply**.
:::

::: tip Whole-word selection
For `rewrite`, `translate`, `grammar`, `summarize` and `synonym`, a partial selection is automatically expanded to the surrounding word, so selecting `cat` inside `concatenate` still acts on the whole word.
:::

### UI language

The module supports built-in translations for English, French, German, and Spanish. Set the `ui_language` option to switch all labels, buttons, and descriptions:

```php
new AiAssistantModule(options: [
    'provider' => 'api',
    'ui_language' => 'fr',
    'features' => ['rewrite', 'translate', 'grammar'],
]);
```

| Language | Code | Coverage |
| :--- | :--- | :--- |
| English | `'en'` | Full (default) |
| French | `'fr'` | Full |
| German | `'de'` | Full |
| Spanish | `'es'` | Full |

### Custom labels

For unsupported languages or fine-grained control, use the `labels` option to override individual strings. The `labels` option takes priority over `ui_language`:

```php
new AiAssistantModule(options: [
    'provider' => 'api',
    'ui_language' => 'fr',
    'labels' => [
        'btnCancel' => 'Fermer',        // override a single label
        'loadingModel' => 'Chargement...', // override another
    ],
]);
```

You can also use `labels` without `ui_language` for fully custom translations:

```php
new AiAssistantModule(options: [
    'labels' => [
        'featureRewrite' => 'My custom rewrite label',
        'btnCancel' => 'Nope',
    ],
]);
```

Available label keys:

| Key | Default (en) | Description |
| :--- | :--- | :--- |
| `featureRewrite` | Reformulate | Feature menu label |
| `featureTranslate` | Translate | Feature menu label |
| `featureGrammar` | Correct grammar | Feature menu label |
| `featureGenerate` | Generate content | Feature menu label |
| `featureSummarize` | Summarize | Feature menu label |
| `featureToc` | Generate TOC | Feature menu label |
| `featureSynonym` | Find synonym | Feature menu label |
| `descRewrite` | Rewrite selected text in a different style | Feature menu description |
| `descTranslate` | Translate to another language | Feature menu description |
| `descGrammar` | Fix spelling and grammar mistakes | Feature menu description |
| `descGenerate` | Generate text with AI | Feature menu description |
| `descSummarize` | Summarize the content | Feature menu description |
| `descToc` | Create a table of contents | Feature menu description |
| `descSynonym` | Find synonyms for the selected word | Feature menu description |
| `panelTitle` | AI Assistant | Panel header title and panel `aria-label` |
| `groupEdit` | Edit | Panel group heading (rewrite, translate, grammar, synonym) |
| `groupCreate` | Create | Panel group heading (generate) |
| `groupAnalyze` | Analyze | Panel group heading (summarize, toc) |
| `rewriteStyleTitle` | Rewriting style | Rewrite style sub-menu title |
| `rewriteFormal` | Formal | Rewrite style label |
| `rewriteFormalDesc` | Professional and academic tone | Rewrite style description |
| `rewriteCasual` | Casual | Rewrite style label |
| `rewriteCasualDesc` | Natural and relaxed tone | Rewrite style description |
| `rewriteConcise` | More concise | Rewrite style label |
| `rewriteConciseDesc` | Get straight to the point | Rewrite style description |
| `rewriteExpanded` | More detailed | Rewrite style label |
| `rewriteExpandedDesc` | Add details and nuances | Rewrite style description |
| `rewriteStyleLabel` | `Style: {style}` | Review modal description (supports the `{style}` placeholder) |
| `translateTargetTitle` | Target language | Translation sub-menu title |
| `grammarDescription` | Text corrected automatically | Grammar review modal description |
| `grammarNoContent` | There is no text to check. Add content or select a passage. | Notice shown when the grammar checker has no input |
| `grammarNoIssues` | No grammar issues were found. | Notice shown when text needs no grammar correction |
| `generateTitle` | Generate content | Generate feature label inside the panel |
| `generateDesc` | Describe what you want to generate, then press Generate. | Generate prompt modal description |
| `generatePromptRequired` | Enter a prompt before generating content. | Notice shown when the generation prompt is empty |
| `generatePlaceholder` | Example: Write a paragraph about the benefits of remote work... | Generate prompt textarea placeholder |
| `generateModalTitle` | Generate content | Generate prompt modal title |
| `generateResultTitle` | Generated content | Review modal title |
| `generateResultDesc` | Generation result | Review modal description |
| `summarizeTitle` | Summary | Summarize feature label inside the panel |
| `summarizeFormatTitle` | Summary format | Summary format sub-menu title |
| `summarizeParagraph` | Paragraph | Summary format label |
| `summarizeParagraphDesc` | Written summary (selection or full document) | Summary format description |
| `summarizeBullets` | Key points | Summary format label |
| `summarizeBulletsDesc` | Main ideas (selection or full document) | Summary format description |
| `summarizeResultTitle` | Summary | Review modal title |
| `summarizeResultBullets` | Key points | Review modal description (bullets format) |
| `summarizeResultParagraph` | Paragraph summary | Review modal description (paragraph format) |
| `summarizePrefix` | `\n\nSummary:\n` | Text inserted before the summary in the editor |
| `summarizeNoContent` | No text to summarize. Add content or select a passage. | Notice shown when there is no content to summarize |
| `synonymTitle` | Synonyms | Synonym popup title |
| `synonymNoResults` | No synonyms found | Notice shown when the provider returns no synonym |
| `synonymClickToReplace` | Click to replace | Synonym popup hint |
| `synonymWordRequired` | Select a word to find synonyms. | Notice shown when the selection contains no word |
| `tocNoHeadings` | No headings up to H{depth} found. Add headings or increase the TOC depth. | Notice shown when no eligible headings are available (supports `{depth}`) |
| `selectionRequired` | Select text in the editor to use this feature. | Notice shown when a feature requires a text selection |
| `btnApply` | Apply | Review modal apply button |
| `btnCancel` | Cancel | Cancel button |
| `btnClose` | Close | Close button |
| `btnGenerate` | Generate | Generate modal submit button |
| `btnRegenerate` | Regenerate | Review modal regenerate button |
| `generating` | Generating | Loading overlay text |
| `loadingModel` | Loading model... | Download progress text |
| `preparing` | Preparing... | Post-download text |

::: tip
Two keys support placeholders: `rewriteStyleLabel` receives `{style}` (`'Style: {style}'` in English, `'Style : {style}'` in French) and `tocNoHeadings` receives `{depth}`.
:::

# Providers configuration

## API provider configuration

With `provider: 'api'` the module never calls the LLM from the browser: it POSTs to a backend controller (`/_ux/quill/ai-assistant`) which forwards the prompt to an OpenAI-compatible API. Three setup steps are required.

### 1. Install the HTTP client

The backend client relies on `symfony/http-client`, declared as an optional dependency:

```bash
composer require symfony/http-client
```

If the package is missing, the endpoint still exists but returns an explicit error (`The AI Assistant API provider requires symfony/http-client…`) instead of a result.

### 2. Import the route

The controller is registered as a service automatically, but its route needs to be imported in your Symfony application. Create a file `config/routes/ux_quill.yaml` (or add the entry to an existing routing file):

```yaml
# config/routes/ux_quill.yaml
ux_quill_ai_assistant:
    resource: '@QuillJsBundle/Resources/config/routes/ai_assistant.xml'
```

This imports the `POST /_ux/quill/ai-assistant` route called by the JavaScript `ApiProvider` for every feature that needs a model (`rewrite`, `translate`, `grammar`, `generate`, `summarize`, `synonym`). The `toc` feature runs locally and never hits the backend.

::: tip Sub-directory deployments
The endpoint sent to the browser is resolved server-side from the current request base path, so an application served from `https://example.com/app/` posts to `/app/_ux/quill/ai-assistant` without configuration. Use the `endpoint` option only if you mount the route under a different path.
:::

### 3. Configure the environment variables

The connection is configured server-side:

| Variable | Description | Default |
| :--- | :--- | :--- |
| `QUILL_AI_API_URL` | API endpoint URL | `https://api.openai.com/v1/chat/completions` |
| `QUILL_AI_API_KEY` | API key (optional — omit for Ollama, LLM Studio) | — |
| `QUILL_AI_MODEL` | Default model name | `gpt-4o-mini` |
| `QUILL_AI_MAX_TOKENS` | Maximum tokens per response | `4096` |
| `QUILL_AI_TEMPERATURE` | Generation temperature | `0.7` |
| `QUILL_AI_TIMEOUT` | HTTP timeout in seconds | `120` |
| `QUILL_AI_MAX_TEXT_CHARS` | Maximum characters accepted per request | `8000` |

### Request validation

The endpoint is fully server-driven. Every request is validated and rejected with `HTTP 400` and a JSON `{"error": "..."}` body when:

- `feature` is missing or not one of `rewrite`, `translate`, `grammar`, `generate`, `summarize`, `synonym` (`toc` is local);
- `text` is missing, empty, or longer than `QUILL_AI_MAX_TEXT_CHARS` characters;
- the payload contains one of the server-managed keys: `options`, `api_url`, `model`, `max_tokens`, `temperature`, `timeout`, `reasoning`.

Upstream failures are logged (when a `logger` service is available) and returned to the browser as a sanitized message, so the raw provider response is never exposed.

> **Security note:** the endpoint is public by default. Protect it in your application — restrict it with `access_control` (e.g. `ROLE_ADMIN`) and consider Symfony's rate limiter to avoid abusive usage of your API quota:

```yaml
# config/packages/security.yaml (example)
access_control:
    - { path: ^/_ux/quill/ai-assistant$, roles: ROLE_ADMIN }
```

Throttling is strongly recommended when using the `api` provider, since every request forwarded by the endpoint consumes your API quota. Define a rate limiter:

```yaml
# config/packages/rate_limiter.yaml (example)
framework:
    rate_limiter:
        quill_ai_assistant:
            policy: sliding_window
            limit: 20
            interval: 1 minute
```

Then enforce it with a `kernel.request` event subscriber (or any throttling solution of your choice) matching the `/_ux/quill/ai-assistant` path.

> **Security note:** API keys are never exposed to the frontend. If `apiKey` or `api_key` is set in the module options, the PHP DTO throws an `InvalidArgumentException`. Always use environment variables.

> **Unauthenticated endpoints:** When `QUILL_AI_API_KEY` is not set, the controller sends no `Authorization` header. This works with local endpoints like Ollama and LLM Studio.

### Full example with API provider

```php
use Ehyiah\QuillJsBundle\Form\QuillType;
use Ehyiah\QuillJsBundle\DTO\QuillGroup;
use Ehyiah\QuillJsBundle\DTO\Modules\AiAssistantModule;

$builder->add('content', QuillType::class, [
    'quill_options' => [
        QuillGroup::buildAdvanced(),
    ],
    'modules' => [
        new AiAssistantModule(options: [
            'provider' => 'api',
            'features' => [
                'rewrite',
                'translate',
                'grammar',
                'generate',
                'summarize',
                'toc',
            ],
            'translate' => [
                'target_languages' => ['fr', 'en', 'es', 'de', 'it'],
                'default_language' => 'fr',
            ],
            'toc' => [
                'depth' => 3,
            ],
        ]),
    ],
]);
```

## Global model for local providers

Local providers (`wllama` and `transformers`) load a **single model** shared by all features. Configure it with the `model` option:

```php
// wllama — HUGGINGFACE_REPO/FILENAME.gguf
new AiAssistantModule(options: [
    'provider' => 'wllama',
    'features' => ['rewrite', 'translate', 'generate'],
    'model' => 'Qwen/Qwen2.5-1.5B-Instruct-GGUF/qwen2.5-1.5b-instruct-q4_k_m.gguf',
]),

// transformers — HuggingFace ONNX model id
new AiAssistantModule(options: [
    'provider' => 'transformers',
    'features' => ['rewrite', 'translate', 'summarize'],
    'model' => 'Xenova/LaMini-Flan-T5-783M',
]),
```

Precedence: `model` option → provider defaults (per-feature for transformers). The chosen transformers model must remain compatible with the pipeline tasks (`text2text-generation`, `summarization`, `text-generation`).

The API provider ignores this option: it uses the single model configured by `QUILL_AI_MODEL`, and model overrides from the frontend are not accepted.

The `temperature` option only applies to local providers as well — the API provider uses `QUILL_AI_TEMPERATURE`.

## Wllama provider configuration

Provider `wllama` runs GGUF models entirely in-browser using [@wllama/wllama](https://github.com/ngxson/wllama) (llama.cpp compiled to WebAssembly).
It works in all modern browsers without WebGPU.

### Installation

::: warning
There is a problem with the `package.json` of the `@wllama/wllama` vendor package (its `main` field points to the wrong file), so AssetMapper cannot register it automatically. You must require it with the explicit ESM path.
:::

The package is loaded lazily on first feature use. If it is not installed, the provider loads it from the jsdelivr CDN and prints a console warning. This fallback is convenient for development but is **not recommended in production** — install it explicitly so the JS module is served by your own assets (the WASM binary itself is always fetched from the pinned jsdelivr URL, which keeps it in sync with the JS version):

```bash
# With npm/yarn (Webpack Encore)
yarn add @wllama/wllama@^3.6.0

# With Symfony importmap (use the explicit ESM path and alias it,
# because the package "main" field points to the wrong file)
bin/console importmap:require "@wllama/wllama/esm/index.js=@wllama/wllama"
```

::: warning Vite users
With a **Vite** build, the lazy import of this package is analyzed at **build time**: if the package is not installed, you get `Failed to resolve import "@wllama/wllama"` (unlike webpack, which defers the failure to runtime and lets the CDN fallback engage). Two options:

Option 1 (recommended): install the package so Vite bundles it normally.

```bash
yarn add @wllama/wllama
```

Option 2: keep the CDN fallback behavior by marking the package as external.

```js
// vite.config.js
export default {
    optimizeDeps: { exclude: ['@wllama/wllama'] },
    build: {
        rollupOptions: { external: [/^@wllama\//] },
    },
};
```
:::

### How it works

1. On first feature use, the provider downloads the GGUF model from HuggingFace (default: `Qwen/Qwen2.5-0.5B-Instruct-GGUF`, q4_k_m — ~350 MB).
2. Download progress is shown in the loading overlay.
3. Every feature that needs a model (`rewrite`, `translate`, `grammar`, `generate`, `summarize`, `synonym`) uses `createChatCompletion()` with system/user messages. The `toc` feature never loads the model — it works on the DOM only.

::: info Troubleshooting
If you ever see `RangeError: Offset is outside the bounds of the DataView`, the GGUF file was truncated (interrupted or flaky download). The provider recovers automatically: it purges the affected cache entries, retries with a fresh download, and wipes the browser model storage as a last resort. An inference crash also resets the model, which is reloaded cleanly on the next action. If the error keeps coming back, your network probably truncates large transfers — clear site data for the origin and retry on a more stable connection.
:::

### GPU acceleration (WebGPU)

Wllama automatically detects and uses **WebGPU** when available in the browser, which significantly speeds up inference. No configuration is needed — if your browser and GPU support WebGPU, it is enabled by default.

- **Supported browsers:** Chrome 113+, Edge 113+, Opera 99+ (Firefox and Safari have partial/experimental support)
- **How it works:** On startup, wllama checks `navigator.gpu`. If available, model layers are offloaded to the GPU automatically
- **VRAM limits:** If the model is too large for your GPU's VRAM, wllama falls back to CPU automatically. No manual tuning is required

::: tip
WebGPU provides **2–5x faster inference** compared to CPU-only WASM. If you target modern browsers, wllama will use it transparently.
:::

### Custom model

You can override the default model with the global `model` option (the provider uses it as its single model config — all features share the same loaded model):

```php
new AiAssistantModule(options: [
    'provider' => 'wllama',
    'model' => 'Qwen/Qwen2.5-1.5B-Instruct-GGUF/qwen2.5-1.5b-instruct-q4_k_m.gguf',
]),
```

The `model` value uses the format `HUGGINGFACE_REPO/FILENAME.gguf`. The model is downloaded once from HuggingFace Hub on first feature use, then cached in the browser.

### How to find GGUF models on HuggingFace

1. Go to [huggingface.co/models](https://huggingface.co/models)
2. Search for a model name and filter by tag **`gguf`**
3. Browse the **Files** tab of a model repository to see available `.gguf` files

**Example — finding Qwen2.5 models:**
1. Search `Qwen2.5-Instruct` on [huggingface.co/models](https://huggingface.co/models)
2. Click on a repo like [Qwen/Qwen2.5-1.5B-Instruct-GGUF](https://huggingface.co/Qwen/Qwen2.5-1.5B-Instruct-GGUF)
3. Go to the **Files and versions** tab
4. Pick a `.gguf` file (see quantization guide below)

The config value is then: `HUGGINGFACE_REPO/FILENAME`, e.g.:
```
Qwen/Qwen2.5-1.5B-Instruct-GGUF/qwen2.5-1.5b-instruct-q4_k_m.gguf
```

### Understanding quantization (GGUF file names)

GGUF files are named with their quantization method, which determines the trade-off between **file size**, **RAM usage**, and **quality**:

| Quantization | Quality | Size | Best for |
| :--- | :--- | :--- | :--- |
| `Q2_K` | ★★☆☆☆ | Smallest | Very constrained devices |
| `Q3_K_M` | ★★★☆☆ | Small | Low-memory devices |
| `Q4_K_M` | ★★★★☆ | Medium | **Recommended** — best balance |
| `Q5_K_M` | ★★★★★ | Medium-large | Quality-focused setups |
| `Q6_K` | ★★★★★ | Large | Near-lossless |
| `Q8_0` | ★★★★★ | Largest | Maximum quality (rarely needed) |

**Rule of thumb:** Choose `Q4_K_M` unless you have a specific reason not to. It gives the best balance of quality, file size, and RAM usage.

### Single model for all features

::: info
The wllama provider loads **one model** in the browser and reuses it for all features (rewrite, translate, grammar, etc.). This is by design — loading a GGUF model involves a multi-hundred-MB download and significant memory, so switching models per-feature is not practical.
:::

::: warning
Model quality matters a lot for **grammar correction**. The default `Qwen2.5-0.5B-Instruct` is fast but struggles with French (and other non-English) grammar — it may answer in the wrong language or produce approximate corrections. For reliable grammar results, load a larger model such as `Qwen2.5-1.5B-Instruct` or `Llama-3.2-1B-Instruct` via the global `model` option (it configures the single model used by wllama):

```php
'model' => 'Qwen/Qwen2.5-1.5B-Instruct-GGUF/qwen2.5-1.5b-instruct-q4_k_m.gguf',
```
:::

### Recommended GGUF models

| Model | Repo / File pattern | Size (Q4) | RAM | Quality | Notes |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Qwen2.5-0.5B-Instruct** | `Qwen/Qwen2.5-0.5B-Instruct-GGUF` | ~350 MB | 512 MB | ★★☆☆☆ | default — fast, weaker on non-English grammar |
| **SmolLM2-360M-Instruct** | `HuggingFaceTB/SmolLM2-360M-Instruct-GGUF` | ~250 MB | 384 MB | ★★★☆☆ | Very lightweight, good for simple translations |
| **Llama-3.2-1B-Instruct** | `bartowski/Llama-3.2-1B-Instruct-GGUF` | ~700 MB | 1 GB | ★★★★☆ | Excellent instruction following |
| **TinyLlama-1.1B-Chat** | `TheBloke/TinyLlama-1.1B-Chat-v1.0-GGUF` | ~700 MB | 1 GB | ★★★★☆ | Good general-purpose model |
| **Qwen2.5-1.5B-Instruct** | `Qwen/Qwen2.5-1.5B-Instruct-GGUF` | ~900 MB | 1.5 GB | ★★★★★ | Best quality/size ratio — recommended |
| **SmolLM2-1.7B-Instruct** | `HuggingFaceTB/SmolLM2-1.7B-Instruct-GGUF` | ~1 GB | 1.5 GB | ★★★★☆ | Good mid-range option |
| **Gemma-2-2B-it** | `bartowski/Gemma-2-2B-it-GGUF` | ~1.3 GB | 2 GB | ★★★★★ | Best quality, heavier |
| **Phi-3-mini-4k-instruct** | `bartowski/Phi-3-mini-4k-instruct-GGUF` | ~2 GB | 3 GB | ★★★★★ | Powerful but needs more RAM |
| **Zephyr-3B** | `TheBloke/zephyr-3B-beta-GGUF` | ~1.8 GB | 3 GB | ★★★★☆ | Good compromise |

::: tip
Browse more GGUF models on HuggingFace: [huggingface.co/models?library=gguf](https://huggingface.co/models?library=gguf)
:::

## Transformers provider configuration

Provider `transformers` runs ONNX models entirely in-browser using [@huggingface/transformers](https://github.com/huggingface/transformers.js). Models are downloaded from HuggingFace Hub on first use and cached in the browser.

::: warning
The default ONNX models (`Xenova/LaMini-Flan-T5-783M`, `Xenova/distilgpt2`) are English-centric and small — grammar correction on non-English text (e.g. French) will be unreliable. Prefer the `wllama` provider with a larger multilingual GGUF model for serious grammar usage.
:::

The package is **optional**: if it is not installed, the provider loads it from the jsdelivr CDN and prints a console warning. This fallback is convenient for development but is **not recommended in production** — install it explicitly:

```bash
yarn add @huggingface/transformers

# Or with Symfony importmap
bin/console importmap:require @huggingface/transformers
```

::: warning Vite users
Same constraint as for `@wllama/wllama`: with a **Vite** build, an uninstalled optional package fails at **build time** (`Failed to resolve import`). Either install it, or mark it as external:

```js
// vite.config.js
export default {
    optimizeDeps: { exclude: ['@huggingface/transformers'] },
    build: {
        rollupOptions: { external: [/^@huggingface\//] },
    },
};
```
:::

### How it works

1. On first feature use, the provider downloads the ONNX model from HuggingFace.
2. Download progress is shown in the loading overlay.
3. Models are cached in the browser's CacheStorage for offline use.
4. The `toc` feature uses local DOM extraction (no model download).

### Default models

The following ONNX models are used per feature:

| Feature | Model | Task | Size |
| :--- | :--- | :--- | :--- |
| **rewrite** | `Xenova/LaMini-Flan-T5-783M` | text2text-generation | ~800 MB |
| **translate** | `Xenova/LaMini-Flan-T5-783M` | text2text-generation | ~800 MB |
| **grammar** | `Xenova/LaMini-Flan-T5-783M` | text2text-generation | ~800 MB |
| **summarize** | `Xenova/LaMini-Flan-T5-783M` | summarization | ~800 MB |
| **generate** | `Xenova/distilgpt2` | text-generation | ~250 MB |
| **toc** | *(none)* | DOM heading extraction | — |

::: info
Several features share the same model (`Xenova/LaMini-Flan-T5-783M`), so it is downloaded only once. The total download for all features is approximately **1 GB**.
:::

### How to find ONNX models on HuggingFace

1. Go to [huggingface.co/models](https://huggingface.co/models)
2. Filter by tag **`onnx`** and a task tag (e.g., `text-generation`, `summarization`, `text2text-generation`)
3. Models exported by the HuggingFace community (especially from the `Xenova` namespace) are pre-optimized for browser use via `@huggingface/transformers`

::: tip
Browse ONNX models on HuggingFace: [huggingface.co/models?library=onnx](https://huggingface.co/models?library=onnx)
:::

### Limitations

::: warning
The transformers provider is **not recommended for production use**:
- Models are small and produce lower quality responses compared to `api` or even `wllama`
- Large model downloads (~1 GB) on first use can be slow
- Inference depends on the user's device CPU power
:::

Models are hardcoded per feature in the provider. You can override them all with the global `model` option (it must stay compatible with the pipeline tasks — see [Global model for local providers](#global-model-for-local-providers)). For curated models, use the [`wllama` provider](#wllama-provider-configuration) or the [`api` provider](#api-provider-configuration).

::: tip
For most use cases, the `api` provider (recommended) or `wllama` provider will give better results. The `transformers` provider is primarily intended for development and testing.
:::


---

# Features in detail

## Rewrite

The Rewrite feature reformulates the selected text in a different style. It is useful for adjusting the tone of a paragraph without changing its meaning.

**How it works:**
1. Select the text to reformulate (a partial selection is expanded to the whole word).
2. Click the AI Assistant button <svg viewBox="0 0 18 18" width="14" height="14"><path d="M9 2 L11 7 L16 7 L12 10.5 L13.5 16 L9 12.5 L4.5 16 L6 10.5 L2 7 L7 7 Z" fill="currentColor"/></svg> in the toolbar, or press `Ctrl + Space`.
3. Choose **Reformulate**.
4. Select the desired style from the sub-menu.
5. The loading overlay is shown while the provider works, then a **review modal** displays the original text next to the rewritten text.
6. Click **Apply** to replace the selection, **Regenerate** to ask for another rewrite, or **Cancel**/`Escape` to keep the original text.

### Available styles

| Style | Label key | Effect |
| :--- | :--- | :--- |
| **Formal** | `rewriteFormal` | Professional, academic tone |
| **Casual** | `rewriteCasual` | Casual, conversational tone |
| **More concise** | `rewriteConcise` | Shorter, more direct phrasing |
| **More detailed** | `rewriteExpanded` | Expanded, more detailed phrasing |

---

## Translate

The Translate feature translates the selected text into a target language. The translation replaces the selection once applied.

**How it works:**
1. Select the text to translate (a partial selection is expanded to the whole word).
2. Click the AI Assistant button <svg viewBox="0 0 18 18" width="14" height="14"><path d="M9 2 L11 7 L16 7 L12 10.5 L13.5 16 L9 12.5 L4.5 16 L6 10.5 L2 7 L7 7 Z" fill="currentColor"/></svg>.
3. Choose **Translate**.
4. Select the target language from the sub-menu.
5. Review the translation in the modal, then **Apply** to replace the selected text, **Regenerate**, or **Cancel**.

### Available languages

| Code | Language |
| :--- | :--- |
| `fr` | French |
| `en` | English |
| `es` | Español |
| `de` | Deutsch |
| `it` | Italiano |
| `pt` | Portuguese |
| `nl` | Nederlands |
| `pl` | Polski |
| `ru` | Русский |
| `zh` | 中文 |
| `ja` | 日本語 |
| `ko` | 한국어 |
| `ar` | العربية |
| `hi` | हिन्दी |

### Translation options

| Sub-option | Type | Description | Default |
| :--- | :--- | :--- | :--- |
| **target_languages** | `array` | Language codes displayed in the translator picker | `['fr', 'en', 'es', 'de', 'it', 'pt']` |
| **default_language** | `string` | Pre-selected language code. Ignored if it is not listed in `target_languages`. | `'en'` |

**Usage example:**

```php
new AiAssistantModule(options: [
    'features' => ['translate'],
    'translate' => [
        'target_languages' => ['en', 'fr', 'es', 'de', 'it', 'pt', 'ja', 'zh'],
        'default_language' => 'fr',
    ],
]),
```

---

## Grammar

The Grammar feature analyzes the text and corrects grammar and spelling mistakes. It works on the selected text, or on the entire document if no text is selected.

**How it works:**
1. (Optional) Select a specific passage, or leave empty to check the full document.
2. Click the AI Assistant button <svg viewBox="0 0 18 18" width="14" height="14"><path d="M9 2 L11 7 L16 7 L12 10.5 L13.5 16 L9 12.5 L4.5 16 L6 10.5 L2 7 L7 7 Z" fill="currentColor"/></svg>.
3. Choose **Correct grammar**.
4. The corrected text appears in the review modal (original vs. corrected). Click **Apply** to write it back, **Regenerate** to run the correction again, or **Cancel** to leave the text untouched.

Nothing is modified automatically: the document only changes after **Apply**.

When the provider finds no mistake (`grammarNoIssues`) or there is no text at all (`grammarNoContent`), an informational notice is displayed instead of the modal.

---

## Generate

The Generate feature creates new content from a text prompt. It is useful for writing paragraphs, lists, or short articles directly inside the editor.

**How it works:**
1. Click the AI Assistant button <svg viewBox="0 0 18 18" width="14" height="14"><path d="M9 2 L11 7 L16 7 L12 10.5 L13.5 16 L9 12.5 L4.5 16 L6 10.5 L2 7 L7 7 Z" fill="currentColor"/></svg>.
2. Choose **Generate content**.
3. A prompt modal opens. Type your prompt (e.g., "Write an introduction about AI in healthcare").
4. Press **Generate** (or `Ctrl`/`Cmd` + `Enter`). Press `Escape` to close the prompt without generating.
5. While the provider works, a loading overlay replaces the editor content area.
6. The result is displayed in a review modal. **Apply** inserts it at the cursor position (or at the end of the document when there is no cursor), **Regenerate** runs the prompt again, **Cancel** discards it.

The generated text is inserted as a single block followed by a line break. Providers are not streaming: nothing is written into the editor until **Apply** is pressed.

### Keyboard shortcuts (prompt modal)

| Key | Action |
| :--- | :--- |
| `Ctrl`/`Cmd` + `Enter` | Generate |
| `Escape` | Cancel |

In the review modal, `Ctrl`/`Cmd` + `Enter` applies the result and `Escape` cancels it.

---

## Summarize

The Summarize feature condenses your content into a shorter version. By default it works on the **entire document** — if you only want to summarize a specific passage, select it first.

**How it works:**
1. Leave **no text selected** to summarize the full document, or select a specific passage.
2. Click the AI Assistant button <svg viewBox="0 0 18 18" width="14" height="14"><path d="M9 2 L11 7 L16 7 L12 10.5 L13.5 16 L9 12.5 L4.5 16 L6 10.5 L2 7 L7 7 Z" fill="currentColor"/></svg>.
3. Choose **Summarize**.
4. Select the output format:
   - **Paragraph** (`summarizeParagraph`) — a flowing paragraph summary.
   - **Key points** (`summarizeBullets`) — a bullet-point list of the main ideas.
5. Review the summary in the modal, then **Apply**, **Regenerate** or **Cancel**.
6. On apply, the summary is inserted after the selection, or at the end of the document if nothing was selected. The `summarizePrefix` label (``"\n\nSummary:\n"`` in English) is prepended to the inserted text.

If the document or selected passage is empty, an informational notice explains that text is needed to create a summary.

---

## Table of contents

The Table of Contents feature scans the editor's headings (`<h1>` through `<h6>`) and inserts a non-editable table of contents block at the top of the document. The block is an ordered list (`<ol>`) whose items link to the headings: each heading automatically receives a generated `id` so the anchors work.

**How it works:**
1. Click the AI Assistant button <svg viewBox="0 0 18 18" width="14" height="14"><path d="M9 2 L11 7 L16 7 L12 10.5 L13.5 16 L9 12.5 L4.5 16 L6 10.5 L2 7 L7 7 Z" fill="currentColor"/></svg>.
2. Choose **Generate TOC**.
3. The TOC block is inserted at position `0`. Running the feature again replaces the existing TOC block instead of creating a second one.

**Note:** This feature works purely on DOM extraction — no model is downloaded and no review modal is shown. If there are no headings within the configured depth, nothing is inserted and the user sees a notice explaining how to fix it (`tocNoHeadings`, which receives the `{depth}` placeholder).

### TOC options

| Sub-option | Type | Description | Default |
| :--- | :--- | :--- | :--- |
| **depth** | `int` | Maximum heading level to include (e.g., `3` = h1, h2, h3) | `3` |

**Usage example:**

```php
new AiAssistantModule(options: [
    'features' => ['toc'],
    'toc' => [
        'depth' => 2, // only h1 and h2
    ],
]),
```

## Synonyms

The Synonym feature suggests alternatives for the selected word. It opens a popup anchored to the word instead of a review modal: clicking a suggestion replaces the word immediately.

**How it works:**
1. Select a word (the selection is expanded to the surrounding word, punctuation excluded).
2. Click the AI Assistant button <svg viewBox="0 0 18 18" width="14" height="14"><path d="M9 2 L11 7 L16 7 L12 10.5 L13.5 16 L9 12.5 L4.5 16 L6 10.5 L2 7 L7 7 Z" fill="currentColor"/></svg>, or press `Ctrl + Space`.
3. Choose **Find synonym**.
4. The popup lists the suggestions returned by the provider. Click one to replace the selected word, or press `Escape`/click outside to close it without modifying the text.

Notices: `synonymWordRequired` when the selection contains no word, `synonymNoResults` when the provider returns no alternative.

### Synonym options

| Sub-option | Type | Description | Default |
| :--- | :--- | :--- | :--- |
| **count** | `int` | Maximum number of synonym suggestions to request | `5` |

**Usage example:**

```php
new AiAssistantModule(options: [
    'features' => ['synonym'],
    'synonym' => [
        'count' => 8,
    ],
]),
```

# Try it live

<ClientOnly>
  <QuillPlayground
    enabled="aiAssistant"
    placeholder="Write something and try the AI Assistant button in the toolbar…"
    content='<h2>AI Writing Assistant Demo</h2><p>Welcome to the AI Assistant playground! <strong>Click the &#x2728; button</strong> in the toolbar and choose an action to test it on this text.</p><ul><li><strong>Rewrite</strong> &mdash; Select this sentence and try rewriting it in a different style.</li><li><strong>Translate</strong> &mdash; &ldquo;Bonjour, comment allez-vous aujourd&#x2019;hui ? J&#x2019;esp&egrave;re que tout va bien.&rdquo;</li><li><strong>Grammar</strong> &mdash; &ldquo;He go to school yesterday and she don&#x2019;t know what to do about there car.&rdquo;</li><li><strong>Summarize</strong> &mdash; Artificial intelligence (AI) is intelligence demonstrated by machines, as opposed to the natural intelligence displayed by animals and humans. AI research has been defined as the field of study of intelligent agents, which refers to any system that perceives its environment and takes actions that maximize its chance of achieving its goals.</li></ul><p><em>Tip: Select text above, then click the &#x2728; button. Or type your own content below!</em></p>'
  />
</ClientOnly>
