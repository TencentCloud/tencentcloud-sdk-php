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
 * 计算资源配置信息
 *
 * @method boolean getAutoStartStop() 获取<p>是否开启自动启停（默认 true）</p>
 * @method void setAutoStartStop(boolean $AutoStartStop) 设置<p>是否开启自动启停（默认 true）</p>
 * @method integer getAutoStopSeconds() 获取<p>自动停止时间（秒），开启 AutoStartStop 后生效，集群空闲超过该时长自动挂起，传引擎时按分钟换算</p>
 * @method void setAutoStopSeconds(integer $AutoStopSeconds) 设置<p>自动停止时间（秒），开启 AutoStartStop 后生效，集群空闲超过该时长自动挂起，传引擎时按分钟换算</p>
 * @method string getClusterType() 获取<p>集群类型（引擎内核类型），仅 ResourceType=3（交互式集群）等支持集群类型的场景生效。枚举值：SPARK（Spark 集群，默认）、RAY（Ray 集群，DLC Serverless Ray）、Flink（Flink 实时集群）、DORIS（Doris 集群，TCHouse-D）。不传默认 SPARK；平台集群（ResourceType=1）不支持此参数，列表集群类型显示为空</p>
 * @method void setClusterType(string $ClusterType) 设置<p>集群类型（引擎内核类型），仅 ResourceType=3（交互式集群）等支持集群类型的场景生效。枚举值：SPARK（Spark 集群，默认）、RAY（Ray 集群，DLC Serverless Ray）、Flink（Flink 实时集群）、DORIS（Doris 集群，TCHouse-D）。不传默认 SPARK；平台集群（ResourceType=1）不支持此参数，列表集群类型显示为空</p>
 * @method integer getComputeType() 获取<p>计算类型：枚举值 1-CPU（默认）、2-GPU；取值 2 时需同时传 InstanceType 和 InstanceCount</p>
 * @method void setComputeType(integer $ComputeType) 设置<p>计算类型：枚举值 1-CPU（默认）、2-GPU；取值 2 时需同时传 InstanceType 和 InstanceCount</p>
 * @method string getExt() 获取<p>扩展信息（JSON 字符串）</p>
 * @method void setExt(string $Ext) 设置<p>扩展信息（JSON 字符串）</p>
 * @method integer getInstanceCount() 获取<p>GPU 机器数量，范围 [1, 50]</p>
 * @method void setInstanceCount(integer $InstanceCount) 设置<p>GPU 机器数量，范围 [1, 50]</p>
 * @method string getInstanceType() 获取<p>GPU 机器规格，如 GN10X.2XLARGE40</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>GPU 机器规格，如 GN10X.2XLARGE40</p>
 * @method boolean getMLEnabled() 获取<p>是否支持机器学习：true-支持，false-不支持（默认 false）</p>
 * @method void setMLEnabled(boolean $MLEnabled) 设置<p>是否支持机器学习：true-支持，false-不支持（默认 false）</p>
 * @method integer getMaxCU() 获取<p>最大 CU 数（仅数据接入/数据计算型可选，最小 1，最大 256，步长 1，且 max_cu &gt;= min_cu）</p>
 * @method void setMaxCU(integer $MaxCU) 设置<p>最大 CU 数（仅数据接入/数据计算型可选，最小 1，最大 256，步长 1，且 max_cu &gt;= min_cu）</p>
 * @method integer getMaxConcurrency() 获取<p>数据分析型：单实例最大并发数（可选，最小 1，最大 512，步长 1，默认 32）</p>
 * @method void setMaxConcurrency(integer $MaxConcurrency) 设置<p>数据分析型：单实例最大并发数（可选，最小 1，最大 512，步长 1，默认 32）</p>
 * @method integer getMaxInstances() 获取<p>数据分析型: 实例个数，可选，最小 1，最大 200，步长 1</p>
 * @method void setMaxInstances(integer $MaxInstances) 设置<p>数据分析型: 实例个数，可选，最小 1，最大 200，步长 1</p>
 * @method integer getMinCU() 获取<p>最小 CU 数（仅数据接入/数据计算型可选，最小 1，最大 256，步长 1）</p>
 * @method void setMinCU(integer $MinCU) 设置<p>最小 CU 数（仅数据接入/数据计算型可选，最小 1，最大 256，步长 1）</p>
 * @method integer getMinInstances() 获取<p>交互式集群：最小实例数</p>
 * @method void setMinInstances(integer $MinInstances) 设置<p>交互式集群：最小实例数</p>
 * @method integer getSingleInstanceQuota() 获取<p>数据分析型：单实例配额（CU，可选，最小 1，最大 256，步长 1）</p>
 * @method void setSingleInstanceQuota(integer $SingleInstanceQuota) 设置<p>数据分析型：单实例配额（CU，可选，最小 1，最大 256，步长 1）</p>
 * @method string getSpec() 获取<p>规格标识</p>
 * @method void setSpec(string $Spec) 设置<p>规格标识</p>
 * @method string getSpecSnapshot() 获取<p>规格快照（JSON 字符串）</p>
 * @method void setSpecSnapshot(string $SpecSnapshot) 设置<p>规格快照（JSON 字符串）</p>
 * @method string getSubnetId() 获取<p>子网 ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网 ID</p>
 * @method string getVpcId() 获取<p>VPC ID</p>
 * @method void setVpcId(string $VpcId) 设置<p>VPC ID</p>
 * @method string getBoundResourceId() 获取<p>计算资源id</p>
 * @method void setBoundResourceId(string $BoundResourceId) 设置<p>计算资源id</p>
 * @method string getBoundComputeResourceId() 获取<p>已绑定的计算资源 ID（规范命名，替代已废弃的 BoundResourceId）；空表示未绑定；与 BoundResourceId 双写同值</p>
 * @method void setBoundComputeResourceId(string $BoundComputeResourceId) 设置<p>已绑定的计算资源 ID（规范命名，替代已废弃的 BoundResourceId）；空表示未绑定；与 BoundResourceId 双写同值</p>
 * @method string getZone() 获取<p>可用区</p>
 * @method void setZone(string $Zone) 设置<p>可用区</p>
 */
