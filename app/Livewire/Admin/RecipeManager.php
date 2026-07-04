<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use App\Models\Recipe;
use Livewire\Component;

class RecipeManager extends Component
{
    public ?int $selectedProductId = null;

    public ?int $editingRecipeId = null;

    public string $recipeName = '';

    public string $recipeDescription = '';

    /** @var array<int, array{name: string, chemical_or_parameter: string, duration: string}> */
    public array $steps = [];

    public function mount(): void
    {
        $this->selectedProductId = Product::query()->orderBy('name')->value('id');
    }

    public function selectProduct(int $productId): void
    {
        $this->selectedProductId = $productId;
        $this->cancelEdit();
    }

    public function newRecipe(): void
    {
        $this->editingRecipeId = 0;
        $this->recipeName = '';
        $this->recipeDescription = '';
        $this->steps = [['name' => '', 'chemical_or_parameter' => '', 'duration' => '']];
    }

    public function editRecipe(int $recipeId): void
    {
        $recipe = Recipe::with('steps')->findOrFail($recipeId);

        $this->editingRecipeId = $recipe->id;
        $this->recipeName = $recipe->name;
        $this->recipeDescription = (string) $recipe->description;
        $this->steps = $recipe->steps->map(fn ($step) => [
            'name' => $step->name,
            'chemical_or_parameter' => (string) $step->chemical_or_parameter,
            'duration' => (string) $step->duration,
        ])->all();

        if (empty($this->steps)) {
            $this->steps = [['name' => '', 'chemical_or_parameter' => '', 'duration' => '']];
        }
    }

    public function cancelEdit(): void
    {
        $this->editingRecipeId = null;
    }

    public function addStepRow(): void
    {
        $this->steps[] = ['name' => '', 'chemical_or_parameter' => '', 'duration' => ''];
    }

    public function removeStepRow(int $index): void
    {
        unset($this->steps[$index]);
        $this->steps = array_values($this->steps);
    }

    public function saveRecipe(): void
    {
        $this->validate([
            'recipeName' => 'required|string|max:255',
            'recipeDescription' => 'nullable|string',
            'steps.*.name' => 'required|string|max:255',
            'steps.*.chemical_or_parameter' => 'nullable|string|max:255',
            'steps.*.duration' => 'nullable|string|max:100',
        ]);

        $recipe = $this->editingRecipeId
            ? Recipe::findOrFail($this->editingRecipeId)
            : new Recipe(['product_id' => $this->selectedProductId]);

        $recipe->name = $this->recipeName;
        $recipe->description = $this->recipeDescription;
        $recipe->product_id = $this->selectedProductId;
        $recipe->save();

        $recipe->steps()->delete();

        foreach (array_values($this->steps) as $index => $step) {
            $recipe->steps()->create([
                'step_order' => $index + 1,
                'name' => $step['name'],
                'chemical_or_parameter' => $step['chemical_or_parameter'],
                'duration' => $step['duration'],
            ]);
        }

        $this->cancelEdit();
    }

    public function deleteRecipe(int $recipeId): void
    {
        Recipe::findOrFail($recipeId)->delete();
        $this->cancelEdit();
    }

    public function render()
    {
        return view('livewire.admin.recipe-manager', [
            'products' => Product::orderBy('name')->get(),
            'recipes' => $this->selectedProductId
                ? Recipe::with('steps')->where('product_id', $this->selectedProductId)->get()
                : collect(),
        ]);
    }
}
