<?php
namespace Core;

use Twig\Loader\FilesystemLoader;
use Twig\Environment;
use Twig\TwigFunction;

class View
{
    protected static ?Environment $twig = null;

    public static function init(string $viewsPath = __DIR__ . '/../resources/views'): void
    {
        $loader = new FilesystemLoader($viewsPath);
        self::$twig = new Environment($loader, [
            'cache' => false,
            'autoescape' => 'html',
        ]);

        // 👉 Función global route() para usar en Twig
        self::$twig->addFunction(new TwigFunction('route', function ($name, $params = []) {
            return route($name, $params);
        }));
    }

    /**
     * Convierte notación tipo Laravel ("pages.home") a Twig ("pages/home.twig")
     */
    private static function normalize(string $view): string
    {
        return str_replace('.', '/', $view) . '.twig';
    }

    public static function render(string $view, array $data = []): void
    {
        if (!self::$twig) {
            self::init();
        }
        echo self::$twig->render(self::normalize($view), $data);
    }

    public static function renderToString(string $view, array $data = []): string
    {
        if (!self::$twig) {
            self::init();
        }
        return self::$twig->render(self::normalize($view), $data);
    }
}