class ComputeConfig extends AbstractModel
{
    /**
     * @var boolean <p>是否开启自动启停（默认 true）</p>
     */
    public $AutoStartStop;

    /**
     * @var integer <p>自动停止时间（秒），开启 AutoStartStop 后生效，集群空闲超过该时长自动挂起，传引擎时按分钟换算</p>
     */
    public $AutoStopSeconds;

    /**
     * @var string <p>集群类型（引擎内核类型），仅 ResourceType=3（交互式集群）等支持集群类型的场景生效。枚举值：SPARK（Spark 集群，默认）、RAY（Ray 集群，DLC Serverless Ray）、Flink（Flink 实时集群）、DORIS（Doris 集群，TCHouse-D）。不传默认 SPARK；平台集群（ResourceType=1）不支持此参数，列表集群类型显示为空</p>
     */
    public $ClusterType;

    /**
     * @var integer <p>计算类型：枚举值 1-CPU（默认）、2-GPU；取值 2 时需同时传 InstanceType 和 InstanceCount</p>
     */
    public $ComputeType;

    /**
     * @var string <p>扩展信息（JSON 字符串）</p>
     */
    public $Ext;

    /**
     * @var integer <p>GPU 机器数量，范围 [1, 50]</p>
     */
    public $InstanceCount;

    /**
     * @var string <p>GPU 机器规格，如 GN10X.2XLARGE40</p>
     */
    public $InstanceType;

    /**
     * @var boolean <p>是否支持机器学习：true-支持，false-不支持（默认 false）</p>
     */
    public $MLEnabled;

    /**
     * @var integer <p>最大 CU 数（仅数据接入/数据计算型可选，最小 1，最大 256，步长 1，且 max_cu &gt;= min_cu）</p>
     */
    public $MaxCU;

    /**
     * @var integer <p>数据分析型：单实例最大并发数（可选，最小 1，最大 512，步长 1，默认 32）</p>
     */
    public $MaxConcurrency;

    /**
     * @var integer <p>数据分析型: 实例个数，可选，最小 1，最大 200，步长 1</p>
     */
    public $MaxInstances;

    /**
     * @var integer <p>最小 CU 数（仅数据接入/数据计算型可选，最小 1，最大 256，步长 1）</p>
     */
    public $MinCU;

    /**
     * @var integer <p>交互式集群：最小实例数</p>
     */
    public $MinInstances;

    /**
     * @var integer <p>数据分析型：单实例配额（CU，可选，最小 1，最大 256，步长 1）</p>
     */
    public $SingleInstanceQuota;

    /**
     * @var string <p>规格标识</p>
     */
    public $Spec;

    /**
     * @var string <p>规格快照（JSON 字符串）</p>
     */
    public $SpecSnapshot;

    /**
     * @var string <p>子网 ID</p>
     */
    public $SubnetId;

    /**
     * @var string <p>VPC ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>计算资源id</p>
     */
    public $BoundResourceId;

    /**
     * @var string <p>已绑定的计算资源 ID（规范命名，替代已废弃的 BoundResourceId）；空表示未绑定；与 BoundResourceId 双写同值</p>
     */
    public $BoundComputeResourceId;

    /**
     * @var string <p>可用区</p>
     */
    public $Zone;

