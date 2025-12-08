import { cn } from '@/lib/utils';
import { Link } from '@inertiajs/react';
import { ComponentProps } from 'react';
import { Button } from './ui/button';

type LinkProps = ComponentProps<typeof Link>;

export default function TextLink({
    className = '',
    children,
    ...props
}: LinkProps) {
    return (
        <Button
            className={cn(
                'h-auto cursor-pointer px-0 py-0 has-[>svg]:px-0',
                'underline decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current! dark:decoration-neutral-500',
                className,
            )}
            variant="link"
            asChild={true}
        >
            <Link {...props}>{children}</Link>
        </Button>
    );
}
