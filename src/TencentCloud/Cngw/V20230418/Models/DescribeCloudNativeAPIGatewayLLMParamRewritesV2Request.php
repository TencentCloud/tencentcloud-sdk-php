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
 * DescribeCloudNativeAPIGatewayLLMParamRewritesV2请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例 ID。可通过 DescribeCloudNativeAPIGateways 接口获取。</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例 ID。可通过 DescribeCloudNativeAPIGateways 接口获取。</p>
 * @method string getResourceType() 获取<p>资源类型。取值：</p><ul><li>ModelAPI：模型 API</li><li>ModelService：模型服务</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型。取值：</p><ul><li>ModelAPI：模型 API</li><li>ModelService：模型服务</li></ul>
 * @method string getResourceId() 获取<p>资源 ID。模型 API 可通过 DescribeCloudNativeAPIGatewayLLMModelAPIs 接口获取，模型服务可通过 DescribeCloudNativeAPIGatewayLLMModelServices 接口获取。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源 ID。模型 API 可通过 DescribeCloudNativeAPIGatewayLLMModelAPIs 接口获取，模型服务可通过 DescribeCloudNativeAPIGatewayLLMModelServices 接口获取。</p>
 */
class DescribeCloudNativeAPIGatewayLLMParamRewritesV2Request extends AbstractModel
{
    /**
     * @var string <p>网关实例 ID。可通过 DescribeCloudNativeAPIGateways 接口获取。</p>
     */
    public $GatewayId;

    /**
     * @var string <p>资源类型。取值：</p><ul><li>ModelAPI：模型 API</li><li>ModelService：模型服务</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>资源 ID。模型 API 可通过 DescribeCloudNativeAPIGatewayLLMModelAPIs 接口获取，模型服务可通过 DescribeCloudNativeAPIGatewayLLMModelServices 接口获取。</p>
     */
    public $ResourceId;

    /**
     * @param string $GatewayId <p>网关实例 ID。可通过 DescribeCloudNativeAPIGateways 接口获取。</p>
     * @param string $ResourceType <p>资源类型。取值：</p><ul><li>ModelAPI：模型 API</li><li>ModelService：模型服务</li></ul>
     * @param string $ResourceId <p>资源 ID。模型 API 可通过 DescribeCloudNativeAPIGatewayLLMModelAPIs 接口获取，模型服务可通过 DescribeCloudNativeAPIGatewayLLMModelServices 接口获取。</p>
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

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }
    }
}
