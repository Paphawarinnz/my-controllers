@extends('layouts.main', [
'title' => $title,
])

@section('content')
<div id="app-cmp-main-content">
    <form action="{{ route('products.list') }}" method="get" class="app-cmp-search-form">
        <div class="app-cmp-form-detail">
            <label for="app-inp-search-term">Search</label>
            <input id="app-inp-search-term" type="text" name="term" value="{{ $criteria['term'] }}" />

            <label for="app-inp-search-min-price">Min Price</label>
            <input id="app-inp-search-min-price" type="number" name="minPrice" value="{{ $criteria['minPrice'] }}" />

            <label for="app-inp-search-max-price">Max Price</label>
            <input id="app-inp-search-max-price" type="number" name="maxPrice" value="{{ $criteria['maxPrice'] }}" />
        </div>

        <div class="app-cmp-form-actions">
            <button type="submit">Search</button>
            <a href="{{ route('products.list') }}">
                <button type="button">X</button>
            </a>
        </div>
    </form>

    <main>
        <table class="app-cmp-data-list">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Categories</th>
                    <th>Price</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $product)
                <tr>
                    <td>{{ $product['code'] }}</td>
                    <td>{{ $product['name'] }}</td>
                    <td>
                        <div class="app-cl-category-name-link">
                            @foreach ($product['categories'] as $productCategory)
                            <a href="{{ route('categories.view', ['code' => $productCategory['code']]) }}">
                                {{ $productCategory['name'] }}
                            </a>
                            @endforeach
                        </div>
                    </td>
                    <td class="app-cl-number">
                        {{ number_format($product['price'], 2) }}

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </main>
</div>
@endsection