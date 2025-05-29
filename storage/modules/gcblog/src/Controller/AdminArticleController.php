<?php

namespace Dilios\Gcblog\Controller;

use PrestaShopBundle\Component\CsvResponse;
use PrestaShopBundle\Security\Annotation\AdminSecurity;
use PrestaShopBundle\Service\Grid\ResponseBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;

use Dilios\Gcblog\Command\BulkDeleteArticleCommand;
use Dilios\Gcblog\Command\BulkDisableArticleCommand;
use Dilios\Gcblog\Command\BulkEnableArticleCommand;
use Dilios\Gcblog\Command\DeleteArticleCommand;
use Dilios\Gcblog\Exception\CannotDeleteImageArticleException;
use Dilios\Gcblog\Command\ToggleArticleCommand;
use Dilios\Gcblog\Exception\CannotToggleArticleException;

use Dilios\Gcblog\Exception\InvalidArticleIdException;
use Dilios\Gcblog\Exception\InvalidBulkArticleException;
use Dilios\Gcblog\Grid\Definition\Factory\ArticleDefinitionFactory;
use Dilios\Gcblog\Grid\Filters\ArticleFilters;
use Dilios\Gcblog\Query\GetArticleState;
use Dilios\Gcblog\Uploader\CustomImageUploader;

