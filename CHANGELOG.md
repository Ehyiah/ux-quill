# Unreleased

## Symfony Reprise support

- `QuillAdminField` now registers its `quill-admin` entry through **Symfony Reprise** (`addRepriseEntries()`) when the application bundles its assets with Vite or Rsbuild. Detection order is **AssetMapper, then Symfony Reprise, then Webpack Encore**, and Reprise requires **EasyAdmin >= 5.3**. A clear `LogicException` is thrown when none of the three toolchains is installed (or when the forced mode is not available).
- The detected toolchain can be overridden per field with `->withAssetsMode()` (`auto`, `reprise`, `asset_mapper`, `webpack_encore` or `none`). The entry is now registered when EasyAdmin converts the field to a DTO, so the custom option set on the field is taken into account.
- Documentation: installation and usage instructions for Symfony Reprise (Vite / Rsbuild), including the `assets/controllers.json` entry, the auto-imported stylesheets and the Symfony Flex integration. `quill_content_styles()` renders nothing without AssetMapper, so the display stylesheets have to be imported from your own entry.

# 3.5.1 (Symfony 8 better compatibility)

## PHP modifications
- `quill_extra_options` now accepts arrays directly in addition to callables. 
When passing an array, it is validated by the OptionsResolver and all missing options are filled with their default values. Previously, arrays were passed through as-is without validation or defaults.
- When passing a callable to `quill_extra_options`, the resolver is now pre-configured with all default options before the callable is invoked. 
The callable can override any option via `setDefault()`. Previously, the callable received an empty resolver and had to define everything from scratch.

> **Note:** If you were passing an array with keys not defined in `quill_extra_options`, an `UndefinedOptionsException` will now be thrown. Remove any unknown keys from your array.

# 3.5.0 new image default module
- New default image module, you can still use the old if you prefer (see doc)

# 3.0.0 Break-changes

## PHP modifications
- Move from twig template to JavaScript hydration of quill initial content. Move logic inside JavaScript for better compatibility with deltas, so initial content is now set in JavaScript and not in the template anymore (because of the table module)
- Remove sanitizer options see the below points : (symfony/html-sanitizer is no longer required when installing the bundle)
  1. If ``sanitize_html`` first level option was present, it was sanitizing HTML before passing it to the quill instance. It doesn't really make sense and was preventing the table module from working.
  2. Remove from ``quill_extra_options`` the ``sanitizer`` option, use **symfony default** sanitizing process when saving data instead. See [Official doc here](#https://symfony.com/doc/current/html_sanitizer.html#sanitizing-html-from-form-input)
- ``ModuleInterface`` add a __contruct method in interface and some comments.

## Javascript modification
- set quill initial content (when editing) in quill initialization instead of twig template.

# 2.1.0 Break-changes
- RENAME ``path`` to ``upload_endpoint`` for easier understanding in ``upload_handler`` options.
- MOVING ``modules`` to the top level (like quill_options or quill_extra_options)
