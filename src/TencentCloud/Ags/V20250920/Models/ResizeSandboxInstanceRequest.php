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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ResizeSandboxInstance请求参数结构体
 *
 * @method string getInstanceId() 获取<p>待变配的自定义沙箱实例 ID。</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>待变配的自定义沙箱实例 ID。</p>
 * @method ResizeResources getResources() 获取<p>主容器的目标规格。需同时指定 CPU 和内存。</p>
 * @method void setResources(ResizeResources $Resources) 设置<p>主容器的目标规格。需同时指定 CPU 和内存。</p>
 * @method boolean getPreserveMemory() 获取<p>是否保留进程内存。当前仅支持传入 false，运行中的实例会重启，进程内存不会保留。</p>
 * @method void setPreserveMemory(boolean $PreserveMemory) 设置<p>是否保留进程内存。当前仅支持传入 false，运行中的实例会重启，进程内存不会保留。</p>
 * @method string getClientToken() 获取<p>用于保证请求幂等性的客户端令牌，区分大小写，最长 64 个字符。重试同一请求时请保持令牌和请求参数不变。</p>
 * @method void setClientToken(string $ClientToken) 设置<p>用于保证请求幂等性的客户端令牌，区分大小写，最长 64 个字符。重试同一请求时请保持令牌和请求参数不变。</p>
 */
class ResizeSandboxInstanceRequest extends AbstractModel
{
    /**
     * @var string <p>待变配的自定义沙箱实例 ID。</p>
     */
    public $InstanceId;

    /**
     * @var ResizeResources <p>主容器的目标规格。需同时指定 CPU 和内存。</p>
     */
    public $Resources;

    /**
     * @var boolean <p>是否保留进程内存。当前仅支持传入 false，运行中的实例会重启，进程内存不会保留。</p>
     */
    public $PreserveMemory;

    /**
     * @var string <p>用于保证请求幂等性的客户端令牌，区分大小写，最长 64 个字符。重试同一请求时请保持令牌和请求参数不变。</p>
     */
    public $ClientToken;

    /**
     * @param string $InstanceId <p>待变配的自定义沙箱实例 ID。</p>
     * @param ResizeResources $Resources <p>主容器的目标规格。需同时指定 CPU 和内存。</p>
     * @param boolean $PreserveMemory <p>是否保留进程内存。当前仅支持传入 false，运行中的实例会重启，进程内存不会保留。</p>
     * @param string $ClientToken <p>用于保证请求幂等性的客户端令牌，区分大小写，最长 64 个字符。重试同一请求时请保持令牌和请求参数不变。</p>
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("Resources",$param) and $param["Resources"] !== null) {
            $this->Resources = new ResizeResources();
            $this->Resources->deserialize($param["Resources"]);
        }

        if (array_key_exists("PreserveMemory",$param) and $param["PreserveMemory"] !== null) {
            $this->PreserveMemory = $param["PreserveMemory"];
        }

        if (array_key_exists("ClientToken",$param) and $param["ClientToken"] !== null) {
            $this->ClientToken = $param["ClientToken"];
        }
    }
}
