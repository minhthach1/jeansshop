<div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="bg-white shadow-sm rounded-lg p-4 md:col-span-1 h-fit">
                <h3 class="font-semibold text-gray-700 mb-2 text-sm">Sản phẩm</h3>
                <ul class="space-y-1">
                    @foreach ($products as $product)
                        <li>
                            <button
                                wire:click="selectProduct({{ $product->id }})"
                                class="w-full text-left px-3 py-2 rounded-md text-sm {{ $selectedProductId === $product->id ? 'bg-blue-600 text-white' : 'hover:bg-gray-100 text-gray-700' }}"
                            >
                                {{ $product->name }}
                            </button>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="md:col-span-3 space-y-4">
                @if ($editingRecipeId !== null)
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <form wire:submit="saveRecipe" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tên công thức</label>
                                <input type="text" wire:model="recipeName" class="mt-1 w-full rounded-md border-gray-300">
                                @error('recipeName') <div class="text-xs text-red-500 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Mô tả</label>
                                <textarea wire:model="recipeDescription" rows="2" class="mt-1 w-full rounded-md border-gray-300"></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Các bước xử lý</label>
                                <div class="space-y-2">
                                    @foreach ($steps as $index => $step)
                                        <div class="flex gap-2 items-start">
                                            <span class="mt-2 text-sm text-gray-400 w-5">{{ $index + 1 }}.</span>
                                            <input type="text" wire:model="steps.{{ $index }}.name" placeholder="Tên bước (VD: giặt enzyme)" class="flex-1 rounded-md border-gray-300 text-sm">
                                            <input type="text" wire:model="steps.{{ $index }}.chemical_or_parameter" placeholder="Hoá chất / thông số" class="flex-1 rounded-md border-gray-300 text-sm">
                                            <input type="text" wire:model="steps.{{ $index }}.duration" placeholder="Thời gian" class="w-32 rounded-md border-gray-300 text-sm">
                                            <button type="button" wire:click="removeStepRow({{ $index }})" class="text-red-500 text-sm px-2 mt-1">&times;</button>
                                        </div>
                                        @error('steps.'.$index.'.name') <div class="text-xs text-red-500">{{ $message }}</div> @enderror
                                    @endforeach
                                </div>
                                <button type="button" wire:click="addStepRow" class="mt-2 text-sm text-blue-600 hover:underline">+ Thêm bước</button>
                            </div>

                            <div class="flex gap-2">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">Lưu công thức</button>
                                <button type="button" wire:click="cancelEdit" class="px-4 py-2 rounded-md text-sm text-gray-600 hover:bg-gray-100">Huỷ</button>
                            </div>
                        </form>
                    </div>
                @else
                    <button wire:click="newRecipe" class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">+ Tạo công thức mới</button>
                @endif

                @foreach ($recipes as $recipe)
                    <div class="bg-white shadow-sm rounded-lg p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="font-semibold text-gray-800">{{ $recipe->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $recipe->description }}</p>
                            </div>
                            <div class="flex gap-3 text-sm">
                                <button wire:click="editRecipe({{ $recipe->id }})" class="text-blue-600 hover:underline">Sửa</button>
                                <button wire:click="deleteRecipe({{ $recipe->id }})" wire:confirm="Xoá công thức này?" class="text-red-500 hover:underline">Xoá</button>
                            </div>
                        </div>
                        <ol class="mt-3 space-y-1 text-sm list-decimal list-inside">
                            @foreach ($recipe->steps as $step)
                                <li>
                                    <span class="font-medium">{{ $step->name }}</span>
                                    @if ($step->chemical_or_parameter) — {{ $step->chemical_or_parameter }} @endif
                                    @if ($step->duration) <span class="text-gray-400">({{ $step->duration }})</span> @endif
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
