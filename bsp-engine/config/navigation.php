<?php

/**
 * Navigation tree — analogous to the SAP Easy Access menu / a BSP
 * application's page navigation structure.
 *
 * Each node: ['id', 'title', 'icon', 'page' => <page id> | null, 'children' => [...]]
 * Folders (no 'page') are expandable groups; leaf nodes link to ?page=<page>.
 */

return [
    [
        'id'    => 'home',
        'title' => 'Home',
        'icon'  => '🏠',
        'page'  => 'home',
    ],
    [
        'id'    => 'engine_demo',
        'title' => 'BSP Engine Demo',
        'icon'  => '📁',
        'children' => [
            [
                'id'    => 'demo_messages',
                'title' => 'Message Area',
                'icon'  => '💬',
                'page'  => 'demo-messages',
            ],
            [
                'id'    => 'demo_form',
                'title' => 'Form & OK-Code',
                'icon'  => '📝',
                'page'  => 'demo-form',
            ],
            [
                'id'    => 'demo_session',
                'title' => 'Session Data',
                'icon'  => '🗂',
                'page'  => 'demo-session',
            ],
        ],
    ],
    [
        'id'    => 'mm_learning',
        'title' => 'SAP MM Learning Platform',
        'icon'  => '📁',
        'children' => [
            [
                'id'    => 'tcode_explorer',
                'title' => '🔑 TCode Explorer',
                'icon'  => '🔑',
                'page'  => 'tcode-explorer',
            ],
            [
                'id'    => 'table_explorer',
                'title' => '📊 Table Explorer',
                'icon'  => '📊',
                'page'  => 'table-explorer',
            ],
            [
                'id'    => 'bsp_explorer',
                'title' => '🌐 BSP Explorer',
                'icon'  => '🌐',
                'page'  => 'bsp-explorer',
            ],
            [
                'id'    => 'flow_explorer',
                'title' => '🔄 Flow Explorer',
                'icon'  => '🔄',
                'page'  => 'flow-explorer',
            ],
            [
                'id'    => 'rel_strategy',
                'title' => '✅ Release Strategy Sim',
                'icon'  => '✅',
                'page'  => 'release-strategy',
            ],
            [
                'id'    => 'approval_sim',
                'title' => '📋 Approval Simulator',
                'icon'  => '📋',
                'page'  => 'approval-simulator',
            ],
            [
                'id'    => 'code_playground',
                'title' => '💻 ABAP Code Playground',
                'icon'  => '💻',
                'page'  => 'code-playground',
            ],
            [
                'id'    => 'mm_quiz',
                'title' => '📝 SAP MM Quiz',
                'icon'  => '📝',
                'page'  => 'mm-quiz',
            ],
            [
                'id'    => 'source_code',
                'title' => '💻 Source Code Analysis',
                'icon'  => '💻',
                'page'  => 'source-code-analysis',
            ],
        ],
    ],
    [
        'id'    => 'mm_release_pr',
        'title' => 'Release PR (MM)',
        'icon'  => '📁',
        'children' => [
            [
                'id'    => 'pr_list',
                'title' => 'Purchase Requisition List',
                'icon'  => '📋',
                'page'  => 'pr-list',
            ],
        ],
    ],
    [
        'id'    => 'admin',
        'title' => '🔧 Admin Panel',
        'icon'  => '🔧',
        'page'  => 'admin',
    ],
    [
        'id'    => 'about',
        'title' => 'About this Engine',
        'icon'  => 'ℹ️',
        'page'  => 'about',
    ],
];
