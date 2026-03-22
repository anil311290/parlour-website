<?php

declare(strict_types=1);

namespace Application\Controller;

use Application\Form\ContactForm;
use Application\Service\ContactService;
use Application\Service\SettingsService;
use Laminas\Mvc\Controller\AbstractActionController;
use Laminas\View\Model\ViewModel;

class ContactController extends AbstractActionController
{
    private ContactService $contactService;
    private SettingsService $settingsService;

    public function __construct(
        ContactService $contactService,
        SettingsService $settingsService
    ) {
        $this->contactService = $contactService;
        $this->settingsService = $settingsService;
    }

    public function indexAction()
    {
        $form = new ContactForm();
        $success = false;
        $error = null;

        $request = $this->getRequest();
        if ($request->isPost()) {
            $form->setData($request->getPost());

            if ($form->isValid()) {
                $data = $form->getData();
                $data['ip_address'] = $request->getServer('REMOTE_ADDR');
                
                try {
                    $this->contactService->createMessage($data);
                    $success = true;
                    $form = new ContactForm(); // Reset form
                } catch (\Exception $e) {
                    $error = 'Failed to send message. Please try again.';
                }
            }
        }

        return new ViewModel([
            'form' => $form,
            'success' => $success,
            'error' => $error,
            'settings' => $this->settingsService->getAll(),
        ]);
    }
}
