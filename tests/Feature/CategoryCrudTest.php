<?php

use App\Models\User;
use App\Modules\Category\Models\Category;
use App\Modules\Listing\Models\Listing;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected away from category management', function () {
    $this->get(route('admin.categories.index'))
        ->assertRedirect(route('login'));
});

test('non admin users cannot manage categories', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('admin.categories.index'))
        ->assertForbidden();
});

test('admins can view the category list', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create(['name' => 'Electronics']);

    $this->actingAs($admin)
        ->get(route('admin.categories.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('categories/index')
            ->has('categories', 1)
            ->where('categories.0.name', 'Electronics')
            ->where('categories.0.id', $category->id));
});

test('admins can create a category', function () {
    $admin = User::factory()->admin()->create();
    $parent = Category::factory()->create(['name' => 'Electronics', 'slug' => 'electronics']);

    $this->actingAs($admin)
        ->post(route('admin.categories.store'), [
            'name' => 'Cameras',
            'slug' => '',
            'parent_id' => $parent->id,
            'sort_order' => 4,
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseHas('categories', [
        'name' => 'Cameras',
        'slug' => 'cameras',
        'parent_id' => $parent->id,
        'sort_order' => 4,
        'is_active' => true,
    ]);
});

test('admins can update a category', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create([
        'name' => 'Books',
        'slug' => 'books',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->put(route('admin.categories.update', $category), [
            'name' => 'Books and magazines',
            'slug' => 'books-and-magazines',
            'parent_id' => '',
            'sort_order' => 2,
            'is_active' => '0',
        ])
        ->assertRedirect(route('admin.categories.index'));

    $category->refresh();

    expect($category->name)->toBe('Books and magazines')
        ->and($category->slug)->toBe('books-and-magazines')
        ->and($category->is_active)->toBeFalse()
        ->and($category->parent_id)->toBeNull();
});

test('admins cannot delete a category that still has listings', function () {
    $admin = User::factory()->admin()->create();
    $listing = Listing::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $listing->category_id))
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseHas('categories', [
        'id' => $listing->category_id,
    ]);
});

test('admins can delete an unused category', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseMissing('categories', [
        'id' => $category->id,
    ]);
});

test('category names are required', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->from(route('admin.categories.create'))
        ->post(route('admin.categories.store'), [
            'name' => '',
            'slug' => '',
            'sort_order' => 0,
        ])
        ->assertRedirect(route('admin.categories.create'))
        ->assertSessionHasErrors('name');
});
