import type { ReactNode } from 'react';
import InputError from '@/components/input-error';
import { Label } from '@/components/ui/label';

type FormFieldProps = {
    id: string;
    label: string;
    error?: string;
    children: ReactNode;
};

export default function FormField({
    id,
    label,
    error,
    children,
}: FormFieldProps) {
    return (
        <div className="grid gap-2">
            <Label htmlFor={id}>{label}</Label>
            {children}
            <InputError message={error} />
        </div>
    );
}
