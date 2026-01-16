import { Button } from '@/components/ui/button';
import {
    DialogClose,
    DialogFooter,
} from '@/components/ui/dialog';
import InputError from '@/components/input-error';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Form } from '@inertiajs/react';
import { Save, Loader2 } from 'lucide-react';

interface User {
    id: number;
    email: string;
    username: string;
    password?: string;
    password_confirmation?: string;
}

interface UserFormProps {
    mode: 'create' | 'edit';
    user?: User;
    onSuccess?: () => void;
    onCancel?: () => void;
    submitLabel?: string;
}

export default function UserForm({
    mode,
    user,
    onSuccess,
    onCancel,
    submitLabel,
}: UserFormProps) {
    const isEdit = mode === 'edit';
    const method = isEdit ? 'PUT' : 'POST';
    const action = isEdit ? `/users/${user?.id}` : '/users';

    const handleSubmit = () => {
        onSuccess?.();
    };

    return (
        <Form
            method={method}
            action={action}
            options={{
                preserveScroll: true,
            }}
            onSuccess={handleSubmit}
            resetOnSuccess
            className="space-y-6"
        >
            {({ processing, errors, resetAndClearErrors }) => (
                <>
                    <div className="grid gap-4 py-4">
                        <div className="space-y-2">
                            <Label htmlFor="email">Email</Label>
                            <Input
                                id="email"
                                type="email"
                                name="email"
                                defaultValue={user?.email || ''}
                                disabled={processing}
                                autoComplete="off"
                            />
                            <InputError message={errors.email} />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="username">Username</Label>
                            <Input
                                id="username"
                                name="username"
                                defaultValue={user?.username || ''}
                                disabled={processing}
                            />
                            <InputError message={errors.username} />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="password">
                                {isEdit ? 'Password (leave blank to keep current)' : 'Password'}
                            </Label>
                            <Input
                                id="password"
                                type="password"
                                name="password"
                                disabled={processing}
                                autoComplete="new-password"
                            />
                            <InputError message={errors.password} />
                        </div>

                        <div className="space-y-2">
                            <Label htmlFor="password_confirmation">
                                {isEdit ? 'Confirm Password (leave blank to keep current)' : 'Confirm Password'}
                            </Label>
                            <Input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                disabled={processing}
                                autoComplete="new-password"
                            />
                            <InputError message={errors.password_confirmation} />
                        </div>
                    </div>

                    <DialogFooter className="gap-2">
                        {onCancel && (
                            <DialogClose asChild>
                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() => {
                                        resetAndClearErrors();
                                        onCancel();
                                    }}
                                    disabled={processing}
                                >
                                    Cancel
                                </Button>
                            </DialogClose>
                        )}

                        <Button type="submit" disabled={processing} asChild>
                            <button
                                type="submit"
                                data-test={`${isEdit ? 'update' : 'create'}-user-button`}
                            >
                                {processing ? (
                                    <>
                                        <Loader2 className="h-4 w-4 animate-spin" />
                                        {submitLabel || (isEdit ? 'Updating...' : 'Creating...')}
                                    </>
                                ) : (
                                    <>
                                        <Save className="h-4 w-4" />
                                        {submitLabel || (isEdit ? 'Update User' : 'Create User')}
                                    </>
                                )}
                            </button>
                        </Button>
                    </DialogFooter>
                </>
            )}
        </Form>
    );
}
