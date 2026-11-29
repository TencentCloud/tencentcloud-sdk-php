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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 推理服务信息。
 *
 * @method string getServiceId() 获取<p>推理服务 ID。</p>
 * @method void setServiceId(string $ServiceId) 设置<p>推理服务 ID。</p>
 * @method string getName() 获取<p>推理服务的名称。</p>
 * @method void setName(string $Name) 设置<p>推理服务的名称。</p>
 * @method string getDescription() 获取<p>描述信息。</p>
 * @method void setDescription(string $Description) 设置<p>描述信息。</p>
 * @method integer getListenPort() 获取<p>模型服务监听端口。</p><p>取值范围：[1024, 9999]</p>
 * @method void setListenPort(integer $ListenPort) 设置<p>模型服务监听端口。</p><p>取值范围：[1024, 9999]</p>
 * @method array getRequestPaths() 获取<p>推理服务的请求路径列表。最多支持 20 个路径。</p>
 * @method void setRequestPaths(array $RequestPaths) 设置<p>推理服务的请求路径列表。最多支持 20 个路径。</p>
 * @method array getContainers() 获取<p>推理服务的容器配置。</p>
 * @method void setContainers(array $Containers) 设置<p>推理服务的容器配置。</p>
 * @method InferenceResourceConfig getResourceConfig() 获取<p>推理服务的资源配置。</p>
 * @method void setResourceConfig(InferenceResourceConfig $ResourceConfig) 设置<p>推理服务的资源配置。</p>
 * @method InferenceAffinityConfig getAffinityConfig() 获取<p>推理服务亲和性配置。</p>
 * @method void setAffinityConfig(InferenceAffinityConfig $AffinityConfig) 设置<p>推理服务亲和性配置。</p>
 * @method string getStatus() 获取<p>推理服务状态，包含以下几种状态：<li>Deploying：部署中；</li><li>Running：运行中；</li><li>Stopping：停止中；</li><li>Stopped：已停止；</li><li>Exception：异常；</li><li>Banned：被封禁。</li></p>
 * @method void setStatus(string $Status) 设置<p>推理服务状态，包含以下几种状态：<li>Deploying：部署中；</li><li>Running：运行中；</li><li>Stopping：停止中；</li><li>Stopped：已停止；</li><li>Exception：异常；</li><li>Banned：被封禁。</li></p>
 * @method string getScalingStatus() 获取<p>伸缩状态。取值有：<li>Normal：稳定运行，无进行中的伸缩操作；</li><li>ScalingOut：扩容中；</li><li>ScalingIn：缩容中。</li></p>
 * @method void setScalingStatus(string $ScalingStatus) 设置<p>伸缩状态。取值有：<li>Normal：稳定运行，无进行中的伸缩操作；</li><li>ScalingOut：扩容中；</li><li>ScalingIn：缩容中。</li></p>
 * @method integer getCurrentInstanceCount() 获取<p>当前运行中的实例数量。</p>
 * @method void setCurrentInstanceCount(integer $CurrentInstanceCount) 设置<p>当前运行中的实例数量。</p>
 * @method string getInferenceURL() 获取<p>推理访问地址，可通过链接访问底层模型进行推理。</p>
 * @method void setInferenceURL(string $InferenceURL) 设置<p>推理访问地址，可通过链接访问底层模型进行推理。</p>
 * @method string getCreateTime() 获取<p>创建时间，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method string getUpdateTime() 获取<p>最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
 */
class InferenceService extends AbstractModel
{
    /**
     * @var string <p>推理服务 ID。</p>
     */
    public $ServiceId;

    /**
     * @var string <p>推理服务的名称。</p>
     */
    public $Name;

    /**
     * @var string <p>描述信息。</p>
     */
    public $Description;

    /**
     * @var integer <p>模型服务监听端口。</p><p>取值范围：[1024, 9999]</p>
     */
    public $ListenPort;

    /**
     * @var array <p>推理服务的请求路径列表。最多支持 20 个路径。</p>
     */
    public $RequestPaths;

    /**
     * @var array <p>推理服务的容器配置。</p>
     */
    public $Containers;

    /**
     * @var InferenceResourceConfig <p>推理服务的资源配置。</p>
     */
    public $ResourceConfig;

    /**
     * @var InferenceAffinityConfig <p>推理服务亲和性配置。</p>
     */
    public $AffinityConfig;

