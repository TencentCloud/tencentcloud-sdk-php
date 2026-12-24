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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * StartSandboxInstance请求参数结构体
 *
 * @method string getToolId() 获取<p>沙箱工具 ID，与 ToolName 至少有一个要填</p>
 * @method void setToolId(string $ToolId) 设置<p>沙箱工具 ID，与 ToolName 至少有一个要填</p>
 * @method string getToolName() 获取<p>沙箱工具名称，与 ToolId 至少有一个要填</p>
 * @method void setToolName(string $ToolName) 设置<p>沙箱工具名称，与 ToolId 至少有一个要填</p>
 * @method string getSourceInstanceId() 获取<p>待克隆的源沙箱 ID</p>
 * @method void setSourceInstanceId(string $SourceInstanceId) 设置<p>待克隆的源沙箱 ID</p>
 * @method string getSnapshotId() 获取<p>待启动的沙箱快照 ID</p>
 * @method void setSnapshotId(string $SnapshotId) 设置<p>待启动的沙箱快照 ID</p>
 * @method string getTimeout() 获取<p>超时时间，超过这个时间就自动回收实例。支持格式：5m、300s、1h 等，默认 5m。最小 30s，最大 24h</p>
 * @method void setTimeout(string $Timeout) 设置<p>超时时间，超过这个时间就自动回收实例。支持格式：5m、300s、1h 等，默认 5m。最小 30s，最大 24h</p>
 * @method string getClientToken() 获取<p>幂等性 Token，长度不超过 64 字符</p>
 * @method void setClientToken(string $ClientToken) 设置<p>幂等性 Token，长度不超过 64 字符</p>
 * @method array getMountOptions() 获取<p>沙箱实例存储挂载配置</p>
 * @method void setMountOptions(array $MountOptions) 设置<p>沙箱实例存储挂载配置</p>
 * @method CustomConfiguration getCustomConfiguration() 获取<p>沙箱实例自定义配置</p>
 * @method void setCustomConfiguration(CustomConfiguration $CustomConfiguration) 设置<p>沙箱实例自定义配置</p>
 * @method string getAuthMode() 获取<p>沙箱访问认证模式</p><p>枚举值：</p><ul><li>DEFAULT： 默认，即TOKEN认证</li><li>TOKEN： Token认证，即所有端口访问都需携带Token</li><li>NONE： 免认证，即所有端口访问无需携带Token</li><li>PUBLIC： 公开模式，即ENVD管理端口（49983）访问需携带Token，其他端口无需携带Token</li></ul><p>默认值：DEFAULT</p>
 * @method void setAuthMode(string $AuthMode) 设置<p>沙箱访问认证模式</p><p>枚举值：</p><ul><li>DEFAULT： 默认，即TOKEN认证</li><li>TOKEN： Token认证，即所有端口访问都需携带Token</li><li>NONE： 免认证，即所有端口访问无需携带Token</li><li>PUBLIC： 公开模式，即ENVD管理端口（49983）访问需携带Token，其他端口无需携带Token</li></ul><p>默认值：DEFAULT</p>
 * @method array getMetadata() 获取<p>沙箱元数据</p>
 * @method void setMetadata(array $Metadata) 设置<p>沙箱元数据</p>
 * @method array getStorageMounts() 获取<p>启动沙箱实例时追加挂载规则，仅支持 volume、cfs、cos、image</p>
 * @method void setStorageMounts(array $StorageMounts) 设置<p>启动沙箱实例时追加挂载规则，仅支持 volume、cfs、cos、image</p>
 * @method string getStartMode() 获取<p>实例启动模式。DEFAULT：使用原有同步创建流程，为默认值；WAIT_UNTIL_HEALTHY：使用持久化后台创建流程，受理后可能返回 STARTING，需查询实例状态确认最终结果，当前仅支持WAA沙箱和GPU沙箱。</p>
 * @method void setStartMode(string $StartMode) 设置<p>实例启动模式。DEFAULT：使用原有同步创建流程，为默认值；WAIT_UNTIL_HEALTHY：使用持久化后台创建流程，受理后可能返回 STARTING，需查询实例状态确认最终结果，当前仅支持WAA沙箱和GPU沙箱。</p>
 * @method ComputerConfiguration getComputerConfiguration() 获取<p>桌面电脑环境类沙箱配置</p>
 * @method void setComputerConfiguration(ComputerConfiguration $ComputerConfiguration) 设置<p>桌面电脑环境类沙箱配置</p>
 * @method string getQuotaGroupId() 获取<p>指定配额组</p>
 * @method void setQuotaGroupId(string $QuotaGroupId) 设置<p>指定配额组</p>
 */
