<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'BAUER GROUP Accessibility Widget',
    'description' => 'Adds a button with 19 accessibility functions (font size, contrast, read aloud and more) to every page. Loads the hosted widget, settings in the backend.',
    'category' => 'fe',
    'author' => 'BAUER GROUP',
    'author_email' => 'info@ge.bauer-group.com',
    'author_company' => 'BAUER GROUP',
    'state' => 'stable',
    'version' => '3.4.0',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-14.3.99',
            'install' => '13.4.0-14.3.99',
            'php' => '8.2.0-8.5.99',
        ],
    ],
];
