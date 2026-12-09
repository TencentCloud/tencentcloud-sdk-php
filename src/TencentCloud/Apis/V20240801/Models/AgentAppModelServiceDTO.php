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
namespace TencentCloud\Apis\V20240801\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 应用绑定模型服务入参
 *
 * @method string getID() 获取<p>模型服务ID</p>
 * @method void setID(string $ID) 设置<p>模型服务ID</p>
 * @method boolean getInvokeLimitConfigStatus() 获取<p>是否开启流量控制</p>
 * @method void setInvokeLimitConfigStatus(boolean $InvokeLimitConfigStatus) 设置<p>是否开启流量控制</p>
 * @method InvokeLimitConfigDTO getInvokeLimitConfig() 获取<p>流量控制</p>
 * @method void setInvokeLimitConfig(InvokeLimitConfigDTO $InvokeLimitConfig) 设置<p>流量控制</p>
 * @method boolean getTokenLimitStatus() 获取<p>是否开启token控制</p>
 * @method void setTokenLimitStatus(boolean $TokenLimitStatus) 设置<p>是否开启token控制</p>
 * @method TokenLimitConfigDTO getTokenLimitConfig() 获取<p>token控制</p>
 * @method void setTokenLimitConfig(TokenLimitConfigDTO $TokenLimitConfig) 设置<p>token控制</p>
 * @method array getAllowedModels() 获取<p>允许访问的模型列表</p>
 * @method void setAllowedModels(array $AllowedModels) 设置<p>允许访问的模型列表</p>
 * @method string getAgentCredentialID() 获取<p>凭据ID</p>
 * @method void setAgentCredentialID(string $AgentCredentialID) 设置<p>凭据ID</p>
 */
class AgentAppModelServiceDTO extends AbstractModel
{
    /**
     * @var string <p>模型服务ID</p>
     */
    public $ID;

    /**
     * @var boolean <p>是否开启流量控制</p>
     * @deprecated
     */
    public $InvokeLimitConfigStatus;

    /**
     * @var InvokeLimitConfigDTO <p>流量控制</p>
     * @deprecated
     */
    public $InvokeLimitConfig;

    /**
     * @var boolean <p>是否开启token控制</p>
     * @deprecated
     */
    public $TokenLimitStatus;

    /**
     * @var TokenLimitConfigDTO <p>token控制</p>
     * @deprecated
     */
    public $TokenLimitConfig;

    /**
     * @var array <p>允许访问的模型列表</p>
     */
    public $AllowedModels;

    /**
     * @var string <p>凭据ID</p>
     */
    public $AgentCredentialID;

    /**
     * @param string $ID <p>模型服务ID</p>
     * @param boolean $InvokeLimitConfigStatus <p>是否开启流量控制</p>
     * @param InvokeLimitConfigDTO $InvokeLimitConfig <p>流量控制</p>
     * @param boolean $TokenLimitStatus <p>是否开启token控制</p>
     * @param TokenLimitConfigDTO $TokenLimitConfig <p>token控制</p>
     * @param array $AllowedModels <p>允许访问的模型列表</p>
     * @param string $AgentCredentialID <p>凭据ID</p>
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("InvokeLimitConfigStatus",$param) and $param["InvokeLimitConfigStatus"] !== null) {
            $this->InvokeLimitConfigStatus = $param["InvokeLimitConfigStatus"];
        }

        if (array_key_exists("InvokeLimitConfig",$param) and $param["InvokeLimitConfig"] !== null) {
            $this->InvokeLimitConfig = new InvokeLimitConfigDTO();
            $this->InvokeLimitConfig->deserialize($param["InvokeLimitConfig"]);
        }

        if (array_key_exists("TokenLimitStatus",$param) and $param["TokenLimitStatus"] !== null) {
            $this->TokenLimitStatus = $param["TokenLimitStatus"];
        }

        if (array_key_exists("TokenLimitConfig",$param) and $param["TokenLimitConfig"] !== null) {
            $this->TokenLimitConfig = new TokenLimitConfigDTO();
            $this->TokenLimitConfig->deserialize($param["TokenLimitConfig"]);
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = $param["AllowedModels"];
        }

        if (array_key_exists("AgentCredentialID",$param) and $param["AgentCredentialID"] !== null) {
            $this->AgentCredentialID = $param["AgentCredentialID"];
        }
    }
}
