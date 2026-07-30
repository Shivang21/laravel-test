<?php

return [
    "name"=> "OrderManagement",
    "title"=> "Module for VaahCMS",
    "slug"=> "ordermanagement",
    "thumbnail"=> "https://img.site/p/300/160",
    "is_dev" => env('MODULE_ORDERMANAGEMENT_ENV')?true:false,
    "excerpt"=> "description",
    "description"=> "description",
    "download_link"=> "",
    "author_name"=> "vaah",
    "author_website"=> "https://vaah.dev",
    "version"=> "0.0.1",
    "is_migratable"=> true,
    "is_sample_data_available"=> false,
    "db_table_prefix"=> "vh_ordermanagement_",
    "providers"=> [
        "\\VaahCms\\Modules\\OrderManagement\\Providers\\OrderManagementServiceProvider"
    ],
    "aside-menu-order"=> null
];
