<?php

declare(strict_types=1);

namespace Application\Service;

use Application\Entity\Setting;
use Application\Repository\SettingsRepository;

/**
 * Settings Service
 */
class SettingsService
{
    private SettingsRepository $settingsRepository;
    private array $settings = [];

    public function __construct(SettingsRepository $settingsRepository)
    {
        $this->settingsRepository = $settingsRepository;
    }

    public function get(string $key, $default = null)
    {
        if (empty($this->settings)) {
            $this->loadSettings();
        }

        return $this->settings[$key] ?? $default;
    }

    public function set(string $key, $value): void
    {
        $this->settingsRepository->set($key, $value);
        $this->settings[$key] = $value;
    }

    /**
     * Alias for set() - used by SettingsController
     */
    public function updateSetting(string $key, $value): void
    {
        $this->set($key, $value);
    }

    public function getAll(): array
    {
        if (empty($this->settings)) {
            $this->loadSettings();
        }

        return $this->settings;
    }

    /**
     * Get all settings as Setting entity objects
     * Used by admin SettingsController and views
     *
     * @return Setting[]
     */
    public function getAllSettings(): array
    {
        $rows = $this->settingsRepository->findAll();
        $settings = [];

        foreach ($rows as $row) {
            $setting = new Setting();
            $setting->exchangeArray([
                'id' => $row['id'] ?? null,
                'setting_key' => $row['setting_key'] ?? '',
                'setting_value' => $row['setting_value'] ?? '',
                'setting_type' => $row['setting_type'] ?? 'text',
                'setting_group' => $row['setting_group'] ?? 'general',
                'description' => $row['description'] ?? '',
            ]);
            $settings[] = $setting;
        }

        return $settings;
    }

    public function getSiteName(): string
    {
        return $this->get('site_name', 'Glamour Parlour');
    }

    public function getSiteTagline(): string
    {
        return $this->get('site_tagline', 'Your Beauty, Our Passion');
    }

    public function getSiteLogo(): string
    {
        return $this->get('site_logo', 'logo.png');
    }

    public function getContactEmail(): string
    {
        return $this->get('site_email', 'info@glamourparlour.com');
    }

    public function getContactPhone(): string
    {
        return $this->get('site_phone', '+1 (555) 123-4567');
    }

    public function getAddress(): string
    {
        return $this->get('site_address', '');
    }

    public function getWorkingHours(): array
    {
        return $this->get('working_hours', []);
    }

    public function getSocialLinks(): array
    {
        return [
            'facebook' => $this->get('facebook_url', ''),
            'instagram' => $this->get('instagram_url', ''),
            'twitter' => $this->get('twitter_url', ''),
            'youtube' => $this->get('youtube_url', ''),
        ];
    }

    public function getMetaDescription(): string
    {
        return $this->get('meta_description', '');
    }

    public function getMetaKeywords(): string
    {
        return $this->get('meta_keywords', '');
    }

    public function getCurrencySymbol(): string
    {
        return $this->get('currency_symbol', '$');
    }

    private function loadSettings(): void
    {
        $this->settings = $this->settingsRepository->getAllAsArray();
    }
}
