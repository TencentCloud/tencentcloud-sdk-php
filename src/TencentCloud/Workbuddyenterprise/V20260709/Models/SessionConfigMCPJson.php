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
 * 自定义 MCP 配置原文（JSON 对象，仅允许 mcpServers，形如 {"mcpServers":{...}}）
 *
 * @method string getMcpServers() 获取mcpServers 映射（JSON Map：key 为 server 名，value 为 {type,url,headers} 对象）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMcpServers(string $McpServers) 设置mcpServers 映射（JSON Map：key 为 server 名，value 为 {type,url,headers} 对象）
注意：此字段可能返回 null，表示取不到有效值。
 */
class SessionConfigMCPJson extends AbstractModel
{
    /**
     * @var string mcpServers 映射（JSON Map：key 为 server 名，value 为 {type,url,headers} 对象）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $McpServers;

    /**
     * @param string $McpServers mcpServers 映射（JSON Map：key 为 server 名，value 为 {type,url,headers} 对象）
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
        if (array_key_exists("McpServers",$param) and $param["McpServers"] !== null) {
            $this->McpServers = $param["McpServers"];
        }
    }
}
