## Каталог ##

### Категории

#### 1. Получить категорию #### 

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

| Property   |   Type   | Description                                                                  |
|------------|:--------:|------------------------------------------------------------------------------|
| `id`       | `number` | id категории                                                                 |
| `chainUrl` | `string` | url категории. `!` Если в query есть `id`, он имеет приоритет над `chainUrl` |

***pick:***

Если свойства нет, то его не будет в ответе, если свойство есть и его значение `true` - оно будет в ответе. (если
свойство может принимать и другие значения, это будет указано дополнительно.)

| Property          |          Type           | Description                                                                                                                       |
|-------------------|:-----------------------:|-----------------------------------------------------------------------------------------------------------------------------------|
| `id?`             |        `boolean`        | id категории, **необязательный**                                                                                                  |
| `products?`       | `boolean`  / `object[]` | `true/false` - товары категории, `{object}` - поля товаров (показать/скрыть выборочно), **необязательный**                        |
| `images?`         |        `boolean`        | картинки категории, **необязательный**                                                                                            |
| `productsCount?`  |        `boolean`        | количество товаров в категории, **необязательный**                                                                                |
| `title?`          |        `boolean`        | Название категории, **необязательный**                                                                                            |
| `description?`    |        `boolean`        | Описание категории, **необязательный**                                                                                            |
| `code?`           |        `boolean`        | код категории для url, **необязательный**                                                                                         |
| `filters?`        |        `boolean`        | фильтры категории, **необязательный**                                                                                             |
| `seoTitle?`       |        `boolean`        | SEO title, **необязательный**                                                                                                     |
| `seoDescription?` |        `boolean`        | SEO meta description, **необязательный**                                                                                          |
| `seoKeywords?`    |        `boolean`        | SEO meta keywords, **необязательный**                                                                                             |
| `categories?`     | `boolean` / `object[]`  | `true/false` - все дочерние категории, со всеми полями, `{"pick":}` - дочерние категории с выборочными полями. **необязательный** |
| `seoFilters?`     |        `boolean`        | SEO фильтры категории, **необязательный**                                                                                         |
| `parentId?`       |        `boolean`        | id родительской категории, **необязательный**                                                                                     |
| `menuIcon?`       |        `boolean`        | иконка для показа в меню, **необязательный**                                                                                      |
| `breadcrumbs?`    |        `boolean`        | хлебные крошки, **необязательный**                                                                                                |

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

#### 2. Список категорий для показа в меню ####

**Маршрут запроса**

`POST:/api/allCategories`

**Тело запроса:**

```JSON
{
    "query": {
        "menu": true
    },
    "pick": {
    }
}
```

***query:***

| Property |   Type    | Description                                                                                                                 |
|----------|:---------:|-----------------------------------------------------------------------------------------------------------------------------|
| `menu?`  | `boolean` | если `true`, в ответе добавятся seo-фильтры типа "Как категория меню" (напр. Новинки, Хиты, Распродажа), **необязательный** |

#### 3. Подкатегории текущей категории ####

**Маршрут запроса**

`POST:/api/subCategories`

**Структура запроса:**

```ts
interface Request {
    query: Query
    additional?: Additional
}
```

***query:***

| Property    |   Type   | Description                                                                                           |
|-------------|:--------:|-------------------------------------------------------------------------------------------------------|
| `id`        | `number` | id категории, для которой нужно получить подкатегории                                                 |
| `chainUrl?` | `array`  | url страницы категории, **необязательный**. Если в query есть `id`, он имеет приоритет над `chainUrl` |

***additional:***

| Property |   Type    | Description                                                                   |
|----------|:---------:|-------------------------------------------------------------------------------|
| `limit?` | `boolean` | Ограничение количества элементов в ответе, **необязательный**                 |
| `page?`  | `boolean` | Страница пагинации для сдвига первого элемента при лимите, **необязательный** |

### Товары

#### 1. Один товар ####

**Маршрут запроса**

`POST:/api/getProduct`

**Структура запроса:**

