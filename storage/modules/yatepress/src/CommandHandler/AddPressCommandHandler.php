<?php

declare(strict_types=1);

namespace Yateo\Yatepress\CommandHandler;

use Yateo\Yatepress\Entity\Press;
use Doctrine\ORM\EntityManagerInterface;
use Yateo\Yatepress\Command\AddPressCommand;
use PrestaShopBundle\Entity\Repository\LangRepository;

use Yateo\Yatepress\Entity\PressLang;
use Yateo\Yatepress\Exception\CannotAddPressException;
use Yateo\Yatepress\Exception\InvalidPressIdIdException;
use Yateo\Yatepress\Repository\PressRepository;
use Yateo\Yatepress\ValueObject\PressId;

final class AddPressCommandHandler implements AddPressCommandHandlerInterface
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
     * @param LangRepository $langRepository

     * @param PressRepository $repository
     * @param EntityManagerInterface $entityManager
     */
    public function __construct(
        LangRepository $langRepository, 

        PressRepository $repository, EntityManagerInterface $entityManager)
    {
        $this->langRepository = $langRepository;

        $this->repository = $repository;
        $this->entityManager = $entityManager;
    }

    /**
     * @throws InvalidPressIdIdException
     */
    public function handle(AddPressCommand $command): PressId
    {
        $entity = new Press();
        $this->createPressFromCommand($entity, $command);
        return new PressId($entity->getId());
    }

    /**
     * @param Press $press
     * @param AddPressCommand $command
     * @return void
     */
    protected function createPressFromCommand(Press $press, AddPressCommand $command)
    {
        try {
            $press->setActive($command->getActive());
            $press->setRating($command->getRating());
            $press->setPosition($command->getPosition());

            $languages = $this->langRepository->findAll();

            foreach ($languages as $language) {
                $pressLang = null;
                foreach ($press->getPressLangs() as $pl) {
                    if ($pl->getLang()->getId() == $language->getId()) {
                        $pressLang = $pl;
                        break;
                    }
                }

                if ($pressLang === null) {
                    $pressLang = new PressLang();
                    $pressLang->setLang($language);
                }

                if (isset($command->getTitle()[$language->getId()])) {
                    $pressLang->setTitle($command->getTitle()[$language->getId()]);
                }
                if (isset($command->getDescription()[$language->getId()])) {
                    $pressLang->setDescription($command->getDescription()[$language->getId()]);
                }

                $press->addPressLang($pressLang);
            }

            $this->entityManager->persist($press);
            $this->entityManager->flush();
        } catch (CannotAddPressException $e) {
            throw new CannotAddPressException("An error occurred while creating the press");
        }
    }
}
