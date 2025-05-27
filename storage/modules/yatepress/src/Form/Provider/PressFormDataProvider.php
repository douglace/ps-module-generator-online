<?php

declare(strict_types=1);

namespace Yateo\Yatepress\Form\Provider;

use PrestaShop\PrestaShop\Core\Form\IdentifiableObject\DataProvider\FormDataProviderInterface;
use Yateo\Yatepress\Repository\PressRepository;

class PressFormDataProvider implements FormDataProviderInterface
{
    /**
     * @var PressRepository
     */
    private $repository;

    /**
     * @param PressRepository $repository
     */
    public function __construct(PressRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param int $pressId
     * @return array
     */
    public function getData($pressId): array
    {
        /**
         * @var Press $press
         */
        $press = $this->repository->find($pressId);

        $data = [];
        $data['active'] = $press->getActive();
        $data['rating'] = $press->getRating();
        $data['position'] = $press->getPosition();

        foreach ($press->getPressLangs() as $pressLang) {
            $data['title'][$pressLang->getLang()->getId()] = $pressLang->getTitle();
            $data['description'][$pressLang->getLang()->getId()] = $pressLang->getDescription();
        }

        return $data;
    }

    public function getDefaultData(): array
    {
        return [
            'active' => true
        ];
    }
}