```ts
interface Request {
    query: Query
    pick?: Pick
    additional?: Additional
}
```

***query:***

| Property   |   Type   | Description                                                               |
|------------|:--------:|---------------------------------------------------------------------------|
| `id`       | `number` | id товара                                                                 |
| `chainUrl` | `array`  | url товара. `!` Если в query есть `id`, он имеет приоритет над `chainUrl` |

***pick:***

Если свойства нет, то его не будет в ответе, если свойство есть и его значение `true` - оно будет в ответе. (если
свойство может принимать и другие значения, это будет указано дополнительно.)

| Property          |   Type    | Description                                                             |
|-------------------|:---------:|-------------------------------------------------------------------------|
| `id?`             | `boolean` | id товара, **необязательный**                                           |
| `code?`           | `boolean` | код товара для url, **необязательный**                                  |
| `images?`         | `boolean` | картинки товара, **необязательный**                                     |
| `title?`          | `boolean` | Название товара, **необязательный**                                     |
| `description?`    | `boolean` | Описание товара, **необязательный**                                     |
| `code?`           | `boolean` | код товара для url, **необязательный**                                  |
| `category?`       | `boolean` | категория товара, **необязательный**                                    |
| `seoTitle?`       | `boolean` | SEO title, **необязательный**                                           |
| `seoDescription?` | `boolean` | SEO meta description, **необязательный**                                |
| `seoKeywords?`    | `boolean` | SEO meta keywords, **необязательный**                                   |
| `isNew?`          | `boolean` | является ли товар новинкой, **необязательный**                          |
| `isHit?`          | `boolean` | является ли товар хитом продаж, **необязательный**                      |
| `isFavorite?`     | `boolean` | в избранном или нет, **необязательный**                                 |
| `cartCount?`      | `boolean` | количество в корзине, **необязательный**                                |
| `props?`          | `boolean` | свойства товара `{"имя":"значение"}`, **необязательный**                |
| `deliveryInfo?`   | `boolean` | информация о доставке, **необязательный**                               |
| `color?`          | `boolean` | свойство товара Цвет, **необязательный**                                |
| `colors?`         | `boolean` | другие цвета этого продукта, **необязательный**                         |
| `colorCount?`     | `boolean` | количеств цветов этого продукта, **необязательный**                     |
| `basePrice?`      | `boolean` | базовая цена, **необязательный**                                        |
| `optPrice?`       | `boolean` | оптовая цена, **необязательный**                                        |
| `salePrice?`      | `boolean` | цена распродажи, **необязательный**                                     |
| `currency?`       | `boolean` | валюта, **необязательный**                                              |
| `prices?`         | `boolean` | дополнительные цены с условием `{"условие":"цена"}`, **необязательный** |
| `breadcrumbs?`    | `boolean` | хлебные крошки, **необязательный**                                      |
| `measure?`        | `boolean` | единица измерения, **необязательный**                                   |
| `article?`        | `boolean` | артикул товара, **необязательный**                                      |
| `url?`            | `boolean` | url товара, **необязательный**                                          |

***additional:***

| Property      |   Type    | Description                                                                                                                                                                             |
|---------------|:---------:|-----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| `invertPick?` | `boolean` | Изменение поведения опции Request.pick. Если true, то по-умолчанию все поля не будут включены в ответ. Если false, то по-умолчанию все поля будут включены в ответ , **необязательный** |
| `limit?`      | `boolean` | Ограничение количества элементов в ответе, когда в `query.id` массив id товаров  **необязательный**                                                                                     |
| `page?`       | `boolean` | Страница пагинации для сдвига первого элемента, когда есть `additional.limit`, **необязательный**                                                                                       |
| `userId?`     | `boolean` | id пользователя, для определения находится ли товар в Корзине и в Избранном, **необязательный**                                                                                         |

#### 2. Получить количество товара в корзине ####

**Маршрут запроса**

`POST:/api/getProductsCartCount`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `id`     | `number` | id товара       |
| `userId` | `array`  | id пользователя |

#### 3. Несколько товаров по списку id ####

