<?php

$sidebar = [
  [
    "name" => "Dashboard",
    "route" => "admin.dashboard",
    "dropdown" => false
  ],
  [
    "name" => "Products",
    "route" => "",
    "dropdown" => true,
    "children" => [
      [
        "name" => "Products",
        "route" => "admin.products"
      ],
      [
        "name" => "Add Product",
        "route" => "admin.products-add"
      ]
    ]
  ]
];