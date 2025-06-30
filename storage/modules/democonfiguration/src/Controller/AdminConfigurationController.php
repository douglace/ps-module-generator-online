<?php

namespace Vexi\Democonfiguration\Controller;

use PrestaShopBundle\Component\CsvResponse;
use PrestaShopBundle\Security\Annotation\AdminSecurity;
use PrestaShopBundle\Service\Grid\ResponseBuilder;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use PrestaShopBundle\Controller\Admin\FrameworkBundleAdminController;



class AdminConfigurationController extends FrameworkBundleAdminController
{
    public function indexAction(Request $request)
    {
        $configFormDataHandler = $this->get('democonfiguration.form.adminconfigurationcontroller_form_data_handler');
        $configForm = $configFormDataHandler->getForm();
        $configForm->handleRequest($request);

        if ($configForm->isSubmitted() && $configForm->isValid()) {
            /** You can return array of errors in form handler and they can be displayed to user with flashErrors */
            $errors = $configFormDataHandler->save($configForm->getData());

            if (empty($errors)) {
                $this->addFlash('success', $this->trans('Successful update.', 'Admin.Notifications.Success'));

                return $this->redirectToRoute('democonfiguration_adminconfigurationcontroller_configuration_form');
            }

            $this->flashErrors($errors);
        }

        return $this->render('@Modules/democonfiguration/views/templates/admin/adminconfigurationcontroller_configuration.html.twig', [
            'enableSidebar' => true,
            'layoutTitle' => $this->trans('Configuration AdminConfigurationController', 'Modules.Democonfiguration.Admin'),
            'configForm' => $configForm->createView(),
        ]);
    }

    /**
     * Get translated error messages for category exceptions
     *
     * @return array
     */
    private function getErrorMessages(): array
    {
        return [

        ];
    }




}