class StartSandboxInstanceRequest extends AbstractModel
{
    /**
     * @var string <p>沙箱工具 ID，与 ToolName 至少有一个要填</p>
     */
    public $ToolId;

    /**
     * @var string <p>沙箱工具名称，与 ToolId 至少有一个要填</p>
     */
    public $ToolName;

    /**
     * @var string <p>待克隆的源沙箱 ID</p>
     */
    public $SourceInstanceId;

    /**
     * @var string <p>待启动的沙箱快照 ID</p>
     */
    public $SnapshotId;

    /**
     * @var string <p>超时时间，超过这个时间就自动回收实例。支持格式：5m、300s、1h 等，默认 5m。最小 30s，最大 24h</p>
     */
    public $Timeout;

    /**
     * @var string <p>幂等性 Token，长度不超过 64 字符</p>
     */
    public $ClientToken;

    /**
     * @var array <p>沙箱实例存储挂载配置</p>
     */
    public $MountOptions;

    /**
     * @var CustomConfiguration <p>沙箱实例自定义配置</p>
     */
    public $CustomConfiguration;

    /**
     * @var string <p>沙箱访问认证模式</p><p>枚举值：</p><ul><li>DEFAULT： 默认，即TOKEN认证</li><li>TOKEN： Token认证，即所有端口访问都需携带Token</li><li>NONE： 免认证，即所有端口访问无需携带Token</li><li>PUBLIC： 公开模式，即ENVD管理端口（49983）访问需携带Token，其他端口无需携带Token</li></ul><p>默认值：DEFAULT</p>
     */
    public $AuthMode;

    /**
     * @var array <p>沙箱元数据</p>
     */
    public $Metadata;

    /**
     * @var array <p>启动沙箱实例时追加挂载规则，仅支持 volume、cfs、cos、image</p>
     */
    public $StorageMounts;

    /**
     * @var string <p>实例启动模式。DEFAULT：使用原有同步创建流程，为默认值；WAIT_UNTIL_HEALTHY：使用持久化后台创建流程，受理后可能返回 STARTING，需查询实例状态确认最终结果，当前仅支持WAA沙箱和GPU沙箱。</p>
     */
    public $StartMode;

    /**
     * @var ComputerConfiguration <p>桌面电脑环境类沙箱配置</p>
     */
    public $ComputerConfiguration;

    /**
     * @var string <p>指定配额组</p>
     */
    public $QuotaGroupId;

