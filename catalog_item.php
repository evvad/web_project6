<?php

require_once 'page_item.php';

trait PriceFormatter
{
    public function formatWithCurrency($amount)
    {
        return $amount . " грн";
    }
}

class BaseProduct
{
    public $name;

    public function __construct($name)
    {
        $this->name = $name;
    }
}

class Threads extends BaseProduct implements PageItem
{
    use PriceFormatter;

    public $code;
    public $price;

    public function __construct($name, $code, $price)
    {
        parent::__construct($name);
        $this->code = $code;
        $this->price = $price >= 0 ? $price : 24;
    }

    public function displayHtml()
    {
        return '
        <div class="card product-card">
            <img class="product-card__image product-card__catalog-image" src="image/Product-1.png" alt="product">
            <div class="product-card__content">
                <h3 class="product-card__title card__title">' . $this->name . '</h3>
                <p class="product-card__info">' . $this->code . '</p>
            </div>
            <div class="product-card__footer">
                <div class="product-card__price-box">
                    <p class="product-card__price">' . $this->formatWithCurrency($this->price) . '</p>
                </div>
                <button class="button button_product">У кошик</button>
            </div>
        </div>';
    }
}
