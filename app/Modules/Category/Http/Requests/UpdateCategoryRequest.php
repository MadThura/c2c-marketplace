<?php

namespace App\Modules\Category\Http\Requests;

use App\Modules\Category\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $category = $this->route('category');

        return $category instanceof Category
            && ($this->user()?->can('update', $category) ?? false);
    }

    protected function prepareForValidation(): void
    {
        $name = $this->string('name')->toString();
        $slug = $this->string('slug')->toString();

        $this->merge([
            'slug' => Str::slug($slug !== '' ? $slug : $name),
            'is_active' => $this->boolean('is_active'),
            'parent_id' => $this->filled('parent_id') ? $this->integer('parent_id') : null,
            'sort_order' => $this->filled('sort_order') ? $this->integer('sort_order') : 0,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $category = $this->route('category');
        $categoryId = $category instanceof Category ? $category->id : null;

        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', Rule::unique('categories', 'slug')->ignore($categoryId)],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $category = $this->route('category');
            $parentId = $this->input('parent_id');

            if (! $category instanceof Category || $parentId === null) {
                return;
            }

            if ((int) $parentId === $category->id) {
                $validator->errors()->add('parent_id', 'A category cannot be its own parent.');

                return;
            }

            if ($category->children()->exists()) {
                $validator->errors()->add('parent_id', 'A category with subcategories must stay top-level.');

                return;
            }

            $parent = Category::query()->find($parentId);

            if ($parent instanceof Category && $parent->parent_id !== null) {
                $validator->errors()->add('parent_id', 'Choose a top-level category as the parent.');
            }
        });
    }
}
