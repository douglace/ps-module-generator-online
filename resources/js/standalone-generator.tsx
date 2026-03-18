import '../css/app.css';
import { createRoot } from 'react-dom/client';
import { ModuleForm } from './components/module-form/module-form';
import { Toaster } from './components/ui/sonner';

const container = document.getElementById('app');

if (container) {
    const apiUrl = container.getAttribute('data-api-url') || '/prestashop-generator/generate';
    (window as any).__PS_GENERATOR_API_URL__ = apiUrl;

    const root = createRoot(container);
    root.render(
        <>
            <ModuleForm />
            <Toaster />
        </>
    );
}