**Маршрут запроса**

`POST:/api/getProductsList`

**Структура запроса:**

```ts
interface Request {
    query: Query
    pick?: Pick
    additional?: Additional
}
```

***query:***

| Property |  Type   | Description                       |
|----------|:-------:|-----------------------------------|
| `listId` | `array` | массив с перечислением id товаров |

### Фильтр товаров

**Фильтр товаров действует для следующих запросов:**

`POST:/api/getCategories`

`POST:/api/getSeoFilter`

`POST:/api/user/getFavorite`

`POST:/api/search`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property         |    Type    | Description                                                                          |
|------------------|:----------:|--------------------------------------------------------------------------------------|
| `productsFilter` | `object{}` | объект с настройками фильтра: `{"radio?":{},"checkbox?":{},"range?":{},switch?":{}}` |

***Пример запроса:***

```JSON
{
    "query": {
        ...
        "productsFilter": {
            "radio": {
                "type": "дюпон"
            },
            "checkbox": {
                "Цвет": [
                    "синий",
                    "красный",
                    "черный"
                ],
                "Страна": [
                    "Турция"
                ]
            },
            "range": {
                "basePrice": [
                    1000,
                    4000
                ]
            },
            "switch": {
                "salePrices": false
            }
        }
    }
}
```

### Сортировка товаров

**Сортировка товаров работает для следующих запросов:**

`POST:/api/getCategories`

`POST:/api/getSeoFilter`

`POST:/api/user/getFavorite`

`POST:/api/search`

**Структура запроса:**

```ts
interface Request {
    additional: Additional
}
```

***additional:***

| Property  |   Type   | Description                                                                                                              |
|-----------|:--------:|--------------------------------------------------------------------------------------------------------------------------|
| `orderBy` | `string` | `cheap` - сначала дешевые, `expensive` - сначала дорогие, `new` - сначала новинки, `popular` - сначала популярные (хиты) |

### SEO фильтры

#### 1. Получить seo-фильтры конкретной категории ####

`POST:/api/getSeoFilters`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property     |   Type   | Description  |
|--------------|:--------:|--------------|
| `categoryId` | `number` | id категории |

#### 2. Получить данные и товары конкретного seo-фильтра (как категория) ####

`POST:/api/getSeoFilter`

**Структура запроса:**

```ts
interface Request {
    query: Query
    additional?: Additional
}
```

***query:***

| Property          |    Type    | Description                                                                                              |
|-------------------|:----------:|----------------------------------------------------------------------------------------------------------|
| `seoFilter?`      |  `string`  | псевдоним seo-фильтра для url, **необязательный**                                                        |
| `url?`            |  `string`  | url страницы seo-фильтр, **необязательный**                                                              |
| `categoryId?`     |  `number`  | id категории, **необязательный**                                                                         |
| `productsFilter?` | `object{}` | объект с настройками фильтра: `{"radio?":{},"checkbox?":{},"range?":{},switch?":{}}`, **необязательный** |

***additional:***

| Property |   Type    | Description                                                                   |
|----------|:---------:|-------------------------------------------------------------------------------|
| `limit?` | `boolean` | Ограничение количества элементов в ответе, **необязательный**                 |
| `page?`  | `boolean` | Страница пагинации для сдвига первого элемента при лимите, **необязательный** |

***Варианты запросов:***

1. SEO-фильтр как категория

```JSON
{
    "query": {
        "seoFilter": "sale"
    },
    "additional": {
        "limit": 10
    }
}
```

2. SEO-фильтр как подкатегория

```JSON
{
    "query": {
        "seoFilter": "red",
        "categoryId": 1
    },
    "additional": {
        "limit": 10
    }
}
```

3. SEO-фильтр по его url

```JSON
{
    "query": {
        "url": "some_url/some_url/some_url"
    },
    "additional": {
        "limit": 10
    }
}
```

#### 3. Получить seo-фильтры по-типу для вывода в меню ####

