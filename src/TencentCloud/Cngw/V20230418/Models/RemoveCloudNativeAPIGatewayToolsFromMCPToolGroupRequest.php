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
 * RemoveCloudNativeAPIGatewayToolsFromMCPToolGroup请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例ID</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例ID</p>
 * @method string getGroupId() 获取<p>MCP Tool分组的ID</p>
 * @method void setGroupId(string $GroupId) 设置<p>MCP Tool分组的ID</p>
 * @method array getToolIdList() 获取<p>待移除的Tools的ID</p>
 * @method void setToolIdList(array $ToolIdList) 设置<p>待移除的Tools的ID</p>
 */
class RemoveCloudNativeAPIGatewayToolsFromMCPToolGroupRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例ID</p>
     */
    public $GatewayId;

    /**
     * @var string <p>MCP Tool分组的ID</p>
     */
    public $GroupId;

    /**
     * @var array <p>待移除的Tools的ID</p>
     */
    public $ToolIdList;

    /**
     * @param string $GatewayId <p>网关实例ID</p>
     * @param string $GroupId <p>MCP Tool分组的ID</p>
     * @param array $ToolIdList <p>待移除的Tools的ID</p>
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

        if (array_key_exists("ToolIdList",$param) and $param["ToolIdList"] !== null) {
            $this->ToolIdList = $param["ToolIdList"];
        }
    }
}
