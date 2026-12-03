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
 * ModifyAgentVersion请求参数结构体
 *
 * @method string getAgentId() 获取<p>Agent 业务 ID</p>
 * @method void setAgentId(string $AgentId) 设置<p>Agent 业务 ID</p>
 * @method string getVersionId() 获取<p>版本 ID（仅 default 或 test 版本可原地更新，prod 拒绝）</p>
 * @method void setVersionId(string $VersionId) 设置<p>版本 ID（仅 default 或 test 版本可原地更新，prod 拒绝）</p>
 * @method string getManifest() 获取<p>Manifest v2.0 原文（可选；Manifest / Model / Description / SandboxTemplateId / ConnectorSet 五个可选字段至少提供一个）</p>
 * @method void setManifest(string $Manifest) 设置<p>Manifest v2.0 原文（可选；Manifest / Model / Description / SandboxTemplateId / ConnectorSet 五个可选字段至少提供一个）</p>
 * @method string getModel() 获取<p>模型标识（可选）</p>
 * @method void setModel(string $Model) 设置<p>模型标识（可选）</p>
 * @method string getDescription() 获取<p>版本变更说明（可选）</p>
 * @method void setDescription(string $Description) 设置<p>版本变更说明（可选）</p>
 * @method string getSandboxTemplateId() 获取<p>沙箱模板 ID。可选，patch 语义：null 不修改；空串解绑（恢复系统默认模板）；非空时模板须属于当前企业且可用（未删除、状态正常）。</p>
 * @method void setSandboxTemplateId(string $SandboxTemplateId) 设置<p>沙箱模板 ID。可选，patch 语义：null 不修改；空串解绑（恢复系统默认模板）；非空时模板须属于当前企业且可用（未删除、状态正常）。</p>
 * @method array getConnectorSet() 获取<p>该版本最终绑定的连接器集合（全量覆盖语义）：缺省 = 本次不改动连接器绑定；空数组 = 解绑全部连接器；非空 = 物化为 manifest v2 mcp_servers 网关条目，manifest 中不在本集合内的连接器条目会被移除（解绑在服务端闭环，无需调用方改写 Manifest）</p>
 * @method void setConnectorSet(array $ConnectorSet) 设置<p>该版本最终绑定的连接器集合（全量覆盖语义）：缺省 = 本次不改动连接器绑定；空数组 = 解绑全部连接器；非空 = 物化为 manifest v2 mcp_servers 网关条目，manifest 中不在本集合内的连接器条目会被移除（解绑在服务端闭环，无需调用方改写 Manifest）</p>
 */
class ModifyAgentVersionRequest extends AbstractModel
{
    /**
     * @var string <p>Agent 业务 ID</p>
     */
    public $AgentId;

    /**
     * @var string <p>版本 ID（仅 default 或 test 版本可原地更新，prod 拒绝）</p>
     */
    public $VersionId;

    /**
     * @var string <p>Manifest v2.0 原文（可选；Manifest / Model / Description / SandboxTemplateId / ConnectorSet 五个可选字段至少提供一个）</p>
     */
    public $Manifest;

    /**
     * @var string <p>模型标识（可选）</p>
     */
    public $Model;

    /**
     * @var string <p>版本变更说明（可选）</p>
     */
    public $Description;

    /**
     * @var string <p>沙箱模板 ID。可选，patch 语义：null 不修改；空串解绑（恢复系统默认模板）；非空时模板须属于当前企业且可用（未删除、状态正常）。</p>
     */
    public $SandboxTemplateId;

    /**
     * @var array <p>该版本最终绑定的连接器集合（全量覆盖语义）：缺省 = 本次不改动连接器绑定；空数组 = 解绑全部连接器；非空 = 物化为 manifest v2 mcp_servers 网关条目，manifest 中不在本集合内的连接器条目会被移除（解绑在服务端闭环，无需调用方改写 Manifest）</p>
     */
    public $ConnectorSet;

    /**
     * @param string $AgentId <p>Agent 业务 ID</p>
     * @param string $VersionId <p>版本 ID（仅 default 或 test 版本可原地更新，prod 拒绝）</p>
     * @param string $Manifest <p>Manifest v2.0 原文（可选；Manifest / Model / Description / SandboxTemplateId / ConnectorSet 五个可选字段至少提供一个）</p>
     * @param string $Model <p>模型标识（可选）</p>
     * @param string $Description <p>版本变更说明（可选）</p>
     * @param string $SandboxTemplateId <p>沙箱模板 ID。可选，patch 语义：null 不修改；空串解绑（恢复系统默认模板）；非空时模板须属于当前企业且可用（未删除、状态正常）。</p>
     * @param array $ConnectorSet <p>该版本最终绑定的连接器集合（全量覆盖语义）：缺省 = 本次不改动连接器绑定；空数组 = 解绑全部连接器；非空 = 物化为 manifest v2 mcp_servers 网关条目，manifest 中不在本集合内的连接器条目会被移除（解绑在服务端闭环，无需调用方改写 Manifest）</p>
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

        if (array_key_exists("Manifest",$param) and $param["Manifest"] !== null) {
            $this->Manifest = $param["Manifest"];
        }

        if (array_key_exists("Model",$param) and $param["Model"] !== null) {
            $this->Model = $param["Model"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("SandboxTemplateId",$param) and $param["SandboxTemplateId"] !== null) {
            $this->SandboxTemplateId = $param["SandboxTemplateId"];
        }

        if (array_key_exists("ConnectorSet",$param) and $param["ConnectorSet"] !== null) {
            $this->ConnectorSet = [];
            foreach ($param["ConnectorSet"] as $key => $value){
                $obj = new ConnectorRefInput();
                $obj->deserialize($value);
                array_push($this->ConnectorSet, $obj);
            }
        }
    }
}
