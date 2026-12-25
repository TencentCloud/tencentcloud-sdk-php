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
 * CreateCloudNativeAPIGatewayLLMModelAPIBindModelService请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关 id。</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关 id。</p>
 * @method string getModelAPIId() 获取<p>模型 API ID，全局唯一标识</p>
 * @method void setModelAPIId(string $ModelAPIId) 设置<p>模型 API ID，全局唯一标识</p>
 * @method string getModelServiceId() 获取<p>关联的模型服务 ID，目前限制了一个模型 API 只能关联一个模型服务。</p>
 * @method void setModelServiceId(string $ModelServiceId) 设置<p>关联的模型服务 ID，目前限制了一个模型 API 只能关联一个模型服务。</p>
 * @method string getStandardModelName() 获取<p>标准模型名称</p>
 * @method void setStandardModelName(string $StandardModelName) 设置<p>标准模型名称</p>
 */
class CreateCloudNativeAPIGatewayLLMModelAPIBindModelServiceRequest extends AbstractModel
{
    /**
     * @var string <p>网关 id。</p>
     */
    public $GatewayId;

    /**
     * @var string <p>模型 API ID，全局唯一标识</p>
     */
    public $ModelAPIId;

    /**
     * @var string <p>关联的模型服务 ID，目前限制了一个模型 API 只能关联一个模型服务。</p>
     */
    public $ModelServiceId;

    /**
     * @var string <p>标准模型名称</p>
     */
    public $StandardModelName;

    /**
     * @param string $GatewayId <p>网关 id。</p>
     * @param string $ModelAPIId <p>模型 API ID，全局唯一标识</p>
     * @param string $ModelServiceId <p>关联的模型服务 ID，目前限制了一个模型 API 只能关联一个模型服务。</p>
     * @param string $StandardModelName <p>标准模型名称</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ModelAPIId",$param) and $param["ModelAPIId"] !== null) {
            $this->ModelAPIId = $param["ModelAPIId"];
        }

        if (array_key_exists("ModelServiceId",$param) and $param["ModelServiceId"] !== null) {
            $this->ModelServiceId = $param["ModelServiceId"];
        }

        if (array_key_exists("StandardModelName",$param) and $param["StandardModelName"] !== null) {
            $this->StandardModelName = $param["StandardModelName"];
        }
    }
}
