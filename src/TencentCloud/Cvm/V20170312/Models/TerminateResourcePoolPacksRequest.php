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
namespace TencentCloud\Cvm\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * TerminateResourcePoolPacks请求参数结构体
 *
 * @method array getDedicatedResourcePackIds() 获取<p>实例资源池ID列表，支持批量销毁。形如：rpp-6rk3550n。每次请求的实例的上限为100。</p><p>入参限制：入参DedicatedResourcePackIds和PhysicalMachineIds至少指定其中一个</p>
 * @method void setDedicatedResourcePackIds(array $DedicatedResourcePackIds) 设置<p>实例资源池ID列表，支持批量销毁。形如：rpp-6rk3550n。每次请求的实例的上限为100。</p><p>入参限制：入参DedicatedResourcePackIds和PhysicalMachineIds至少指定其中一个</p>
 * @method array getPhysicalMachineIds() 获取<p>专有预扣资源实例所在的物理机ID列表，每次请求的实例的上限为50。</p><p>参数格式：pm-6prezzv7</p><p>入参限制：入参DedicatedResourcePackIds和PhysicalMachineIds至少指定其中一个</p>
 * @method void setPhysicalMachineIds(array $PhysicalMachineIds) 设置<p>专有预扣资源实例所在的物理机ID列表，每次请求的实例的上限为50。</p><p>参数格式：pm-6prezzv7</p><p>入参限制：入参DedicatedResourcePackIds和PhysicalMachineIds至少指定其中一个</p>
 */
class TerminateResourcePoolPacksRequest extends AbstractModel
{
    /**
     * @var array <p>实例资源池ID列表，支持批量销毁。形如：rpp-6rk3550n。每次请求的实例的上限为100。</p><p>入参限制：入参DedicatedResourcePackIds和PhysicalMachineIds至少指定其中一个</p>
     */
    public $DedicatedResourcePackIds;

    /**
     * @var array <p>专有预扣资源实例所在的物理机ID列表，每次请求的实例的上限为50。</p><p>参数格式：pm-6prezzv7</p><p>入参限制：入参DedicatedResourcePackIds和PhysicalMachineIds至少指定其中一个</p>
     */
    public $PhysicalMachineIds;

    /**
     * @param array $DedicatedResourcePackIds <p>实例资源池ID列表，支持批量销毁。形如：rpp-6rk3550n。每次请求的实例的上限为100。</p><p>入参限制：入参DedicatedResourcePackIds和PhysicalMachineIds至少指定其中一个</p>
     * @param array $PhysicalMachineIds <p>专有预扣资源实例所在的物理机ID列表，每次请求的实例的上限为50。</p><p>参数格式：pm-6prezzv7</p><p>入参限制：入参DedicatedResourcePackIds和PhysicalMachineIds至少指定其中一个</p>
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
        if (array_key_exists("DedicatedResourcePackIds",$param) and $param["DedicatedResourcePackIds"] !== null) {
            $this->DedicatedResourcePackIds = $param["DedicatedResourcePackIds"];
        }

        if (array_key_exists("PhysicalMachineIds",$param) and $param["PhysicalMachineIds"] !== null) {
            $this->PhysicalMachineIds = $param["PhysicalMachineIds"];
        }
    }
}
