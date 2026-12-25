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
 * AddAIGWAuthResourceToConsumer请求参数结构体
 *
 * @method string getConsumerId() 获取<p>消费者ID</p>
 * @method void setConsumerId(string $ConsumerId) 设置<p>消费者ID</p>
 * @method string getGatewayId() 获取<p>网关实例ID</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例ID</p>
 * @method array getResourceIds() 获取<p>资源ID列表</p>
 * @method void setResourceIds(array $ResourceIds) 设置<p>资源ID列表</p>
 * @method string getResourceType() 获取<p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li><li>MCPSever： MCP服务</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li><li>MCPSever： MCP服务</li></ul>
 * @method array getModelScopes() 获取<p>模型可用范围，与 ResourceIds 一一对应，长度必须一致</p>
 * @method void setModelScopes(array $ModelScopes) 设置<p>模型可用范围，与 ResourceIds 一一对应，长度必须一致</p>
 */
class AddAIGWAuthResourceToConsumerRequest extends AbstractModel
{
    /**
     * @var string <p>消费者ID</p>
     */
    public $ConsumerId;

    /**
     * @var string <p>网关实例ID</p>
     */
    public $GatewayId;

    /**
     * @var array <p>资源ID列表</p>
     */
    public $ResourceIds;

    /**
     * @var string <p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li><li>MCPSever： MCP服务</li></ul>
     */
    public $ResourceType;

    /**
     * @var array <p>模型可用范围，与 ResourceIds 一一对应，长度必须一致</p>
     */
    public $ModelScopes;

    /**
     * @param string $ConsumerId <p>消费者ID</p>
     * @param string $GatewayId <p>网关实例ID</p>
     * @param array $ResourceIds <p>资源ID列表</p>
     * @param string $ResourceType <p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li><li>MCPSever： MCP服务</li></ul>
     * @param array $ModelScopes <p>模型可用范围，与 ResourceIds 一一对应，长度必须一致</p>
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
        if (array_key_exists("ConsumerId",$param) and $param["ConsumerId"] !== null) {
            $this->ConsumerId = $param["ConsumerId"];
        }

        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("ResourceIds",$param) and $param["ResourceIds"] !== null) {
            $this->ResourceIds = $param["ResourceIds"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ModelScopes",$param) and $param["ModelScopes"] !== null) {
            $this->ModelScopes = [];
            foreach ($param["ModelScopes"] as $key => $value){
                $obj = new AIGWModelScope();
                $obj->deserialize($value);
                array_push($this->ModelScopes, $obj);
            }
        }
    }
}
