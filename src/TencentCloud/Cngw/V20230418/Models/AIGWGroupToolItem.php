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
 * MCP Tool分组的Tool信息
 *
 * @method string getServerId() 获取<p>MCP Tool所属的MCP Server的ID</p>
 * @method void setServerId(string $ServerId) 设置<p>MCP Tool所属的MCP Server的ID</p>
 * @method string getToolId() 获取<p>MCP Tool的ID</p>
 * @method void setToolId(string $ToolId) 设置<p>MCP Tool的ID</p>
 * @method string getAliasName() 获取<p>MCP Tool在分组内的名称</p>
 * @method void setAliasName(string $AliasName) 设置<p>MCP Tool在分组内的名称</p>
 * @method string getCreateTime() 获取<p>MCP Tool在分组里的添加时间</p><p>参数格式：YYYY-MM-DD HH:mm:ss</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>MCP Tool在分组里的添加时间</p><p>参数格式：YYYY-MM-DD HH:mm:ss</p>
 * @method string getDescription() 获取<p>MCP Tool的描述</p>
 * @method void setDescription(string $Description) 设置<p>MCP Tool的描述</p>
 * @method string getServerName() 获取<p>MCP Tool所属的MCP Server的名称</p>
 * @method void setServerName(string $ServerName) 设置<p>MCP Tool所属的MCP Server的名称</p>
 * @method string getStatus() 获取<p>MCP Tool的状态</p><p>枚举值：</p><ul><li>Enable： 启用</li><li>Disable： 禁用</li></ul>
 * @method void setStatus(string $Status) 设置<p>MCP Tool的状态</p><p>枚举值：</p><ul><li>Enable： 启用</li><li>Disable： 禁用</li></ul>
 * @method string getToolName() 获取<p>MCP Tool的名称</p>
 * @method void setToolName(string $ToolName) 设置<p>MCP Tool的名称</p>
 */
class AIGWGroupToolItem extends AbstractModel
{
    /**
     * @var string <p>MCP Tool所属的MCP Server的ID</p>
     */
    public $ServerId;

    /**
     * @var string <p>MCP Tool的ID</p>
     */
    public $ToolId;

    /**
     * @var string <p>MCP Tool在分组内的名称</p>
     */
    public $AliasName;

    /**
     * @var string <p>MCP Tool在分组里的添加时间</p><p>参数格式：YYYY-MM-DD HH:mm:ss</p>
     */
    public $CreateTime;

    /**
     * @var string <p>MCP Tool的描述</p>
     */
    public $Description;

    /**
     * @var string <p>MCP Tool所属的MCP Server的名称</p>
     */
    public $ServerName;

    /**
     * @var string <p>MCP Tool的状态</p><p>枚举值：</p><ul><li>Enable： 启用</li><li>Disable： 禁用</li></ul>
     */
    public $Status;

    /**
     * @var string <p>MCP Tool的名称</p>
     */
    public $ToolName;

    /**
     * @param string $ServerId <p>MCP Tool所属的MCP Server的ID</p>
     * @param string $ToolId <p>MCP Tool的ID</p>
     * @param string $AliasName <p>MCP Tool在分组内的名称</p>
     * @param string $CreateTime <p>MCP Tool在分组里的添加时间</p><p>参数格式：YYYY-MM-DD HH:mm:ss</p>
     * @param string $Description <p>MCP Tool的描述</p>
     * @param string $ServerName <p>MCP Tool所属的MCP Server的名称</p>
     * @param string $Status <p>MCP Tool的状态</p><p>枚举值：</p><ul><li>Enable： 启用</li><li>Disable： 禁用</li></ul>
     * @param string $ToolName <p>MCP Tool的名称</p>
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
        if (array_key_exists("ServerId",$param) and $param["ServerId"] !== null) {
            $this->ServerId = $param["ServerId"];
        }

        if (array_key_exists("ToolId",$param) and $param["ToolId"] !== null) {
            $this->ToolId = $param["ToolId"];
        }

        if (array_key_exists("AliasName",$param) and $param["AliasName"] !== null) {
            $this->AliasName = $param["AliasName"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ServerName",$param) and $param["ServerName"] !== null) {
            $this->ServerName = $param["ServerName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ToolName",$param) and $param["ToolName"] !== null) {
            $this->ToolName = $param["ToolName"];
        }
    }
}
