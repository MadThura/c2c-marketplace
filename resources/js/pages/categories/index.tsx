import { Form, Head, Link } from '@inertiajs/react';
import { useState } from 'react';
import CategoryController from '@/actions/App/Modules/Category/Http/Controllers/CategoryController';
import Heading from '@/components/heading';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { create, edit, index } from '@/routes/admin/categories';

type CategoryRow = {
    id: number;
    name: string;
    slug: string;
    sort_order: number;
    is_active: boolean;
    parent_name: string | null;
    children_count: number;
    listings_count: number;
};

function canDelete(category: CategoryRow): boolean {
    return category.children_count === 0 && category.listings_count === 0;
}

function deleteBlockedReason(category: CategoryRow): string | null {
    if (category.children_count > 0 && category.listings_count > 0) {
        return 'Remove subcategories and listings before deleting.';
    }

    if (category.children_count > 0) {
        return 'Remove subcategories before deleting.';
    }

    if (category.listings_count > 0) {
        return 'Move or remove listings before deleting.';
    }

    return null;
}

function DeleteCategoryButton({ category }: { category: CategoryRow }) {
    const [open, setOpen] = useState(false);
    const blocked = !canDelete(category);

    if (blocked) {
        return (
            <Button
                variant="destructive"
                size="sm"
                disabled
                title={deleteBlockedReason(category) ?? undefined}
            >
                Delete
            </Button>
        );
    }

    return (
        <Dialog open={open} onOpenChange={setOpen}>
            <DialogTrigger asChild>
                <Button variant="destructive" size="sm">
                    Delete
                </Button>
            </DialogTrigger>
            <DialogContent>
                <DialogTitle>Delete {category.name}?</DialogTitle>
                <DialogDescription>
                    This removes the category. This cannot be undone.
                </DialogDescription>
                <DialogFooter>
                    <DialogClose asChild>
                        <Button variant="outline">Cancel</Button>
                    </DialogClose>
                    <Form
                        {...CategoryController.destroy.form(category.id)}
                        onSuccess={() => setOpen(false)}
                    >
                        {({ processing }) => (
                            <Button variant="destructive" disabled={processing}>
                                Delete
                            </Button>
                        )}
                    </Form>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}

function CategoryActions({ category }: { category: CategoryRow }) {
    return (
        <div className="flex items-center gap-2">
            <Button variant="outline" size="sm" asChild>
                <Link href={edit(category.id)}>Edit</Link>
            </Button>
            <DeleteCategoryButton category={category} />
        </div>
    );
}

export default function CategoryIndex({
    categories,
}: {
    categories: CategoryRow[];
}) {
    return (
        <>
            <Head title="Categories" />

            <div className="flex h-full flex-1 flex-col gap-6 p-4">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <Heading
                        title="Categories"
                        description="Create, edit, and remove marketplace categories."
                    />
                    <Button asChild>
                        <Link href={create()}>New category</Link>
                    </Button>
                </div>

                {categories.length === 0 ? (
                    <div className="rounded-xl border border-dashed p-8 text-center">
                        <p className="font-medium">No categories yet</p>
                        <p className="mt-1 text-sm text-muted-foreground">
                            Add a top-level category to start organizing
                            listings.
                        </p>
                    </div>
                ) : (
                    <>
                        <div className="grid gap-3 md:hidden">
                            {categories.map((category) => (
                                <article
                                    key={category.id}
                                    className="rounded-xl border p-4"
                                >
                                    <div className="flex items-start justify-between gap-3">
                                        <div>
                                            <h2 className="font-medium">
                                                {category.name}
                                            </h2>
                                            <p className="text-sm text-muted-foreground">
                                                {category.slug}
                                            </p>
                                        </div>
                                        <Badge
                                            variant={
                                                category.is_active
                                                    ? 'secondary'
                                                    : 'outline'
                                            }
                                        >
                                            {category.is_active
                                                ? 'Active'
                                                : 'Inactive'}
                                        </Badge>
                                    </div>
                                    <dl className="mt-3 grid grid-cols-2 gap-2 text-sm">
                                        <div>
                                            <dt className="text-muted-foreground">
                                                Parent
                                            </dt>
                                            <dd>
                                                {category.parent_name ?? '—'}
                                            </dd>
                                        </div>
                                        <div>
                                            <dt className="text-muted-foreground">
                                                Listings
                                            </dt>
                                            <dd>{category.listings_count}</dd>
                                        </div>
                                    </dl>
                                    {deleteBlockedReason(category) && (
                                        <p className="mt-3 text-sm text-muted-foreground">
                                            {deleteBlockedReason(category)}
                                        </p>
                                    )}
                                    <div className="mt-4">
                                        <CategoryActions category={category} />
                                    </div>
                                </article>
                            ))}
                        </div>

                        <div className="hidden overflow-x-auto rounded-xl border md:block">
                            <table className="w-full text-left text-sm">
                                <thead className="bg-muted/50 text-muted-foreground">
                                    <tr>
                                        <th className="px-4 py-3 font-medium">
                                            Name
                                        </th>
                                        <th className="px-4 py-3 font-medium">
                                            Parent
                                        </th>
                                        <th className="px-4 py-3 font-medium">
                                            Status
                                        </th>
                                        <th className="px-4 py-3 font-medium">
                                            Listings
                                        </th>
                                        <th className="px-4 py-3 font-medium">
                                            Order
                                        </th>
                                        <th className="px-4 py-3 font-medium">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {categories.map((category) => (
                                        <tr
                                            key={category.id}
                                            className="border-t"
                                        >
                                            <td className="px-4 py-3">
                                                <div className="font-medium">
                                                    {category.name}
                                                </div>
                                                <div className="text-muted-foreground">
                                                    {category.slug}
                                                </div>
                                            </td>
                                            <td className="px-4 py-3">
                                                {category.parent_name ?? '—'}
                                            </td>
                                            <td className="px-4 py-3">
                                                <Badge
                                                    variant={
                                                        category.is_active
                                                            ? 'secondary'
                                                            : 'outline'
                                                    }
                                                >
                                                    {category.is_active
                                                        ? 'Active'
                                                        : 'Inactive'}
                                                </Badge>
                                            </td>
                                            <td className="px-4 py-3">
                                                {category.listings_count}
                                            </td>
                                            <td className="px-4 py-3">
                                                {category.sort_order}
                                            </td>
                                            <td className="px-4 py-3">
                                                <CategoryActions
                                                    category={category}
                                                />
                                                {deleteBlockedReason(
                                                    category,
                                                ) && (
                                                    <p className="mt-1 max-w-40 text-xs text-muted-foreground">
                                                        {deleteBlockedReason(
                                                            category,
                                                        )}
                                                    </p>
                                                )}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    </>
                )}
            </div>
        </>
    );
}

CategoryIndex.layout = {
    breadcrumbs: [
        {
            title: 'Categories',
            href: index(),
        },
    ],
};
