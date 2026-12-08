<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MetaFeedController extends Controller
{
    public function index()
    {
        $model = new Product();
        $table = $model->getTable();

        $columns = Schema::getColumnListing($table);

        $pick = function (array $names) use ($columns) {
            foreach ($names as $name) {
                if (in_array($name, $columns, true)) {
                    return $name;
                }
            }

            return null;
        };

        $idColumn = $pick(['id']);
        $nameColumn = $pick(['name', 'title', 'product_name']);
        $priceColumn = $pick(['price']);
        $salePriceColumn = $pick(['sale_price']);

        $descriptionColumn = $pick([
            'description',
            'short_description',
            'details'
        ]);

        $slugColumn = $pick(['slug']);

        $imageColumn = $pick([
            'image',
            'main_image',
            'thumbnail',
            'thumbnail_url',
            'featured_image'
        ]);

        $stockColumn = $pick([
            'quantity',
            'stock',
            'stock_quantity'
        ]);

        if (!$idColumn || !$nameColumn || !$imageColumn ||
            (!$priceColumn && !$salePriceColumn)) {
            return response(
                'Required product columns nahi mile. Product table ke columns check karein.',
                500
            );
        }

        $products = Product::query()
            ->select($columns)
            ->orderBy($idColumn)
            ->get();

        $xml = new \XMLWriter();
        $xml->openMemory();
        $xml->startDocument('1.0', 'UTF-8');

        $xml->startElement('rss');
        $xml->writeAttribute('version', '2.0');
        $xml->writeAttribute(
            'xmlns:g',
            'http://base.google.com/ns/1.0'
        );

        $xml->startElement('channel');
        $xml->writeElement('title', 'Utsav by Shyamoraa Products');
        $xml->writeElement('link', 'https://utsavbyshyamoraa.com/');
        $xml->writeElement(
            'description',
            'Utsav by Shyamoraa product catalog'
        );

        foreach ($products as $product) {
            $data = $product->getAttributes();

            $id = $data[$idColumn] ?? null;
            $name = trim(
                strip_tags((string) ($data[$nameColumn] ?? ''))
            );

            $regularPrice = $priceColumn
                ? ($data[$priceColumn] ?? null)
                : null;

            $salePrice = $salePriceColumn
                ? ($data[$salePriceColumn] ?? null)
                : null;

            // Valid discounted price ho to use karo; otherwise regular price.
            $hasSalePrice = is_numeric($salePrice)
                && (float) $salePrice > 0
                && (
                    !is_numeric($regularPrice)
                    || (float) $regularPrice <= 0
                    || (float) $salePrice < (float) $regularPrice
                );

            $price = $hasSalePrice ? $salePrice : $regularPrice;

            $image = $data[$imageColumn] ?? null;

            if (!$id || $name === '' ||
                !is_numeric($price) || (float) $price <= 0 || !$image) {
                continue;
            }

            $slug = $slugColumn
                ? ($data[$slugColumn] ?? null)
                : null;

            // Apne actual product page URL pattern ke hisaab se check karein.
            $link = $slug
                ? url('/product/' . $slug)
                : url('/product/' . $id);

            $image = trim((string) $image);

            if (!Str::startsWith($image, ['http://', 'https://'])) {
                $image = url('/public/storage/' . ltrim(
                    preg_replace(
                        '#^(public/)?storage/#',
                        '',
                        $image
                    ),
                    '/'
                ));
            }

            $description = $descriptionColumn
                ? ($data[$descriptionColumn] ?? $name)
                : $name;

            $description = trim(strip_tags((string) $description));

            $stock = $stockColumn
                ? ($data[$stockColumn] ?? 0)
                : null;

            $availability = $stockColumn === null
                ? 'in stock'
                : (
                    is_numeric($stock) && (float) $stock > 0
                    ? 'in stock'
                    : 'out of stock'
                );

            $xml->startElement('item');

            $xml->writeElement('g:id', (string) $id);
            $xml->writeElement(
                'g:title',
                Str::limit($name, 150, '')
            );
            $xml->writeElement(
                'g:description',
                Str::limit(
                    $description !== '' ? $description : $name,
                    5000,
                    ''
                )
            );
            $xml->writeElement('g:link', $link);
            $xml->writeElement('g:image_link', $image);
            $xml->writeElement('g:availability', $availability);
            $xml->writeElement('g:condition', 'new');

            // Regular price and discounted price are separate feed fields.
            if ($hasSalePrice && is_numeric($regularPrice)
                && (float) $regularPrice > (float) $salePrice) {
                $xml->writeElement(
                    'g:price',
                    number_format((float) $regularPrice, 2, '.', '') . ' INR'
                );
                $xml->writeElement(
                    'g:sale_price',
                    number_format((float) $salePrice, 2, '.', '') . ' INR'
                );
            } else {
                $xml->writeElement(
                    'g:price',
                    number_format((float) $price, 2, '.', '') . ' INR'
                );
            }

            $xml->endElement(); // item
        }

        $xml->endElement(); // channel
        $xml->endElement(); // rss
        $xml->endDocument();

        return response($xml->outputMemory(), 200)
            ->header(
                'Content-Type',
                'application/xml; charset=UTF-8'
            );
    }
}
