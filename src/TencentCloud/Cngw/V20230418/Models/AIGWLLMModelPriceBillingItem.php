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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型单价固定计费项，共用顶层PriceUnit。
 *
 * @method string getItemCode() 获取目录返回的固定计费项编码，不支持自定义条件表达式。
 * @method void setItemCode(string $ItemCode) 设置目录返回的固定计费项编码，不支持自定义条件表达式。
 * @method string getPrice() 获取非负十进制人民币单价字符串，最多8位整数和8位小数，允许零价，不支持科学计数法。
 * @method void setPrice(string $Price) 设置非负十进制人民币单价字符串，最多8位整数和8位小数，允许零价，不支持科学计数法。
 */
class AIGWLLMModelPriceBillingItem extends AbstractModel
{
    /**
     * @var string 目录返回的固定计费项编码，不支持自定义条件表达式。
     */
    public $ItemCode;

    /**
     * @var string 非负十进制人民币单价字符串，最多8位整数和8位小数，允许零价，不支持科学计数法。
     */
    public $Price;

    /**
     * @param string $ItemCode 目录返回的固定计费项编码，不支持自定义条件表达式。
     * @param string $Price 非负十进制人民币单价字符串，最多8位整数和8位小数，允许零价，不支持科学计数法。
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
        if (array_key_exists("ItemCode",$param) and $param["ItemCode"] !== null) {
            $this->ItemCode = $param["ItemCode"];
        }

        if (array_key_exists("Price",$param) and $param["Price"] !== null) {
            $this->Price = $param["Price"];
        }
    }
}
