<?php

declare(strict_types=1);

namespace Dilios\Gcblog\CommandHandler;

use PrestaShopBundle\Entity\Repository\LangRepository;

use Dilios\Gcblog\Command\EditCategoryCommand;
use Dilios\Gcblog\Entity\YatCategory;
use Doctrine\ORM\EntityManagerInterface;
use Dilios\Gcblog\Command\AddCategoryCommand;
use Dilios\Gcblog\Entity\CategoryLang;

use Dilios\Gcblog\Exception\CannotAddCategoryException;
use Dilios\Gcblog\Exception\CannotUpdateCategoryException;
use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\Repository\CategoryRepository;
use Dilios\Gcblog\ValueObject\CategoryId;

final class EditCategoryCommandHandler implements EditCategoryCommandHandlerInterface
{

    /**
     * @var LangRepository
     */
    public $langRepository;


    /**
     * @var CategoryRepository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**
     * 
     * @param LangRepository $langRepository

     * @param CategoryRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        LangRepository $langRepository,

        CategoryRepository $repository,
        EntityManagerInterface $entityManager
    )
    {
        $this->langRepository = $langRepository;

        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @param EditCategoryCommand $command
     * @return CategoryId
     * @throws CannotUpdateCategoryException
     */
    public function handle(EditCategoryCommand $command): CategoryId
    {
        $entity = $this->repository->find($command->getCategoryId()->getValue());
        $this->updateCategoryFromCommand($entity, $command);
        return $command->getCategoryId();
    }

    /**
     * @param Category $entity
     * @param EditCategoryCommand $command
     * @return void
     * @throws CannotUpdateCategoryException
     */
    protected function updateCategoryFromCommand(Category $entity, EditCategoryCommand $command)
    {
        try {
            $category->setActive($command->getActive());
            $category->setPosition($command->getPosition());

            $languages = $this->langRepository->findAll();

            foreach ($languages as $language) {
                $entityLang = null;
                foreach ($entity->getCategoryLangs() as $pl) {
                    if ($pl->getLang()->getId() == $language->getId()) {
                        $entityLang = $pl;
                        break;
                    }
                }

                if ($entityLang === null) {
                    $entityLang = new CategoryLang();
                    $entityLang->setLang($language);
                }

                if (isset($command->getName()[$language->getId()])) {
                    $categoryLang->setName($command->getName()[$language->getId()]);
                }
                if (isset($command->getDescription()[$language->getId()])) {
                    $categoryLang->setDescription($command->getDescription()[$language->getId()]);
                }

                $entity->addCategoryLang($entityLang);
            }

            $this->entityManager->merge($entity);
            $this->entityManager->flush();
        } catch (CannotUpdateCategoryException $e) {
            throw new CannotUpdateCategoryException("An error occurred while creating the category lang");
        }
    }
}
