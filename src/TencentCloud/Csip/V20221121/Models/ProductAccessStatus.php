<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 某个产品的日志接入配置状态
 *
 * @method string getProduct() 获取<p>产品编码</p>
 * @method void setProduct(string $Product) 设置<p>产品编码</p>
 * @method integer getIsConfig() 获取<p>该产品是否已配置接入</p>
枚举值：
0：未配置
1：已配置
 * @method void setIsConfig(integer $IsConfig) 设置<p>该产品是否已配置接入</p>
枚举值：
0：未配置
1：已配置
 */
class ProductAccessStatus extends AbstractModel
{
    /**
     * @var string <p>产品编码</p>
     */
    public $Product;

    /**
     * @var integer <p>该产品是否已配置接入</p>
枚举值：
0：未配置
1：已配置
     */
    public $IsConfig;

    /**
     * @param string $Product <p>产品编码</p>
     * @param integer $IsConfig <p>该产品是否已配置接入</p>
枚举值：
0：未配置
1：已配置
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("IsConfig",$param) and $param["IsConfig"] !== null) {
            $this->IsConfig = $param["IsConfig"];
        }
    }
}
