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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * <p>排序条件</p>
 *
 * @method string getName() 获取<p>排序字段名称。</p>
 * @method void setName(string $Name) 设置<p>排序字段名称。</p>
 * @method string getOrder() 获取<p>排序方向。取值：ASC（升序）、DESC（降序）。</p>
 * @method void setOrder(string $Order) 设置<p>排序方向。取值：ASC（升序）、DESC（降序）。</p>
 */
class RequestSort extends AbstractModel
{
    /**
     * @var string <p>排序字段名称。</p>
     */
    public $Name;

    /**
     * @var string <p>排序方向。取值：ASC（升序）、DESC（降序）。</p>
     */
    public $Order;

    /**
     * @param string $Name <p>排序字段名称。</p>
     * @param string $Order <p>排序方向。取值：ASC（升序）、DESC（降序）。</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Order",$param) and $param["Order"] !== null) {
            $this->Order = $param["Order"];
        }
    }
}
