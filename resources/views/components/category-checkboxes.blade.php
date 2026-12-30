@props(['categories', 'selected'])
<fieldset {{ $attributes->class('field') }} @if ($errors->has('categories') || $errors->has('categories.*')) aria-describedby="categories-note" @endif>
    <legend>Categories</legend>
    <div class="choices">
        @foreach ($categories as $category)
            <label class="check">
                {{-- Loose comparison: old input holds strings, the database gives integers. --}}
                <input type="checkbox" name="categories[]" value="{{ $category->id }}" @checked(in_array($category->id, $selected))>
                {{ $category->name }}
            </label>
        @endforeach
    </div>
    @if ($errors->has('categories') || $errors->has('categories.*'))
        <p class="field-error" id="categories-note">{{ $errors->first('categories') ?: $errors->first('categories.*') }}</p>
    @else
        <p class="field-hint">Select one or more.</p>
    @endif
</fieldset>
