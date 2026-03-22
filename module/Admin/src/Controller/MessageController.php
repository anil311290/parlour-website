<?php

declare(strict_types=1);

namespace Admin\Controller;

use Application\Service\ContactService;
use Auth\Service\AuthService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class MessageController extends AbstractActionController
{
    private AuthService $authService;
    private ContactService $contactService;

    public function __construct(
        AuthService $authService,
        ContactService $contactService
    ) {
        $this->authService = $authService;
        $this->contactService = $contactService;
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

        $viewModel = new ViewModel([
            'messages' => $this->contactService->getAllMessages(),
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function viewAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);
        $message = $this->contactService->getMessageById($id);

        if (!$message) {
            return $this->redirect()->toRoute('admin/messages');
        }

        // Mark as read when viewed
        if ($message->getStatus() === 'new') {
            $this->contactService->markAsRead($id);
        }

        $viewModel = new ViewModel([
            'message' => $message,
            'user' => $this->authService->getCurrentUser(),
        ]);

        $this->layout('layout/admin');
        return $viewModel;
    }

    public function markReadAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);

        try {
            $this->contactService->markAsRead($id);
            $this->flashMessenger()->addSuccessMessage('Message marked as read.');
        } catch (\Exception $e) {
            $this->flashMessenger()->addErrorMessage('Failed to update message status.');
        }

        return $this->redirect()->toRoute('admin/messages');
    }

    public function markRepliedAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);

        try {
            $this->contactService->markAsReplied($id);
            $this->flashMessenger()->addSuccessMessage('Message marked as replied.');
        } catch (\Exception $e) {
            $this->flashMessenger()->addErrorMessage('Failed to update message status.');
        }

        return $this->redirect()->toRoute('admin/messages');
    }

    public function deleteAction()
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $id = (int)$this->params()->fromRoute('id', 0);

        if ($this->contactService->deleteMessage($id)) {
            $this->flashMessenger()->addSuccessMessage('Message deleted successfully!');
        } else {
            $this->flashMessenger()->addErrorMessage('Failed to delete message.');
        }

        return $this->redirect()->toRoute('admin/messages');
    }
}
