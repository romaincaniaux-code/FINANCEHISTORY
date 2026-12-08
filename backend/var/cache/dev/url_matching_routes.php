<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/api/analyses/monthly' => [[['_route' => 'api_analyses_monthly', '_controller' => 'App\\Controller\\AnalyseController::mensuelle'], null, ['GET' => 0], null, false, false, null]],
        '/api/register' => [[['_route' => 'api_register', '_controller' => 'App\\Controller\\AuthController::register'], null, ['POST' => 0], null, false, false, null]],
        '/api/budgets' => [
            [['_route' => 'api_budgets_liste', '_controller' => 'App\\Controller\\BudgetController::liste'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_budgets_creer', '_controller' => 'App\\Controller\\BudgetController::creer'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/categories' => [
            [['_route' => 'api_categories_liste', '_controller' => 'App\\Controller\\CategorieController::liste'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_categories_creer', '_controller' => 'App\\Controller\\CategorieController::creer'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/login' => [[['_route' => 'api_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, ['POST' => 0], null, false, false, null]],
        '/api/transactions' => [
            [['_route' => 'api_transactions_liste', '_controller' => 'App\\Controller\\TransactionController::liste'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'api_transactions_creer', '_controller' => 'App\\Controller\\TransactionController::creer'], null, ['POST' => 0], null, false, false, null],
        ],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/api/transactions/([^/]++)(?'
                    .'|(*:71)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        71 => [
            [['_route' => 'api_transactions_modifier', '_controller' => 'App\\Controller\\TransactionController::modifier'], ['id'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'api_transactions_supprimer', '_controller' => 'App\\Controller\\TransactionController::supprimer'], ['id'], ['DELETE' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
