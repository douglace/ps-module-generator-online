import { ModuleForm } from "@/components/module-form/module-form"
import { Toaster } from "@/components/ui/sonner"

export default function Generator() {
    return (
        <div className="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <ModuleForm />
            <Toaster />
        </div>
    )
}
