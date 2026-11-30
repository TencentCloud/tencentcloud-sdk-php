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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifyAgent请求参数结构体
 *
 * @method string getAgentId() 获取<p>Agent 业务 ID</p>
 * @method void setAgentId(string $AgentId) 设置<p>Agent 业务 ID</p>
 * @method string getAgentName() 获取<p>Agent 名称（可选，仅传递需要更新的字段）</p>
 * @method void setAgentName(string $AgentName) 设置<p>Agent 名称（可选，仅传递需要更新的字段）</p>
 * @method string getDescription() 获取<p>Agent 描述（可选）</p>
 * @method void setDescription(string $Description) 设置<p>Agent 描述（可选）</p>
 * @method string getAvatarUrl() 获取<p>头像 URL（可选）</p>
 * @method void setAvatarUrl(string $AvatarUrl) 设置<p>头像 URL（可选）</p>
 * @method boolean getMemoryEnabled() 获取<p>agent记忆功能开关</p>
 * @method void setMemoryEnabled(boolean $MemoryEnabled) 设置<p>agent记忆功能开关</p>
 * @method boolean getMemoryEvolutionEnabled() 获取<p>agent记忆进化开关</p>
 * @method void setMemoryEvolutionEnabled(boolean $MemoryEvolutionEnabled) 设置<p>agent记忆进化开关</p>
 */
class ModifyAgentRequest extends AbstractModel
{
    /**
     * @var string <p>Agent 业务 ID</p>
     */
    public $AgentId;

    /**
     * @var string <p>Agent 名称（可选，仅传递需要更新的字段）</p>
     */
    public $AgentName;

    /**
     * @var string <p>Agent 描述（可选）</p>
     */
    public $Description;

    /**
     * @var string <p>头像 URL（可选）</p>
     */
    public $AvatarUrl;

    /**
     * @var boolean <p>agent记忆功能开关</p>
     */
    public $MemoryEnabled;

    /**
     * @var boolean <p>agent记忆进化开关</p>
     */
    public $MemoryEvolutionEnabled;

    /**
     * @param string $AgentId <p>Agent 业务 ID</p>
     * @param string $AgentName <p>Agent 名称（可选，仅传递需要更新的字段）</p>
     * @param string $Description <p>Agent 描述（可选）</p>
     * @param string $AvatarUrl <p>头像 URL（可选）</p>
     * @param boolean $MemoryEnabled <p>agent记忆功能开关</p>
     * @param boolean $MemoryEvolutionEnabled <p>agent记忆进化开关</p>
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
        if (array_key_exists("AgentId",$param) and $param["AgentId"] !== null) {
            $this->AgentId = $param["AgentId"];
        }

        if (array_key_exists("AgentName",$param) and $param["AgentName"] !== null) {
            $this->AgentName = $param["AgentName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("AvatarUrl",$param) and $param["AvatarUrl"] !== null) {
            $this->AvatarUrl = $param["AvatarUrl"];
        }

        if (array_key_exists("MemoryEnabled",$param) and $param["MemoryEnabled"] !== null) {
            $this->MemoryEnabled = $param["MemoryEnabled"];
        }

        if (array_key_exists("MemoryEvolutionEnabled",$param) and $param["MemoryEvolutionEnabled"] !== null) {
            $this->MemoryEvolutionEnabled = $param["MemoryEvolutionEnabled"];
        }
    }
}
