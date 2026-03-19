import { useState } from 'react';
import { Control, UseFormSetValue, UseFormGetValues } from 'react-hook-form';
import { v4 as uuidv4 } from 'uuid';
import { Entity, ModuleFormValues, PrestashopVersion } from '../schema';
import { ItemList } from '../shared/item-list';
import { EmptyState } from '../shared/empty-state';
import { EntityDetail } from './entity-detail';
import { Database } from 'lucide-react';

interface EntitiesPanelProps {
    control: Control<ModuleFormValues>;
    entities: Entity[];
    setValue: UseFormSetValue<ModuleFormValues>;
    getValues?: UseFormGetValues<ModuleFormValues>;
    prestashopVersion: PrestashopVersion;
}

export function EntitiesPanel({
    control,
    entities,
    setValue,
    getValues,
    prestashopVersion,
}: EntitiesPanelProps) {
    const [selectedEntityId, setSelectedEntityId] = useState<string | null>(
        null,
    );

    const selectedIndex = entities.findIndex(
        (e) => e.id === selectedEntityId,
    );
    const selectedEntity =
        selectedIndex >= 0 ? entities[selectedIndex] : null;

    const addEntity = () => {
        const id = uuidv4();
        setValue('entities', [
            ...entities,
            {
                id,
                name: '',
                isMultilang: false,
                isMultistore: false,
                hasMainImage: false,
                hasSortPosition: false,
                exposeApi: false,
                apiGet: true,
                apiCreate: true,
                apiUpdate: true,
                apiDelete: true,
                fields: [],
            },
        ]);
        setSelectedEntityId(id);
    };

    const removeEntity = (index: number) => {
        const updated = [...entities];
        const removedId = updated[index].id;
        updated.splice(index, 1);
        setValue('entities', updated);
        if (selectedEntityId === removedId) {
            setSelectedEntityId(null);
        }

        // E2: Auto-nettoyage des références cassées
        if (getValues) {
            const values = getValues();

            // Nettoyer adminControllers
            const updatedAdminCtrls = values.adminControllers.map(ctrl => {
                if (ctrl.entityId === removedId) {
                    return { ...ctrl, linkedToEntity: false, entityId: '' };
                }
                return ctrl;
            });
            setValue('adminControllers', updatedAdminCtrls);

            // Nettoyer frontControllers
            const updatedFrontCtrls = values.frontControllers.map(ctrl => {
                if (ctrl.entityId === removedId) {
                    return { ...ctrl, linkedToEntity: false, entityId: '' };
                }
                return ctrl;
            });
            setValue('frontControllers', updatedFrontCtrls);

            // Nettoyer hooks
            const updatedHooks = values.hooks.map(hook => {
                if (hook.entityId === removedId) {
                    return { ...hook, displayEntity: false, entityId: '' };
                }
                return hook;
            });
            setValue('hooks', updatedHooks);
        }
    };

    return (
        <div className="flex h-full">
            {/* Left: list */}
            <div className="w-64 shrink-0 border-r border-zinc-800 p-3">
                <ItemList
                    items={entities}
                    selectedId={selectedEntityId}
                    onSelect={setSelectedEntityId}
                    onAdd={addEntity}
                    renderItem={(entity) => ({
                        id: entity.id,
                        label: entity.name || 'Nouvelle entité',
                        sublabel: `${entity.fields.length} champ${entity.fields.length !== 1 ? 's' : ''}`,
                        badges: [
                            ...(entity.isMultilang
                                ? [{ text: '🌐', variant: 'blue' as const }]
                                : []),
                            ...(entity.hasMainImage
                                ? [
                                      {
                                          text: '🖼',
                                          variant: 'green' as const,
                                      },
                                  ]
                                : []),
                        ],
                    })}
                    emptyLabel="Aucune entité"
                    addLabel="Nouvelle entité"
                />
            </div>

            {/* Right: detail */}
            <div className="flex-1 overflow-y-auto">
                {selectedEntity && selectedIndex >= 0 ? (
                    <EntityDetail
                        control={control}
                        entityIndex={selectedIndex}
                        entity={selectedEntity}
                        setValue={setValue}
                        onDelete={() => removeEntity(selectedIndex)}
                        prestashopVersion={prestashopVersion}
                    />
                ) : (
                    <div className="flex h-full items-center justify-center p-6">
                        <EmptyState
                            icon={
                                <Database className="h-10 w-10 text-zinc-600" />
                            }
                            title="Sélectionnez une entité"
                            description="Choisissez une entité dans la liste ou créez-en une nouvelle"
                            action={{
                                label: 'Nouvelle entité',
                                onClick: addEntity,
                            }}
                        />
                    </div>
                )}
            </div>
        </div>
    );
}
