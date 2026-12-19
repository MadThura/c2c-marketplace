import { Head, Link } from '@inertiajs/react';
import CategoryController from '@/actions/App/Modules/Category/Http/Controllers/CategoryController';
import { CategoryForm, type CategoryParent } from '@/components/category-form';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import { index } from '@/routes/admin/categories';

type EditableCategory = {
    id: number;
    name: string;
    slug: string;
    parent_id: number | null;
    sort_order: number;
    is_active: boolean;
    children_count: number;
    listings_count: number;
};

export default function CategoryEdit({
    category,
    parents,
}: {
    category: EditableCategory;
    parents: CategoryParent[];
}) {
    return (
        <>
            <Head title={`Edit ${category.name}`} />

            <div className="flex h-full flex-1 flex-col gap-6 p-4">
                <div className="flex items-start justify-between gap-4">
                    <Heading
                        title={`Edit ${category.name}`}
                        description={`${category.listings_count} listings and ${category.children_count} subcategories use this category.`}
                    />
                    <Button variant="outline" asChild>
                        <Link href={index()}>Back</Link>
                    </Button>
                </div>

                <CategoryForm
                    action={CategoryController.update.form(category.id)}
                    parents={parents}
                    values={category}
                    submitLabel="Save changes"
                />
            </div>
        </>
    );
}

CategoryEdit.layout = {
    breadcrumbs: [
        {
            title: 'Categories',
            href: index(),
        },
        {
            title: 'Edit category',
            href: index(),
        },
    ],
};