`POST:/api/getMenuFilters`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property     |   Type   | Description                                                |
|--------------|:--------:|------------------------------------------------------------|
| `filterType` | `number` | id свойства товара, используемого в качестве типа фильтров |

### Регистрация и Авторизация

#### 1. Аутентификация по jwt ####

`POST:/api/authenticate`

**Структура запроса:**

```ts
interface Request {
    jwt: Jwt
}
```

***query:***

| Property  |   Type   | Description         |
|-----------|:--------:|---------------------|
| `primary` | `string` | `primary` токен jwt |

#### 2. Авторизация на сайте ####

`POST:/api/auth`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property     |    Type    | Description                                                                         |
|--------------|:----------:|-------------------------------------------------------------------------------------|
| `login`      |  `string`  | телефон или email                                                                   |
| `password`   |  `string`  | пароль                                                                              |
| `cookieCart` | `object[]` | массив с товарами из cookies типа: `[{"id":1, "qnt": 10}, {"id":2, "qnt": 5}, ...]` |

#### 3. Регистрация ####

`POST:/api/reg`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property  |   Type   | Description                      |
|-----------|:--------:|----------------------------------|
| `phone`   | `number` | номер телефона - 11 цифр без `+` |
| `smsCode` | `string` | код из SMS                       |

#### 4. Запрос на восстановление пароля ####

`POST:/api/restorePass`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description                        |
|----------|:--------:|------------------------------------|
| `login`  | `string` | логин пользователя - телефон/email |

### Пользователь

#### 1. Получить товары в Избранном ####

`POST:/api/user/getFavorite`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |

#### 2. Добавить товар в Избранное ####

`POST:/api/user/addFavorite`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property    |   Type   | Description     |
|-------------|:--------:|-----------------|
| `userId`    | `number` | id пользователя |
| `productId` | `number` | id товара       |

#### 3. Удалить товар из Избранного ####

`POST:/api/user/deleteFavorite`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property    |   Type   | Description     |
|-------------|:--------:|-----------------|
| `userId`    | `number` | id пользователя |
| `productId` | `number` | id товара       |

#### 4. Импортировать товары из cookies в Избранное ####

`POST:/api/user/importFavorite`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property         |   Type   | Description                                        |
|------------------|:--------:|----------------------------------------------------|
| `userId`         | `number` | id пользователя                                    |
| `cookieFavorite` | `array`  | массив с id избранных товаров вида: `[1, 100, 50]` |

#### 5. Получить подписки ####

`POST:/api/user/getSubscriptions`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |

#### 6. Управление подписками ####

`POST:/api/user/setSubscriptions`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property        |   Type   | Description                                |
|-----------------|:--------:|--------------------------------------------|
| `userId`        | `number` | id пользователя                            |
| `subscriptions` | `array`  | массив с id активных подписок пользователя |

#### 7. Получить товары в корзине ####

`POST:/api/user/getCart`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property  |   Type   | Description                    |
|-----------|:--------:|--------------------------------|
| `userId`  | `number` | id пользователя                |
| `cartId?` | `number` | id корзины, **необязательный** |

#### 8. Добавить товар в корзину ####

`POST:/api/user/addCart`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property    |   Type   | Description                    |
|-------------|:--------:|--------------------------------|
| `userId`    | `number` | id пользователя                |
| `cartId?`   | `number` | id корзины, **необязательный** |
| `productId` | `number` | id товара                      |
| `quantity`  | `number` | количество добавляемого товара |

#### 9. Изменить количество товара в корзине / удалить товар из корзины ####

`POST:/api/user/changeCart`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property    |   Type   | Description                                                                       |
|-------------|:--------:|-----------------------------------------------------------------------------------|
| `userId`    | `number` | id пользователя                                                                   |
| `cartId?`   | `number` | id корзины, **необязательный**                                                    |
| `productId` | `number` | id товара                                                                         |
| `quantity`  | `number` | количество добавляемого товара. При `quantity` = 0, товар будет удален из корзины |

#### 10. Очистить корзину ####

