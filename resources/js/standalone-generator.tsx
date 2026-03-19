import '../css/app.css';
import { createRoot } from 'react-dom/client';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { GeneratorLayout } from './components/generator/generator-layout';
import { moduleFormSchema, type ModuleFormValues } from './components/generator/schema';
import { Toaster } from './components/ui/sonner';

function App() {
    const form = useForm<ModuleFormValues>({
        resolver: zodResolver(moduleFormSchema) as any,
        defaultValues: {
            moduleName: '',
            authorName: '',
            displayName: '',
            description: '',
            prestashopVersion: '9' as const,
            entities: [],
            adminControllers: [],
            frontControllers: [],
            tables: [],
            hooks: [],
            features: [],
        },
    });

    return (
        <>
            <GeneratorLayout form={form} />
            <Toaster />
        </>
    );
}

const container = document.getElementById('app');

if (container) {
    const apiUrl = container.getAttribute('data-api-url') || '/prestashop-generator/generate';
    (window as any).__PS_GENERATOR_API_URL__ = apiUrl;

    const root = createRoot(container);
    root.render(<App />);
}
