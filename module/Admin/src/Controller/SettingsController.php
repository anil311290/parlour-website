<?php

declare(strict_types=1);

namespace Admin\Controller;

use Application\Service\SettingsService;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class SettingsController extends AbstractActionController
{
    private AuthService $authService;
    private SettingsService $settingsService;

    public function __construct(
        AuthService $authService,
        SettingsService $settingsService
    ) {
        $this->authService = $authService;
        $this->settingsService = $settingsService;
    }

    private function checkAuth()
    {
        if (!$this->authService->isLoggedIn() || !$this->authService->hasRole('admin')) {
            return $this->redirect()->toRoute('login');
        }
        return null;
    }

    public function indexAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $error = null;
        $success = false;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();
            
            try {
                // Update each setting - form posts as settings[key] = value
                if (isset($data['settings']) && is_array($data['settings'])) {
                    foreach ($data['settings'] as $settingKey => $value) {
                        $this->settingsService->updateSetting($settingKey, $value);
                    }
                }
                
                $this->flashMessenger()->addSuccessMessage('Settings updated successfully!');
                $success = true;
            } catch (\Exception $e) {
                $error = 'Failed to update settings: ' . $e->getMessage();
            }
        }

        // Get all settings grouped
        $settings = $this->settingsService->getAllSettings();
        $groupedSettings = $this->groupSettings($settings);

        $viewModel = new ViewModel([
            'settings' => $settings,
            'groupedSettings' => $groupedSettings,
            'error' => $error,
            'success' => $success,
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    private function groupSettings(array $settings): array
    {
        $groups = [
            'general' => [
                'label' => 'General Settings',
                'icon' => 'bi-gear',
                'settings' => []
            ],
            'contact' => [
                'label' => 'Contact Information',
                'icon' => 'bi-telephone',
                'settings' => []
            ],
            'social' => [
                'label' => 'Social Media',
                'icon' => 'bi-share',
                'settings' => []
            ],
            'business' => [
                'label' => 'Business Hours',
                'icon' => 'bi-clock',
                'settings' => []
            ],
            'seo' => [
                'label' => 'SEO Settings',
                'icon' => 'bi-search',
                'settings' => []
            ],
        ];

        foreach ($settings as $setting) {
            $key = $setting->getKey();
            
            if (strpos($key, 'site_') === 0 || strpos($key, 'logo') !== false || strpos($key, 'favicon') !== false || strpos($key, 'currency') !== false) {
                $groups['general']['settings'][] = $setting;
            } elseif (strpos($key, 'contact_') === 0 || strpos($key, 'email') !== false || strpos($key, 'phone') !== false || strpos($key, 'address') !== false) {
                $groups['contact']['settings'][] = $setting;
            } elseif (strpos($key, 'social_') === 0 || strpos($key, 'facebook') !== false || strpos($key, 'instagram') !== false || strpos($key, 'twitter') !== false || strpos($key, 'youtube') !== false) {
                $groups['social']['settings'][] = $setting;
            } elseif (strpos($key, 'hours') !== false || strpos($key, 'business_') === 0) {
                $groups['business']['settings'][] = $setting;
            } elseif (strpos($key, 'meta_') === 0 || strpos($key, 'seo_') === 0 || strpos($key, 'google_') === 0) {
                $groups['seo']['settings'][] = $setting;
            } else {
                $groups['general']['settings'][] = $setting;
            }
        }

        // Remove empty groups
        return array_filter($groups, fn($group) => !empty($group['settings']));
    }
}
