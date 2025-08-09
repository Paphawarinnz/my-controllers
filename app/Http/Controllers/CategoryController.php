<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Psr\Http\Message\ServerRequestInterface;

class CategoryController extends SearchableController
{
    // กำหนดข้อมูลหมวดหมู่ (Categories)
    const array ITEMS = [
        ['code' => 'CT001', 'name' => 'PHP'],
        ['code' => 'CT002', 'name' => 'Javascript'],
        ['code' => 'CT003', 'name' => 'Typescript'],
        ['code' => 'CT004', 'name' => 'Python'],
    ];

    // เพิ่มข้อมูลสินค้า (Products) เข้ามาใน Controller
    const array PRODUCTS = [
        ['code' => 'PD001', 'name' => 'PHP & Javascript', 'categories' => ['CT001', 'CT002'], 'price' => 350.00],
        ['code' => 'PD002', 'name' => 'Javscript inaction', 'categories' => ['CT002'], 'price' => 250.75],
        ['code' => 'PD003', 'name' => 'Indroduction to PHP', 'categories' => ['CT001'], 'price' => 300.00],
        ['code' => 'PD004', 'name' => 'Javascript vs Typescript', 'categories' => ['CT002', 'CT003'], 'price' => 125.00],
        ['code' => 'PD005', 'name' => 'SPA with PHP and Angular', 'categories' => ['CT001', 'CT003'], 'price' => 450.50],
        ['code' => 'PD006', 'name' => 'Typescript in Python', 'categories' => ['CT003', 'CT004'], 'price' => 560.00],
        ['code' => 'PD007', 'name' => 'Python 101', 'categories' => ['CT004'], 'price' => 450.00],
        ['code' => 'PD008', 'name' => 'Javascript in Python', 'categories' => ['CT002', 'CT004'], 'price' => 535.00],
        ['code' => 'PD009', 'name' => 'Advance Python', 'categories' => ['CT004'], 'price' => 1200.00],
        ['code' => 'PD010', 'name' => 'SPA with Python and Typescript', 'categories' => ['CT003', 'CT004'], 'price' => 365.00],
    ];

    function prepareCategory(array $items): array
    {
        foreach ($items as $key => $item) {
            $categories = [];

            foreach ($item['categories'] as $catCode) {
                $categories[] = $this->find($catCode);
            }

            $items[$key]['categories'] = $categories;
        }

        return $items;
    }

    private string $title = 'Categories';

    function list(ServerRequestInterface $request): View
    {
        $criteria = $this->prepareCriteria($request->getQueryParams());
        $categories = $this->search($criteria);

        return view('categories.list', [
            'title' => "{$this->title}: List",
            'criteria' => $criteria,
            'categories' => $categories,
        ]);
    }
    
    /**
     * เพิ่มเมธอด view() สำหรับแสดงรายละเอียดของหมวดหมู่และสินค้าที่เกี่ยวข้อง
     *
     * @param string $code
     * @param ServerRequestInterface $request
     * @return View
     */
    function view(string $code, ServerRequestInterface $request): View
    {
        $category = $this->find($code);
        if ($category === null) {
            abort(404);
        }

        // กรองสินค้าที่อยู่ในหมวดหมู่
        $products = array_filter(self::PRODUCTS, function ($product) use ($code) {
            return in_array($code, $product['categories']);
        });

        // ใช้ฟังก์ชันค้นหาของ SearchableController เพื่อกรองสินค้าเพิ่มเติม
        $criteria = $this->prepareCriteria($request->getQueryParams());
        $products = $this->filter($products, $criteria);
        
        // *** เพิ่มบรรทัดนี้เข้ามาเพื่อแปลงโค้ดหมวดหมู่ให้เป็นข้อมูลที่สมบูรณ์ ***
        $products = $this->prepareCategory($products);

        return view('categories.view', [
            'title' => "{$this->title}: {$category['name']}",
            'category' => $category,
            'products' => $products,
            'criteria' => $criteria,
        ]);
    }
}
