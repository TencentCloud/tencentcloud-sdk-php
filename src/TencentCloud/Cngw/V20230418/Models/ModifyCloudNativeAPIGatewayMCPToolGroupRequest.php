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
 * ModifyCloudNativeAPIGatewayMCPToolGroup请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例ID</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例ID</p>
 * @method string getGroupId() 获取<p>MCP Tool分组ID</p>
 * @method void setGroupId(string $GroupId) 设置<p>MCP Tool分组ID</p>
 * @method string getConflictStrategy() 获取<p>MCP Tool分组的命名冲突处理策略</p>
 * @method void setConflictStrategy(string $ConflictStrategy) 设置<p>MCP Tool分组的命名冲突处理策略</p>
 * @method string getDescription() 获取<p>MCP Tool分组的描述</p>
 * @method void setDescription(string $Description) 设置<p>MCP Tool分组的描述</p>
 * @method string getDisplayName() 获取<p>MCP Tool分组的展示名称</p>
 * @method void setDisplayName(string $DisplayName) 设置<p>MCP Tool分组的展示名称</p>
 * @method integer getToolCountLimit() 获取<p>MCP Tool分组内的工具数量上限</p>
 * @method void setToolCountLimit(integer $ToolCountLimit) 设置<p>MCP Tool分组内的工具数量上限</p>
 */
class ModifyCloudNativeAPIGatewayMCPToolGroupRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例ID</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP Tool分组ID</p>
     */
    public $GroupId;

    /**
     * @var string <p>MCP Tool分组的命名冲突处理策略</p>
     */
    public $ConflictStrategy;

    /**
     * @var string <p>MCP Tool分组的描述</p>
     */
    public $Description;

    /**
     * @var string <p>MCP Tool分组的展示名称</p>
     */
    public $DisplayName;

    /**
     * @var integer <p>MCP Tool分组内的工具数量上限</p>
     */
    public $ToolCountLimit;

    /**
     * @param string $GatewayId <p>网关实例ID</p>
     * @param string $GroupId <p>MCP Tool分组ID</p>
     * @param string $ConflictStrategy <p>MCP Tool分组的命名冲突处理策略</p>
     * @param string $Description <p>MCP Tool分组的描述</p>
     * @param string $DisplayName <p>MCP Tool分组的展示名称</p>
     * @param integer $ToolCountLimit <p>MCP Tool分组内的工具数量上限</p>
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

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("ConflictStrategy",$param) and $param["ConflictStrategy"] !== null) {
            $this->ConflictStrategy = $param["ConflictStrategy"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("ToolCountLimit",$param) and $param["ToolCountLimit"] !== null) {
            $this->ToolCountLimit = $param["ToolCountLimit"];
        }
    }
}
