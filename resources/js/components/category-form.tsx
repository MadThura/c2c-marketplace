import { Form } from '@inertiajs/react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

export type CategoryParent = {
    id: number;
    name: string;
};

export type CategoryFormValues = {
    name: string;
    slug: string;
    parent_id: number | null;
    sort_order: number;
    is_active: boolean;
};

type Props = {
    action: {
        action: string;
        method: 'get' | 'post' | 'put' | 'patch' | 'delete';
    };
    parents: CategoryParent[];
    values?: CategoryFormValues;
    submitLabel: string;
};

export function CategoryForm({ action, parents, values, submitLabel }: Props) {
    return (
        <Form {...action} className="max-w-xl space-y-6">
            {({ processing, errors }) => (
                <>
                    <div className="grid gap-2">
                        <Label htmlFor="name">Name</Label>
                        <Input
                            id="name"
                            name="name"
                            defaultValue={values?.name ?? ''}
                            required
                            maxLength={100}
                            placeholder="Phones"
                        />
                        <InputError message={errors.name} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="slug">Slug</Label>
                        <Input
                            id="slug"
                            name="slug"
                            defaultValue={values?.slug ?? ''}
                            maxLength={120}
                            placeholder="phones"
                        />
                        <p className="text-sm text-muted-foreground">
                            Leave blank to generate a slug from the name.
                        </p>
                        <InputError message={errors.slug} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="parent_id">Parent category</Label>
                        <select
                            id="parent_id"
                            name="parent_id"
                            defaultValue={values?.parent_id ?? ''}
                            className="border-input h-9 w-full rounded-md border bg-transparent px-3 text-sm shadow-xs outline-none"
                        >
                            <option value="">Top-level category</option>
                            {parents.map((parent) => (
                                <option key={parent.id} value={parent.id}>
                                    {parent.name}
                                </option>
                            ))}
                        </select>
                        <InputError message={errors.parent_id} />
                    </div>

                    <div className="grid gap-2">
                        <Label htmlFor="sort_order">Sort order</Label>
                        <Input
                            id="sort_order"
                            name="sort_order"
                            type="number"
                            min={0}
                            defaultValue={values?.sort_order ?? 0}
                            required
                        />
                        <InputError message={errors.sort_order} />
                    </div>

                    <label className="flex items-center gap-2 text-sm">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            defaultChecked={values?.is_active ?? true}
                            className="size-4 rounded border"
                        />
                        Active and available for listings
                    </label>
                    <InputError message={errors.is_active} />

                    <Button disabled={processing}>{submitLabel}</Button>
                </>
            )}
        </Form>
    );
}
