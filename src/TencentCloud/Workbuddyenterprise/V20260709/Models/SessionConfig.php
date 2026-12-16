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
 * 会话级临时配置（可选），六类：Skills / Experts / Mcp / SystemPrompt / Model / Envs；只叠加到当前会话，不改 Agent 发布版本、不影响其他会话。
 *
 * @method SessionConfigSkillSet getSkills() 获取会话级 Skill 声明集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSkills(SessionConfigSkillSet $Skills) 设置会话级 Skill 声明集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method SessionConfigExpertSet getExperts() 获取会话级专家声明集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExperts(SessionConfigExpertSet $Experts) 设置会话级专家声明集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method SessionConfigMCPSet getMcp() 获取会话级 MCP 声明集合（connectorId 简写或自定义 mcpJson）；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMcp(SessionConfigMCPSet $Mcp) 设置会话级 MCP 声明集合（connectorId 简写或自定义 mcpJson）；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method SessionConfigSystemPrompt getSystemPrompt() 获取会话级系统提示词调整；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSystemPrompt(SessionConfigSystemPrompt $SystemPrompt) 设置会话级系统提示词调整；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getModel() 获取会话级临时模型覆盖（单值，只有覆盖语义）；空串=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModel(string $Model) 设置会话级临时模型覆盖（单值，只有覆盖语义）；空串=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method SessionConfigEnvSet getEnvs() 获取会话级环境变量集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnvs(SessionConfigEnvSet $Envs) 设置会话级环境变量集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
 */
class SessionConfig extends AbstractModel
{
    /**
     * @var SessionConfigSkillSet 会话级 Skill 声明集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Skills;

    /**
     * @var SessionConfigExpertSet 会话级专家声明集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Experts;

    /**
     * @var SessionConfigMCPSet 会话级 MCP 声明集合（connectorId 简写或自定义 mcpJson）；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Mcp;

    /**
     * @var SessionConfigSystemPrompt 会话级系统提示词调整；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SystemPrompt;

    /**
     * @var string 会话级临时模型覆盖（单值，只有覆盖语义）；空串=不动
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Model;

    /**
     * @var SessionConfigEnvSet 会话级环境变量集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Envs;

    /**
     * @param SessionConfigSkillSet $Skills 会话级 Skill 声明集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     * @param SessionConfigExpertSet $Experts 会话级专家声明集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     * @param SessionConfigMCPSet $Mcp 会话级 MCP 声明集合（connectorId 简写或自定义 mcpJson）；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     * @param SessionConfigSystemPrompt $SystemPrompt 会话级系统提示词调整；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Model 会话级临时模型覆盖（单值，只有覆盖语义）；空串=不动
注意：此字段可能返回 null，表示取不到有效值。
     * @param SessionConfigEnvSet $Envs 会话级环境变量集合；不传=不动
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Skills",$param) and $param["Skills"] !== null) {
            $this->Skills = new SessionConfigSkillSet();
            $this->Skills->deserialize($param["Skills"]);
        }

        if (array_key_exists("Experts",$param) and $param["Experts"] !== null) {
            $this->Experts = new SessionConfigExpertSet();
            $this->Experts->deserialize($param["Experts"]);
        }

        if (array_key_exists("Mcp",$param) and $param["Mcp"] !== null) {
            $this->Mcp = new SessionConfigMCPSet();
            $this->Mcp->deserialize($param["Mcp"]);
        }

        if (array_key_exists("SystemPrompt",$param) and $param["SystemPrompt"] !== null) {
            $this->SystemPrompt = new SessionConfigSystemPrompt();
            $this->SystemPrompt->deserialize($param["SystemPrompt"]);
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Envs",$param) and $param["Envs"] !== null) {
            $this->Envs = new SessionConfigEnvSet();
            $this->Envs->deserialize($param["Envs"]);
        }
    }
}
