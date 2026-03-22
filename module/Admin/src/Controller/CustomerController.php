<?php

declare(strict_types=1);

namespace Admin\Controller;

use Admin\Service\CustomerService;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class CustomerController extends AbstractActionController
{
    private AuthService $authService;
    private CustomerService $customerService;

    public function __construct(
        AuthService $authService,
        CustomerService $customerService
    ) {
        $this->authService = $authService;
        $this->customerService = $customerService;
    }

    private function checkAuth()
    {
        if (!$this->authService->isLoggedIn() || !$this->authService->hasRole('staff')) {
            return $this->redirect()->toRoute('login');
        }
        return null;
    }

    public function indexAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $filters = array_filter([
            'search' => $this->params()->fromQuery('search', ''),
            'status' => $this->params()->fromQuery('status', ''),
            'sort'   => $this->params()->fromQuery('sort', ''),
        ], fn($v) => $v !== '');

        $viewModel = new ViewModel([
            'customers' => $this->customerService->getAllCustomers($filters),
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function addAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();

            try {
                $this->customerService->createCustomer($data);
                $this->flashMessenger()->addSuccessMessage('Customer created successfully!');
                return $this->redirect()->toRoute('admin/customers');
            } catch (\Exception $e) {
                $error = 'Failed to create customer: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
            'error' => $error,
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function editAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);
        $customer = $this->customerService->getCustomerById($id);

        if (!$customer) {
            return $this->redirect()->toRoute('admin/customers');
        }

        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $data = $request->getPost()->toArray();

            try {
                $this->customerService->updateCustomer($id, $data);
                $this->flashMessenger()->addSuccessMessage('Customer updated successfully!');
                return $this->redirect()->toRoute('admin/customers');
            } catch (\Exception $e) {
                $error = 'Failed to update customer: ' . $e->getMessage();
            }
        }

        $viewModel = new ViewModel([
            'customer' => $customer,
            'error' => $error,
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function viewAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);
        $customer = $this->customerService->getCustomerById($id);

        if (!$customer) {
            return $this->redirect()->toRoute('admin/customers');
        }

        $viewModel = new ViewModel([
            'customer' => $customer,
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function deleteAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);

        if ($this->customerService->deleteCustomer($id)) {
            $this->flashMessenger()->addSuccessMessage('Customer deleted successfully!');
        } else {
            $this->flashMessenger()->addErrorMessage('Failed to delete customer.');
        }

        return $this->redirect()->toRoute('admin/customers');
    }
}
