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
 * MCP Tool分组信息
 *
 * @method string getConflictStrategy() 获取<p>MCP Tool分组的冲突处理策略</p>
 * @method void setConflictStrategy(string $ConflictStrategy) 设置<p>MCP Tool分组的冲突处理策略</p>
 * @method string getCreateTime() 获取<p>MCP Tool分组的创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>MCP Tool分组的创建时间</p>
 * @method string getDescription() 获取<p>MCP Tool分组的描述</p>
 * @method void setDescription(string $Description) 设置<p>MCP Tool分组的描述</p>
 * @method string getDisplayName() 获取<p>MCP Tool分组的展示名称</p>
 * @method void setDisplayName(string $DisplayName) 设置<p>MCP Tool分组的展示名称</p>
 * @method string getGroupId() 获取<p>MCP Tool分组ID</p>
 * @method void setGroupId(string $GroupId) 设置<p>MCP Tool分组ID</p>
 * @method string getMCPEndpoint() 获取<p>MCP Tool的访问端点</p>
 * @method void setMCPEndpoint(string $MCPEndpoint) 设置<p>MCP Tool的访问端点</p>
 * @method string getName() 获取<p>MCP Tool分组名称</p>
 * @method void setName(string $Name) 设置<p>MCP Tool分组名称</p>
 * @method string getStatus() 获取<p>MCP Tool分组的状态</p><p>枚举值：</p><ul><li>Online： 在线</li><li>Offline： 下线</li><li>Error： 健康检查失败</li></ul>
 * @method void setStatus(string $Status) 设置<p>MCP Tool分组的状态</p><p>枚举值：</p><ul><li>Online： 在线</li><li>Offline： 下线</li><li>Error： 健康检查失败</li></ul>
 * @method integer getToolCountLimit() 获取<p>MCP Tool分组的工具数量上限</p>
 * @method void setToolCountLimit(integer $ToolCountLimit) 设置<p>MCP Tool分组的工具数量上限</p>
 * @method string getUpdateTime() 获取<p>MCP Tool分组的修改时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>MCP Tool分组的修改时间</p>
 */
class AIGWToolGroup extends AbstractModel
{
    /**
     * @var string <p>MCP Tool分组的冲突处理策略</p>
     */
    public $ConflictStrategy;

    /**
     * @var string <p>MCP Tool分组的创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>MCP Tool分组的描述</p>
     */
    public $Description;

    /**
     * @var string <p>MCP Tool分组的展示名称</p>
     */
    public $DisplayName;

    /**
     * @var string <p>MCP Tool分组ID</p>
     */
    public $GroupId;

    /**
     * @var string <p>MCP Tool的访问端点</p>
     */
    public $MCPEndpoint;

    /**
     * @var string <p>MCP Tool分组名称</p>
     */
    public $Name;

    /**
     * @var string <p>MCP Tool分组的状态</p><p>枚举值：</p><ul><li>Online： 在线</li><li>Offline： 下线</li><li>Error： 健康检查失败</li></ul>
     */
    public $Status;

    /**
     * @var integer <p>MCP Tool分组的工具数量上限</p>
     */
    public $ToolCountLimit;

    /**
     * @var string <p>MCP Tool分组的修改时间</p>
     */
    public $UpdateTime;

    /**
     * @param string $ConflictStrategy <p>MCP Tool分组的冲突处理策略</p>
     * @param string $CreateTime <p>MCP Tool分组的创建时间</p>
     * @param string $Description <p>MCP Tool分组的描述</p>
     * @param string $DisplayName <p>MCP Tool分组的展示名称</p>
     * @param string $GroupId <p>MCP Tool分组ID</p>
     * @param string $MCPEndpoint <p>MCP Tool的访问端点</p>
     * @param string $Name <p>MCP Tool分组名称</p>
     * @param string $Status <p>MCP Tool分组的状态</p><p>枚举值：</p><ul><li>Online： 在线</li><li>Offline： 下线</li><li>Error： 健康检查失败</li></ul>
     * @param integer $ToolCountLimit <p>MCP Tool分组的工具数量上限</p>
     * @param string $UpdateTime <p>MCP Tool分组的修改时间</p>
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
        if (array_key_exists("ConflictStrategy",$param) and $param["ConflictStrategy"] !== null) {
            $this->ConflictStrategy = $param["ConflictStrategy"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("MCPEndpoint",$param) and $param["MCPEndpoint"] !== null) {
            $this->MCPEndpoint = $param["MCPEndpoint"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ToolCountLimit",$param) and $param["ToolCountLimit"] !== null) {
            $this->ToolCountLimit = $param["ToolCountLimit"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
