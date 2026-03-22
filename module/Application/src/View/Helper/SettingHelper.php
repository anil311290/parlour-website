<?php

declare(strict_types=1);

namespace Application\View\Helper;

use Application\Service\SettingsService;
use Laminas\View\Helper\AbstractHelper;

class SettingHelper extends AbstractHelper
{
    private SettingsService $settingsService;
    private array $cache = [];
    private bool $loaded = false;

    public function __construct(SettingsService $settingsService)
    {
        $this->settingsService = $settingsService;
    }

    /**
     * Get a setting value by key
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function __invoke(string $key, $default = null)
    {
        if (!$this->loaded) {
            $this->loadAll();
        }

        return $this->cache[$key] ?? $default;
    }

    /**
     * Load all settings into cache
     */
    private function loadAll(): void
    {
        try {
            $settings = $this->settingsService->getAllSettings();
            foreach ($settings as $setting) {
                $this->cache[$setting->getKey()] = $setting->getValue();
            }
        } catch (\Exception $e) {
            // Silently fail - settings table might not exist yet
        }
        $this->loaded = true;
    }
}
