import { AlertCircleIcon } from 'lucide-react';
import { Alert, AlertDescription } from './ui/alert';

interface AlertMessageProps extends React.ComponentProps<'div'> {
    variant?: 'destructive' | 'default' | null;
    message: string;
}

export default function AlertMessage({
    variant = 'default',
    message,
    ...props
}: AlertMessageProps) {
    return (
        <Alert variant={variant} {...props}>
            <AlertCircleIcon />
            <AlertDescription>{message}</AlertDescription>
        </Alert>
    );
}
