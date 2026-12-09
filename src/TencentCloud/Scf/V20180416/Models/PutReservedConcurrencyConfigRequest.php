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
namespace TencentCloud\Scf\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * PutReservedConcurrencyConfig请求参数结构体
 *
 * @method string getFunctionName() 获取<p>需要设置最大独占配额的函数的名称</p>
 * @method void setFunctionName(string $FunctionName) 设置<p>需要设置最大独占配额的函数的名称</p>
 * @method integer getReservedConcurrencyMem() 获取<p>函数最大独占配额，取值为非负整数，单位为 MB。实际可配置额度受账号、命名空间的可用配额和函数当前并发配置限制。传入 0 表示尝试将最大独占配额设为 0。如需解除最大独占配额，请调用 DeleteReservedConcurrencyConfig。</p>
 * @method void setReservedConcurrencyMem(integer $ReservedConcurrencyMem) 设置<p>函数最大独占配额，取值为非负整数，单位为 MB。实际可配置额度受账号、命名空间的可用配额和函数当前并发配置限制。传入 0 表示尝试将最大独占配额设为 0。如需解除最大独占配额，请调用 DeleteReservedConcurrencyConfig。</p>
 * @method string getNamespace() 获取<p>函数所属命名空间，默认为default</p>
 * @method void setNamespace(string $Namespace) 设置<p>函数所属命名空间，默认为default</p>
 */
class PutReservedConcurrencyConfigRequest extends AbstractModel
{
    /**
     * @var string <p>需要设置最大独占配额的函数的名称</p>
     */
    public $FunctionName;

    /**
     * @var integer <p>函数最大独占配额，取值为非负整数，单位为 MB。实际可配置额度受账号、命名空间的可用配额和函数当前并发配置限制。传入 0 表示尝试将最大独占配额设为 0。如需解除最大独占配额，请调用 DeleteReservedConcurrencyConfig。</p>
     */
    public $ReservedConcurrencyMem;

    /**
     * @var string <p>函数所属命名空间，默认为default</p>
     */
    public $Namespace;

    /**
     * @param string $FunctionName <p>需要设置最大独占配额的函数的名称</p>
     * @param integer $ReservedConcurrencyMem <p>函数最大独占配额，取值为非负整数，单位为 MB。实际可配置额度受账号、命名空间的可用配额和函数当前并发配置限制。传入 0 表示尝试将最大独占配额设为 0。如需解除最大独占配额，请调用 DeleteReservedConcurrencyConfig。</p>
     * @param string $Namespace <p>函数所属命名空间，默认为default</p>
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
        if (array_key_exists("FunctionName",$param) and $param["FunctionName"] !== null) {
            $this->FunctionName = $param["FunctionName"];
        }

        if (array_key_exists("ReservedConcurrencyMem",$param) and $param["ReservedConcurrencyMem"] !== null) {
            $this->ReservedConcurrencyMem = $param["ReservedConcurrencyMem"];
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }
    }
}
