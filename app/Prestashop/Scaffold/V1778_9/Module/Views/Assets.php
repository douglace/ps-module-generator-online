<?php

namespace App\Prestashop\Scaffold\V1778_9\Module\Views;

use App\Prestashop\Scaffold\V1778_9\ModuleTrait;
use App\Prestashop\Scaffold\V1778_9\ModuleSubInterface;
use App\Prestashop\Stub;
use Illuminate\Support\Str;

class Assets implements ModuleSubInterface
{
    use ModuleTrait;

    public function getStubs(): array
    {
        $stubs = [];

        // Génération du fichier CSS principal
        $stubs[] = $this->getAppCssStub();

        // Génération du fichier JS principal
        $stubs[] = $this->getAppJsStub();

        // Génération des fichiers JS par entité
        $entities = $this->query->getEntities();
        foreach ($entities as $entity) {
            $stubs[] = $this->getEntityBundleStub($entity);
            $stubs[] = $this->getFormBundleStub($entity);
        }

        return $stubs;
    }

    /**
     * Génère le stub pour le fichier CSS principal
     */
    public function getAppCssStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getAppCssStubPath());
        $stub->setTo($this->getAssetsPath() . '/css');
        $stub->setName('app');
        $stub->setExt('css');
        $stub->setReplaces($this->getBasicReplaces());
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Génère le stub pour le fichier JS principal
     */
    public function getAppJsStub(): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getAppJsStubPath());
        $stub->setTo($this->getAssetsPath() . '/js');
        $stub->setName('app');
        $stub->setExt('js');
        $stub->setReplaces($this->getBasicReplaces());
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Génère le stub pour le fichier JS d'entité (grille)
     */
    public function getEntityBundleStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getEntityBundleStubPath());
        $stub->setTo($this->getAssetsPath() . '/js');
        $stub->setName(Str::lower($entity['name']) . '.bundle');
        $stub->setExt('js');
        $stub->setReplaces($this->getEntityReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Génère le stub pour le fichier JS de formulaire
     */
    public function getFormBundleStub(array $entity): Stub
    {
        $stub = new Stub();
        $stub->setFrom($this->getFormBundleStubPath());
        $stub->setTo($this->getAssetsPath() . '/js');
        $stub->setName(Str::lower($entity['name']) . '.form.bundle');
        $stub->setExt('js');
        $stub->setReplaces($this->getEntityReplaces($entity));
        $stub->setConditions([]);
        $stub->setCanGenerate(true);
        return $stub;
    }

    /**
     * Chemin vers le stub CSS principal
     */
    protected function getAppCssStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/views/assets/css/app.stub';
    }

    /**
     * Chemin vers le stub JS principal
     */
    protected function getAppJsStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/views/assets/js/app.stub';
    }

    /**
     * Chemin vers le stub JS d'entité
     */
    protected function getEntityBundleStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/views/assets/js/entity.bundle.stub';
    }

    /**
     * Chemin vers le stub JS de formulaire
     */
    protected function getFormBundleStubPath(): string
    {
        return base_path() . '/prestashop-stubs/' . $this->query->getVersion() . '/views/assets/js/form.bundle.stub';
    }

    /**
     * Chemin de destination des assets
     */
    protected function getAssetsPath(): string
    {
        return storage_path() . '/modules/' . $this->query->getModuleName() . '/views/assets';
    }

    /**
     * Remplacements de base pour tous les fichiers
     */
    protected function getBasicReplaces(): array
    {
        return [
            'AuthorName' => Str::ucfirst($this->query->getAuthorName()),
            'ModuleName' => Str::ucfirst($this->query->getModuleName()),
            'moduleName' => Str::lower($this->query->getModuleName()),
            'moduleNameCamelCase' => Str::camel($this->query->getModuleName()),
        ];
    }

    /**
     * Remplacements spécifiques aux entités
     */
    protected function getEntityReplaces(array $entity): array
    {
        $basicReplaces = $this->getBasicReplaces();

        return array_merge($basicReplaces, [
            'EntityName' => Str::ucfirst($entity['name']),
            'entityName' => Str::camel($entity['name']),
            'entityNameSnakeCase' => Str::snake($entity['name']),
            'entityNameLower' => Str::lower($entity['name']),
        ]);
    }
}
