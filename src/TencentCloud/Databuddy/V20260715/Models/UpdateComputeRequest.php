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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateCompute请求参数结构体
 *
 * @method string getWorkspaceId() 获取<p>工作空间 ID</p>
 * @method void setWorkspaceId(string $WorkspaceId) 设置<p>工作空间 ID</p>
 * @method string getComputeResourceId() 获取计算资源 ID，可通过 ListComputes 接口获取（返回字段 Items[].BasicInfo.ResourceId）。替代已废弃的 ResourceId；过渡期 ComputeResourceId 与 ResourceId 至少传一个，同时传时必须一致
 * @method void setComputeResourceId(string $ComputeResourceId) 设置计算资源 ID，可通过 ListComputes 接口获取（返回字段 Items[].BasicInfo.ResourceId）。替代已废弃的 ResourceId；过渡期 ComputeResourceId 与 ResourceId 至少传一个，同时传时必须一致
 * @method ComputeConfig getConfig() 获取<p>资源配置信息</p>
 * @method void setConfig(ComputeConfig $Config) 设置<p>资源配置信息</p>
 * @method string getDescription() 获取<p>描述信息</p>
 * @method void setDescription(string $Description) 设置<p>描述信息</p>
 * @method string getResourceName() 获取<p>计算资源名称</p>
 * @method void setResourceName(string $ResourceName) 设置<p>计算资源名称</p>
 * @method array getUpdateFields() 获取<p>更新字段掩码，空列表表示全量更新，包含 &quot;Config&quot; 触发引擎变配</p>
 * @method void setUpdateFields(array $UpdateFields) 设置<p>更新字段掩码，空列表表示全量更新，包含 &quot;Config&quot; 触发引擎变配</p>
 */
class UpdateComputeRequest extends AbstractModel
{
    /**
     * @var string <p>工作空间 ID</p>
     */
    public $WorkspaceId;

    /**
     * @var string 计算资源 ID，可通过 ListComputes 接口获取（返回字段 Items[].BasicInfo.ResourceId）。替代已废弃的 ResourceId；过渡期 ComputeResourceId 与 ResourceId 至少传一个，同时传时必须一致
     */
    public $ComputeResourceId;

    /**
     * @var ComputeConfig <p>资源配置信息</p>
     */
    public $Config;

    /**
     * @var string <p>描述信息</p>
     */
    public $Description;

    /**
     * @var string <p>计算资源名称</p>
     */
    public $ResourceName;

    /**
     * @var array <p>更新字段掩码，空列表表示全量更新，包含 &quot;Config&quot; 触发引擎变配</p>
     */
    public $UpdateFields;

    /**
     * @param string $WorkspaceId <p>工作空间 ID</p>
     * @param string $ComputeResourceId 计算资源 ID，可通过 ListComputes 接口获取（返回字段 Items[].BasicInfo.ResourceId）。替代已废弃的 ResourceId；过渡期 ComputeResourceId 与 ResourceId 至少传一个，同时传时必须一致
     * @param ComputeConfig $Config <p>资源配置信息</p>
     * @param string $Description <p>描述信息</p>
     * @param string $ResourceName <p>计算资源名称</p>
     * @param array $UpdateFields <p>更新字段掩码，空列表表示全量更新，包含 &quot;Config&quot; 触发引擎变配</p>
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
        if (array_key_exists("WorkspaceId",$param) and $param["WorkspaceId"] !== null) {
            $this->WorkspaceId = $param["WorkspaceId"];
        }

        if (array_key_exists("ComputeResourceId",$param) and $param["ComputeResourceId"] !== null) {
            $this->ComputeResourceId = $param["ComputeResourceId"];
        }

        if (array_key_exists("Config",$param) and $param["Config"] !== null) {
            $this->Config = new ComputeConfig();
            $this->Config->deserialize($param["Config"]);
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("UpdateFields",$param) and $param["UpdateFields"] !== null) {
            $this->UpdateFields = $param["UpdateFields"];
        }
    }
}
