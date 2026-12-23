<?php

namespace bizley\tests;

use yii\web\View;

class FakeView extends View
{
    public static $viewName;
    public static $viewParams;
    public static $assetName;
    public static $registeredJs = [];

    public function __construct($config = [])
    {
        static::$viewName = null;
        static::$viewParams = null;
        static::$assetName = null;
        static::$registeredJs = [];

        parent::__construct($config);
    }

    public function render($view, $params = [], $context = null)
    {
        static::$viewName = $view;
        static::$viewParams = $params;

        $view = new View();
        return $view->renderPhpFile(__DIR__ . '/../src/views/box.php', $params);
    }

    public function registerAssetBundle($name, $position = null)
    {
        static::$assetName = $name;

        return new $name();
    }

    public function registerJs($js, $position = View::POS_READY, $key = null)
    {
        static::$registeredJs[] = $js;
    }
}
