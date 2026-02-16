<?php

use App\Models\Category;

if (!function_exists('categoryMenu')) {

    function categoryMenu()
    {
        $mainCategories = Category::whereNull('parent_id')->get();

        $menu = [];

        foreach ($mainCategories as $main) {

            $children = Category::whereRaw(
                "FIND_IN_SET(?, parent_id)",
                [$main->id]
            )->get();

            $menu[] = [
                'id'       => $main->id,
                'name'     => $main->name,
                'slug'     => $main->slug,
                'children' => $children
            ];
        }

        return $menu;
    }
}
