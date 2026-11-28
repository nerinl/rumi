import { Alert, AlertDescription } from '@/components/ui/alert';
import { type SharedData } from '@/types';
import { usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';

const VISIBLE_MS = 4000;

/**
 * Shows flash.success above the content and hides it after 4 seconds.
 * There is no toast component in the starter kit (docs/09-DECISIONES.md, section 1).
 */
export default function FlashAlert() {
    const page = usePage<SharedData>();
    const success = page.props.flash?.success ?? null;
    const [visible, setVisible] = useState(Boolean(success));

    // Depends on the page object too, so the same message twice in a row shows again.
    useEffect(() => {
        setVisible(Boolean(success));

        if (!success) {
            return;
        }

        const timer = window.setTimeout(() => setVisible(false), VISIBLE_MS);

        return () => window.clearTimeout(timer);
    }, [success, page]);

    if (!visible || !success) {
        return null;
    }

    return (
        <div className="w-full max-w-[640px] px-4 pt-4">
            <Alert role="status" className="border-primary/40 bg-card">
                <AlertDescription className="text-base">{success}</AlertDescription>
            </Alert>
        </div>
    );
}
