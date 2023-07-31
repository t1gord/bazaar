## Категории

**Маршрут запроса**

`POST:/api/getCategories`

**Структура запроса:**

```ts
interface Request {
    query: Query
    pick?: Pick
    additional?: Additional
}
```

***query:***

| Property |   Type   | Description  |
|----------|:--------:|--------------|
| `id`     | `number` | id категории |

***pick:***

Если свойства нет, то его не будет в ответе, если свойство есть и его значение `true` - оно будет в ответе. (если
свойство может принимать и другие значения, это будет указано дополнительно.)

| Property           |          Type          | Description                                                                                                                 |
|--------------------|:----------------------:|-----------------------------------------------------------------------------------------------------------------------------|
| `products?`        |       `boolean`        | товары категории, **необязательный**                                                                                        |
| `images?`          |       `boolean`        | картинки категории, **необязательный**                                                                                      |
| `productsCount?`   |       `boolean`        | количество товаров в категории, **необязательный**                                                                          |
| `title?`           |       `boolean`        | Название категории, **необязательный**                                                                                      |
| `description?`     |       `boolean`        | Описание категории, **необязательный**                                                                                      |
| `code?`            |       `boolean`        | код категории для url, **необязательный**                                                                                   |
| `filters?`         |       `boolean`        | фильтры категории, **необязательный**                                                                                       |
| `seo_title?`       |       `boolean`        | SEO title, **необязательный**                                                                                               |
| `seo_description?` |       `boolean`        | SEO meta description, **необязательный**                                                                                    |
| `seo_keywords?`    |       `boolean`        | SEO meta keywords, **необязательный**                                                                                       |
| `paginate?`        |        `number`        | Пагинация. Значение - количество элементов на странице, **необязательный**                                                  |
| `page?`            |        `number`        | Пагинация. Значение - номер страницы пагинации, **необязательный**                                                          |
| `categories?`      | `boolean` / `object[]` | `true` - все дочерние категории, со всеми полями, `{"pick":}` - дочерние категории с выборочными полями. **необязательный** |

***pick:{products:}***

