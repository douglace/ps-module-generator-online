<?php

namespace Dilios\Lgcfconfiguration\Controller;

use PrestaShopBundle\Component\CsvResponse;
use PrestaShopBundle\Security\Annotation\AdminSecurity;
use PrestaShopBundle\Service\Grid\ResponseBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;


use Dilios\Lgcfconfiguration\Command\UpdatePositionCommand;
use Dilios\Lgcfconfiguration\Exception\CannotUpdatePositionException;

use Dilios\Lgcfconfiguration\Exception\InvalidIdException;
use Dilios\Lgcfconfiguration\Exception\InvalidBulkException;
use Dilios\Lgcfconfiguration\Grid\Definition\Factory\DefinitionFactory;
use Dilios\Lgcfconfiguration\Grid\Filters\Filters;
use Dilios\Lgcfconfiguration\Query\GetState;
use Dilios\Lgcfconfiguration\Uploader\CustomImageUploader;

class AdminLgcfConfiguration extends FrameworkBundleAdminController
{
        public function indexAction(Request $request)
        {

            return "Hello world";
        }

                $this->addFlash(
                    'success',
                    $this->trans('The items has been successfully delete.', 'Admin.Notifications.Success')
                );
            }
        } catch (InvalidIdException $exception) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($exception, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('lgcfconfiguration__index');
    }

    /**
     * @param $Id
     * @param Request $request
     * @return RedirectResponse
     * @throws CannotDeleteImageException|InvalidIdException

     * @throws InvalidIdException
     */
    public function deleteAction($Id, Request $request): RedirectResponse
    {
        $res = $this->getCommandBus()->handle(new DeleteCommand((int) $Id));

        if ($res) {
            $this->deleteUploadedImage($Id);

            $this->addFlash(
                'success',
                $this->trans('Successful deletion.', 'Admin.Notifications.Success')
            );
        } else {
            $this->addFlash(
                'error',
                $this->trans('Something wen wrong.', 'Admin.Notifications.Success')
            );
        }

        return $this->redirectToRoute('lgcfconfiguration__index');
    }

    /**
     * @param int $Id
     * @return RedirectResponse
     */
    public function deleteImageAction(int $Id): RedirectResponse
    {
        try {
            $this->deleteUploadedImage($Id);

            $this->addFlash(
                'success',
                $this->trans('The image was successfully deleted.', 'Admin.Notifications.Success')
            );
        } catch (CannotDeleteImageException $e) {
            $this->addFlash('error', $this->getErrorMessageForException($e, $this->getErrorMessages()));
        }

        return $this->redirectToRoute('lgcfconfiguration__edit', [
            'Id' => $Id
        ]);
    }

    /**
     * Changes multiple  statuses to enabled.
     *
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function bulkStatusEnableAction(Request $request): RedirectResponse
    {
        $ToEnable = $request->request->get('lgcfconfiguration___id');

        try {
            $ToEnable = array_map(function ($item) {
                return (int) $item;
            }, $ToEnable);

            $this->getCommandBus()->handle(
                new BulkEnableCommand($ToEnable)
            );

            $this->addFlash(
                'success',
                $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success')
            );
        } catch (InvalidIdException | InvalidBulkException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('lgcfconfiguration__index');
    }

    /**
     * Changes multiple  statuses to disable.
     *
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function bulkStatusDisableAction(Request $request): RedirectResponse
    {
        $ToDisable = $request->request->get('lgcfconfiguration___id');

        try {
            $ToDisable = array_map(function ($item) {
                return (int) $item;
            }, $ToDisable);

            $this->getCommandBus()->handle(
                new BulkDisableCommand($ToDisable)
            );

            $this->addFlash(
                'success',
                $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success')
            );
        } catch (InvalidIdException | InvalidBulkException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('lgcfconfiguration__index');
    }


    /**
     * Toggle category status.
     *
     * @AdminSecurity(
     *     "is_granted(['update'], request.get('_legacy_controller'))",
     *     message="You do not have permission to update this."
     * )
     *
     * @param int $Id
     *
     * @return JsonResponse
     */
    public function toggleAction(int $Id): JsonResponse
    {

        try {
            $isEnabled = $this->getQueryBus()->handle(new GetState((int) $Id));

            $this->getCommandBus()->handle(
                new ToggleCommand((int) $Id, !$isEnabled)
            );

            $response = [
                'status' => true,
                'message' => $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success'),
            ];
        } catch (CannotToggleException | InvalidIdException $e) {
            $response = [
                'status' => false,
                'message' => $this->getErrorMessageForException($e, $this->getErrorMessages()),
            ];
        }

        return $this->json($response);
    }

    public function exportAction(Filters $filters): CsvResponse
    {
        $filters = new Filters(['limit' => null] + $filters->all());
        $GridFactory = $this->get('lgcfconfiguration..grid.grid_factory');
        $Grid = $GridFactory->getGrid($filters);

        $headers = [
            'Id' => $this->trans('ID', 'Admin.Global'),

            'langId' => $this->trans('Langue', 'Admin.Global'),

        ];

        $data = [];

        foreach ($Grid->getData()->getRecords()->all() as $record) {
            $data[] = [
                'Id' => $record['lgcfconfiguration__id'],

                'langId' => $record['id_lang'],

            ];
        }

        return (new CsvResponse())
            ->setData($data)
            ->setHeadersData($headers)
            ->setFileName('_' . date('Y-m-d_His') . '.csv');
    }

    /**
     * Get translated error messages for category exceptions
     *
     * @return array
     */
    private function getErrorMessages(): array
    {
        return [
            CannotDeleteImageException::class => $this->trans('Unable to delete image.', 'Admin.Notifications.Error'),


            CannotToggleException::class => $this->trans('Unable to toggle  status.', 'Admin.Notifications.Error'),


            CannotUpdatePositionException::class => $this->trans('Unable to update  position.', 'Admin.Notifications.Error'),

        ];
    }


    /**
     * @AdminSecurity("is_granted('update', request.get('_legacy_controller'))", message="Access denied.")
     *
     * @param Request $request
     *
     * @throws \Exception
     *
     * @return RedirectResponse
     */
    public function updatePositionsAction(Request $request)
    {
        $positionsData = [
            'positions' => $request->request->get('positions', null),
        ];


        try {
            $this->getCommandBus()->handle(
                new UpdatePositionCommand($positionsData)
            );

            $this->addFlash('success', $this->trans('Successful update.', 'Admin.Notifications.Success'));
        } catch (CannotUpdatePositionException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('lgcfconfiguration__index');
    }

    /**
     * @param int $Id
     *
     * @return void
     * @throws CannotDeleteImageException
     */
    private function deleteUploadedImage(int $Id): void
    {
        $imgPath = _PS_MODULE_DIR_ . CustomImageUploader::IMAGE_PATH ."/". $Id . '.jpg';

        if (!file_exists($imgPath)) {
            return;
        }

        if (unlink($imgPath)) {
            return;
        }

        throw new CannotDeleteImageException(sprintf(
            'Cannot delete image with id "%s"',
            $Id . '.jpg'
        ));
    }


}