class AdminArticleController extends FrameworkBundleAdminController
{
    public function indexAction(Request $request, ArticleFilters $filters)
    {
        $gridFactory = $this->get('gcblog.article.grid.grid_factory');
        $grid = $gridFactory->getGrid($filters);


        return $this->render('@Modules/gcblog/views/templates/admin/article.grid.html.twig', [
            'enableSidebar' => true,
            'layoutHeaderToolbarBtn' => $this->getToolbarButtons(),
            'layoutTitle' => $this->trans('Liste des articles', 'Modules.Gcblog.Admin'),
            'articleGrid' => $this->presentGrid($grid),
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
            $this->get('gcblog.article.grid.definition.factory'),
            $request,
            ArticleDefinitionFactory::GRID_ID,
            'gcblog_article_index'
        );
    }



    public function getToolbarButtons(): array
    {
        return [
            'add' => [
                'desc' => $this->trans('Add new item', 'Modules.Gcblog.Admin'),
                'icon' => 'add_circle_outline',
                'href' => $this->generateUrl('gcblog_article_create'),
            ],
        ];
    }

    public function createAction(Request $request)
    {
        $formBuilder = $this->get('gcblog.article.form.identifiable.object.builder');
        $form = $formBuilder->getForm();
        $form->handleRequest($request);

        $formHandler = $this->get('gcblog.article.form.identifiable.object.handler');
        $result = $formHandler->handle($form);

        if (null !== $result->getIdentifiableObjectId()) {
            $this->addFlash(
                'success',
                $this->trans('Successful creation.', 'Admin.Notifications.Success')
            );

            return $this->redirectToRoute('gcblog_article_index');
        }


        return $this->render('@Modules/gcblog/views/templates/admin/article_create.html.twig', [
            'articleForm' => $form->createView()
        ]);
    }

    public function editAction($articleId, Request $request)
    {
        $formBuilder = $this->get('gcblog.article.form.identifiable.object.builder');
        $form = $formBuilder->getFormFor($articleId, [
            'articleId' => $articleId
        ]);
        $form->handleRequest($request);

        $formHandler = $this->get('gcblog.article.form.identifiable.object.handler');
        $result = $formHandler->handleFor($articleId, $form);

        if (null !== $result->getIdentifiableObjectId()) {
            $this->addFlash(
                'success',
                $this->trans('Successful creation.', 'Admin.Notifications.Success')
            );

            return $this->redirectToRoute('gcblog_article_index');
        }

        return $this->render('@Modules/gcblog/views/templates/admin/article_create.html.twig', [
            'articleForm' => $form->createView()
        ]);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     * @throws CannotDeleteImageArticleException
     * @throws InvalidBulkArticleException
     */
    public function deleteBulkAction(Request $request)
    {
        $articlesToDelete = $request->request->get('gcblog_article_article_id');

        try {
            if (!empty($articlesToDelete)) {
                $articlesToDelete = array_map(function ($item) {
                    return (int) $item;
                }, $articlesToDelete);

                $this->getCommandBus()->handle(
                    new BulkDeleteArticleCommand($articlesToDelete)
                );

                foreach ($articlesToDelete as $id) {
                    $this->deleteUploadedImage($id);
                }

                $this->addFlash(
                    'success',
                    $this->trans('The items has been successfully delete.', 'Admin.Notifications.Success')
                );
            }
        } catch (InvalidArticleIdException $exception) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($exception, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('gcblog_article_index');
    }

    /**
     * @param $articleId
     * @param Request $request
     * @return RedirectResponse
     * @throws CannotDeleteImageArticleException|InvalidArticleIdException

     * @throws InvalidArticleIdException
     */
    public function deleteAction($articleId, Request $request): RedirectResponse
    {
        $res = $this->getCommandBus()->handle(new DeleteArticleCommand((int) $articleId));

        if ($res) {
            $this->deleteUploadedImage($articleId);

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

        return $this->redirectToRoute('gcblog_article_index');
    }

    /**
     * @param int $articleId
     * @return RedirectResponse
     */
    public function deleteImageAction(int $articleId): RedirectResponse
    {
        try {
            $this->deleteUploadedImage($articleId);

            $this->addFlash(
                'success',
                $this->trans('The image was successfully deleted.', 'Admin.Notifications.Success')
            );
        } catch (CannotDeleteImageArticleException $e) {
            $this->addFlash('error', $this->getErrorMessageForException($e, $this->getErrorMessages()));
        }

        return $this->redirectToRoute('gcblog_article_edit', [
            'articleId' => $articleId
        ]);
    }

    /**
     * Changes multiple article statuses to enabled.
     *
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function bulkStatusEnableAction(Request $request): RedirectResponse
    {
        $articlesToEnable = $request->request->get('gcblog_article_article_id');

        try {
            $articlesToEnable = array_map(function ($item) {
                return (int) $item;
            }, $articlesToEnable);

            $this->getCommandBus()->handle(
                new BulkEnableArticleCommand($articlesToEnable)
            );

            $this->addFlash(
                'success',
                $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success')
            );
        } catch (InvalidArticleIdException | InvalidBulkArticleException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('gcblog_article_index');
    }

    /**
     * Changes multiple article statuses to disable.
     *
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function bulkStatusDisableAction(Request $request): RedirectResponse
    {
        $articlesToDisable = $request->request->get('gcblog_article_article_id');

        try {
            $articlesToDisable = array_map(function ($item) {
                return (int) $item;
            }, $articlesToDisable);

            $this->getCommandBus()->handle(
                new BulkDisableArticleCommand($articlesToDisable)
            );

            $this->addFlash(
                'success',
                $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success')
            );
        } catch (InvalidArticleIdException | InvalidBulkArticleException $e) {
            $this->addFlash(
                'error',
                $this->getErrorMessageForException($e, $this->getErrorMessages())
            );
        }

        return $this->redirectToRoute('gcblog_article_index');
    }

    /**
     * Toggle category status.
     *
     * @AdminSecurity(
     *     "is_granted(['update'], request.get('_legacy_controller'))",
     *     message="You do not have permission to update this."
     * )
     *
     * @param int $articleId
     *
     * @return JsonResponse
     */
    public function toggleAction(int $articleId): JsonResponse
    {

        try {
            $isEnabled = $this->getQueryBus()->handle(new GetArticleState((int) $articleId));

            $this->getCommandBus()->handle(
                new ToggleArticleCommand((int) $articleId, !$isEnabled)
            );

            $response = [
                'status' => true,
                'message' => $this->trans('The status has been successfully updated.', 'Admin.Notifications.Success'),
            ];
        } catch (CannotToggleArticleException | InvalidArticleIdException $e) {
            $response = [
                'status' => false,
                'message' => $this->getErrorMessageForException($e, $this->getErrorMessages()),
            ];
        }

        return $this->json($response);
    }

    public function exportAction(ArticleFilters $filters): CsvResponse
    {
        $filters = new ArticleFilters(['limit' => null] + $filters->all());
        $articleGridFactory = $this->get('gcblog.article.grid.grid_factory');
        $articleGrid = $articleGridFactory->getGrid($filters);

        $headers = [
            'articleId' => $this->trans('ID', 'Admin.Global'),
            'langId' => $this->trans('Langue', 'Admin.Global'),

            'title' => $this->trans('Title', 'Admin.Global'),
            'description' => $this->trans('Description', 'Admin.Global'),
            'description_short' => $this->trans('Description_short', 'Admin.Global'),
            'active' => $this->trans('Active', 'Admin.Global'),
        ];

        $data = [];

        foreach ($articleGrid->getData()->getRecords()->all() as $record) {
            $data[] = [
                'articleId' => $record['gcblog_article_id'],
                'langId' => $record['id_lang'],

                'title' => $record['title'],
                'description' => $record['description'],
                'description_short' => $record['description_short'],
                'active' => $record['active'],
            ];
        }

        return (new CsvResponse())
            ->setData($data)
            ->setHeadersData($headers)
            ->setFileName('article_' . date('Y-m-d_His') . '.csv');
    }

    /**
     * Get translated error messages for category exceptions
     *
     * @return array
     */
    private function getErrorMessages(): array
    {
        return [
            CannotDeleteImageArticleException::class => $this->trans('Unable to delete image.', 'Admin.Notifications.Error'),

            CannotToggleArticleException::class => $this->trans('Unable to toggle Article status.', 'Admin.Notifications.Error'),

        ];
    }

    /**
     * @param int $articleId
     *
     * @return void
     * @throws CannotDeleteImageArticleException
     */
    private function deleteUploadedImage(int $articleId): void
    {
        $imgPath = _PS_MODULE_DIR_ . CustomImageUploader::IMAGE_PATH ."article/". $articleId . '.jpg';

        if (!file_exists($imgPath)) {
            return;
        }

        if (unlink($imgPath)) {
            return;
        }

        throw new CannotDeleteImageArticleException(sprintf(
            'Cannot delete image with id "%s"',
            $articleId . '.jpg'
        ));
    }


}
