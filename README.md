# Лабораторная работа 7. Шаблонизация

**Выполнил:** Raetchi Danila, группа I2402

## Цель работы

Разнести прикладную логику и HTML-представление по отдельным файлам.

## Что сделано

- обработка формы выполняется в `index.php`;
- основные классы размещены в папке `src`;
- PHP-представления лежат в `templates/php`;
- Twig-представления находятся в `templates/twig`;
- данные продолжают сохраняться в `data/notes.json`;
- переключение между вариантами идет через `view=php` и `view=twig`.

## Запуск

PHP-шаблоны:

```text
http://localhost/projects/usm/Raetchi%20Danila/lab7/index.php?view=php
```

Twig:

```text
http://localhost/projects/usm/Raetchi%20Danila/lab7/index.php?view=twig
```

Без XAMPP:

```bash
cd "Raetchi Danila/lab7"
php -S localhost:8000
```

Потом открыть:

```text
http://localhost:8000/index.php?view=php
http://localhost:8000/index.php?view=twig
```

Если каталог `vendor` отсутствует, зависимости можно восстановить командой:

```bash
composer install
```

## Ответы на вопросы

1. PHP-шаблоны работают без дополнительных библиотек, а Twig дает более аккуратный синтаксис и удобное экранирование.
2. Разделение логики и разметки упрощает чтение и поддержку проекта.
3. Наследование Twig позволяет держать общий каркас в `layout.twig` и переиспользовать его на разных страницах.

## Вывод

В работе одно приложение выведено через два типа шаблонов: PHP и Twig.
