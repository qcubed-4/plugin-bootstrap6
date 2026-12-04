# QCubed-4 Bootstrap 6 Plugin

This plugin brings Bootstrap 6 components to QCubed-4 as reusable PHP controls. Use the controls in public-facing pages and administration interfaces, and attach QCubed events and AJAX actions where the workflow needs server-side handling.

Bootstrap 6 is an open-source, framework-agnostic design toolkit with updated components, CSS-first theming, and native browser features such as the HTML dialog element. This plugin targets Bootstrap 6 directly so its controls and examples can use those APIs from the start. [Bootstrap website](https://getbootstrap.com/) · [Bootstrap 6 documentation](https://getbootstrap.com/docs/6.0/)

## Development setup

The package currently bundles **Bootstrap 6.0.0-alpha.2**. Use it in a development environment while upstream Bootstrap and the plugin are being tested.

1. Make a local copy of this repository available to your QCubed-4 project through a Composer path repository. See [Composer path repositories](https://getcomposer.org/doc/05-repositories.md#path).
2. From the QCubed project root, require the development package.

   ```sh
   composer require qcubed-4/plugin-bootstrap6:dev-main
   ```

3. Open the Bootstrap 6 examples from QCubed's examples menu. Start with [Forms](examples/forms.php) or [Dialog](examples/dialog.php).

The plugin provides defaults for `BOOTSTRAP_6_CSS` and `BOOTSTRAP_6_MODULE_URL`. Leave these constants undefined in your project to use the bundled stylesheet and JavaScript ES module. The examples include the stylesheet through QCubed, and interactive controls use the plugin loader to import Bootstrap. The bundled assets are sufficient for development.

Once the plugin is ready for release and Bootstrap 6 has a stable version, the plan is to install the two packages separately. The planned commands are:

```sh
composer require qcubed-4/plugin-bootstrap6
composer require twbs/bootstrap
```

## Controls and examples

The package registers **21 example pages** in QCubed. [Forms](examples/forms.php) is the default form example and has **five additional variants** in the same page.

| Group | Components and examples |
| --- | --- |
| Profiles and indicators | [Avatar](examples/avatar.php), [Label and badges](examples/labels.php) |
| Navigation and workflows | [Breadcrumbs](examples/breadcrumb.php), [Menu](examples/menu.php), [Navbar](examples/navbar.php), [Nav and tabs](examples/nav.php), [Stepper built with buttons](examples/stepper.php) |
| Content display | [Accordion](examples/accordion.php), [Carousel](examples/carousel.php), [List group](examples/list_group.php) |
| Form inputs and actions | [Forms](examples/forms.php), [Choice controls](examples/choices.php), [Datepicker](examples/datepicker.php), [Range](examples/range.php), [Buttons](examples/buttons.php) |
| Loading and progress | [Placeholder](examples/placeholder.php), [Progress](examples/progress.php), [Spinner](examples/spinner.php) |
| Dialogs and notifications | [Dialog](examples/dialog.php), [Toasts](examples/toasts.php), [Alerts](examples/alerts.php) |

Badges are rendered using the `Label` control. Chips are on the component roadmap.

## Usage

Import controls from the `QCubed\Bootstrap6` namespace. Create them in the form class and render them in the template as you would other QCubed controls. Each example page has a corresponding PHP form and template that show how the controls fit together.

For projects migrating from the older Bootstrap plugin, use `Dialog` and the `Dialog*` event classes for modal workflows. The [Dialog example](examples/dialog.php) shows how to add form controls to the body, place buttons in the footer, and handle lifecycle events with QCubed AJAX actions.

## Testing and feedback

Reports from real QCubed projects are welcome. When opening an issue, include the component or example, your browser and PHP versions, the steps to reproduce the problem, and what you expected to happen.

## License

[MIT](LICENSE)
