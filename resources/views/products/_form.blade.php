@csrf
<div class="form-grid">
    <x-field name="name" label="Product name" class="wide">
        <input id="name" name="name" type="text" maxlength="150" value="{{ old('name', $product->name) }}" required
               @error('name') aria-invalid="true" aria-describedby="name-note" @enderror>
    </x-field>
    <x-field name="sku" label="SKU" class="wide" hint="Letters, numbers, and hyphens. Example: ELC-010">
        <input id="sku" name="sku" type="text" maxlength="30" value="{{ old('sku', $product->sku) }}" autocapitalize="characters" required
               aria-describedby="sku-note" @error('sku') aria-invalid="true" @enderror>
    </x-field>
    <x-field name="price" label="Price (Rp)">
        <input id="price" name="price" type="number" min="0" step="1" value="{{ old('price', $product->price) }}" required
               @error('price') aria-invalid="true" aria-describedby="price-note" @enderror>
    </x-field>
    <x-field name="stock" label="Stock">
        <input id="stock" name="stock" type="number" min="0" step="1" value="{{ old('stock', $product->stock) }}" required
               @error('stock') aria-invalid="true" aria-describedby="stock-note" @enderror>
    </x-field>
    <x-category-checkboxes class="wide" :categories="$categories"
        :selected="session()->hasOldInput() ? (array) old('categories') : $product->categories->modelKeys()"/>
    <x-field name="description" label="Description" class="wide" optional>
        <textarea id="description" name="description" rows="4" maxlength="2000"
                  @error('description') aria-invalid="true" aria-describedby="description-note" @enderror>{{ old('description', $product->description) }}</textarea>
    </x-field>
    <h2 class="wide">Specification</h2>
    <x-field name="brand" label="Brand" class="wide" optional>
        <input id="brand" name="brand" type="text" maxlength="100" value="{{ old('brand', $product->specification->brand) }}"
               @error('brand') aria-invalid="true" aria-describedby="brand-note" @enderror>
    </x-field>
    <x-field name="weight_grams" label="Weight (grams)" optional>
        <input id="weight_grams" name="weight_grams" type="number" min="1" step="1" value="{{ old('weight_grams', $product->specification->weight_grams) }}"
               @error('weight_grams') aria-invalid="true" aria-describedby="weight_grams-note" @enderror>
    </x-field>
    <x-field name="warranty_months" label="Warranty (months)" optional>
        <input id="warranty_months" name="warranty_months" type="number" min="0" step="1" value="{{ old('warranty_months', $product->specification->warranty_months) }}"
               @error('warranty_months') aria-invalid="true" aria-describedby="warranty_months-note" @enderror>
    </x-field>
    <div class="field wide">
        {{-- An unchecked checkbox is not submitted, so the hidden input sends 0. --}}
        <input type="hidden" name="is_active" value="0">
        <label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))> Active product</label>
    </div>
</div>
