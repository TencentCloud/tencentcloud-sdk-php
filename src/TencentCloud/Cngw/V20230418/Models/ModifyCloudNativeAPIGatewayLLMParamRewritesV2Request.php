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
 * ModifyCloudNativeAPIGatewayLLMParamRewritesV2请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关Id</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关Id</p>
 * @method string getResourceType() 获取<p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
 * @method void setResourceType(string $ResourceType) 设置<p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
 * @method string getResourceId() 获取<p>资源Id</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源Id</p>
 * @method AIGWLLMParamRewriteConfigV2 getConfig() 获取<p>参数改写配置</p>
 * @method void setConfig(AIGWLLMParamRewriteConfigV2 $Config) 设置<p>参数改写配置</p>
 */
class ModifyCloudNativeAPIGatewayLLMParamRewritesV2Request extends AbstractModel
{
    /**
     * @var string <p>网关Id</p>
     */
    public $GatewayId;

    /**
     * @var string <p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
     */
    public $ResourceType;

    /**
     * @var string <p>资源Id</p>
     */
    public $ResourceId;

    /**
     * @var AIGWLLMParamRewriteConfigV2 <p>参数改写配置</p>
     */
    public $Config;

    /**
     * @param string $GatewayId <p>网关Id</p>
     * @param string $ResourceType <p>资源类型</p><p>枚举值：</p><ul><li>ModelAPI： 模型API</li></ul>
     * @param string $ResourceId <p>资源Id</p>
     * @param AIGWLLMParamRewriteConfigV2 $Config <p>参数改写配置</p>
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

        if (array_key_exists("Config",$param) and $param["Config"] !== null) {
            $this->Config = new AIGWLLMParamRewriteConfigV2();
            $this->Config->deserialize($param["Config"]);
        }
    }
}
