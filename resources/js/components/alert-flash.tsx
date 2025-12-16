import { Alert, AlertDescription } from '@/components/ui/alert';
import { Flash } from '@/types';
import { AlertCircleIcon } from 'lucide-react';

export default function AlertFlash({ flash }: { flash: Flash }) {
    return (
        <>
            {Object.entries(flash).map(([key, value]) => {
                if (value === null) {
                    return null;
                }

                return (
                    <Alert
                        key={key}
                        variant={key === 'error' ? 'destructive' : 'default'}
                    >
                        <AlertCircleIcon />
                        <AlertDescription>{value}</AlertDescription>
                    </Alert>
                );
            })}
        </>
    );
}
