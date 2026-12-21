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
 * ModifyAgentSession请求参数结构体
 *
 * @method string getSessionId() 获取会话 ID（必填）
 * @method void setSessionId(string $SessionId) 设置会话 ID（必填）
 * @method string getAgentId() 获取Agent 业务 ID（必填），用于归属校验，必须与会话原绑定的 Agent 一致
 * @method void setAgentId(string $AgentId) 设置Agent 业务 ID（必填），用于归属校验，必须与会话原绑定的 Agent 一致
 * @method string getSessionName() 获取新的会话名称（可选）。去除首尾空白后需同时满足不超过 60 个字符且不超过 128 字节（约 42 个汉字），不允许纯空白；只在 SessionConfig 不传时必填
 * @method void setSessionName(string $SessionName) 设置新的会话名称（可选）。去除首尾空白后需同时满足不超过 60 个字符且不超过 128 字节（约 42 个汉字），不允许纯空白；只在 SessionConfig 不传时必填
 * @method SessionConfig getSessionConfig() 获取会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs。
 * @method void setSessionConfig(SessionConfig $SessionConfig) 设置会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs。
 */
class ModifyAgentSessionRequest extends AbstractModel
{
    /**
     * @var string 会话 ID（必填）
     */
    public $SessionId;

    /**
     * @var string Agent 业务 ID（必填），用于归属校验，必须与会话原绑定的 Agent 一致
     */
    public $AgentId;

    /**
     * @var string 新的会话名称（可选）。去除首尾空白后需同时满足不超过 60 个字符且不超过 128 字节（约 42 个汉字），不允许纯空白；只在 SessionConfig 不传时必填
     */
    public $SessionName;

    /**
     * @var SessionConfig 会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs。
     */
    public $SessionConfig;

    /**
     * @param string $SessionId 会话 ID（必填）
     * @param string $AgentId Agent 业务 ID（必填），用于归属校验，必须与会话原绑定的 Agent 一致
     * @param string $SessionName 新的会话名称（可选）。去除首尾空白后需同时满足不超过 60 个字符且不超过 128 字节（约 42 个汉字），不允许纯空白；只在 SessionConfig 不传时必填
     * @param SessionConfig $SessionConfig 会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs。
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
        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("AgentId",$param) and $param["AgentId"] !== null) {
            $this->AgentId = $param["AgentId"];
        }

        if (array_key_exists("SessionName",$param) and $param["SessionName"] !== null) {
            $this->SessionName = $param["SessionName"];
        }

        if (array_key_exists("SessionConfig",$param) and $param["SessionConfig"] !== null) {
            $this->SessionConfig = new SessionConfig();
            $this->SessionConfig->deserialize($param["SessionConfig"]);
        }
    }
}
