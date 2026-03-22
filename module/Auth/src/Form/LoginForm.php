<?php

declare(strict_types=1);

namespace Auth\Form;

use Laminas\Form\Form;
use Laminas\Form\Element;
use Laminas\InputFilter\InputFilterProviderInterface;

/**
 * Login Form
 */
class LoginForm extends Form implements InputFilterProviderInterface
{
    public function __construct($name = 'login-form', array $options = [])
    {
        parent::__construct($name, $options);
        $this->setAttribute('method', 'post');
        $this->setAttribute('class', 'needs-validation');
        $this->init();
    }

    public function init(): void
    {
        $this->add([
            'name' => 'identity',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Username or Email',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Enter username or email',
                'required' => true,
                'id' => 'identity',
            ],
        ]);

        $this->add([
            'name' => 'password',
            'type' => Element\Password::class,
            'options' => [
                'label' => 'Password',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Enter password',
                'required' => true,
                'id' => 'password',
            ],
        ]);

        $this->add([
            'name' => 'remember_me',
            'type' => Element\Checkbox::class,
            'options' => [
                'label' => 'Remember me',
                'use_hidden_element' => true,
                'checked_value' => '1',
                'unchecked_value' => '0',
            ],
            'attributes' => [
                'class' => 'form-check-input',
                'id' => 'remember_me',
            ],
        ]);

        $this->add([
            'name' => 'csrf',
            'type' => Element\Csrf::class,
            'options' => [
                'csrf_options' => [
                    'timeout' => 600,
                ],
            ],
        ]);

        $this->add([
            'name' => 'submit',
            'type' => Element\Submit::class,
            'attributes' => [
                'value' => 'Sign In',
                'class' => 'btn btn-primary btn-lg w-100',
            ],
        ]);
    }

    public function getInputFilterSpecification(): array
    {
        return [
            'identity' => [
                'required' => true,
                'filters' => [
                    ['name' => 'StringTrim'],
                    ['name' => 'StripTags'],
                ],
                'validators' => [
                    [
                        'name' => 'StringLength',
                        'options' => [
                            'min' => 3,
                            'max' => 100,
                        ],
                    ],
                ],
            ],
            'password' => [
                'required' => true,
                'filters' => [
                    ['name' => 'StringTrim'],
                ],
                'validators' => [
                    [
                        'name' => 'StringLength',
                        'options' => [
                            'min' => 6,
                            'max' => 128,
                        ],
                    ],
                ],
            ],
        ];
    }
}
