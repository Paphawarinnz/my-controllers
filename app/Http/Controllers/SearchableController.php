<?php

namespace App\Http\Controllers;

abstract class SearchableController extends Controller
{
    const array ITEMS = [];

    function prepareCriteria(array $criteria): array
    {
        return [
            'term' => null,
            'minPrice' => null,
            'maxPrice' => null,
            ...$criteria,
        ];
    }

    function filterByTerm(array $items, string $term): array
    {
        $results = [];

        foreach ($items as $item) {
            // ตรวจสอบทั้ง 'name' และ 'code' เพื่อให้ครอบคลุมการค้นหา
            if (\stripos($item['name'], $term) !== false || \stripos($item['code'], $term) !== false) {
                $results[] = $item;
            }
        }

        return $results;
    }

    function filterByPrice(array $items, ?float $minPrice, ?float $maxPrice): array
    {
        if ($minPrice === null && $maxPrice === null) {
            return $items;
        }

        $results = [];
        foreach ($items as $item) {
            $price = $item['price'] ?? 0;

            // ตรวจสอบราคาตามเงื่อนไข minPrice และ maxPrice
            if (($minPrice === null || $price >= $minPrice) &&
                ($maxPrice === null || $price <= $maxPrice)) {
                $results[] = $item;
            }
        }

        return $results;
    }

    function filter(array $items, array $criteria): array
    {
       
        if ($criteria['term'] !== null) {
            $items = $this->filterByTerm($items, $criteria['term']);
        }

        $items = $this->filterByPrice($items, $criteria['minPrice'], $criteria['maxPrice']);

        return $items;
    }

    function search(array $criteria): array
    {
        return $this->filter(static::ITEMS, $criteria);
    }

    function find(string $code): ?array
    {
        foreach (static::ITEMS as $item) {
            if ($item['code'] === $code) {
                return $item;
            }
        }

        return null;
    }
}