`POST:/api/user/clearCart`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property  |   Type   | Description                    |
|-----------|:--------:|--------------------------------|
| `userId`  | `number` | id пользователя                |
| `cartId?` | `number` | id корзины, **необязательный** |

#### 11. Получить список заказов ####

`POST:/api/user/getOrders`

**Структура запроса:**

```ts
interface Request {
    query: Query,
    additional?: Additional
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |

***additional:***

| Property         |    Type    | Description                             |
|------------------|:----------:|-----------------------------------------|
| `filter`         | `object[]` | поля для настройки фильтрации заказов   |
| `filter.year?`   |  `string`  | год создания заказа, **необязательный** |
| `filter.status?` |  `number`  | id статуса заказа, **необязательный**   |

#### 12. Получить заказ ####

`POST:/api/user/getOrder`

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

#### 13. Создать заказ (перенести товары из корзины в заказ) ####

`POST:/api/user/addOrder`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property                      |    Type    | Description                                                                                   |
|-------------------------------|:----------:|-----------------------------------------------------------------------------------------------|
| `cartId`                      |  `number`  | id корзины                                                                                    |
| `userId`                      |  `number`  | id пользователя                                                                               |
| `paymentId`                   |  `number`  | id способа оплаты                                                                             |
| `deliveryMethodId?`           |  `number`  | id способа получения, сохраненный у пользователя, **необязательный при наличии deliveryData** |
| `deliveryData?`               | `object[]` | поля для создания нового способа получения, **необязательный при наличии deliveryMethodId**   |
| `deliveryData.deliveryId`     |  `number`  | id способа доставки                                                                           |
| `deliveryData.userName`       |  `string`  | ФИО получателя                                                                                |
| `deliveryData.userPhone`      |  `string`  | телефон получателя                                                                            |
| `deliveryData.userEmail`      |  `string`  | email получателя                                                                              |
| `deliveryData.city`           |  `string`  | город получения                                                                               |
| `deliveryData.street`         |  `string`  | улица для адреса получения или полный адрес получения, если это пункт CDEK                    |
| `deliveryData.type`           |  `string`  | тип пользователя: `private` или `business`                                                    |
| `deliveryData.pickupPointId?` |  `string`  | id пункта выдачи CDEK, **обязательный когда в deliveryData.deliveryId передан id CDEK**       |
| `deliveryData.postalCode`     |  `string`  | почтовый индекс адреса получения                                                              |

#### 14. Обновить данные заказа ####

`POST:/api/user/updateOrder`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property      |   Type   | Description                                                         |
|---------------|:--------:|---------------------------------------------------------------------|
| `cartId`      | `number` | id корзины                                                          |
| `statusId`    | `number` | id статуса заказа                                                   |
| `paymentId?`  | `number` | id способа оплаты, **необязательный**                               |
| `deliveryId?` | `number` | id способа доставки, сохраненный у пользователя, **необязательный** |

#### 15. Получить данные пользователя ####

`POST:/api/user`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |

#### 16. Изменить данные пользователя ####

`POST:/api/updateUser`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property        |    Type    | Description                                                                             |
|-----------------|:----------:|-----------------------------------------------------------------------------------------|
| `userId`        |  `number`  | id пользователя                                                                         |
| `data`          | `object[]` | поля с данными пользователя, которые нужно изменить                                     |
| `data.name?`    |  `string`  | Имя пользователя, **необязательный**                                                    |
| `data.phone?`   |  `number`  | Номер телефона пользователя - 11 цифр без `+`, **необязательный**                       |
| `data.email?`   |  `string`  | E-mail пользователя в формате адреса электронной почты `xxx@xxx.xx`, **необязательный** |
| `data.type?`    |  `string`  | тип пользователя: `private` или `business`, **необязательный**                          |
| `deleteAvatar?` | `boolean`  | `true` - если нужно удалить аватар без добавления нового, **необязательный**            |

#### 17. Удалить пользователя (soft delete) ####

`POST:/api/deleteUser`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |

#### 18. Изменить аватар ####

`POST:/api/user/changeAvatar`

**Структура запроса:**

```ts
interface Request {
    query: Query
}

