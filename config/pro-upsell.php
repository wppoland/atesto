<?php
/**
 * PRO upsell content, generated from the plogins.com registry by
 * scripts/gen-pro-upsell.mjs. The admin upsell renders this; curate the
 * feature list to fit this plugin's settings screen (do not invent features).
 *
 * @package atesto-pro
 */

defined('ABSPATH') || exit;

return [
    'name'       => 'Atesto Pro',
    'url'        => 'https://plogins.com/atesto-pro/pricing/',
    'sellable'   => true,
    'price_from' => 19,
    'currency'   => 'EUR',
    'lead'       => [
        'en' => 'The features below ship in the current PRO release.',
        'pl' => 'Poniższe funkcje są dostępne w bieżącym wydaniu PRO.',
    ],
    'features'   => [
        [
            'en' => ['title' => 'Recent-review popups', 'desc' => 'Recent, approved product reviews in the same rotation as the recent-sale popups, worded as a rating ("Sophie rated Harbor Leather Wallet ★★★★★"), never as a purchase.'],
            'pl' => ['title' => 'Powiadomienia o opiniach', 'desc' => 'Niedawne, zatwierdzone opinie o produktach w tej samej rotacji co powiadomienia o sprzedaży, opisane jako ocena ("Sophie oceniła Harbor Leather Wallet ★★★★★"), nigdy jako zakup.'],
        ],
        [
            'en' => ['title' => 'Privacy-safe', 'desc' => 'Only a reviewer\'s first name and the product name are ever shown, never the review text or email.'],
            'pl' => ['title' => 'Bezpieczne dla prywatności', 'desc' => 'Pokazywane jest tylko imię recenzenta i nazwa produktu, nigdy treść opinii ani e-mail.'],
        ],
        [
            'en' => ['title' => 'Minimum-rating filter', 'desc' => 'Only show reviews of N stars or more. While WooCommerce star ratings are on, a review without stars never passes.'],
            'pl' => ['title' => 'Filtr minimalnej oceny', 'desc' => 'Pokazuj tylko opinie o N gwiazdkach lub więcej. Gdy oceny gwiazdkowe WooCommerce są włączone, opinia bez gwiazdek nie przechodzi progu.'],
        ],
        [
            'en' => ['title' => 'Review window', 'desc' => 'A configurable maximum review count and maximum review age.'],
            'pl' => ['title' => 'Okno opinii', 'desc' => 'Konfigurowalna maksymalna liczba opinii i maksymalny wiek opinii.'],
        ],
        [
            'en' => ['title' => 'Cached feed, real data', 'desc' => 'A transient avoids extra queries on every page load; built entirely on real WooCommerce review data.'],
            'pl' => ['title' => 'Pamięć podręczna, prawdziwe dane', 'desc' => 'Pamięć podręczna pozwala uniknąć dodatkowych zapytań przy każdym wczytaniu strony; lista powstaje wyłącznie z prawdziwych opinii WooCommerce.'],
        ],
    ],
];
