<?php

namespace Dilios\Gcblog\Controller;

use PrestaShopBundle\Component\CsvResponse;
use PrestaShopBundle\Security\Annotation\AdminSecurity;
use PrestaShopBundle\Service\Grid\ResponseBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;

use Dilios\Gcblog\Command\BulkDeleteCategoryCommand;
use Dilios\Gcblog\Command\BulkDisableCategoryCommand;
use Dilios\Gcblog\Command\BulkEnableCategoryCommand;
use Dilios\Gcblog\Command\DeleteCategoryCommand;
use Dilios\Gcblog\Exception\CannotDeleteImageCategoryException;
use Dilios\Gcblog\Command\ToggleCategoryCommand;
use Dilios\Gcblog\Exception\CannotToggleCategoryException;

use Dilios\Gcblog\Command\UpdateCategoryPositionCommand;
use Dilios\Gcblog\Exception\CannotUpdateCategoryPositionException;

use Dilios\Gcblog\Exception\InvalidCategoryIdException;
use Dilios\Gcblog\Exception\InvalidBulkCategoryException;
use Dilios\Gcblog\Grid\Definition\Factory\CategoryDefinitionFactory;
use Dilios\Gcblog\Grid\Filters\CategoryFilters;
use Dilios\Gcblog\Query\GetCategoryState;
use Dilios\Gcblog\Uploader\CustomImageUploader;

