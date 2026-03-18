import { Control, UseFormSetValue } from "react-hook-form"
import { AdminController, Entity, FrontController, ModuleFormValues } from "../schema"
import { ControllerForm } from "../controllers-form"

interface ControllersTabProps {
    control: Control<ModuleFormValues>
    entities: Entity[]
    adminControllers: AdminController[]
    frontControllers: FrontController[]
    setValue: UseFormSetValue<ModuleFormValues>
}

export function ControllersTab({
    control,
    entities,
    adminControllers,
    frontControllers,
    setValue,
}: ControllersTabProps) {
    return (
        <div className="grid gap-10">
            <div className="rounded-lg border border-border p-6 shadow-sm">
                <ControllerForm
                    type="admin"
                    title="Controllers Admin"
                    description="Ajoutez des controllers pour le back-office de PrestaShop"
                    control={control}
                    controllers={adminControllers}
                    entities={entities}
                    setValue={setValue}
                />
            </div>

            <div className="rounded-lg border border-border p-6 shadow-sm">
                <ControllerForm
                    type="front"
                    title="Controllers Front-Office"
                    description="Ajoutez des controllers pour la partie publique du site"
                    control={control}
                    controllers={frontControllers}
                    entities={entities}
                    setValue={setValue}
                />
            </div>
        </div>
    )
} 