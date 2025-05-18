<?php

declare(strict_types=1);

namespace Yateo\Yatepress\CommandHandler;

use PrestaShopBundle\Entity\Repository\LangRepository;

use Yateo\Yatepress\Command\EditPressCommand;
use Yateo\Yatepress\Entity\YatPress;
use Doctrine\ORM\EntityManagerInterface;
use Yateo\Yatepress\Command\AddPressCommand;
use Yateo\Yatepress\Entity\PressLang;

use Yateo\Yatepress\Exception\CannotAddPressException;
use Yateo\Yatepress\Exception\CannotUpdatePressException;
use Yateo\Yatepress\Exception\InvalidPressIdIdException;
use Yateo\Yatepress\Repository\PressRepository;
use Yateo\Yatepress\ValueObject\PressId;

final class EditPressCommandHandler implements EditPressCommandHandlerInterface
{

    /**
     * @var LangRepository
     */
    public $langRepository;


    /**
     * @var PressRepository
     */
    public $repository;

    /**
     * @var EntityManagerInterface
     */
    public $entityManager;

    /**
     * 
     * @param LangRepository $langRepository

     * @param PressRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        LangRepository $langRepository,

        PressRepository $repository,
        EntityManagerInterface $entityManager
    )
    {
        $this->langRepository = $langRepository;

        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @param EditPressCommand $command
     * @return PressId
     * @throws CannotUpdatePressException
     */
    public function handle(EditPressCommand $command): PressId
    {
        $entity = $this->repository->find($command->getPressId()->getValue());
        $this->updatePressFromCommand($entity, $command);
        return $command->getPressId();
    }

    /**
     * @param Press $entity
     * @param EditPressCommand $command
     * @return void
     * @throws CannotUpdatePressException
     */
    protected function updatePressFromCommand(Press $entity, EditPressCommand $command)
    {
        try {
            $press->setActive($command->getActive());
            $press->setRating($command->getRating());
            $press->setPosition($command->getPosition());

            $languages = $this->langRepository->findAll();

            foreach ($languages as $language) {
                $entityLang = null;
                foreach ($entity->getPressLangs() as $pl) {
                    if ($pl->getLang()->getId() == $language->getId()) {
                        $entityLang = $pl;
                        break;
                    }
                }

                if ($entityLang === null) {
                    $entityLang = new PressLang();
                    $entityLang->setLang($language);
                }

                if (isset($command->getTitle()[$language->getId()])) {
                    $pressLang->setTitle($command->getTitle()[$language->getId()]);
                }
                if (isset($command->getDescription()[$language->getId()])) {
                    $pressLang->setDescription($command->getDescription()[$language->getId()]);
                }

                $entity->addPressLang($entityLang);
            }

            $this->entityManager->merge($entity);
            $this->entityManager->flush();
        } catch (CannotUpdatePressException $e) {
            throw new CannotUpdatePressException("An error occurred while creating the press lang");
        }
    }
}
