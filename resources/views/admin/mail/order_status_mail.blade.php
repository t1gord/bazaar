<div>
    <div class="text">Здравствуйте {{$userName}}! {{ $text }} -  {{ $status }}</div>
    <table>
        <thead>
        <tr>
            <th>Наименование товара</th>
            <th>Количество</th>
            <th>Цена(за единицу)</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($products as $product)

            <tr>
                <td>{{ $product['name'] }}</td>
                <td>{{ $product['quantity'] }}</td>
                <td>{{ $product['product_price'] }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

