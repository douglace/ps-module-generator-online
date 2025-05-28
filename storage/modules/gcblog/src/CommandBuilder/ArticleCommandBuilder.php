<?php

namespace Dilios\Gcblog\CommandBuilder;

use Dilios\Gcblog\Command\AddArticleCommand;
use Dilios\Gcblog\Command\ArticleCommandInterface;
use Dilios\Gcblog\Command\EditArticleCommand;
use Dilios\Gcblog\ValueObject\ArticleId;

class ArticleCommandBuilder implements ArticleCommandBuilderInterface
{
    public function buildAddCommand(array $data): AddArticleCommand
    {
        $command = new AddArticleCommand();
        $this->build($command, $data);
        return $command;
    }

    public function buildEditCommand(ArticleId $articleId, array $data): EditArticleCommand
    {
        $command = new EditArticleCommand($articleId);
        $this->build($command, $data);
        return $command;
    }

    /**
     * @param ArticleCommandInterface $command
     * @param array $data
     * @return void
     */
    private function build(ArticleCommandInterface $command, array $data)
    {
        if (isset($data['title'])) {
            $command->setTitle($data['title']);
        }

if (isset($data['description'])) {
            $command->setDescription($data['description']);
        }

if (isset($data['description_short'])) {
            $command->setDescriptionShort($data['description_short']);
        }

if (isset($data['active'])) {
            $command->setActive((bool) $data['active']);
        }
    }
}