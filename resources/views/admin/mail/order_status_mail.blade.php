<div>
    <div class="text">Здравствуйте {{$userName}}! {{ $text }} - {{ $status }}</div>
    <table>
        <thead>
        <tr>
            <th>Наименование товара</th>
            <th>Количество</th>
            <th>Цена</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($orderItems as $item)

            <tr>
                <td class="border-1">{{ $item->productName}}</td>
                <td>{{ $item->quantity}}</td>
                <td>{{ $item->id }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

