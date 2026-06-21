import '../css/app.css';
import axios from 'axios';
import { createRoot } from 'react-dom/client';
import { useEffect, useRef } from 'react';

// CSRF : Laravel exige le token sur les POST. Derrière Cloudflare, l'envoi auto
// du cookie XSRF-TOKEN par axios n'est pas fiable → on force l'en-tête
// X-CSRF-TOKEN depuis la balise <meta name="csrf-token"> rendue côté serveur.
const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute('content');
if (csrfToken) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
}
axios.defaults.withXSRFToken = true;
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { toast } from 'sonner';
import { GeneratorLayout } from './components/generator/generator-layout';
import { moduleFormSchema, type ModuleFormValues } from './components/generator/schema';
import { Toaster } from './components/ui/sonner';

const emptyDefaults: ModuleFormValues = {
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
};

function App() {
    const form = useForm<ModuleFormValues>({
        resolver: zodResolver(moduleFormSchema) as any,
        defaultValues: emptyDefaults,
    });

    const loaded = useRef(false);
    useEffect(() => {
        if (loaded.current) return;
        loaded.current = true;

        const stored = sessionStorage.getItem('load-config');
        if (stored) {
            sessionStorage.removeItem('load-config');
            try {
                const parsed = JSON.parse(stored);
                const result = moduleFormSchema.safeParse(parsed);
                if (result.success) {
                    form.reset(result.data);
                    toast.success('Configuration chargée', {
                        description: `Module "${result.data.moduleName}" restauré.`,
                    });
                }
            } catch {
                // Ignore invalid JSON
            }
        }
    }, [form]);

    return (
        <>
            <GeneratorLayout form={form} />
            <Toaster />
        </>
    );
}

const container = document.getElementById('app');

if (container) {
    const rawApiUrl = container.getAttribute('data-api-url') || '/prestashop-generator/generate';
    // Always use relative path to avoid mixed-content issues behind reverse proxies
    try {
        const parsed = new URL(rawApiUrl, window.location.origin);
        (window as any).__PS_GENERATOR_API_URL__ = parsed.pathname;
    } catch {
        (window as any).__PS_GENERATOR_API_URL__ = rawApiUrl;
    }

    const root = createRoot(container);
    root.render(<App />);
}
