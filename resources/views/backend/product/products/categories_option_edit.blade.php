@foreach ($categories as $p_category)
    <option value="{{ $p_category->id }}">{{ $p_category->getTranslation('name') }}</option>
    @foreach ($p_category->childrenCategories as $childCategory)
        @include('backend.product.products.child_category_edit', ['child_category' => $childCategory])
    @endforeach
@endforeach
