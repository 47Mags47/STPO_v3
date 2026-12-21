<?php

namespace Tests\Feature\Controller\Traits;

use Closure;
use ReflectionProperty;

trait ControllerRESTMethodsReturnLazyProps
{
    ### FLAGS
    ##################################################
    public array $notCheckableProps = [
        'index'     => [],
        'create'    => [],
        'show'      => [],
        'edit'      => [],
    ];

    ### METHODS
    ##################################################
    private function assertPropsAreLazy(mixed $response, string $method): void
    {
        $property = new ReflectionProperty($response, 'props');
        $props = $property->getValue($response);

        $this->assertIsArray(
            $props,
            "Метод {$method}() в {$this->controllerClass} вернул ответ без массива props."
        );

        if ($props === []) {
            $this->markTestSkipped(
                "Метод {$method}() не передал ни одного пропса"
            );

            return;
        }

        $skipped = $this->notCheckableProps[$method] ?? [];

        foreach ($props as $key => $value) {
            if (in_array($key, $skipped, true)) {
                continue;
            }

            $this->assertInstanceOf(
                Closure::class,
                $value,
                "Проп '{$key}' в {$this->controllerClass} передан не функцией"
            );
        }
    }

    ### TESTS
    ##################################################
    public function test_controller_return_lazy_props_index(): void
    {
        $this->checkIndexMethodExist();

        $response = app()->call(
            [app($this->controllerClass), 'index'],
            $this->getIndexRouteParams(),
        );

        $this->assertPropsAreLazy($response, 'index');
    }

    public function test_controller_return_lazy_props_create(): void
    {
        $this->checkCreateMethodExist();

        $response = app()->call(
            [app($this->controllerClass), 'create'],
            $this->getCreateRouteParams(),
        );

        $this->assertPropsAreLazy($response, 'create');
    }

    public function test_controller_return_lazy_props_show(): void
    {
        $this->checkShowMethodExist();

        $response = app()->call(
            [app($this->controllerClass), 'show'],
            $this->getShowRouteParams(),
        );

        $this->assertPropsAreLazy($response, 'show');
    }

    public function test_controller_return_lazy_props_edit(): void
    {
        $this->checkEditMethodExist();

        $response = app()->call(
            [app($this->controllerClass), 'edit'],
            $this->getEditRouteParams(),
        );

        $this->assertPropsAreLazy($response, 'edit');
    }
}
