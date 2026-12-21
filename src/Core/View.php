<?php

namespace App\Core;

/**
 * View Renderer
 */
class View
{
    /**
     * Render a view file
     */
    public static function render(string $view, array $data = []): void
    {
        extract($data);
        
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        
        if (!file_exists($viewFile)) {
            throw new \Exception("View file not found: $view");
        }

        require $viewFile;
    }

    /**
     * Render with layout
     */
    public static function renderWithLayout(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        $data['content'] = self::getViewContent($view, $data);
        self::render($layout, $data);
    }

    /**
     * Get view content as string
     */
    private static function getViewContent(string $view, array $data = []): string
    {
        extract($data);
        
        ob_start();
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require $viewFile;
        }
        
        return ob_get_clean();
    }

    /**
     * Escape HTML output
     */
    public static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
