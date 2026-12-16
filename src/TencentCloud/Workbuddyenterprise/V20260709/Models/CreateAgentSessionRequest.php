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
 * CreateAgentSession请求参数结构体
 *
 * @method string getAgentId() 获取<p>Agent 业务 ID</p>
 * @method void setAgentId(string $AgentId) 设置<p>Agent 业务 ID</p>
 * @method string getVersionId() 获取<p>指定版本 ID（可选）。非空且合法时固定使用该版本，跳过 routing_config 权重挑选；指定版本需归属同一 Agent 且未被废弃</p>
 * @method void setVersionId(string $VersionId) 设置<p>指定版本 ID（可选）。非空且合法时固定使用该版本，跳过 routing_config 权重挑选；指定版本需归属同一 Agent 且未被废弃</p>
 * @method string getMetricEntry() 获取<p>会话创建来源，仅用于监控统计，不参与鉴权。</p><p>page 表示页面端，adk 表示 ADK/API；不传或无法识别时统计为 unknown。</p>
 * @method void setMetricEntry(string $MetricEntry) 设置<p>会话创建来源，仅用于监控统计，不参与鉴权。</p><p>page 表示页面端，adk 表示 ADK/API；不传或无法识别时统计为 unknown。</p>
 * @method SessionConfig getSessionConfig() 获取会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs；只叠加到当前会话，不改 Agent 发布版本、不影响其他会话。
 * @method void setSessionConfig(SessionConfig $SessionConfig) 设置会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs；只叠加到当前会话，不改 Agent 发布版本、不影响其他会话。
 */
class CreateAgentSessionRequest extends AbstractModel
{
    /**
     * @var string <p>Agent 业务 ID</p>
     */
    public $AgentId;

    /**
     * @var string <p>指定版本 ID（可选）。非空且合法时固定使用该版本，跳过 routing_config 权重挑选；指定版本需归属同一 Agent 且未被废弃</p>
     */
    public $VersionId;

    /**
     * @var string <p>会话创建来源，仅用于监控统计，不参与鉴权。</p><p>page 表示页面端，adk 表示 ADK/API；不传或无法识别时统计为 unknown。</p>
     */
    public $MetricEntry;

    /**
     * @var SessionConfig 会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs；只叠加到当前会话，不改 Agent 发布版本、不影响其他会话。
     */
    public $SessionConfig;

    /**
     * @param string $AgentId <p>Agent 业务 ID</p>
     * @param string $VersionId <p>指定版本 ID（可选）。非空且合法时固定使用该版本，跳过 routing_config 权重挑选；指定版本需归属同一 Agent 且未被废弃</p>
     * @param string $MetricEntry <p>会话创建来源，仅用于监控统计，不参与鉴权。</p><p>page 表示页面端，adk 表示 ADK/API；不传或无法识别时统计为 unknown。</p>
     * @param SessionConfig $SessionConfig 会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs；只叠加到当前会话，不改 Agent 发布版本、不影响其他会话。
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

        if (array_key_exists("VersionId",$param) and $param["VersionId"] !== null) {
            $this->VersionId = $param["VersionId"];
        }

        if (array_key_exists("MetricEntry",$param) and $param["MetricEntry"] !== null) {
            $this->MetricEntry = $param["MetricEntry"];
        }

        if (array_key_exists("SessionConfig",$param) and $param["SessionConfig"] !== null) {
            $this->SessionConfig = new SessionConfig();
            $this->SessionConfig->deserialize($param["SessionConfig"]);
        }
    }
}
