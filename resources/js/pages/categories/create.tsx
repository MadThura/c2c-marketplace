import { Head, Link } from '@inertiajs/react';
import CategoryController from '@/actions/App/Modules/Category/Http/Controllers/CategoryController';
import { CategoryForm, type CategoryParent } from '@/components/category-form';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { create, index } from '@/routes/admin/categories';

export default function CategoryCreate({
    parents,
}: {
    parents: CategoryParent[];
}) {
    return (
        <>
            <Head title="New category" />

            <div className="flex h-full flex-1 flex-col gap-6 p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title="New category"
                        description="Add a top-level category or a subcategory."
                    />
                    <Button variant="outline" asChild>
                        <Link href={index()}>Back</Link>
                    </Button>
                </div>

                <CategoryForm
                    action={CategoryController.store.form()}
                    parents={parents}
                    submitLabel="Create category"
                />
            </div>
        </>
    );
}

CategoryCreate.layout = {
    breadcrumbs: [
        {
            title: 'Categories',
            href: index(),
        },
        {
            title: 'New category',
            href: create(),
        },
    ],
};
