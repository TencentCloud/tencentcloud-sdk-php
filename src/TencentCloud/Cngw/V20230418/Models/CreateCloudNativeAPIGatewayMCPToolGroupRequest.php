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
 * CreateCloudNativeAPIGatewayMCPToolGroup请求参数结构体
 *
 * @method string getDisplayName() 获取<p>MCP分组的展示名称</p>
 * @method void setDisplayName(string $DisplayName) 设置<p>MCP分组的展示名称</p>
 * @method string getGatewayId() 获取<p>网关实例ID</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例ID</p>
 * @method string getName() 获取<p>MCP 分组名称</p>
 * @method void setName(string $Name) 设置<p>MCP 分组名称</p>
 * @method string getConflictStrategy() 获取<p>Tool名称冲突处理策略</p><p>枚举值：</p><ul><li>AutoPrefix： 分组内已有的同名tool时自动增加MCP 名称作为前缀</li><li>Reject： 不允许存在同名的Tool</li></ul>
 * @method void setConflictStrategy(string $ConflictStrategy) 设置<p>Tool名称冲突处理策略</p><p>枚举值：</p><ul><li>AutoPrefix： 分组内已有的同名tool时自动增加MCP 名称作为前缀</li><li>Reject： 不允许存在同名的Tool</li></ul>
 * @method string getDescription() 获取<p>MCP分组描述</p>
 * @method void setDescription(string $Description) 设置<p>MCP分组描述</p>
 * @method integer getToolCountLimit() 获取<p>MCP 分组内的允许的最大工具数量</p><p>取值范围：[1, 100]</p>
 * @method void setToolCountLimit(integer $ToolCountLimit) 设置<p>MCP 分组内的允许的最大工具数量</p><p>取值范围：[1, 100]</p>
 */
class CreateCloudNativeAPIGatewayMCPToolGroupRequest extends AbstractModel
{
    /**
     * @var string <p>MCP分组的展示名称</p>
     */
    public $DisplayName;

    /**
     * @var string <p>网关实例ID</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP 分组名称</p>
     */
    public $Name;

    /**
     * @var string <p>Tool名称冲突处理策略</p><p>枚举值：</p><ul><li>AutoPrefix： 分组内已有的同名tool时自动增加MCP 名称作为前缀</li><li>Reject： 不允许存在同名的Tool</li></ul>
     */
    public $ConflictStrategy;

    /**
     * @var string <p>MCP分组描述</p>
     */
    public $Description;

    /**
     * @var integer <p>MCP 分组内的允许的最大工具数量</p><p>取值范围：[1, 100]</p>
     */
    public $ToolCountLimit;

    /**
     * @param string $DisplayName <p>MCP分组的展示名称</p>
     * @param string $GatewayId <p>网关实例ID</p>
     * @param string $Name <p>MCP 分组名称</p>
     * @param string $ConflictStrategy <p>Tool名称冲突处理策略</p><p>枚举值：</p><ul><li>AutoPrefix： 分组内已有的同名tool时自动增加MCP 名称作为前缀</li><li>Reject： 不允许存在同名的Tool</li></ul>
     * @param string $Description <p>MCP分组描述</p>
     * @param integer $ToolCountLimit <p>MCP 分组内的允许的最大工具数量</p><p>取值范围：[1, 100]</p>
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
        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }

        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("ConflictStrategy",$param) and $param["ConflictStrategy"] !== null) {
            $this->ConflictStrategy = $param["ConflictStrategy"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ToolCountLimit",$param) and $param["ToolCountLimit"] !== null) {
            $this->ToolCountLimit = $param["ToolCountLimit"];
        }
    }
}
