// Components
import AlertMessage from '@/components/alert-message';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { useMobileNavigation } from '@/hooks/use-mobile-navigation';
import AuthLayout from '@/layouts/auth-layout';
import { Form, Head, router } from '@inertiajs/react';

const send = () => '/email/verification-notification';
const logout = () => '/logout';

export default function VerifyEmail({ status }: { status?: string }) {
    const cleanup = useMobileNavigation();

    const handleLogout = () => {
        cleanup();
        router.flushAll();
    };

    return (
        <AuthLayout
            title="Verify email"
            description="Please verify your email address by clicking on the link we just emailed to you."
        >
            <Head title="Email verification" />

            {status && <AlertMessage message={status} />}

            <Form
                action={send()}
                method="POST"
                className="space-y-6 text-center"
            >
                {({ processing }) => (
                    <>
                        <Button disabled={processing} variant="secondary">
                            {processing && <Spinner />}
                            Resend verification email
                        </Button>

                        <TextLink
                            href={logout()}
                            className="mx-auto block text-sm cursor-pointer"
                            as="button"
                            method='post'
                            onClick={handleLogout}
                            data-test="logout-button"
                        >
                            Log out
                        </TextLink>
                    </>
                )}
            </Form>
        </AuthLayout>
    );
}
