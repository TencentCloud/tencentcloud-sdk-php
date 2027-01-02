<?php

namespace Tests\TencentCloud\Common;

use PHPUnit\Framework\TestCase;
use TencentCloud\Common\AbstractModel;

final class AbstractModelTest extends TestCase
{
    public function testSerializeNonPublicPropertiesWithoutDeprecations()
    {
        $model = new ModelWithPrivateProperty();
        $model->fromJsonString('{"Year":[1,10]}');
        set_error_handler(function ($severity, $message) {
            throw new \ErrorException($message, 0, $severity);
        }, E_DEPRECATED);

        try {
            $this->assertSame(["Year" => [1, 10]], $model->serialize());
        } finally {
            restore_error_handler();
        }
    }
}

class ModelWithPrivateProperty extends AbstractModel
{
    private $year;

    public function deserialize($param)
    {
        $this->year = $param["Year"];
    }
}
