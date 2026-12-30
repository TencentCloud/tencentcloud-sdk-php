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
namespace TencentCloud\Tem\V20210701\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateEnvironment请求参数结构体
 *
 * @method string getEnvironmentName() 获取环境名称
 * @method void setEnvironmentName(string $EnvironmentName) 设置环境名称
 * @method string getDescription() 获取环境描述
 * @method void setDescription(string $Description) 设置环境描述
 * @method string getVpc() 获取私有网络名称
 * @method void setVpc(string $Vpc) 设置私有网络名称
 * @method array getSubnetIds() 获取子网列表
 * @method void setSubnetIds(array $SubnetIds) 设置子网列表
 * @method string getK8sVersion() 获取Kubernetes 版本号，如 1.16.9
 * @method void setK8sVersion(string $K8sVersion) 设置Kubernetes 版本号，如 1.16.9
 * @method integer getSourceChannel() 获取来源渠道
 * @method void setSourceChannel(integer $SourceChannel) 设置来源渠道
 * @method boolean getEnableTswTraceService() 获取是否开启tsw服务。默认值：false
 * @method void setEnableTswTraceService(boolean $EnableTswTraceService) 设置是否开启tsw服务。默认值：false
 * @method array getTags() 获取标签
 * @method void setTags(array $Tags) 设置标签
 * @method string getEnvType() 获取环境类型：test、pre、prod。默认值：prod
 * @method void setEnvType(string $EnvType) 设置环境类型：test、pre、prod。默认值：prod
 * @method string getCreateRegion() 获取创建环境的region
 * @method void setCreateRegion(string $CreateRegion) 设置创建环境的region
 * @method boolean getSetupVpc() 获取是否创建私有网络.默认值:true
 * @method void setSetupVpc(boolean $SetupVpc) 设置是否创建私有网络.默认值:true
 * @method boolean getSetupPrometheus() 获取是否创建 Prometheus 实例。默认值：false
 * @method void setSetupPrometheus(boolean $SetupPrometheus) 设置是否创建 Prometheus 实例。默认值：false
 * @method string getPrometheusId() 获取Prometheus 实例 ID，可在 Prometheus 控制台实例列表中查看，或通过 Prometheus 实例列表接口获取
 * @method void setPrometheusId(string $PrometheusId) 设置Prometheus 实例 ID，可在 Prometheus 控制台实例列表中查看，或通过 Prometheus 实例列表接口获取
 * @method string getApmId() 获取APM 实例 ID，可在 APM 控制台实例列表中查看，或通过 APM 实例列表接口获取
 * @method void setApmId(string $ApmId) 设置APM 实例 ID，可在 APM 控制台实例列表中查看，或通过 APM 实例列表接口获取
 */
class CreateEnvironmentRequest extends AbstractModel
{
    /**
     * @var string 环境名称
     */
    public $EnvironmentName;

    /**
     * @var string 环境描述
     */
    public $Description;

    /**
     * @var string 私有网络名称
     */
    public $Vpc;

    /**
     * @var array 子网列表
     */
    public $SubnetIds;

    /**
     * @var string Kubernetes 版本号，如 1.16.9
     */
    public $K8sVersion;

    /**
     * @var integer 来源渠道
     */
    public $SourceChannel;

    /**
     * @var boolean 是否开启tsw服务。默认值：false
     */
    public $EnableTswTraceService;

    /**
     * @var array 标签
     */
    public $Tags;

    /**
     * @var string 环境类型：test、pre、prod。默认值：prod
     */
    public $EnvType;

    /**
     * @var string 创建环境的region
     */
    public $CreateRegion;

    /**
     * @var boolean 是否创建私有网络.默认值:true
     */
    public $SetupVpc;

    /**
     * @var boolean 是否创建 Prometheus 实例。默认值：false
     */
    public $SetupPrometheus;

    /**
     * @var string Prometheus 实例 ID，可在 Prometheus 控制台实例列表中查看，或通过 Prometheus 实例列表接口获取
     */
    public $PrometheusId;

    /**
     * @var string APM 实例 ID，可在 APM 控制台实例列表中查看，或通过 APM 实例列表接口获取
     */
    public $ApmId;

    /**
     * @param string $EnvironmentName 环境名称
     * @param string $Description 环境描述
     * @param string $Vpc 私有网络名称
     * @param array $SubnetIds 子网列表
     * @param string $K8sVersion Kubernetes 版本号，如 1.16.9
     * @param integer $SourceChannel 来源渠道
     * @param boolean $EnableTswTraceService 是否开启tsw服务。默认值：false
     * @param array $Tags 标签
     * @param string $EnvType 环境类型：test、pre、prod。默认值：prod
     * @param string $CreateRegion 创建环境的region
     * @param boolean $SetupVpc 是否创建私有网络.默认值:true
     * @param boolean $SetupPrometheus 是否创建 Prometheus 实例。默认值：false
     * @param string $PrometheusId Prometheus 实例 ID，可在 Prometheus 控制台实例列表中查看，或通过 Prometheus 实例列表接口获取
     * @param string $ApmId APM 实例 ID，可在 APM 控制台实例列表中查看，或通过 APM 实例列表接口获取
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
        if (array_key_exists("EnvironmentName",$param) and $param["EnvironmentName"] !== null) {
            $this->EnvironmentName = $param["EnvironmentName"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Vpc",$param) and $param["Vpc"] !== null) {
            $this->Vpc = $param["Vpc"];
        }

        if (array_key_exists("SubnetIds",$param) and $param["SubnetIds"] !== null) {
            $this->SubnetIds = $param["SubnetIds"];
        }

        if (array_key_exists("K8sVersion",$param) and $param["K8sVersion"] !== null) {
            $this->K8sVersion = $param["K8sVersion"];
        }

        if (array_key_exists("SourceChannel",$param) and $param["SourceChannel"] !== null) {
            $this->SourceChannel = $param["SourceChannel"];
        }

        if (array_key_exists("EnableTswTraceService",$param) and $param["EnableTswTraceService"] !== null) {
            $this->EnableTswTraceService = $param["EnableTswTraceService"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("EnvType",$param) and $param["EnvType"] !== null) {
            $this->EnvType = $param["EnvType"];
        }

        if (array_key_exists("CreateRegion",$param) and $param["CreateRegion"] !== null) {
            $this->CreateRegion = $param["CreateRegion"];
        }

        if (array_key_exists("SetupVpc",$param) and $param["SetupVpc"] !== null) {
            $this->SetupVpc = $param["SetupVpc"];
        }

        if (array_key_exists("SetupPrometheus",$param) and $param["SetupPrometheus"] !== null) {
            $this->SetupPrometheus = $param["SetupPrometheus"];
        }

        if (array_key_exists("PrometheusId",$param) and $param["PrometheusId"] !== null) {
            $this->PrometheusId = $param["PrometheusId"];
        }

        if (array_key_exists("ApmId",$param) and $param["ApmId"] !== null) {
            $this->ApmId = $param["ApmId"];
        }
    }
}
