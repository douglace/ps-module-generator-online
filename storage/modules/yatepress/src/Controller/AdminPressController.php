<?php

namespace Yateo\Yatepress\Controller;

use PrestaShopBundle\Component\CsvResponse;
use PrestaShopBundle\Security\Annotation\AdminSecurity;
use PrestaShopBundle\Service\Grid\ResponseBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;

use Yateo\Yatepress\Command\BulkDeletePressCommand;
use Yateo\Yatepress\Command\BulkDisablePressCommand;
use Yateo\Yatepress\Command\BulkEnablePressCommand;
use Yateo\Yatepress\Command\DeletePressCommand;
use Yateo\Yatepress\Exception\CannotDeleteImagePressException;
use Yateo\Yatepress\Command\TogglePressCommand;
use Yateo\Yatepress\Exception\CannotTogglePressException;

use Yateo\Yatepress\Command\UpdatePressPositionCommand;
use Yateo\Yatepress\Exception\CannotUpdatePressPositionException;

use Yateo\Yatepress\Exception\InvalidPressIdException;
use Yateo\Yatepress\Exception\InvalidBulkPressException;
use Yateo\Yatepress\Grid\Definition\Factory\PressDefinitionFactory;
use Yateo\Yatepress\Grid\Filters\PressFilters;
use Yateo\Yatepress\Query\GetPressState;
use Yateo\Yatepress\Uploader\CustomImageUploader;

class AdminPressController extends FrameworkBundleAdminController
{
    public function indexAction(Request $request, PressFilters $filters)
    {
        $gridFactory = $this->get('yatepress.press.grid.grid_factory');
        $grid = $gridFactory->getGrid($filters);


        return $this->render('@Modules/yatepress/views/templates/admin/press.html.twig', [
            'enableSidebar' => true,
            'layoutHeaderToolbarBtn' => $this->getToolbarButtons(),
            'layoutTitle' => $this->trans('Liste des presses', 'Modules.Yatepress.Admin'),
            'pressGrid' => $this->presentGrid($grid),
        ]);
    }

    /**
     * Provides filters functionality.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function searchAction(Request $request): RedirectResponse
    {
        /** @var ResponseBuilder $responseBuilder */
        $responseBuilder = $this->get('prestashop.bundle.grid.response_builder');