    /**
     * @param boolean $AutoStartStop <p>是否开启自动启停（默认 true）</p>
     * @param integer $AutoStopSeconds <p>自动停止时间（秒），开启 AutoStartStop 后生效，集群空闲超过该时长自动挂起，传引擎时按分钟换算</p>
     * @param string $ClusterType <p>集群类型（引擎内核类型），仅 ResourceType=3（交互式集群）等支持集群类型的场景生效。枚举值：SPARK（Spark 集群，默认）、RAY（Ray 集群，DLC Serverless Ray）、Flink（Flink 实时集群）、DORIS（Doris 集群，TCHouse-D）。不传默认 SPARK；平台集群（ResourceType=1）不支持此参数，列表集群类型显示为空</p>
     * @param integer $ComputeType <p>计算类型：枚举值 1-CPU（默认）、2-GPU；取值 2 时需同时传 InstanceType 和 InstanceCount</p>
     * @param string $Ext <p>扩展信息（JSON 字符串）</p>
     * @param integer $InstanceCount <p>GPU 机器数量，范围 [1, 50]</p>
     * @param string $InstanceType <p>GPU 机器规格，如 GN10X.2XLARGE40</p>
     * @param boolean $MLEnabled <p>是否支持机器学习：true-支持，false-不支持（默认 false）</p>
     * @param integer $MaxCU <p>最大 CU 数（仅数据接入/数据计算型可选，最小 1，最大 256，步长 1，且 max_cu &gt;= min_cu）</p>
     * @param integer $MaxConcurrency <p>数据分析型：单实例最大并发数（可选，最小 1，最大 512，步长 1，默认 32）</p>
     * @param integer $MaxInstances <p>数据分析型: 实例个数，可选，最小 1，最大 200，步长 1</p>
     * @param integer $MinCU <p>最小 CU 数（仅数据接入/数据计算型可选，最小 1，最大 256，步长 1）</p>
     * @param integer $MinInstances <p>交互式集群：最小实例数</p>
     * @param integer $SingleInstanceQuota <p>数据分析型：单实例配额（CU，可选，最小 1，最大 256，步长 1）</p>
     * @param string $Spec <p>规格标识</p>
     * @param string $SpecSnapshot <p>规格快照（JSON 字符串）</p>
     * @param string $SubnetId <p>子网 ID</p>
     * @param string $VpcId <p>VPC ID</p>
     * @param string $BoundResourceId <p>计算资源id</p>
     * @param string $BoundComputeResourceId <p>已绑定的计算资源 ID（规范命名，替代已废弃的 BoundResourceId）；空表示未绑定；与 BoundResourceId 双写同值</p>
     * @param string $Zone <p>可用区</p>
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
        if (array_key_exists("AutoStartStop",$param) and $param["AutoStartStop"] !== null) {
            $this->AutoStartStop = $param["AutoStartStop"];
        }

        if (array_key_exists("AutoStopSeconds",$param) and $param["AutoStopSeconds"] !== null) {
            $this->AutoStopSeconds = $param["AutoStopSeconds"];
        }

        if (array_key_exists("ClusterType",$param) and $param["ClusterType"] !== null) {
            $this->ClusterType = $param["ClusterType"];
        }

        if (array_key_exists("ComputeType",$param) and $param["ComputeType"] !== null) {
            $this->ComputeType = $param["ComputeType"];
        }

        if (array_key_exists("Ext",$param) and $param["Ext"] !== null) {
            $this->Ext = $param["Ext"];
        }

        if (array_key_exists("InstanceCount",$param) and $param["InstanceCount"] !== null) {
            $this->InstanceCount = $param["InstanceCount"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("MLEnabled",$param) and $param["MLEnabled"] !== null) {
            $this->MLEnabled = $param["MLEnabled"];
        }

        if (array_key_exists("MaxCU",$param) and $param["MaxCU"] !== null) {
            $this->MaxCU = $param["MaxCU"];
        }

        if (array_key_exists("MaxConcurrency",$param) and $param["MaxConcurrency"] !== null) {
            $this->MaxConcurrency = $param["MaxConcurrency"];
        }

        if (array_key_exists("MaxInstances",$param) and $param["MaxInstances"] !== null) {
            $this->MaxInstances = $param["MaxInstances"];
        }

        if (array_key_exists("MinCU",$param) and $param["MinCU"] !== null) {
            $this->MinCU = $param["MinCU"];
        }

        if (array_key_exists("MinInstances",$param) and $param["MinInstances"] !== null) {
            $this->MinInstances = $param["MinInstances"];
        }

        if (array_key_exists("SingleInstanceQuota",$param) and $param["SingleInstanceQuota"] !== null) {
            $this->SingleInstanceQuota = $param["SingleInstanceQuota"];
        }

        if (array_key_exists("Spec",$param) and $param["Spec"] !== null) {
            $this->Spec = $param["Spec"];
        }

        if (array_key_exists("SpecSnapshot",$param) and $param["SpecSnapshot"] !== null) {
            $this->SpecSnapshot = $param["SpecSnapshot"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("BoundResourceId",$param) and $param["BoundResourceId"] !== null) {
            $this->BoundResourceId = $param["BoundResourceId"];
        }

        if (array_key_exists("BoundComputeResourceId",$param) and $param["BoundComputeResourceId"] !== null) {
            $this->BoundComputeResourceId = $param["BoundComputeResourceId"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }
    }
}