class AdminCategoryController extends FrameworkBundleAdminController
{
    public function indexAction(Request $request, CategoryFilters $filters)
    {
        $gridFactory = $this->get('gcblog.category.grid.grid_factory');
        $grid = $gridFactory->getGrid($filters);


        return $this->render('@Modules/gcblog/views/templates/admin/category.grid.html.twig', [
            'enableSidebar' => true,
            'layoutHeaderToolbarBtn' => $this->getToolbarButtons(),
            'layoutTitle' => $this->trans('Liste des categories', 'Modules.Gcblog.Admin'),
            'categoryGrid' => $this->presentGrid($grid),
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
            $this->get('gcblog.category.grid.definition.factory'),
            $request,
            CategoryDefinitionFactory::GRID_ID,
            'gcblog_category_index'
        );
    }



    public function getToolbarButtons(): array
    {
        return [
            'add' => [
                'desc' => $this->trans('Add new item', 'Modules.Gcblog.Admin'),
                'icon' => 'add_circle_outline',
                'href' => $this->generateUrl('gcblog_category_create'),
            ],
        ];
    }

    public function createAction(Request $request)
    {
        $formBuilder = $this->get('gcblog.category.form.identifiable.object.builder');
        $form = $formBuilder->getForm();
        $form->handleRequest($request);

        $formHandler = $this->get('gcblog.category.form.identifiable.object.handler');
        $result = $formHandler->handle($form);

        if (null !== $result->getIdentifiableObjectId()) {
            $this->addFlash(
                'success',
                $this->trans('Successful creation.', 'Admin.Notifications.Success')
            );

            return $this->redirectToRoute('gcblog_category_index');
        }


        return $this->render('@Modules/gcblog/views/templates/admin/category_create.html.twig', [
            'categoryForm' => $form->createView()
        ]);
    }

    public function editAction($categoryId, Request $request)
    {
        $formBuilder = $this->get('gcblog.category.form.identifiable.object.builder');
        $form = $formBuilder->getFormFor($categoryId, [
            'categoryId' => $categoryId
        ]);
        $form->handleRequest($request);

        $formHandler = $this->get('gcblog.category.form.identifiable.object.handler');
        $result = $formHandler->handleFor($categoryId, $form);

        if (null !== $result->getIdentifiableObjectId()) {
            $this->addFlash(
                'success',
                $this->trans('Successful creation.', 'Admin.Notifications.Success')
            );

            return $this->redirectToRoute('gcblog_category_index');
        }

        return $this->render('@Modules/gcblog/views/templates/admin/category_create.html.twig', [
            'categoryForm' => $form->createView()
        ]);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     * @throws CannotDeleteImageCategoryException
     * @throws InvalidBulkCategoryException
     */
    public function deleteBulkAction(Request $request)
    {
        $categoriesToDelete = $request->request->get('gcblog_category_category_id');

        try {
            if (!empty($categoriesToDelete)) {
                $categoriesToDelete = array_map(function ($item) {
                    return (int) $item;
                }, $categoriesToDelete);

                $this->getCommandBus()->handle(
                    new BulkDeleteCategoryCommand($categoriesToDelete)
                );

                foreach ($categoriesToDelete as $id) {
                    $this->deleteUploadedImage($id);
                }

                $this->addFlash(
                    'success',
                    $this->trans('The items has been successfully delete.', 'Admin.Notifications.Success')
                );
            }
        } catch (InvalidCategoryIdException $exception) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($exception, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('gcblog_category_index');
    }

    /**
     * @param $categoryId
     * @param Request $request
     * @return RedirectResponse
     * @throws CannotDeleteImageCategoryException|InvalidCategoryIdException

     * @throws InvalidCategoryIdException
     */
    public function deleteAction($categoryId, Request $request): RedirectResponse
    {
        $res = $this->getCommandBus()->handle(new DeleteCategoryCommand((int) $categoryId));

        if ($res) {
            $this->deleteUploadedImage($categoryId);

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

        return $this->redirectToRoute('gcblog_category_index');
    }

    /**
     * @param int $categoryId
     * @return RedirectResponse
     */
    public function deleteImageAction(int $categoryId): RedirectResponse
    {
        try {
            $this->deleteUploadedImage($categoryId);

            $this->addFlash(
                'success',
                $this->trans('The image was successfully deleted.', 'Admin.Notifications.Success')
            );
        } catch (CannotDeleteImageCategoryException $e) {
            $this->addFlash('error', $this->getErrorMessageForException($e, $this->getErrorMessages()));
        }

        return $this->redirectToRoute('gcblog_category_edit', [
            'categoryId' => $categoryId
        ]);
    }

    /**
     * Changes multiple category statuses to enabled.
     *
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function bulkStatusEnableAction(Request $request): RedirectResponse
    {
        $categoriesToEnable = $request->request->get('gcblog_category_category_id');

        try {
            $categoriesToEnable = array_map(function ($item) {
                return (int) $item;
            }, $categoriesToEnable);

            $this->getCommandBus()->handle(
                new BulkEnableCategoryCommand($categoriesToEnable)
            );

            $this->addFlash(
                'success',
                $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success')
            );
        } catch (InvalidCategoryIdException | InvalidBulkCategoryException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('gcblog_category_index');
    }

    /**
     * Changes multiple category statuses to disable.
     *
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function bulkStatusDisableAction(Request $request): RedirectResponse
    {
        $categoriesToDisable = $request->request->get('gcblog_category_category_id');

        try {
            $categoriesToDisable = array_map(function ($item) {
                return (int) $item;
            }, $categoriesToDisable);

            $this->getCommandBus()->handle(
                new BulkDisableCategoryCommand($categoriesToDisable)
            );

            $this->addFlash(
                'success',
                $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success')
            );
        } catch (InvalidCategoryIdException | InvalidBulkCategoryException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('gcblog_category_index');
    }

    /**
     * Toggle category status.
     *
     * @AdminSecurity(
     *     "is_granted(['update'], request.get('_legacy_controller'))",
     *     message="You do not have permission to update this."
     * )
     *
     * @param int $categoryId
     *
     * @return JsonResponse
     */
    public function toggleAction(int $categoryId): JsonResponse
    {

        try {
            $isEnabled = $this->getQueryBus()->handle(new GetCategoryState((int) $categoryId));

            $this->getCommandBus()->handle(
                new ToggleCategoryCommand((int) $categoryId, !$isEnabled)
            );

            $response = [
                'status' => true,
                'message' => $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success'),
            ];
        } catch (CannotToggleCategoryException | InvalidCategoryIdException $e) {
            $response = [
                'status' => false,
                'message' => $this->getErrorMessageForException($e, $this->getErrorMessages()),
            ];
        }

        return $this->json($response);
    }

    public function exportAction(CategoryFilters $filters): CsvResponse
    {
        $filters = new CategoryFilters(['limit' => null] + $filters->all());
        $categoryGridFactory = $this->get('gcblog.category.grid.grid_factory');
        $categoryGrid = $categoryGridFactory->getGrid($filters);

        $headers = [
            'categoryId' => $this->trans('ID', 'Admin.Global'),
            'langId' => $this->trans('Langue', 'Admin.Global'),

            'name' => $this->trans('Name', 'Admin.Global'),
            'description' => $this->trans('Description', 'Admin.Global'),
            'active' => $this->trans('Active', 'Admin.Global'),
            'position' => $this->trans('Position', 'Admin.Global'),
        ];

        $data = [];

        foreach ($categoryGrid->getData()->getRecords()->all() as $record) {
            $data[] = [
                'categoryId' => $record['gcblog_category_id'],
                'langId' => $record['id_lang'],

                'name' => $record['name'],
                'description' => $record['description'],
                'active' => $record['active'],
                'position' => $record['position'],
            ];
        }

        return (new CsvResponse())
            ->setData($data)
            ->setHeadersData($headers)
            ->setFileName('category_' . date('Y-m-d_His') . '.csv');
    }

    /**
     * Get translated error messages for category exceptions
     *
     * @return array
     */
    private function getErrorMessages(): array
    {
        return [
            CannotDeleteImageCategoryException::class => $this->trans('Unable to delete image.', 'Admin.Notifications.Error'),

            CannotToggleCategoryException::class => $this->trans('Unable to toggle Category status.', 'Admin.Notifications.Error'),

            CannotUpdateCategoryPositionException::class => $this->trans('Unable to update Category position.', 'Admin.Notifications.Error'),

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
                new UpdateCategoryPositionCommand($positionsData)
            );

            $this->addFlash('success', $this->trans('Successful update.', 'Admin.Notifications.Success'));
        } catch (CannotUpdateCategoryPositionException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('gcblog_category_index');
    }

    /**
     * @param int $categoryId
     *
     * @return void
     * @throws CannotDeleteImageCategoryException
     */
    private function deleteUploadedImage(int $categoryId): void
    {
        $imgPath = _PS_MODULE_DIR_ . CustomImageUploader::IMAGE_PATH ."category/". $categoryId . '.jpg';

        if (!file_exists($imgPath)) {
            return;
        }

        if (unlink($imgPath)) {
            return;
        }

        throw new CannotDeleteImageCategoryException(sprintf(
            'Cannot delete image with id "%s"',
            $categoryId . '.jpg'
        ));
    }


}
