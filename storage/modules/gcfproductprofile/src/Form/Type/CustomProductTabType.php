<?php

declare(strict_types=1);

namespace Dilios\Gcfproductprofile\Form\Type;

use PrestaShopBundle\Form\Admin\Type\FormattedTextareaType;
use PrestaShopBundle\Form\Admin\Type\TranslatableType;
use PrestaShopBundle\Form\Admin\Type\TranslateType;
use PrestaShop\PrestaShop\Core\ConstraintValidator\Constraints\CleanHtml;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\PositiveOrZero;
use Symfony\Component\Validator\Constraints\Type;
use Dilios\Gcfproductprofile\Uploader\CustomImageUploader;
use PrestaShopBundle\Form\Admin\Type\TranslatorAwareType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

class CustomProductTabType extends TranslatorAwareType
{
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
     * {@inheritDoc}
     */
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        parent::buildForm($builder, $options);

        $builder->add('fruite', NumberType::class, [
            'label' => $this->trans('Fruite', 'Modules.Gcfproductprofile.Admin'),
            'required' => false,
        ]);

        $builder->add('frais', NumberType::class, [
            'label' => $this->trans('Frais', 'Modules.Gcfproductprofile.Admin'),
            'required' => false,
        ]);

        $builder->add('leger', NumberType::class, [
            'label' => $this->trans('Leger', 'Modules.Gcfproductprofile.Admin'),
            'required' => false,
        ]);

        $builder->add('sec', NumberType::class, [
            'label' => $this->trans('Sec', 'Modules.Gcfproductprofile.Admin'),
            'required' => false,
        ]);

        $builder->add('title', TranslatableType::class, [
            'label' => $this->trans('Title', 'Modules.Gcfproductprofile.Admin'),
            'required' => false,
            'type' => TextType::class,
            'locales' => $this->locales,
        ]);

        $builder->add('description', TranslateType::class, [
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
            'label' => $this->trans('Description', 'Modules.Gcfproductprofile.Admin')
        ]);

    }

    /**
     * {@inheritDoc}
     */
    public function configureOptions(OptionsResolver $resolver)
    {
        parent::configureOptions($resolver);

        $resolver
            ->setDefaults([
                'label' => $this->trans('Gcfproductprofile custom tab', 'Modules.Gcfproductprofile.Admin'),
            ])
        ;
    }
}