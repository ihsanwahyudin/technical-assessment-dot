@csrf
<x-field name="name" label="Category name">
    <input id="name" name="name" type="text" maxlength="100" value="{{ old('name', $category->name) }}" required
           @error('name') aria-invalid="true" aria-describedby="name-note" @enderror>
</x-field>
