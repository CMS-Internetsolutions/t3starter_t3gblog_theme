<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 't3starter t3gblog theme',
    'description' => 'Description',
    'category' => 'templates',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-13.4.99',
            'fluid_styled_content' => '13.4.0-13.4.99',
            'rte_ckeditor' => '13.4.0-13.4.99',
        ],
        'conflicts' => [
        ],
    ],
    'autoload' => [
        'psr-4' => [
            'Ccompany\\T3starterT3gblogTheme\\' => 'Classes',
        ],
    ],
    'state' => 'stable',
    'uploadfolder' => 0,
    'createDirs' => '',
    'clearCacheOnLoad' => 1,
    'author' => 'Ede',
    'author_email' => 'ed@ede.de',
    'author_company' => 'ccompany',
    'version' => '1.0.0',
];