        return $responseBuilder->buildSearchResponse(
            $this->get('yatepress.press.grid.definition.factory'),
            $request,
            PressDefinitionFactory::GRID_ID,
            'press_index'
        );
    }



    public function getToolbarButtons(): array
    {
        return [
            'add' => [
                'desc' => $this->trans('Add new item', 'Modules.Yatepress.Admin'),
                'icon' => 'add_circle_outline',
                'href' => $this->generateUrl('press_create'),
            ],
        ];
    }

    public function createAction(Request $request)
    {
        $formBuilder = $this->get('yatepress.press.form.identifiable.object.builder');
        $form = $formBuilder->getForm();
        $form->handleRequest($request);

        $formHandler = $this->get('yatepress.press.form.identifiable.object.handler');
        $result = $formHandler->handle($form);

        if (null !== $result->getIdentifiableObjectId()) {
            $this->addFlash(
                'success',
                $this->trans('Successful creation.', 'Admin.Notifications.Success')
            );

            return $this->redirectToRoute('press_index');
        }


        return $this->render('@Modules/yatepress/views/templates/admin/create.html.twig', [
            'pressForm' => $form->createView()
        ]);
    }

    public function editAction($pressId, Request $request)
    {
        $formBuilder = $this->get('yatepress.press.form.identifiable.object.builder');
        $form = $formBuilder->getFormFor($pressId, [
            'pressId' => $pressId
        ]);
        $form->handleRequest($request);

        $formHandler = $this->get('yatepress.press.form.identifiable.object.handler');
        $result = $formHandler->handleFor($pressId, $form);

        if (null !== $result->getIdentifiableObjectId()) {
            $this->addFlash(
                'success',
                $this->trans('Successful creation.', 'Admin.Notifications.Success')
            );

            return $this->redirectToRoute('press_index');
        }

        return $this->render('@Modules/yatepress/views/templates/admin/create.html.twig', [
            'pressForm' => $form->createView()
        ]);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     * @throws CannotDeleteImagePressException
     * @throws InvalidBulkPressException
     */
    public function deleteBulkAction(Request $request)
    {
        $pressesToDelete = $request->request->get('yatepress_press_press_id');

        try {
            if (!empty($pressesToDelete)) {
                $pressesToDelete = array_map(function ($item) {
                    return (int) $item;
                }, $pressesToDelete);

                $this->getCommandBus()->handle(
                    new BulkDeletePressCommand($pressesToDelete)
                );

                foreach ($pressesToDelete as $id) {
                    $this->deleteUploadedImage($id);
                }

                $this->addFlash(
                    'success',
                    $this->trans('The items has been successfully delete.', 'Admin.Notifications.Success')
                );
            }
        } catch (InvalidPressIdException $exception) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($exception, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('press_index');
    }

    /**
     * @param $pressId
     * @param Request $request
     * @return RedirectResponse
     * @throws CannotDeleteImagePressException|InvalidPressIdException
     {{ else }}
     * @throws InvalidPressIdException

     */
    public function deleteAction($pressId, Request $request): RedirectResponse
    {
        $res = $this->getCommandBus()->handle(new DeletePressCommand((int) $pressId));

        if ($res) {
            $this->deleteUploadedImage($pressId);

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

        return $this->redirectToRoute('press_index');
    }

    /**
     * @param int $pressId
     * @return RedirectResponse
     */
    public function deleteImageAction(int $pressId): RedirectResponse
    {
        try {
            $this->deleteUploadedImage($pressId);

            $this->addFlash(
                'success',
                $this->trans('The image was successfully deleted.', 'Admin.Notifications.Success')
            );
        } catch (CannotDeleteImagePressException $e) {
            $this->addFlash('error', $this->getErrorMessageForException($e, $this->getErrorMessages()));
        }

        return $this->redirectToRoute('press_edit', [
            'pressId' => $pressId
        ]);
    }

    /**
     * Changes multiple press statuses to enabled.
     *
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function bulkStatusEnableAction(Request $request): RedirectResponse
    {
        $pressesToEnable = $request->request->get('yatepress_press_press_id');

        try {
            $pressesToEnable = array_map(function ($item) {
                return (int) $item;
            }, $pressesToEnable);

            $this->getCommandBus()->handle(
                new BulkEnablePressCommand($pressesToEnable)
            );

            $this->addFlash(
                'success',
                $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success')
            );
        } catch (InvalidPressIdException | InvalidBulkPressException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('press_index');
    }

    /**
     * Changes multiple press statuses to disable.
     *
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function bulkStatusDisableAction(Request $request): RedirectResponse
    {
        $pressesToDisable = $request->request->get('yatepress_press_press_id');

        try {
            $pressesToDisable = array_map(function ($item) {
                return (int) $item;
            }, $pressesToDisable);

            $this->getCommandBus()->handle(
                new BulkDisablePressCommand($pressesToDisable)
            );

            $this->addFlash(
                'success',
                $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success')
            );
        } catch (InvalidPressIdException | InvalidBulkPressException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('press_index');
    }

    /**
     * Toggle category status.
     *
     * @AdminSecurity(
     *     "is_granted(['update'], request.get('_legacy_controller'))",
     *     message="You do not have permission to update this."
     * )
     *
     * @param int $pressId
     *
     * @return JsonResponse
     */
    public function toggleAction(int $pressId): JsonResponse
    {

        try {
            $isEnabled = $this->getQueryBus()->handle(new GetPressState((int) $pressId));

            $this->getCommandBus()->handle(
                new TogglePressCommand((int) $pressId, !$isEnabled)
            );

            $response = [
                'status' => true,
                'message' => $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success'),
            ];
        } catch (CannotTogglePressException | InvalidPressIdException $e) {
            $response = [
                'status' => false,
                'message' => $this->getErrorMessageForException($e, $this->getErrorMessages()),
            ];
        }

        return $this->json($response);
    }

    public function exportAction(PressFilters $filters): CsvResponse
    {
        $filters = new PressFilters(['limit' => null] + $filters->all());
        $pressGridFactory = $this->get('yatepress.press.grid.grid_factory');
        $pressGrid = $pressGridFactory->getGrid($filters);

        $headers = [
            'pressId' => $this->trans('ID', 'Admin.Global'),
            'langId' => $this->trans('Langue', 'Admin.Global'),

            'title' => $this->trans('Title', 'Admin.Global'),
            'description' => $this->trans('Description', 'Admin.Global'),
            'active' => $this->trans('Active', 'Admin.Global'),
            'rating' => $this->trans('Rating', 'Admin.Global'),
            'position' => $this->trans('Position', 'Admin.Global'),
        ];

        $data = [];

        foreach ($pressGrid->getData()->getRecords()->all() as $record) {
            $data[] = [
                'pressId' => $record['press_id'],
                'langId' => $record['id_lang'],

                'title' => $record['title'],
                'description' => $record['description'],
                'active' => $record['active'],
                'rating' => $record['rating'],
                'position' => $record['position'],
            ];
        }

        return (new CsvResponse())
            ->setData($data)
            ->setHeadersData($headers)
            ->setFileName('press_' . date('Y-m-d_His') . '.csv');
    }

    /**
     * Get translated error messages for category exceptions
     *
     * @return array
     */
    private function getErrorMessages(): array
    {
        return [
            CannotDeleteImagePressException::class => $this->trans('Unable to delete image.', 'Admin.Notifications.Error'),

            CannotTogglePressException::class => $this->trans('Unable to toggle Press status.', 'Admin.Notifications.Error'),

            CannotUpdatePressPositionException::class => $this->trans('Unable to update Press position.', 'Admin.Notifications.Error'),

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
                new UpdatePressPositionCommand($positionsData)
            );

            $this->addFlash('success', $this->trans('Successful update.', 'Admin.Notifications.Success'));
        } catch (CannotUpdatePressPositionException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('press_index');
    }

    /**
     * @param int $pressId
     *
     * @return void
     * @throws CannotDeleteImagePressException
     */
    private function deleteUploadedImage(int $pressId): void
    {
        $imgPath = _PS_MODULE_DIR_ . CustomImageUploader::IMAGE_PATH . $pressId . '.jpg';

        if (!file_exists($imgPath)) {
            return;
        }

        if (unlink($imgPath)) {
            return;
        }

        throw new CannotDeleteImagePressException(sprintf(
            'Cannot delete image with id "%s"',
            $pressId . '.jpg'
        ));
    }
}
