<?php

declare(strict_types=1);

namespace Auth\Form;

use Laminas\Form\Form;
use Laminas\Form\Element;
use Laminas\InputFilter\InputFilterProviderInterface;

/**
 * Registration Form
 */
class RegisterForm extends Form implements InputFilterProviderInterface
{
    public function __construct($name = 'register-form', array $options = [])
    {
        parent::__construct($name, $options);
        $this->setAttribute('method', 'post');
        $this->setAttribute('class', 'needs-validation');
        $this->init();
    }

    public function init(): void
    {
        $this->add([
            'name' => 'full_name',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Full Name',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Enter your full name',
                'required' => true,
                'id' => 'full_name',
            ],
        ]);

        $this->add([
            'name' => 'username',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Username',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Choose a username',
                'required' => true,
                'id' => 'username',
            ],
        ]);

        $this->add([
            'name' => 'email',
            'type' => Element\Email::class,
            'options' => [
                'label' => 'Email Address',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Enter your email',
                'required' => true,
                'id' => 'email',
            ],
        ]);

        $this->add([
            'name' => 'phone',
            'type' => Element\Tel::class,
            'options' => [
                'label' => 'Phone Number',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Enter your phone number',
                'id' => 'phone',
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
                'placeholder' => 'Create a password',
                'required' => true,
                'id' => 'password',
            ],
        ]);

        $this->add([
            'name' => 'confirm_password',
            'type' => Element\Password::class,
            'options' => [
                'label' => 'Confirm Password',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Confirm your password',
                'required' => true,
                'id' => 'confirm_password',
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
                'value' => 'Create Account',
                'class' => 'btn btn-primary btn-lg w-100',
            ],
        ]);
    }

    public function getInputFilterSpecification(): array
    {
        return [
            'full_name' => [
                'required' => true,
                'filters' => [
                    ['name' => 'StringTrim'],
                    ['name' => 'StripTags'],
                ],
                'validators' => [
                    [
                        'name' => 'StringLength',
                        'options' => [
                            'min' => 2,
                            'max' => 100,
                        ],
                    ],
                ],
            ],
            'username' => [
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
                            'max' => 50,
                        ],
                    ],
                    [
                        'name' => 'Regex',
                        'options' => [
                            'pattern' => '/^[a-zA-Z0-9_]+$/',
                            'messages' => [
                                'regexNotMatch' => 'Username can only contain letters, numbers, and underscores',
                            ],
                        ],
                    ],
                ],
            ],
            'email' => [
                'required' => true,
                'filters' => [
                    ['name' => 'StringTrim'],
                    ['name' => 'StripTags'],
                ],
                'validators' => [
                    ['name' => 'EmailAddress'],
                ],
            ],
            'phone' => [
                'required' => false,
                'filters' => [
                    ['name' => 'StringTrim'],
                    ['name' => 'StripTags'],
                ],
            ],
            'password' => [
                'required' => true,
                'validators' => [
                    [
                        'name' => 'StringLength',
                        'options' => [
                            'min' => 8,
                            'max' => 128,
                        ],
                    ],
                ],
            ],
            'confirm_password' => [
                'required' => true,
                'validators' => [
                    [
                        'name' => 'Identical',
                        'options' => [
                            'token' => 'password',
                            'messages' => [
                                'notSame' => 'Passwords do not match',
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }
}
