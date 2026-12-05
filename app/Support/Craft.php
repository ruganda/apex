<?php

namespace App\Support;

use App\Models\Order;

/**
 * Visual vocabulary for the workshop: which texture a material is drawn with,
 * and which line drawing stands in for a product category.
 */
class Craft
{
    /** Keyword => swatch texture, checked in order (first match wins). */
    private const SWATCHES = [
        'walnut' => 'walnut', 'mahogany' => 'mahogany', 'oak' => 'oak', 'pine' => 'pine',
        'mdf' => 'mdf', 'leather' => 'leather', 'mesh' => 'mesh', 'wool' => 'fabric', 'fabric' => 'fabric',
        'foam' => 'foam', 'glass' => 'glass', 'lacquer' => 'finish', 'paint' => 'finish', 'veneer' => 'oak',
        'aluminium' => 'metal', 'steel' => 'metal', 'gas lift' => 'metal', 'base' => 'metal',
        'hinge' => 'hardware', 'cable' => 'hardware', 'screw' => 'hardware',
    ];

    /** Keyword in the category name => drawing. */
    private const GLYPHS = [
        'seat' => 'chair', 'chair' => 'chair', 'boardroom' => 'table', 'table' => 'table',
        'desk' => 'desk', 'workstation' => 'desk', 'education' => 'desk', 'classroom' => 'desk',
        'hospitality' => 'stool', 'bar' => 'stool', 'shelv' => 'shelf', 'joinery' => 'shelf',
    ];

    public static function swatch(string $materialName): string
    {
        $n = strtolower($materialName);
        foreach (self::SWATCHES as $needle => $kind) {
            if (str_contains($n, $needle)) {
                return $kind;
            }
        }

        return 'plain';
    }

    public static function glyph(?string $categoryName): string
    {
        $n = strtolower((string) $categoryName);
        foreach (self::GLYPHS as $needle => $kind) {
            if ($n !== '' && str_contains($n, $needle)) {
                return $kind;
            }
        }

        return 'crate';
    }

    /** The drawing for an order's biggest line item (needs items.product.category loaded). */
    public static function glyphFor(Order $order): string
    {
        $main = $order->items->sortByDesc('line_total')->first();

        return self::glyph($main?->product?->category?->name);
    }
}