interface File {
    avatar: Img
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |

#### 19. Сменить пароль ####

`POST:/api/user/changePass`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property                |   Type   | Description                                |
|-------------------------|:--------:|--------------------------------------------|
| `userId`                | `number` | id пользователя                            |
| `password`              | `string` | новый пароль                               |
| `password_confirmation` | `string` | повторение нового пароля для подтверждения |

#### 20. Способы получения ####

`POST:/api/user/getDeliveries`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |

#### 21. Способ получения детально ####

`POST:/api/user/getDelivery`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description          |
|----------|:--------:|----------------------|
| `userId` | `number` | id пользователя      |
| `id`     | `number` | id способа получения |

#### 22. Добавить способ получения ####

`POST:/api/user/addDelivery`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property                     |    Type    | Description                                                         |
|------------------------------|:----------:|---------------------------------------------------------------------|
| `userId`                     |  `number`  | id пользователя                                                     |
| `deliveryData`               | `object[]` | поля с данными нового способа получения                             |
| `deliveryData.deliveryId`    |  `number`  | id способа доставки                                                 |
| `deliveryData.userName`      |  `string`  | ФИО получателя                                                      |
| `deliveryData.userPhone`     |  `string`  | телефон получателя                                                  |
| `deliveryData.userEmail`     |  `string`  | email получателя                                                    |
| `deliveryData.city`          |  `string`  | город адреса получения                                              |
| `deliveryData.street`        |  `string`  | улица адреса получения                                              |
| `deliveryData.house`         |  `string`  | номер дома адреса получения                                         |
| `deliveryData.flat`          |  `string`  | номер квартиры адреса получения                                     |
| `deliveryData.type`          |  `string`  | тип получателя - `private` или `business`                           |
| `deliveryData.pickupPointId` |  `string`  | id пункта выдачи, обязательно при выборе CDEK, как способа доставки |
| `deliveryData.postalCode`    |  `string`  | почтовый индекс, обязательно при выборе Почты, как способа доставки |

#### 23. Изменить способ получения ####

`POST:/api/user/updateDelivery`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property                      |    Type    | Description                                                                             |
|-------------------------------|:----------:|-----------------------------------------------------------------------------------------|
| `userId`                      |  `number`  | id пользователя                                                                         |
| `deliveryData`                | `object[]` | поля с данными нового способа получения                                                 |
| `deliveryData.deliveryId?`    |  `number`  | id способа доставки, **необязательный**                                                 |
| `deliveryData.userName?`      |  `string`  | ФИО получателя, **необязательный**                                                      |
| `deliveryData.userPhone?`     |  `string`  | телефон получателя, **необязательный**                                                  |
| `deliveryData.userEmail?`     |  `string`  | email получателя, **необязательный**                                                    |
| `deliveryData.city?`          |  `string`  | город адреса получения, **необязательный**                                              |
| `deliveryData.street?`        |  `string`  | улица адреса получения, **необязательный**                                              |
| `deliveryData.house?`         |  `string`  | номер дома адреса получения, **необязательный**                                         |
| `deliveryData.flat?`          |  `string`  | номер квартиры адреса получения, **необязательный**                                     |
| `deliveryData.type?`          |  `string`  | тип получателя - `private` или `business`, **необязательный**                           |
| `deliveryData.pickupPointId?` |  `string`  | id пункта выдачи, обязательно при выборе CDEK, как способа доставки, **необязательный** |
| `deliveryData.postalCode?`    |  `string`  | почтовый индекс, обязательно при выборе Почты, как способа доставки, **необязательный** |

#### 24. Удалить способ получения ####

`POST:/api/user/deleteDelivery`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description          |
|----------|:--------:|----------------------|
| `userId` | `number` | id пользователя      |
| `id`     | `number` | id способа получения |

#### 25. Уведомления пользователя ####

`POST:/api/user/getNotifications`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |

#### 26. Отметить уведомление прочитанным ####

`POST:/api/user/readNotification`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |
| `id`     | `number` | id уведомления  |

#### 27. Отметить уведомление как не прочитанное ####

`POST:/api/user/unreadNotification`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description     |
|----------|:--------:|-----------------|
| `userId` | `number` | id пользователя |
| `id`     | `number` | id уведомления  |

### Заказ для неавторизованного пользователя

`POST:/api/newUserOrder`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property                      |    Type    | Description                                                                             |
|-------------------------------|:----------:|-----------------------------------------------------------------------------------------|
| `user`                        | `object[]` | поля с данными для создания пользователя                                                |
| `user.name`                   |  `string`  | ФИО пользователя                                                                        |
| `user.phone`                  |  `number`  | Номер телефона пользователя - 11 цифр без `+`                                           |
| `user.email`                  |  `string`  | E-mail пользователя в формате адреса электронной почты `xxx@xxx.xx`                     |
| `user.type`                   |  `string`  | тип пользователя: `private` или `business`                                              |
| `user.inn?`                   |  `string`  | ИНН организации, **обязателен если `user.type` = `business`**                           |
| `cookieCart`                  | `object[]` | массив с товарами из cookies типа: `[{"id":1, "qnt": 10}, {"id":2, "qnt": 5}, ...]`     |
| `cookieFavorite`              |  `array`   | массив с id избранных товаров вида: `[1, 100, 50]`                                      |
| `paymentId`                   |  `number`  | id способа оплаты                                                                       |
| `deliveryData`                | `object[]` | поля для создания нового способа получения                                              |
| `deliveryData.deliveryId`     |  `number`  | id способа доставки                                                                     |
| `deliveryData.userName`       |  `string`  | ФИО получателя                                                                          |
| `deliveryData.userPhone`      |  `string`  | телефон получателя                                                                      |
| `deliveryData.userEmail`      |  `string`  | email получателя                                                                        |
| `deliveryData.city`           |  `string`  | город получения                                                                         |
| `deliveryData.street`         |  `string`  | улица для адреса получения или полный адрес получения, если это пункт CDEK              |
| `deliveryData.type`           |  `string`  | тип пользователя: `private` или `business`                                              |
| `deliveryData.pickupPointId?` |  `string`  | id пункта выдачи CDEK, **обязательный когда в deliveryData.deliveryId передан id CDEK** |
| `deliveryData.postalCode`     |  `string`  | почтовый индекс адреса получения                                                        |

### CDEK

#### 1. Регионы (области, края, республики) ####

`POST:/api/cdek/getRegions`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property       |   Type   | Description                               |
|----------------|:--------:|-------------------------------------------|
| `countryCode?` | `string` | буквенный код страны,  **необязательный** |

#### 2. Города ####

`POST:/api/cdek/getCities`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property      |   Type   | Description                                                                                                |
|---------------|:--------:|------------------------------------------------------------------------------------------------------------|
| `regionCode?` | `number` | цифровой код региона, имеет приоритет над `cityName`, в ответе список городов региона,  **необязательный** |
| `cityName?`   | `string` | название города - получить данные конкретного города,  **необязательный**                                  |

#### 3. Пункты выдачи ####

`POST:/api/cdek/getPvzs`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property      |   Type   | Description                                                                              |
|---------------|:--------:|------------------------------------------------------------------------------------------|
| `cityCodes?`  | `array`  | массив с цифровыми кодами городов, имеет приоритет над `postalCode`,  **необязательный** |
| `postalCode?` | `number` | почтовый индекс города,  **необязательный**                                              |

#### 4. Получить минимальную стоимость доставки из одного города в другой ####

`POST:/api/cdek/calculate`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property       |   Type   | Description                     |
|----------------|:--------:|---------------------------------|
| `fromCityCode` | `number` | цифровой код города отправителя |
| `toCityCode?`  | `number` | цифровой код города получателя  |

#### 5. Получить данные о заказе (статус) ####

`POST:/api/cdek/getStatus`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description       |
|----------|:--------:|-------------------|
| `uuid`   | `number` | номер заказа CDEK |

#### 6. Страны ####

`GET:/api/cdek/getCountries`

### Города

**маршрут запроса**

`POST:/api/getCities`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type    | Description                                                                                      |
|----------|:---------:|--------------------------------------------------------------------------------------------------|
| `id?`    | `number`  | id города, **необязательный**                                                                    |
| `all?`   | `boolean` | `true` - получить список всех городов, `id` и `code` имеют больший приоритет, **необязательный** |
| `code?`  | `string`  | код для url, будет использован, `id` имеет больший приоритет, **необязательный**                 |

### Контент

#### 1. Промо блок на главной и в меню ####

`POST:/api/getPromoblock`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description                                                                    |
|----------|:--------:|--------------------------------------------------------------------------------|
| `type`   | `string` | Тип промо-блока. Принимает 2 значения: `main` - для главной, `menu` - для меню |

Промо блок имеет следующий тип:

```ts
interface PromoSlide {
    image: string
    imageMobile: string
    link: string | null
    title: string
    tag: string | null
}

interface PromoBlock {
    title: string
    sliders: PromoSlider[]
}
```

| Property               |    Type    | Description                                   |
|------------------------|:----------:|-----------------------------------------------|
| `title`                |  `string`  | Название промо блока                          |
| `sliders`              | `object[]` | Массив слайдеров промо блока                  |
| `slider[].image`       |  `string`  | Ссылка на изображение слайда                  |
| `slider[].imageMobile` |  `string`  | Ссылка на мобильную версию изображения слайда |
| `slider[].header`      |  `string`  | Заголовок слайда                              |
| `slider[].link`        |  `string`  | Ссылка для кнопки слайда                      |
| `slider[].tag`         |  `string`  | Текст бейджика слайда                         |

#### 2. Условия оплаты ####

Получить контент для страницы Условия оплаты (список условий)

`GET:/api/getPaymentTerms`

#### 3. Условия возврата ####

Получить контент для страницы Условия возврата

`GET:/api/getConditionReturns`

#### 4. Реквизиты ####

Получить реквизиты компании

`GET:/api/getRequisite`

#### 5. Статичные страницы ####

Получить контент для статичных страниц

`POST:/api/getStaticPage`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description                                                                      |
|----------|:--------:|----------------------------------------------------------------------------------|
| `id?`    | `number` | id страницы, **необязательный**                                                  |
| `code?`  | `string` | код страницы для url типа slug, `id` имеет больший приоритет, **необязательный** |

#### 6. Статичные контентные блоки ####

Получить контент для статичных блоков

`POST:/api/getStaticBlock`

**Структура запроса:**

```ts
interface Request {
    query: Query
}
```

***query:***

| Property |   Type   | Description                                                           |
|----------|:--------:|-----------------------------------------------------------------------|
| `id?`    | `number` | id блока, **необязательный**                                          |
| `code?`  | `string` | код блока типа slug, `id` имеет больший приоритет, **необязательный** |

### Списки данных

#### 1. Статусы заказа ####

`GET:/api/getOrderStatuses`

#### 2. Виды доставок ####

`GET:/api/getDeliveries`

#### 3. Виды оплаты ####

`GET:/api/getPayments`

### Поиск

#### MeiliSearch ####

<p>Установка Scout <a href="https://laravel.su/docs/8.x/scout#installation">https://laravel.su/docs/8.x/scout#installation</a></p>
<p>Установка MeiliSearch <a href="https://laravel.su/docs/8.x/scout#meilisearch">https://laravel.su/docs/8.x/scout#meilisearch</a></p>

<p>После установки MeiliSearch выполнить в консоли 2 команды:</p>

- `php artisan scout:sync-index-settings` - применить настройки индексации
- `php artisan scout:import "App\Models\Product"` - добавить в индекс уже имеющиеся экземпляры модели

Чтобы заработал драйвер MeiliSearch, необходимо предварительно скачать его последнюю
версию https://github.com/meilisearch/meilisearch/releases и затем запустить его на локальной машине или на сервере.

#### Ожидаемый запрос с фронта: ####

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
