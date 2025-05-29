<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Form\Provider;

use PrestaShop\PrestaShop\Core\Form\IdentifiableObject\DataProvider\FormDataProviderInterface;
use Dilios\Gcblog\Repository\CategoryRepository;
use Dilios\Gcblog\Entity\GcblogCategory;

class CategoryFormDataProvider implements FormDataProviderInterface
{
    /**
     * @var CategoryRepository
     */
    private $repository;

    /**
     * @param CategoryRepository $repository
     */
    public function __construct(CategoryRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param int $categoryId
     * @return array
     */
    public function getData($categoryId): array
    {
        /**
         * @var GcblogCategory $category
         */
        $category = $this->repository->find($categoryId);

        $data = [];
        $data['active'] = $category->getActive();
        $data['position'] = $category->getPosition();

        foreach ($category->getCategoryLangs() as $categoryLang) {
            $data['name'][$categoryLang->getLang()->getId()] = $categoryLang->getName();
            $data['description'][$categoryLang->getLang()->getId()] = $categoryLang->getDescription();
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
