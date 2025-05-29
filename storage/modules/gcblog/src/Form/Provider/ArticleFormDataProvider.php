<?php

declare(strict_types=1);

namespace Dilios\Gcblog\Form\Provider;

use PrestaShop\PrestaShop\Core\Form\IdentifiableObject\DataProvider\FormDataProviderInterface;
use Dilios\Gcblog\Repository\ArticleRepository;
use Dilios\Gcblog\Entity\GcblogArticle;

class ArticleFormDataProvider implements FormDataProviderInterface
{
    /**
     * @var ArticleRepository
     */
    private $repository;

    /**
     * @param ArticleRepository $repository
     */
    public function __construct(ArticleRepository $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param int $articleId
     * @return array
     */
    public function getData($articleId): array
    {
        /**
         * @var GcblogArticle $article
         */
        $article = $this->repository->find($articleId);

        $data = [];
        $data['active'] = $article->getActive();

        foreach ($article->getArticleLangs() as $articleLang) {
            $data['title'][$articleLang->getLang()->getId()] = $articleLang->getTitle();
            $data['description'][$articleLang->getLang()->getId()] = $articleLang->getDescription();
            $data['description_short'][$articleLang->getLang()->getId()] = $articleLang->getDescriptionShort();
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