    /**
     * @param string $ToolId <p>沙箱工具 ID，与 ToolName 至少有一个要填</p>
     * @param string $ToolName <p>沙箱工具名称，与 ToolId 至少有一个要填</p>
     * @param string $SourceInstanceId <p>待克隆的源沙箱 ID</p>
     * @param string $SnapshotId <p>待启动的沙箱快照 ID</p>
     * @param string $Timeout <p>超时时间，超过这个时间就自动回收实例。支持格式：5m、300s、1h 等，默认 5m。最小 30s，最大 24h</p>
     * @param string $ClientToken <p>幂等性 Token，长度不超过 64 字符</p>
     * @param array $MountOptions <p>沙箱实例存储挂载配置</p>
     * @param CustomConfiguration $CustomConfiguration <p>沙箱实例自定义配置</p>
     * @param string $AuthMode <p>沙箱访问认证模式</p><p>枚举值：</p><ul><li>DEFAULT： 默认，即TOKEN认证</li><li>TOKEN： Token认证，即所有端口访问都需携带Token</li><li>NONE： 免认证，即所有端口访问无需携带Token</li><li>PUBLIC： 公开模式，即ENVD管理端口（49983）访问需携带Token，其他端口无需携带Token</li></ul><p>默认值：DEFAULT</p>
     * @param array $Metadata <p>沙箱元数据</p>
     * @param array $StorageMounts <p>启动沙箱实例时追加挂载规则，仅支持 volume、cfs、cos、image</p>
     * @param string $StartMode <p>实例启动模式。DEFAULT：使用原有同步创建流程，为默认值；WAIT_UNTIL_HEALTHY：使用持久化后台创建流程，受理后可能返回 STARTING，需查询实例状态确认最终结果，当前仅支持WAA沙箱和GPU沙箱。</p>
     * @param ComputerConfiguration $ComputerConfiguration <p>桌面电脑环境类沙箱配置</p>
     * @param string $QuotaGroupId <p>指定配额组</p>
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
        if (array_key_exists("ToolId",$param) and $param["ToolId"] !== null) {
            $this->ToolId = $param["ToolId"];
        }

        if (array_key_exists("ToolName",$param) and $param["ToolName"] !== null) {
            $this->ToolName = $param["ToolName"];
        }

        if (array_key_exists("SourceInstanceId",$param) and $param["SourceInstanceId"] !== null) {
            $this->SourceInstanceId = $param["SourceInstanceId"];
        }

        if (array_key_exists("SnapshotId",$param) and $param["SnapshotId"] !== null) {
            $this->SnapshotId = $param["SnapshotId"];
        }

        if (array_key_exists("Timeout",$param) and $param["Timeout"] !== null) {
            $this->Timeout = $param["Timeout"];
        }

        if (array_key_exists("ClientToken",$param) and $param["ClientToken"] !== null) {
            $this->ClientToken = $param["ClientToken"];
        }

        if (array_key_exists("MountOptions",$param) and $param["MountOptions"] !== null) {
            $this->MountOptions = [];
            foreach ($param["MountOptions"] as $key => $value){
                $obj = new MountOption();
                $obj->deserialize($value);
                array_push($this->MountOptions, $obj);
            }
        }

        if (array_key_exists("CustomConfiguration",$param) and $param["CustomConfiguration"] !== null) {
            $this->CustomConfiguration = new CustomConfiguration();
            $this->CustomConfiguration->deserialize($param["CustomConfiguration"]);
        }

        if (array_key_exists("AuthMode",$param) and $param["AuthMode"] !== null) {
            $this->AuthMode = $param["AuthMode"];
        }

        if (array_key_exists("Metadata",$param) and $param["Metadata"] !== null) {
            $this->Metadata = [];
            foreach ($param["Metadata"] as $key => $value){
                $obj = new MetadataVar();
                $obj->deserialize($value);
                array_push($this->Metadata, $obj);
            }
        }

        if (array_key_exists("StorageMounts",$param) and $param["StorageMounts"] !== null) {
            $this->StorageMounts = [];
            foreach ($param["StorageMounts"] as $key => $value){
                $obj = new StorageMount();
                $obj->deserialize($value);
                array_push($this->StorageMounts, $obj);
            }
        }

        if (array_key_exists("StartMode",$param) and $param["StartMode"] !== null) {
            $this->StartMode = $param["StartMode"];
        }

        if (array_key_exists("ComputerConfiguration",$param) and $param["ComputerConfiguration"] !== null) {
            $this->ComputerConfiguration = new ComputerConfiguration();
            $this->ComputerConfiguration->deserialize($param["ComputerConfiguration"]);
        }

        if (array_key_exists("QuotaGroupId",$param) and $param["QuotaGroupId"] !== null) {
            $this->QuotaGroupId = $param["QuotaGroupId"];
        }
    }
}
