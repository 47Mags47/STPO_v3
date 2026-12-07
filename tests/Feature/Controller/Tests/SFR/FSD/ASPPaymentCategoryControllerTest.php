<?php

namespace Tests\Feature\Controller\Tests\SFR\FSD;

use App\Http\Controllers\SFR\FSD\ASPPaymentCategoryController;
use App\Models\SFR\FSD\ASPPaymentCategory;
use Tests\Feature\Controller\Cases\RESTControllerTestCase;


class ASPPaymentCategoryControllerTest extends RESTControllerTestCase
{
    public string $controllerClass = ASPPaymentCategoryController::class;
    public string $modelClass = ASPPaymentCategory::class;
    public string $route = 'sfr.fsd.asp-payment-categories';

    public ?array $pageProps = [
        'index' => 'categories',
        'edit'  => 'category',
    ];

    public bool $hasShow = false;
}
