## Категории

`POST:/api/getCategories`

**Структура запроса:**

```ts
interface Request {
    query: Query
    pick?: Pick
}
```

***query:***
| Property | Type | Description |
| ---------------------- | :--------: | --------------------------------------------------------------------------------------------------------------------------------- |
| `id`                   |  `number`  | id категории |

***pick:***

Если свойства нет, то его не будет в ответе, если свойство есть и его значение `true` - оно будет в ответе. (если
свойство может принимать и другие значения, это будет указано дополнительно.)

| Property           |          Type          | Description                                                                                                    |
|--------------------|:----------------------:|----------------------------------------------------------------------------------------------------------------|
| `products?`        |       `boolean`        | товары категории                                                                                               |
| `images?`          |       `boolean`        | картинки категории                                                                                             |
| `categories?`      | `boolean` / `object[]` | `true` - все дочерние категории, со всеми полями, `{"pick":}` - дочерние категории только с указанными полями. |
| `productsCount?`   |       `boolean`        | количество товаров в категории                                                                                 |
| `title?`           |       `boolean`        | Название категории                                                                                             |
| `description?`     |       `boolean`        | Описание категории                                                                                             |
| `code?`            |       `boolean`        | код категории для url                                                                                          |
| `filters?`         |       `boolean`        | фильтры категории                                                                                              |
| `seo_title?`       |       `boolean`        | SEO title                                                                                                      |
| `seo_title?`       |       `boolean`        | SEO <title>                                                                                                    |
| `seo_description?` |       `boolean`        | SEO <meta description>                                                                                         |
| `seo_keywords?`    |       `boolean`        | SEO <meta keywords>                                                                                            |
| `paginate?`        |        `number`        | Пагинация. Значение - количество элементов на странице                                                         |
| `page?`            |        `number`        | Пагинация. Значение - номер страницы пагинации                                                                 |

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
        "paginate": 10,
        "page": 2,
        "exact_match": "Название поля, в котором должно быть точное совпадение с запросом"
    }
}
```

- `q` - [обязат] Текст запроса
- `paginate?` - количество элементов на странице, указывать если нужна пагинация
- `page?` - номер страницы пагинации
- `exact_match?` - Название поля, в котором должно быть точное совпадение с запросом. Может принимать значения:
    - `name` - Название
    - `description` - Описание
    - `base_price` - Цена
