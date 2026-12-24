<?php

declare(strict_types=1);

namespace App\Examples;

use Serixa\Component\Card;
use Serixa\Component\Grid;
use Serixa\Component\Text;
use Serixa\Document\Document;

final class EcommerceExamplePage extends ExamplePage
{
    /**
     * @param array<string, mixed> $query
     */
    public static function document(array $query = []): Document
    {
        unset($query);

        return self::showcase(
            'examples-ecommerce',
            'Ecommerce Showcase',
            'Catalog and storefront shell patterns.',
            [
                Grid::make([
                    Card::make()->title('Linen Tee')->child(Text::make('$48')->weight('bold')),
                    Card::make()->title('Canvas Tote')->child(Text::make('$32')->weight('bold')),
                    Card::make()->title('Desk Lamp')->child(Text::make('$89')->weight('bold')),
                ])->columns(['base' => 1, 'md' => 3])->gap(4)->fill(),
                self::metric('Cart items', '3'),
            ],
        );
    }
}
