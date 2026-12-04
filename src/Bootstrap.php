<?php
    /**
     *
     * Part of the QCubed-4 PHP framework.
     *
     * @license MIT
     *
     */

    namespace QCubed\Bootstrap6;

    use QCubed\Control\ControlBase;
    use QCubed\Exception\Caller;
    use QCubed\Project\Application;

    if (!defined('BOOTSTRAP_6_ASSETS_URL')) {
        define('BOOTSTRAP_6_ASSETS_URL', dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets');
    }

    /**
     * If you are compiling your own bootstrap CSS file, point to it with the BOOTSTRAP_6_CSS definition. Otherwise, it will take
     * the default one from the bootstrap distribution.
     */
    if (!defined('BOOTSTRAP_6_CSS')) {
        define('BOOTSTRAP_6_CSS', BOOTSTRAP_6_ASSETS_URL . '/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css');
    }

    if (!defined('BOOTSTRAP_6_MODULE_URL')) {
        define('BOOTSTRAP_6_MODULE_URL', BOOTSTRAP_6_ASSETS_URL . '/bootstrap-6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js');
    }

    /**
     * Class Bootstrap
     *
     * @package QCubed\Bootstrap6
     */
    abstract class Bootstrap
    {
        /** Containers */
        const string CONTAINER = "container";
        const string CONTAINER_FLUID = "container-fluid";

        /** Sizes */
        const string EXTRA_SMALL = "xs";
        const string SMALL = "sm";
        const string MEDIUM = "md";
        const string LARGE = "lg";
        const string EXTRA_LARGE = "xl";
        const string EXTRA_EXTRA_LARGE = "xxl";
        const string PRINT_SIZE = "print";    // printing only

        /** Text Classes */
        const string TEXT_LEFT = "text-start";
        const string TEXT_CENTER = "text-center";
        const string TEXT_RIGHT = "text-end";
        const string TEXT_NOWRAP = "text-nowrap";

        const string TEXT_LOWERCASE = "text-lowercase";
        const string TEXT_UPPERCASE = "text-uppercase";
        const string TEXT_CAPITALIZE = "text-capitalize";

        /** List Classes */
        const string LIST_UNSTYLED = "list-unstyled";
        const string LIST_INLINE = "list-inline";

        /** Table Classes */
        const string TABLE = "table";
        const string TABLE_STRIPED = "table-striped";
        const string TABLE_BORDERED = "table-bordered";
        const string TABLE_HOVER = "table-hover";
        const string TABLE_CONDENSED = "table-sm";
        const string TABLE_RESPONSIVE = "table-responsive";

        /** Contextual Classes */
        const string ACTIVE = "active";

        /** Forms */
        const string FORM_GROUP = "form-group";
        const string FORM_CONTROL = "form-control";

        const string INPUT_GROUP = "input-group";
        const string INPUT_GROUP_TEXT = "input-group-text";
        const string INPUT_GROUP_ADDON = self::INPUT_GROUP_TEXT;
        const string INPUT_GROUP_LARGE = "input-group-lg";
        const string INPUT_GROUP_MEDIUM = ""; // default
        const string INPUT_GROUP_SMALL = "input-group-sm";

        const string BUTTON = "btn";
        const string BUTTON_DEFAULT = "btn-default";
        const string BUTTON_PRIMARY = "btn-primary";
        const string BUTTON_WARNING = "btn-warning";
        const string BUTTON_LINK = "btn-link";
        const string BUTTON_LARGE = "btn-lg";
        const string BUTTON_MEDIUM = ""; // default
        const string BUTTON_SMALL = "btn-sm";
        const string BUTTON_EXTRA_SMALL = "btn-xs";

        const string CHECKBOX_INLINE = 'checkbox-inline';

        const string HAS_WARNING = "has-warning";
        const string  HAS_ERROR = "has-error";
        const string HAS_SUCCESS = "has-success";

        const string SCREEN_READER_ONLY = "visually-hidden"; // class to only use this object in screen readers and hide for everyone else
        const string SCREEN_READER_FOCUSABLE = "visually-hidden-focusable";

        /** Backgrounds */
        const string BACKGROUND_PRIMARY ="bg-primary";
        const string BACKGROUND_SUCCESS ="bg-success";
        const string BACKGROUND_INFO ="bg-info";
        const string BACKGROUND_WARNING ="bg-warning";
        const string BACKGROUND_DANGER ="bg-danger";

        /** Toggling */
        const string HIDDEN = 'd-none';
        const string VISIBLE = 'visible';

        const string BLOCK = 'block';
        const string INLINE = 'inline';
        const string INLINE_BLOCK = 'inline-block';

        const string NAV = "nav";
        const string NAV_TABS = "nav-tabs";
        const string NAV_PILLS = "nav-pills";
        const string NAV_JUSTIFIED = "nav-justified";

        const string NAVBAR = 'navbar';

        const string NAVBAR_INVERSE = 'navbar-inverse'; // white on black

        const string NAVBAR_BRAND = 'navbar-brand';

        const string NAVBAR_NAV = 'navbar-nav';

        /* Panels */
        const string PANEL_DEFAULT = 'panel-default';
        const string PANEL_GROUP = 'panel-group';

        /* Alerts */
        const string ALERT = 'alert';
        const string ALERT_DISMISSABLE = 'alert-dismissable';

        /** Misc */
        const string ROW = 'row';

        /**
         * Builds Bootstrap 6 grid classes. For the base grid, pass xs or an empty string.
         * Use explicit order utilities in the template for visual reordering.
         */
        public static function createColumnClass(string $strDeviceSize, int $intColumns = 0, int $intOffset = 0, int $intPush = 0): string
        {
            if ($intPush !== 0) {
                throw new \InvalidArgumentException('Bootstrap 6 has no grid push or pull. Use an order utility instead.');
            }

            $prefix = match ($strDeviceSize) {
                '', 'xs' => '',
                'sm', 'md', 'lg', 'xl', 'xxl' => $strDeviceSize . ':',
                default => throw new \InvalidArgumentException('Invalid Bootstrap grid breakpoint.'),
            };

            $classes = [];
            if ($intColumns !== 0) {
                $classes[] = $prefix . 'col-' . $intColumns;
            }
            if ($intOffset !== 0) {
                $classes[] = $prefix . 'offset-' . $intOffset;
            }
            return implode(' ', $classes);
        }

        /**
         * Register the classic QCubed loader and start loading the Bootstrap ES module.
         *
         * @throws Caller
         */
        public static function loadJS(ControlBase $objControl): void
        {
            $loader = BOOTSTRAP_6_ASSETS_URL . '/js/qcubed-bootstrap6.js?v=2';
            if (!in_array($loader, explode(',', $objControl->JavaScripts ?? ''), true)) {
                $objControl->addJavascriptFile($loader);
            }
            // Each control declares the loader file, but the form needs only one import command.
            static $moduleLoadQueued = false;
            if (!$moduleLoadQueued) {
                Application::executeJsFunction('qcubedBootstrap6.load', BOOTSTRAP_6_MODULE_URL);
                $moduleLoadQueued = true;
            }
        }
    }
