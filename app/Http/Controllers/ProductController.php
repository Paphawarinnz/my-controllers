<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;

class ProductController extends SearchableController
{
    // เพิ่ม const array CATEGORIES ที่มีข้อมูลหมวดหมู่
    const array CATEGORIES = [
        ['code' => 'CT001', 'name' => 'PHP'],
        ['code' => 'CT002', 'name' => 'Javascript'],
        ['code' => 'CT003', 'name' => 'Typescript'],
        ['code' => 'CT004', 'name' => 'Python'],
    ];

     const array ITEMS = [
        [
            'code' => 'PD001',
            'name' => 'PHP & Javascript',
            'categories' => ['CT001', 'CT002'],
            'price' => 350.00,
        ],
        [
            'code' => 'PD002',
            'name' => 'Javscript inaction',
            'categories' => ['CT002'],
            'price' => 250.75,
        ],
        [
            'code' => 'PD003',
            'name' => 'Indroduction to PHP',
            'categories' => ['CT001'],
            'price' => 300.00,
        ],
        [
            'code' => 'PD004',
            'name' => 'Javascript vs Typescript',
            'categories' => ['CT002', 'CT003'],
            'price' => 125.00,
        ],
        [
            'code' => 'PD005',
            'name' => 'SPA with PHP and Angular',
            'categories' => ['CT001', 'CT003'],
            'price' => 450.50,
        ],
        [
            'code' => 'PD006',
            'name' => 'Typescript in Python',
            'categories' => ['CT003', 'CT004'],
            'price' => 560.00,
        ],
        [
            'code' => 'PD007',
            'name' => 'Python 101',
            'categories' => ['CT004'],
            'price' => 450.00,
        ],
        [
            'code' => 'PD008',
            'name' => 'Javascript in Python',
            'categories' => ['CT002', 'CT004'],
            'price' => 535.00,
        ],
        [
            'code' => 'PD009',
            'name' => 'Advance Python',
            'categories' => ['CT004'],
            'price' => 1200.00,
        ],
        [
            'code' => 'PD010',
            'name' => 'SPA with Python and Typescript',
            'categories' => ['CT003', 'CT004'],
            'price' => 365.00,
        ],
    ];

    private string $title = 'Products';

    // เพิ่มเมธอด findCategory() สำหรับค้นหาข้อมูลหมวดหมู่
    function findCategory(string $code): ?array
    {
        foreach (self::CATEGORIES as $category) {
            if ($category['code'] === $code) {
                return $category;
            }
        }
        return null;
    }

    // เพิ่มเมธอด prepareCategory() สำหรับเตรียมข้อมูลสินค้าให้มีรายละเอียดหมวดหมู่
    function prepareCategory(array $items): array
    {
        foreach ($items as $key => $item) {
            $categories = [];

            foreach ($item['categories'] as $catCode) {
                $categories[] = $this->findCategory($catCode);
            }

            $items[$key]['categories'] = $categories;
        }

        return $items;
    }

    function list(ServerRequestInterface $request): View
    {
        $criteria = $this->prepareCriteria($request->getQueryParams());
        $products = $this->search($criteria);
        // เพิ่มบรรทัดนี้เพื่อเตรียมข้อมูลหมวดหมู่ก่อนส่งไป View
        $products = $this->prepareCategory($products);

        return view('products.list', [
            'title' => "{$this->title}: List",
            'criteria' => $criteria,
            'products' => $products,
        ]);
    }
}