То же самое, что и [здесь](#товары)

***additional:***

| Property      |   Type    | Description                                                                                                                                                                             |
|---------------|:---------:|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| `invertPick?` | `boolean` | Изменение поведения опции Request.pick. Если true, то по-умолчанию все поля не будут включены в ответ. Если false, то по-умолчанию все поля будут включены в ответ , **необязательный** |
| `limit?`      | `boolean` | Ограничение количества элементов в ответе, **необязательный**                                                                                                                           |
| `page?`       | `boolean` | Страница пагинации для сдвига первого элемента при лимите, **необязательный**                                                                                                           |

```JSON
{
    "query": {
        "id": "14"
    },
    "pick": {
        "id": true,
        "title": true,
        "code": true,
        "categories": true,
        "products": true
    },
    "additional": {
        "invertPick": true,
        "limit": 50,
        "page": 2
    }
}
```

## Товары

**Маршрут запроса**

`POST:/api/getProducts`

**Структура запроса:**

```ts
interface Request {
    query: Query
    pick?: Pick
    additional?: Additional
}
```

***query:***

| Property |       Type        | Description                               |
|----------|:-----------------:|-------------------------------------------|
| `id`     | `number`/ `array` | id товара/ массив с id товаров {1,2,3...} |

***pick:***

Если свойства нет, то его не будет в ответе, если свойство есть и его значение `true` - оно будет в ответе. (если
свойство может принимать и другие значения, это будет указано дополнительно.)

| Property           |   Type    | Description                                                             |
|--------------------|:---------:|-------------------------------------------------------------------------|
| `images?`          | `boolean` | картинки товара, **необязательный**                                     |
| `title?`           | `boolean` | Название товара, **необязательный**                                     |
| `description?`     | `boolean` | Описание товара, **необязательный**                                     |
| `code?`            | `boolean` | код товара для url, **необязательный**                                  |
| `seo_title?`       | `boolean` | SEO title, **необязательный**                                           |
| `seo_description?` | `boolean` | SEO meta description, **необязательный**                                |
| `seo_keywords?`    | `boolean` | SEO meta keywords, **необязательный**                                   |
| `inStock?`         | `boolean` | в наличии или нет, **необязательный**                                   |
| `isFavorite?`      | `boolean` | в избранном или нет, **необязательный**                                 |
| `cartCount?`       | `boolean` | количество в корзине, **необязательный**                                |
| `props?`           | `boolean` | свойства `{"имя":"значение"}`, **необязательный**                       |
| `deliveryInfo?`    | `boolean` | информация о доставке, **необязательный**                               |
| `colorCount?`      | `boolean` | количество цветов, **необязательный**                                   |
| `basePrice?`       | `boolean` | базовая цена, **необязательный**                                        |
| `discountPrice?`   | `boolean` | цена со скидкой, **необязательный**                                     |
| `valueType?`       | `boolean` | валюта, **необязательный**                                              |
| `prices?`          | `boolean` | дополнительные цены с условием `{"условие":"цена"}`, **необязательный** |

## SEO фильтры

### Получить seo-фильтры конкретной категории

`POST:/api/getSeoFilters`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property      |   Type   | Description  |
|---------------|:--------:|--------------|
| `category_id` | `number` | id категории |

### Получить данные и товары конкретного seo-фильтра (как категория)

`POST:/api/getSeoFilter`

**Структура запроса:**

```ts
interface Request {
    query: Query
    additional?: Additional
}
```

***query:***

| Property       |   Type   | Description                      |
|----------------|:--------:|----------------------------------|
| `seo_url`      | `string` | псевдоним seo-фильтра для url    |
| `category_id?` | `number` | id категории, **необязательный** |

***additional:***

| Property |   Type    | Description                                                                   |
|----------|:---------:|-------------------------------------------------------------------------------|
| `limit?` | `boolean` | Ограничение количества элементов в ответе, **необязательный**                 |
| `page?`  | `boolean` | Страница пагинации для сдвига первого элемента при лимите, **необязательный** |

### Получить seo-фильтры по-типу для вывода в меню

`POST:/api/getMenuFilters`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property      |   Type   | Description                                                |
|---------------|:--------:|------------------------------------------------------------|
| `filter_type` | `number` | id свойства товара, используемого в качестве типа фильтров |

## MeiliSearch

<p>Установка Scout <a href="https://laravel.su/docs/8.x/scout#installation">https://laravel.su/docs/8.x/scout#installation</a></p>
<p>Установка MeiliSearch <a href="https://laravel.su/docs/8.x/scout#meilisearch">https://laravel.su/docs/8.x/scout#meilisearch</a></p>

<p>После установки MeiliSearch выполнить в консоли 2 команды:</p>

- `php artisan scout:sync-index-settings` - применить настройки индексации
- `php artisan scout:import "App\Models\Product"` - добавить в индекс уже имеющиеся экземпляры модели

Чтобы заработал драйвер MeiliSearch, необходимо предварительно скачать его последнюю
версию https://github.com/meilisearch/meilisearch/releases и затем запустить его на локальной машине или на сервере.

### Ожидаемый запрос с фронта:

```JSON
{
    "query": {
        "q": "Текст запроса",
        "additional": {
            "limit": 10,
            "page": 2
        },
        "exact_match": "Название поля, в котором должно быть точное совпадение с запросом"
    }
}
```

- `q` - Текст запроса
- `paginate?` - количество элементов на странице, указывать если нужна пагинация
- `page?` - номер страницы пагинации
- `exact_match?` - Название поля, в котором должно быть точное совпадение с запросом. Может принимать значения:
    - `name` - Название
    - `description` - Описание
    - `base_price` - Цена

## Пользователь

### Получить товары в Избранном

`POST:/api/user/favoriteProducts`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property  |   Type   | Description     |
|-----------|:--------:|-----------------|
| `user_id` | `number` | id пользователя |

### Добавить товар в Избранное

`POST:/api/user/setFavoriteProduct`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property     |   Type   | Description     |
|--------------|:--------:|-----------------|
| `user_id`    | `number` | id пользователя |
| `product_id` | `number` | id товара       |

### Удалить товар из Избранного

`POST:/api/user/unsetFavoriteProduct`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property     |   Type   | Description     |
|--------------|:--------:|-----------------|
| `user_id`    | `number` | id пользователя |
| `product_id` | `number` | id товара       |

## Корзина

### Получить товары в корзине

`POST:/api/cart`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property   |   Type   | Description                    |
|------------|:--------:|--------------------------------|
| `user_id`  | `number` | id пользователя                |
| `cart_id?` | `number` | id корзины, **необязательный** |

### Добавить товар в корзину

`PUT:/api/cart`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property     |   Type   | Description                    |
|--------------|:--------:|--------------------------------|
| `user_id`    | `number` | id пользователя                |
| `cart_id?`   | `number` | id корзины, **необязательный** |
| `product_id` | `number` | id товара                      |
| `quantity`   | `number` | количество добавляемого товара |

### Изменить количество товара в корзине

`PATCH:/api/cart`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property     |   Type   | Description                    |
|--------------|:--------:|--------------------------------|
| `user_id`    | `number` | id пользователя                |
| `cart_id?`   | `number` | id корзины, **необязательный** |
| `product_id` | `number` | id товара                      |
| `quantity`   | `number` | количество добавляемого товара |

### Удалить товар из корзины

`POST:/api/deleteCart`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property     |   Type   | Description     |
|--------------|:--------:|-----------------|
| `user_id`    | `number` | id пользователя |
| `cart_id`    | `number` | id корзины      |
| `product_id` | `number` | id товара       |

## Заказ

### Получить заказ

`POST:/api/order`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description |
|----------|:--------:|-------------|
| `id`     | `number` | id заказа   |

### Положить товары из корзины в заказ

`PUT:/api/order`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property              |   Type   | Description                             |
|-----------------------|:--------:|-----------------------------------------|
| `cart_id`             | `number` | id корзины                              |
| `user_id`             | `number` | id пользователя                         |
| `payment_method_id?`  | `number` | id способа оплаты, **необязательный**   |
| `delivery_method_id?` | `number` | id способа доставки, **необязательный** |

### Обновить данные заказа

`PATCH:/api/order`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property              |   Type   | Description                             |
|-----------------------|:--------:|-----------------------------------------|
| `cart_id`             | `number` | id корзины                              |
| `status_id`           | `number` | id статуса заказа                       |
| `payment_method_id?`  | `number` | id способа оплаты, **необязательный**   |
| `delivery_method_id?` | `number` | id способа доставки, **необязательный** |