    /**
     * @var string <p>推理服务状态，包含以下几种状态：<li>Deploying：部署中；</li><li>Running：运行中；</li><li>Stopping：停止中；</li><li>Stopped：已停止；</li><li>Exception：异常；</li><li>Banned：被封禁。</li></p>
     */
    public $Status;

    /**
     * @var string <p>伸缩状态。取值有：<li>Normal：稳定运行，无进行中的伸缩操作；</li><li>ScalingOut：扩容中；</li><li>ScalingIn：缩容中。</li></p>
     */
    public $ScalingStatus;

    /**
     * @var integer <p>当前运行中的实例数量。</p>
     */
    public $CurrentInstanceCount;

    /**
     * @var string <p>推理访问地址，可通过链接访问底层模型进行推理。</p>
     */
    public $InferenceURL;

    /**
     * @var string <p>创建时间，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     */
    public $CreateTime;

    /**
     * @var string <p>最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     */
    public $UpdateTime;

    /**
     * @param string $ServiceId <p>推理服务 ID。</p>
     * @param string $Name <p>推理服务的名称。</p>
     * @param string $Description <p>描述信息。</p>
     * @param integer $ListenPort <p>模型服务监听端口。</p><p>取值范围：[1024, 9999]</p>
     * @param array $RequestPaths <p>推理服务的请求路径列表。最多支持 20 个路径。</p>
     * @param array $Containers <p>推理服务的容器配置。</p>
     * @param InferenceResourceConfig $ResourceConfig <p>推理服务的资源配置。</p>
     * @param InferenceAffinityConfig $AffinityConfig <p>推理服务亲和性配置。</p>
     * @param string $Status <p>推理服务状态，包含以下几种状态：<li>Deploying：部署中；</li><li>Running：运行中；</li><li>Stopping：停止中；</li><li>Stopped：已停止；</li><li>Exception：异常；</li><li>Banned：被封禁。</li></p>
     * @param string $ScalingStatus <p>伸缩状态。取值有：<li>Normal：稳定运行，无进行中的伸缩操作；</li><li>ScalingOut：扩容中；</li><li>ScalingIn：缩容中。</li></p>
     * @param integer $CurrentInstanceCount <p>当前运行中的实例数量。</p>
     * @param string $InferenceURL <p>推理访问地址，可通过链接访问底层模型进行推理。</p>
     * @param string $CreateTime <p>创建时间，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
     * @param string $UpdateTime <p>最后修改时间，使用 <a href="https://cloud.tencent.com/document/product/266/11732#I">ISO 日期格式</a>。</p>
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
        if (array_key_exists("ServiceId",$param) and $param["ServiceId"] !== null) {
            $this->ServiceId = $param["ServiceId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ListenPort",$param) and $param["ListenPort"] !== null) {
            $this->ListenPort = $param["ListenPort"];
        }

        if (array_key_exists("RequestPaths",$param) and $param["RequestPaths"] !== null) {
            $this->RequestPaths = $param["RequestPaths"];
        }

        if (array_key_exists("Containers",$param) and $param["Containers"] !== null) {
            $this->Containers = [];
            foreach ($param["Containers"] as $key => $value){
                $obj = new InferenceContainerConfig();
                $obj->deserialize($value);
                array_push($this->Containers, $obj);
            }
        }

        if (array_key_exists("ResourceConfig",$param) and $param["ResourceConfig"] !== null) {
            $this->ResourceConfig = new InferenceResourceConfig();
            $this->ResourceConfig->deserialize($param["ResourceConfig"]);
        }

        if (array_key_exists("AffinityConfig",$param) and $param["AffinityConfig"] !== null) {
            $this->AffinityConfig = new InferenceAffinityConfig();
            $this->AffinityConfig->deserialize($param["AffinityConfig"]);
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ScalingStatus",$param) and $param["ScalingStatus"] !== null) {
            $this->ScalingStatus = $param["ScalingStatus"];
        }

        if (array_key_exists("CurrentInstanceCount",$param) and $param["CurrentInstanceCount"] !== null) {
            $this->CurrentInstanceCount = $param["CurrentInstanceCount"];
        }

        if (array_key_exists("InferenceURL",$param) and $param["InferenceURL"] !== null) {
            $this->InferenceURL = $param["InferenceURL"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }
    }
}
