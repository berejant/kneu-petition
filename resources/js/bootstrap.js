import jQuery from './jquery';

/**
 * З Bootstrap потрібен лише collapse (кнопка меню на мобільних),
 * тому не підключаємо весь бандл.
 */
import 'bootstrap/js/dist/collapse.js';

/**
 * Додаємо CSRF-токен до кожного AJAX-запиту, щоб Laravel міг його перевірити.
 * Лише до власного домену: із заголовками jQuery 4 завантажує сторонні скрипти
 * (Google Charts) через XHR замість <script>, і їх блокує CORS.
 */
let tokenElement = document.head.querySelector('meta[name="csrf-token"]');

if (tokenElement) {
    jQuery.ajaxPrefilter((options, originalOptions, jqXHR) => {
        if (!options.crossDomain) {
            jqXHR.setRequestHeader('X-CSRF-TOKEN', tokenElement.content);
        }
    });
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}
