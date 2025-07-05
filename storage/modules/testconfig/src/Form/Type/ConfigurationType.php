<?php

declare(strict_types=1);

namespace Vex6\Testconfig\Form\Type;

use PrestaShopBundle\Form\Admin\Type\CustomContentType;
use PrestaShopBundle\Form\Admin\Type\FormattedTextareaType;
use PrestaShopBundle\Form\Admin\Type\SwitchType;
use PrestaShopBundle\Form\Admin\Type\TranslatableType;
use PrestaShopBundle\Form\Admin\Type\TranslateType;
use PrestaShopBundle\Form\Admin\Type\TranslatorAwareType;
use PrestaShop\PrestaShop\Core\ConstraintValidator\Constraints\CleanHtml;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\PositiveOrZero;
use Symfony\Component\Validator\Constraints\Type;
use Vex6\Testconfig\Form\Data\ConfigurationFormData;
use Vex6\Testconfig\Uploader\CustomImageUploader;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

use PrestaShopBundle\Form\Admin\Type\MultistoreConfigurationType;

use Symfony\Component\HttpFoundation\File\UploadedFile;

class ConfigurationType extends TranslatorAwareType
{
    /**
     * @var \Currency
     */
    private \Currency $defaultCurrency;

    /**
     * @param TranslatorInterface $translator
     * @param array $locales
     * @param \Currency $defaultCurrency
     */
    public function __construct(
        TranslatorInterface $translator,
        array $locales,
        \Currency $defaultCurrency
    ) {
        parent::__construct($translator, $locales);
        $this->defaultCurrency = $defaultCurrency;
    }

    /**
     * @param FormBuilderInterface $builder
     * @param array $options
     * @return void
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        parent::buildForm($builder, $options);

        $builder->add(ConfigurationFormData::TESTCONFIG_CONFIGURATION_NAME, TextType::class, [
            'label' => $this->trans('Name', 'Modules.Testconfig.Admin'),
            'required' => false,
        ]);

        $builder->add(ConfigurationFormData::TESTCONFIG_CONFIGURATION_NAME_LANG, TranslatableType::class, [
            'label' => $this->trans('Name Lang', 'Modules.Testconfig.Admin'),
            'required' => false,
            'type' => TextType::class,
            'locales' => $this->locales,
        ]);

        $builder->add(ConfigurationFormData::TESTCONFIG_CONFIGURATION_DESCRIPTION, TranslateType::class, [
            'type' => FormattedTextareaType::class,
            'locales' => $this->locales,
            'hideTabs' => false,
            'required' => false,
            'options' => [
                'constraints' => [
                    new CleanHtml([
                        'message' => $this->trans('This field is invalid', 'Admin.Notifications.Error'),
                    ]),
                ],
            ],
            'label' => $this->trans('Description', 'Modules.Testconfig.Admin')
        ]);

        $builder->add(ConfigurationFormData::TESTCONFIG_CONFIGURATION_DESCRIPTION_LANG, TranslatableType::class, [
            'label' => $this->trans('Description Lang', 'Modules.Testconfig.Admin'),
            'required' => false,
            'locales' => $this->locales,
        ]);

        $builder->add(ConfigurationFormData::TESTCONFIG_CONFIGURATION_TEST, MoneyType::class, [
            'label' => $this->trans('Test', 'Modules.Testconfig.Admin'),
            'required' => false,
            'currency' => $this->defaultCurrency->iso_code,
            'constraints' => [
                new Type("numeric"),
                new PositiveOrZero(),
            ],
        ]);

        $builder->add(ConfigurationFormData::TESTCONFIG_CONFIGURATION_HOME, FileType::class, [
            'label' => $this->trans('Home', 'Modules.Testconfig.Admin'),
            'required' => false,
        ]);

        // Afficher l'image existante si elle existe
        if (file_exists(_PS_MODULE_DIR_ . CustomImageUploader::IMAGE_PATH . 'home/' . 'home.jpg')) {
            $builder->add('HOME_PREVIEW', CustomContentType::class, [
                'required' => false,
                'template' => '@Modules/testconfig/views/templates/admin/home_upload_image.html.twig',
                'data' => [
                    'imageUrl' => _MODULE_DIR_ . CustomImageUploader::IMAGE_PATH . 'home/' . 'home.jpg?time=' . time(),
                ],
            ]);
        }

        $builder->add(ConfigurationFormData::TESTCONFIG_CONFIGURATION_TOTAL, NumberType::class, [
            'label' => $this->trans('Total', 'Modules.Testconfig.Admin'),
            'required' => false,
        ]);

        $builder->add(ConfigurationFormData::TESTCONFIG_CONFIGURATION_ACTIVE, TranslatableType::class, [
            'label' => $this->trans('Active', 'Modules.Testconfig.Admin'),
            'required' => false,
            'choices' => [
                $this->trans('Yes', 'Admin.Global') => true,
                $this->trans('No', 'Admin.Global') => false,
            ],
            'locales' => $this->locales,
            'constraints' => [
                new Type("bool"),
            ],
        ]);


    }

    /**
     * {@inheritdoc}
     *
     * @see MultistoreConfigurationTypeExtension
     */
    public function getParent(): string
    {
        return MultistoreConfigurationType::class;
    }

}
