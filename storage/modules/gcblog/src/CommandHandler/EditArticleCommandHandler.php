<?php

declare(strict_types=1);

namespace Dilios\Gcblog\CommandHandler;

use PrestaShopBundle\Entity\Repository\LangRepository;

use Dilios\Gcblog\Command\EditArticleCommand;
use Dilios\Gcblog\Entity\GcblogArticle;
use Doctrine\ORM\EntityManagerInterface;
use Dilios\Gcblog\Command\AddArticleCommand;
use Dilios\Gcblog\Entity\GcblogArticleLang;

use Dilios\Gcblog\Exception\CannotAddArticleException;
use Dilios\Gcblog\Exception\CannotUpdateArticleException;
use Dilios\Gcblog\Exception\InvalidArticleIdException;
use Dilios\Gcblog\Repository\ArticleRepository;
use Dilios\Gcblog\ValueObject\ArticleId;

final class EditArticleCommandHandler implements EditArticleCommandHandlerInterface
{

    /**
     * @var LangRepository
     */
    public $langRepository;


    /**
     * @var ArticleRepository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**
     * 
     * @param LangRepository $langRepository

     * @param ArticleRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        LangRepository $langRepository,

        ArticleRepository $repository,
        EntityManagerInterface $entityManager
    )
    {
        $this->langRepository = $langRepository;

        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @param EditArticleCommand $command
     * @return ArticleId
     * @throws CannotUpdateArticleException
     */
    public function handle(EditArticleCommand $command): ArticleId
    {
        $entity = $this->repository->find($command->getArticleId()->getValue());
        $this->updateArticleFromCommand($entity, $command);
        return $command->getArticleId();
    }

    /**
     * @param GcblogArticle $entity
     * @param EditArticleCommand $command
     * @return void
     * @throws CannotUpdateArticleException
     */
    protected function updateArticleFromCommand(GcblogArticle $article, EditArticleCommand $command)
    {
        try {
            $article->setActive($command->getActive());

            $languages = $this->langRepository->findAll();

            foreach ($languages as $language) {
                $articleLang = null;
                foreach ($article->getArticleLangs() as $pl) {
                    if ($pl->getLang()->getId() == $language->getId()) {
                        $articleLang = $pl;
                        break;
                    }
                }

                if ($articleLang === null) {
                    $articleLang = new GcblogArticleLang();
                    $articleLang->setLang($language);
                }

                if (isset($command->getTitle()[$language->getId()])) {
                    $articleLang->setTitle($command->getTitle()[$language->getId()]);
                }
                if (isset($command->getDescription()[$language->getId()])) {
                    $articleLang->setDescription($command->getDescription()[$language->getId()]);
                }
                if (isset($command->getDescription_short()[$language->getId()])) {
                    $articleLang->setDescription_short($command->getDescription_short()[$language->getId()]);
                }

                $article->addArticleLang($articleLang);
            }

            $this->entityManager->merge($article);
            $this->entityManager->flush();
        } catch (CannotUpdateArticleException $e) {
            throw new CannotUpdateArticleException("An error occurred while creating the article lang");
        }
    }
}
