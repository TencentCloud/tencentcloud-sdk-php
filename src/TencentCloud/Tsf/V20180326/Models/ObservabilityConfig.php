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
namespace TencentCloud\Tsf\V20180326\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 可观测配置（agent 资源、业务日志配置等）
 *
 * @method array getBusinessLogConfigIdList() 获取<p>业务日志配置 ID 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBusinessLogConfigIdList(array $BusinessLogConfigIdList) 设置<p>业务日志配置 ID 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getBusinessLogDeliveryConfigIdList() 获取<p>业务日志投递配置 ID 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBusinessLogDeliveryConfigIdList(array $BusinessLogDeliveryConfigIdList) 设置<p>业务日志投递配置 ID 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentCpuRequest() 获取<p>Agent 容器 CPU request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentCpuRequest(string $AgentCpuRequest) 设置<p>Agent 容器 CPU request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentCpuLimit() 获取<p>Agent 容器 CPU limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentCpuLimit(string $AgentCpuLimit) 设置<p>Agent 容器 CPU limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentMemRequest() 获取<p>Agent 容器内存 request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentMemRequest(string $AgentMemRequest) 设置<p>Agent 容器内存 request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentMemLimit() 获取<p>Agent 容器内存 limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentMemLimit(string $AgentMemLimit) 设置<p>Agent 容器内存 limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFullImagePath() 获取<p>Agent 完整镜像地址（CDI/部署侧填充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFullImagePath(string $FullImagePath) 设置<p>Agent 完整镜像地址（CDI/部署侧填充）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getContainerName() 获取<p>Agent 容器名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setContainerName(string $ContainerName) 设置<p>Agent 容器名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getAllEnvs() 获取<p>Agent 全量环境变量（含平台内置）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAllEnvs(array $AllEnvs) 设置<p>Agent 全量环境变量（含平台内置）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getAllVolumeMountInfos() 获取<p>Agent 全量挂载</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAllVolumeMountInfos(array $AllVolumeMountInfos) 设置<p>Agent 全量挂载</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getEnableTelemetry() 获取<p>是否开启可观测</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnableTelemetry(boolean $EnableTelemetry) 设置<p>是否开启可观测</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class ObservabilityConfig extends AbstractModel
{
    /**
     * @var array <p>业务日志配置 ID 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BusinessLogConfigIdList;

    /**
     * @var array <p>业务日志投递配置 ID 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BusinessLogDeliveryConfigIdList;

    /**
     * @var string <p>Agent 容器 CPU request</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentCpuRequest;

    /**
     * @var string <p>Agent 容器 CPU limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentCpuLimit;

    /**
     * @var string <p>Agent 容器内存 request</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentMemRequest;

    /**
     * @var string <p>Agent 容器内存 limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentMemLimit;

    /**
     * @var string <p>Agent 完整镜像地址（CDI/部署侧填充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FullImagePath;

    /**
     * @var string <p>Agent 容器名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ContainerName;

    /**
     * @var array <p>Agent 全量环境变量（含平台内置）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AllEnvs;

    /**
     * @var array <p>Agent 全量挂载</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AllVolumeMountInfos;

    /**
     * @var boolean <p>是否开启可观测</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EnableTelemetry;

    /**
     * @param array $BusinessLogConfigIdList <p>业务日志配置 ID 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $BusinessLogDeliveryConfigIdList <p>业务日志投递配置 ID 列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentCpuRequest <p>Agent 容器 CPU request</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentCpuLimit <p>Agent 容器 CPU limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentMemRequest <p>Agent 容器内存 request</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentMemLimit <p>Agent 容器内存 limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FullImagePath <p>Agent 完整镜像地址（CDI/部署侧填充）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ContainerName <p>Agent 容器名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $AllEnvs <p>Agent 全量环境变量（含平台内置）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $AllVolumeMountInfos <p>Agent 全量挂载</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $EnableTelemetry <p>是否开启可观测</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("BusinessLogConfigIdList",$param) and $param["BusinessLogConfigIdList"] !== null) {
            $this->BusinessLogConfigIdList = $param["BusinessLogConfigIdList"];
        }

        if (array_key_exists("BusinessLogDeliveryConfigIdList",$param) and $param["BusinessLogDeliveryConfigIdList"] !== null) {
            $this->BusinessLogDeliveryConfigIdList = $param["BusinessLogDeliveryConfigIdList"];
        }

        if (array_key_exists("AgentCpuRequest",$param) and $param["AgentCpuRequest"] !== null) {
            $this->AgentCpuRequest = $param["AgentCpuRequest"];
        }

        if (array_key_exists("AgentCpuLimit",$param) and $param["AgentCpuLimit"] !== null) {
            $this->AgentCpuLimit = $param["AgentCpuLimit"];
        }

        if (array_key_exists("AgentMemRequest",$param) and $param["AgentMemRequest"] !== null) {
            $this->AgentMemRequest = $param["AgentMemRequest"];
        }

        if (array_key_exists("AgentMemLimit",$param) and $param["AgentMemLimit"] !== null) {
            $this->AgentMemLimit = $param["AgentMemLimit"];
        }

        if (array_key_exists("FullImagePath",$param) and $param["FullImagePath"] !== null) {
            $this->FullImagePath = $param["FullImagePath"];
        }

        if (array_key_exists("ContainerName",$param) and $param["ContainerName"] !== null) {
            $this->ContainerName = $param["ContainerName"];
        }

        if (array_key_exists("AllEnvs",$param) and $param["AllEnvs"] !== null) {
            $this->AllEnvs = [];
            foreach ($param["AllEnvs"] as $key => $value){
                $obj = new Env();
                $obj->deserialize($value);
                array_push($this->AllEnvs, $obj);
            }
        }

        if (array_key_exists("AllVolumeMountInfos",$param) and $param["AllVolumeMountInfos"] !== null) {
            $this->AllVolumeMountInfos = [];
            foreach ($param["AllVolumeMountInfos"] as $key => $value){
                $obj = new VolumeMountInfo();
                $obj->deserialize($value);
                array_push($this->AllVolumeMountInfos, $obj);
            }
        }

        if (array_key_exists("EnableTelemetry",$param) and $param["EnableTelemetry"] !== null) {
            $this->EnableTelemetry = $param["EnableTelemetry"];
        }
    }
}
