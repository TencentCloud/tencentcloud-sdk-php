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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 主机上的单个 AI Agent 信息
 *
 * @method string getAgentName() 获取<p>AI Agent 名称，如 OpenClaw、ClaudeCode、Hermes</p>
 * @method void setAgentName(string $AgentName) 设置<p>AI Agent 名称，如 OpenClaw、ClaudeCode、Hermes</p>
 * @method array getAgentModel() 获取<p>AI Agent 使用的模型列表</p>
 * @method void setAgentModel(array $AgentModel) 设置<p>AI Agent 使用的模型列表</p>
 * @method string getIdentityTimeFirst() 获取<p>该 Agent 的发现时间（首次识别时间）</p>
 * @method void setIdentityTimeFirst(string $IdentityTimeFirst) 设置<p>该 Agent 的发现时间（首次识别时间）</p>
 */
class AIAgentAgentInfo extends AbstractModel
{
    /**
     * @var string <p>AI Agent 名称，如 OpenClaw、ClaudeCode、Hermes</p>
     */
    public $AgentName;

    /**
     * @var array <p>AI Agent 使用的模型列表</p>
     */
    public $AgentModel;

    /**
     * @var string <p>该 Agent 的发现时间（首次识别时间）</p>
     */
    public $IdentityTimeFirst;

    /**
     * @param string $AgentName <p>AI Agent 名称，如 OpenClaw、ClaudeCode、Hermes</p>
     * @param array $AgentModel <p>AI Agent 使用的模型列表</p>
     * @param string $IdentityTimeFirst <p>该 Agent 的发现时间（首次识别时间）</p>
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
        if (array_key_exists("AgentName",$param) and $param["AgentName"] !== null) {
            $this->AgentName = $param["AgentName"];
        }

        if (array_key_exists("AgentModel",$param) and $param["AgentModel"] !== null) {
            $this->AgentModel = $param["AgentModel"];
        }

        if (array_key_exists("IdentityTimeFirst",$param) and $param["IdentityTimeFirst"] !== null) {
            $this->IdentityTimeFirst = $param["IdentityTimeFirst"];
        }
    }
}
