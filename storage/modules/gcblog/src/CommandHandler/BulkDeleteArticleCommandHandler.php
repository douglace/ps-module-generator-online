<?php

namespace Dilios\Gcblog\CommandHandler;

use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Config\Definition\Exception\Exception;
use Dilios\Gcblog\Command\BulkDeleteArticleCommand;
use Dilios\Gcblog\Exception\InvalidArticleIdException;
use Dilios\Gcblog\Repository\ArticleRepository;

final class BulkDeleteArticleCommandHandler implements BulkDeleteArticleCommandHandlerInterface
{

    /**
     * @param ArticleRepository
     */
    private $repository;

    /**
     * @var EntityManagerInterface
     */
    private $entityManager;

    public function __construct(
        ArticleRepository  $repository,
        EntityManagerInterface $entityManager
    ) {
        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }


    /**
     * @throws InvalidArticleIdException
     */
    public function handle(BulkDeleteArticleCommand $command)
    {
        try {
            foreach ($command->getArticleIds() as $articleId) {

                $entity = $this->repository->findOneBy([
                    'id' => $articleId->getValue()
                ]);

                if (!$entity) {
                    throw new InvalidArticleIdException(sprintf('article object with id "%s" has not been found for delete.', $articleId->getValue()));
                }

                $this->entityManager->remove($entity);
                $this->entityManager->flush();
            }
        } catch (Exception $e) {
            throw new InvalidArticleIdException('Unexpected error occurred when handling bulk Delete article', 0, $e);
        }
    }
}
