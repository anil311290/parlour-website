<?php

declare(strict_types=1);

namespace Auth\Controller;

use Auth\Form\LoginForm;
use Auth\Form\RegisterForm;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class AuthController extends AbstractActionController
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function loginAction()
    {
        // Redirect if already logged in
        if ($this->authService->isLoggedIn()) {
            $user = $this->authService->getCurrentUser();
            if ($user && ($user['role'] === 'admin' || $user['role'] === 'staff')) {
                return $this->redirect()->toRoute('admin');
            }
            return $this->redirect()->toRoute('home');
        }

        $form = new LoginForm();
        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $form->setData($request->getPost());

            if ($form->isValid()) {
                $data = $form->getData();
                $result = $this->authService->authenticate(
                    $data['identity'],
                    $data['password']
                );

                if ($result['success']) {
                    $this->flashMessenger()->addSuccessMessage('Welcome back!');

                    $user = $result['user'];
                    if ($user['role'] === 'admin' || $user['role'] === 'staff') {
                        return $this->redirect()->toRoute('admin');
                    }
                    return $this->redirect()->toRoute('home');
                }

                $error = $result['message'];
            } else {
                // Collect form validation errors
                $messages = $form->getMessages();
                $errorParts = [];
                foreach ($messages as $field => $fieldMessages) {
                    foreach ($fieldMessages as $msg) {
                        $errorParts[] = ucfirst($field) . ': ' . $msg;
                    }
                }
                $error = implode('. ', $errorParts) ?: 'Form validation failed. Please try again.';
            }
        }

        $viewModel = new ViewModel([
            'form' => $form,
            'error' => $error,
        ]);
        $viewModel->setTemplate('auth/auth/login');
        $this->layout('layout/auth');

        return $viewModel;
    }

    public function registerAction()
    {
        // Redirect if already logged in
        if ($this->authService->isLoggedIn()) {
            return $this->redirect()->toRoute('home');
        }

        $form = new RegisterForm();
        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $form->setData($request->getPost());

            if ($form->isValid()) {
                $data = $form->getData();
                $result = $this->authService->register($data);

                if ($result['success']) {
                    $this->flashMessenger()->addSuccessMessage(
                        'Registration successful! Please login with your credentials.'
                    );
                    return $this->redirect()->toRoute('login');
                }

                $error = $result['message'];
            }
        }

        $viewModel = new ViewModel([
            'form' => $form,
            'error' => $error,
        ]);
        $viewModel->setTemplate('auth/auth/register');
        $this->layout('layout/auth');

        return $viewModel;
    }

    public function logoutAction()
    {
        $this->authService->logout();
        $this->flashMessenger()->addSuccessMessage('You have been logged out successfully.');
        return $this->redirect()->toRoute('login');
    }

    public function forgotPasswordAction()
    {
        $viewModel = new ViewModel();
        $viewModel->setTemplate('auth/auth/forgot-password');
        $this->layout('layout/auth');

        return $viewModel;
    }

    public function resetPasswordAction()
    {
        $token = $this->params()->fromRoute('token');

        $viewModel = new ViewModel([
            'token' => $token,
        ]);
        $viewModel->setTemplate('auth/auth/reset-password');
        $this->layout('layout/auth');

        return $viewModel;
    }
}
