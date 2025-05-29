<?php

declare(strict_types=1);

namespace Dilios\Gcblog\CommandHandler;

use Dilios\Gcblog\Entity\GcblogCategory;
use Doctrine\ORM\EntityManagerInterface;
use Dilios\Gcblog\Command\AddCategoryCommand;
use PrestaShopBundle\Entity\Repository\LangRepository;

use Dilios\Gcblog\Entity\GcblogCategoryLang;
use Dilios\Gcblog\Exception\CannotAddCategoryException;
use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\Repository\CategoryRepository;
use Dilios\Gcblog\ValueObject\CategoryId;

final class AddCategoryCommandHandler implements AddCategoryCommandHandlerInterface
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
     * @param LangRepository $langRepository

     * @param CategoryRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        LangRepository $langRepository, 

        CategoryRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->langRepository = $langRepository;

        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @throws InvalidCategoryIdException
     */
    public function handle(AddCategoryCommand $command): CategoryId
    {
        $entity = new GcblogCategory();
        $this->createCategoryFromCommand($entity, $command);
        return new CategoryId($entity->getId());
    }

    /**
     * @param GcblogCategory $category
     * @param AddCategoryCommand $command
     * @return void
     */
    protected function createCategoryFromCommand(GcblogCategory $category, AddCategoryCommand $command)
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

            $this->entityManager->persist($category);
            $this->entityManager->flush();
        } catch (CannotAddCategoryException $e) {
            throw new CannotAddCategoryException("An error occurred while creating the category");
        }
    }
}
