<?php

namespace Dilios\Gcblog\QueryHandler;

use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\Query\GetCategoryState;
use Dilios\Gcblog\Repository\CategoryRepository;

class GetCategoryStateHandler implements GetCategoryStateHandlerInterface
{
    /**
     * @var CategoryRepository
     */
    private $repository;


    public function __construct(CategoryRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * {@inheritdoc}
     * @throws InvalidCategoryIdException
     */
    public function handle(GetCategoryState $query): bool
    {
        $categoryId = $query->getCategoryId()->getValue();
        $category = $this->repository->findOneBy([
            'id' => $categoryId
        ]);

        if ($category->getId() !== $categoryId) {
            throw new InvalidCategoryIdException(sprintf('Category with id "%s" was not found.', $categoryId));
        }

        return (bool) $category->getActive();
    }
}
