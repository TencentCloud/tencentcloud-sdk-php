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
 * 一条会话级 MCP 声明，connectorId 与 name+mcpJson 二选一
 *
 * @method string getConnectorId() 获取连接器 id（简写形态必填，与 mcpJson 互斥）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConnectorId(string $ConnectorId) 设置连接器 id（简写形态必填，与 mcpJson 互斥）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取条目名（自定义形态必填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置条目名（自定义形态必填）
注意：此字段可能返回 null，表示取不到有效值。
 * @method SessionConfigMCPJson getMcpJson() 获取自定义 MCP 配置原文（对象形态，≤64KB，{"mcpServers":{...}}）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMcpJson(SessionConfigMCPJson $McpJson) 设置自定义 MCP 配置原文（对象形态，≤64KB，{"mcpServers":{...}}）
注意：此字段可能返回 null，表示取不到有效值。
 */
class SessionConfigMCP extends AbstractModel
{
    /**
     * @var string 连接器 id（简写形态必填，与 mcpJson 互斥）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConnectorId;

    /**
     * @var string 条目名（自定义形态必填）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var SessionConfigMCPJson 自定义 MCP 配置原文（对象形态，≤64KB，{"mcpServers":{...}}）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $McpJson;

    /**
     * @param string $ConnectorId 连接器 id（简写形态必填，与 mcpJson 互斥）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name 条目名（自定义形态必填）
注意：此字段可能返回 null，表示取不到有效值。
     * @param SessionConfigMCPJson $McpJson 自定义 MCP 配置原文（对象形态，≤64KB，{"mcpServers":{...}}）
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
        if (array_key_exists("ConnectorId",$param) and $param["ConnectorId"] !== null) {
            $this->ConnectorId = $param["ConnectorId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("McpJson",$param) and $param["McpJson"] !== null) {
            $this->McpJson = new SessionConfigMCPJson();
            $this->McpJson->deserialize($param["McpJson"]);
        }
    }
}
