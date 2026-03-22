<?php

declare(strict_types=1);

namespace Application\Form;

use Laminas\Form\Form;
use Laminas\Form\Element;
use Laminas\InputFilter\InputFilterProviderInterface;

/**
 * Contact Form
 */
class ContactForm extends Form implements InputFilterProviderInterface
{
    public function __construct($name = 'contact-form', array $options = [])
    {
        parent::__construct($name, $options);
        $this->setAttribute('method', 'post');
        $this->setAttribute('class', 'contact-form');
        $this->init();
    }

    public function init(): void
    {
        $this->add([
            'name' => 'name',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Your Name',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Enter your name',
                'required' => true,
                'id' => 'name',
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
            'name' => 'subject',
            'type' => Element\Text::class,
            'options' => [
                'label' => 'Subject',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Enter subject',
                'id' => 'subject',
            ],
        ]);

        $this->add([
            'name' => 'message',
            'type' => Element\Textarea::class,
            'options' => [
                'label' => 'Message',
            ],
            'attributes' => [
                'class' => 'form-control',
                'placeholder' => 'Enter your message',
                'required' => true,
                'rows' => 5,
                'id' => 'message',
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
                'value' => 'Send Message',
                'class' => 'btn btn-primary btn-lg',
            ],
        ]);
    }

    public function getInputFilterSpecification(): array
    {
        return [
            'name' => [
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
            'subject' => [
                'required' => false,
                'filters' => [
                    ['name' => 'StringTrim'],
                    ['name' => 'StripTags'],
                ],
                'validators' => [
                    [
                        'name' => 'StringLength',
                        'options' => [
                            'max' => 200,
                        ],
                    ],
                ],
            ],
            'message' => [
                'required' => true,
                'filters' => [
                    ['name' => 'StringTrim'],
                    ['name' => 'StripTags'],
                ],
                'validators' => [
                    [
                        'name' => 'StringLength',
                        'options' => [
                            'min' => 10,
                            'max' => 5000,
                        ],
                    ],
                ],
            ],
        ];
    }
}
