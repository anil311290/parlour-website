<?php

declare(strict_types=1);

namespace Admin\Controller;

use Admin\Service\CustomerService;
use Application\Service\ServiceService;
use Application\Service\ContactService;
use Application\Service\SettingsService;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class DashboardController extends AbstractActionController
{
    private AuthService $authService;
    private ServiceService $serviceService;
    private CustomerService $customerService;
    private ContactService $contactService;
    private SettingsService $settingsService;

    public function __construct(
        AuthService $authService,
        ServiceService $serviceService,
        CustomerService $customerService,
        ContactService $contactService,
        SettingsService $settingsService
    ) {
        $this->authService = $authService;
        $this->serviceService = $serviceService;
        $this->customerService = $customerService;
        $this->contactService = $contactService;
        $this->settingsService = $settingsService;
    }

    public function indexAction()
    {
        // Check authentication
        if (!$this->authService->isLoggedIn()) {
            return $this->redirect()->toRoute('login');
        }

        // Check if user has admin/staff role
        if (!$this->authService->hasRole('staff')) {
            return $this->redirect()->toRoute('home');
        }

        $viewModel = new ViewModel([
            'user' => $this->authService->getCurrentUser(),
            'totalServices' => $this->serviceService->countServices(),
            'totalCustomers' => $this->customerService->countCustomers(),
            'unreadMessages' => $this->contactService->countUnread(),
            'totalRevenue' => $this->customerService->getTotalRevenue(),
            'recentMessages' => array_slice($this->contactService->getUnreadMessages(), 0, 5),
            'settings' => $this->settingsService->getAll(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }
}
