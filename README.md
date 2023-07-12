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
| Property               |    Type    | Description                                                                                                                       |
| ---------------------- | :--------: | --------------------------------------------------------------------------------------------------------------------------------- |
| `id`                   |  `string`  | id категории                                                                                                                         |

***pick:***
| Property               |    Type    | Description                                                                                                                       |
| ---------------------- | :--------: | --------------------------------------------------------------------------------------------------------------------------------- |
| `products`             |  `string`  | кодовое представление товара для использования в ссылках                                                                          |
| `images`               |  `string`  | артикль товара                                                                                                                    |
| `categories`                |  `string`  | название товара                                                                                                                   |


## MeiliSearch

<p>Установка Scout <a href="https://laravel.su/docs/8.x/scout#installation">https://laravel.su/docs/8.x/scout#installation</a></p>
<p>Установка MeiliSearch <a href="https://laravel.su/docs/8.x/scout#meilisearch">https://laravel.su/docs/8.x/scout#meilisearch</a></p>

<p>После установки MeiliSearch выполнить в консоли 2 команды:</p>

- `php artisan scout:sync-index-settings` - применить настройки индексации
- `php artisan scout:import "App\Models\Product"` - добавить в индекс уже имеющиеся экземпляры модели

Чтобы заработал драйвер MeiliSearch, необходимо предварительно скачать его последнюю версию https://github.com/meilisearch/meilisearch/releases и затем запустить его на локальной машине или на сервере.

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
