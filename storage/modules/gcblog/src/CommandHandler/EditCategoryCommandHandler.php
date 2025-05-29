<?php

declare(strict_types=1);

namespace Dilios\Gcblog\CommandHandler;

use PrestaShopBundle\Entity\Repository\LangRepository;

use Dilios\Gcblog\Command\EditCategoryCommand;
use Dilios\Gcblog\Entity\GcblogCategory;
use Doctrine\ORM\EntityManagerInterface;
use Dilios\Gcblog\Command\AddCategoryCommand;
use Dilios\Gcblog\Entity\GcblogCategoryLang;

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
     * @param GcblogCategory $entity
     * @param EditCategoryCommand $command
     * @return void
     * @throws CannotUpdateCategoryException
     */
    protected function updateCategoryFromCommand(GcblogCategory $category, EditCategoryCommand $command)
    {
        try {
            $category->setActive($command->getActive());
            $category->setPosition($command->getPosition());

            $languages = $this->langRepository->findAll();

            foreach ($languages as $language) {
                $categoryLang = null;
                foreach ($category->getCategoryLangs() as $pl) {
                    if ($pl->getLang()->getId() == $language->getId()) {
                        $categoryLang = $pl;
                        break;
                    }
                }

                if ($categoryLang === null) {
                    $categoryLang = new GcblogCategoryLang();
                    $categoryLang->setLang($language);
                }

                if (isset($command->getName()[$language->getId()])) {
                    $categoryLang->setName($command->getName()[$language->getId()]);
                }
                if (isset($command->getDescription()[$language->getId()])) {
                    $categoryLang->setDescription($command->getDescription()[$language->getId()]);
                }

                $category->addCategoryLang($categoryLang);
            }

            $this->entityManager->merge($category);
            $this->entityManager->flush();
        } catch (CannotUpdateCategoryException $e) {
            throw new CannotUpdateCategoryException("An error occurred while creating the category lang");
        }
    }
}
