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
 * 计算资源基本信息
 *
 * @method string getClusterType() 获取集群类型（引擎内核类型）。枚举值：SPARK（Spark 集群）、RAY（Ray 集群）、Flink（实时集群）、DORIS（TCHouse-D 集群）
 * @method void setClusterType(string $ClusterType) 设置集群类型（引擎内核类型）。枚举值：SPARK（Spark 集群）、RAY（Ray 集群）、Flink（实时集群）、DORIS（TCHouse-D 集群）
 * @method string getEngineId() 获取<p>引擎 ID</p>
 * @method void setEngineId(string $EngineId) 设置<p>引擎 ID</p>
 * @method integer getExecAvailableStatus() 获取根据计算资源状态映射的执行可用状态。枚举值：0 不可用、1 可用
 * @method void setExecAvailableStatus(integer $ExecAvailableStatus) 设置根据计算资源状态映射的执行可用状态。枚举值：0 不可用、1 可用
 * @method string getResourceId() 获取<p>[已废弃，请使用 ComputeResourceId]（原描述：资源 ID）</p>
 * @method void setResourceId(string $ResourceId) 设置<p>[已废弃，请使用 ComputeResourceId]（原描述：资源 ID）</p>
 * @method string getResourceName() 获取<p>资源名称</p>
 * @method void setResourceName(string $ResourceName) 设置<p>资源名称</p>
 * @method integer getResourceStatus() 获取资源状态。枚举值：1 待创建、2 创建中、3 运行中、4 已停止、5 停止中、6 启动中、7 更新中、8 删除中、9 已删除、10 隔离中、11 已隔离、13 失败、14 续费中、15 待支付（12 未使用）
 * @method void setResourceStatus(integer $ResourceStatus) 设置资源状态。枚举值：1 待创建、2 创建中、3 运行中、4 已停止、5 停止中、6 启动中、7 更新中、8 删除中、9 已删除、10 隔离中、11 已隔离、13 失败、14 续费中、15 待支付（12 未使用）
 * @method integer getResourceType() 获取资源类型。枚举值：1（平台集群，仅 CPU，用于数据接入，不支持集群类型）、2（作业集群，批量作业运行）、3（交互式集群，即席分析，支持 Spark/Doris 等引擎内核，内核由 Config.ClusterType 指定）、4（实时集群，Flink 实时任务）
 * @method void setResourceType(integer $ResourceType) 设置资源类型。枚举值：1（平台集群，仅 CPU，用于数据接入，不支持集群类型）、2（作业集群，批量作业运行）、3（交互式集群，即席分析，支持 Spark/Doris 等引擎内核，内核由 Config.ClusterType 指定）、4（实时集群，Flink 实时任务）
 * @method integer getFlinkSQLStatus() 获取<p>Flink SQL 任务开关状态（仅实时集群 ClusterType=Flink 有意义；值域与 Oceanus ClusterSession.Status 对齐）。0-未指定；1-未开启；2-开启中；3-已开启（可承接 Flink SQL 查询）；4-开启失败；5-关闭中。上游筛选口径：ResourceType=4 且 ClusterType=Flink 且 FlinkSQLStatus=3</p>
 * @method void setFlinkSQLStatus(integer $FlinkSQLStatus) 设置<p>Flink SQL 任务开关状态（仅实时集群 ClusterType=Flink 有意义；值域与 Oceanus ClusterSession.Status 对齐）。0-未指定；1-未开启；2-开启中；3-已开启（可承接 Flink SQL 查询）；4-开启失败；5-关闭中。上游筛选口径：ResourceType=4 且 ClusterType=Flink 且 FlinkSQLStatus=3</p>
 * @method string getComputeResourceId() 获取计算资源 ID（规范命名，替代已废弃的 ResourceId）；与 ResourceId 双写同值
 * @method void setComputeResourceId(string $ComputeResourceId) 设置计算资源 ID（规范命名，替代已废弃的 ResourceId）；与 ResourceId 双写同值
 * @method string getBillType() 获取计费模式。枚举值：postpaid（按量计费）、prepaid（包年包月）
 * @method void setBillType(string $BillType) 设置计费模式。枚举值：postpaid（按量计费）、prepaid（包年包月）
 */
class ComputeBasicInfo extends AbstractModel
{
    /**
     * @var string 集群类型（引擎内核类型）。枚举值：SPARK（Spark 集群）、RAY（Ray 集群）、Flink（实时集群）、DORIS（TCHouse-D 集群）
     */
    public $ClusterType;

    /**
     * @var string <p>引擎 ID</p>
     */
    public $EngineId;

    /**
     * @var integer 根据计算资源状态映射的执行可用状态。枚举值：0 不可用、1 可用
     */
    public $ExecAvailableStatus;

    /**
     * @var string <p>[已废弃，请使用 ComputeResourceId]（原描述：资源 ID）</p>
     */
    public $ResourceId;

    /**
     * @var string <p>资源名称</p>
     */
    public $ResourceName;

    /**
     * @var integer 资源状态。枚举值：1 待创建、2 创建中、3 运行中、4 已停止、5 停止中、6 启动中、7 更新中、8 删除中、9 已删除、10 隔离中、11 已隔离、13 失败、14 续费中、15 待支付（12 未使用）
     */
    public $ResourceStatus;

    /**
     * @var integer 资源类型。枚举值：1（平台集群，仅 CPU，用于数据接入，不支持集群类型）、2（作业集群，批量作业运行）、3（交互式集群，即席分析，支持 Spark/Doris 等引擎内核，内核由 Config.ClusterType 指定）、4（实时集群，Flink 实时任务）
     */
    public $ResourceType;

    /**
     * @var integer <p>Flink SQL 任务开关状态（仅实时集群 ClusterType=Flink 有意义；值域与 Oceanus ClusterSession.Status 对齐）。0-未指定；1-未开启；2-开启中；3-已开启（可承接 Flink SQL 查询）；4-开启失败；5-关闭中。上游筛选口径：ResourceType=4 且 ClusterType=Flink 且 FlinkSQLStatus=3</p>
     */
    public $FlinkSQLStatus;

    /**
     * @var string 计算资源 ID（规范命名，替代已废弃的 ResourceId）；与 ResourceId 双写同值
     */
    public $ComputeResourceId;

    /**
     * @var string 计费模式。枚举值：postpaid（按量计费）、prepaid（包年包月）
     */
    public $BillType;

    /**
     * @param string $ClusterType 集群类型（引擎内核类型）。枚举值：SPARK（Spark 集群）、RAY（Ray 集群）、Flink（实时集群）、DORIS（TCHouse-D 集群）
     * @param string $EngineId <p>引擎 ID</p>
     * @param integer $ExecAvailableStatus 根据计算资源状态映射的执行可用状态。枚举值：0 不可用、1 可用
     * @param string $ResourceId <p>[已废弃，请使用 ComputeResourceId]（原描述：资源 ID）</p>
     * @param string $ResourceName <p>资源名称</p>
     * @param integer $ResourceStatus 资源状态。枚举值：1 待创建、2 创建中、3 运行中、4 已停止、5 停止中、6 启动中、7 更新中、8 删除中、9 已删除、10 隔离中、11 已隔离、13 失败、14 续费中、15 待支付（12 未使用）
     * @param integer $ResourceType 资源类型。枚举值：1（平台集群，仅 CPU，用于数据接入，不支持集群类型）、2（作业集群，批量作业运行）、3（交互式集群，即席分析，支持 Spark/Doris 等引擎内核，内核由 Config.ClusterType 指定）、4（实时集群，Flink 实时任务）
     * @param integer $FlinkSQLStatus <p>Flink SQL 任务开关状态（仅实时集群 ClusterType=Flink 有意义；值域与 Oceanus ClusterSession.Status 对齐）。0-未指定；1-未开启；2-开启中；3-已开启（可承接 Flink SQL 查询）；4-开启失败；5-关闭中。上游筛选口径：ResourceType=4 且 ClusterType=Flink 且 FlinkSQLStatus=3</p>
     * @param string $ComputeResourceId 计算资源 ID（规范命名，替代已废弃的 ResourceId）；与 ResourceId 双写同值
     * @param string $BillType 计费模式。枚举值：postpaid（按量计费）、prepaid（包年包月）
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
        if (array_key_exists("ClusterType",$param) and $param["ClusterType"] !== null) {
            $this->ClusterType = $param["ClusterType"];
        }

        if (array_key_exists("EngineId",$param) and $param["EngineId"] !== null) {
            $this->EngineId = $param["EngineId"];
        }

        if (array_key_exists("ExecAvailableStatus",$param) and $param["ExecAvailableStatus"] !== null) {
            $this->ExecAvailableStatus = $param["ExecAvailableStatus"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ResourceName",$param) and $param["ResourceName"] !== null) {
            $this->ResourceName = $param["ResourceName"];
        }

        if (array_key_exists("ResourceStatus",$param) and $param["ResourceStatus"] !== null) {
            $this->ResourceStatus = $param["ResourceStatus"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("FlinkSQLStatus",$param) and $param["FlinkSQLStatus"] !== null) {
            $this->FlinkSQLStatus = $param["FlinkSQLStatus"];
        }

        if (array_key_exists("ComputeResourceId",$param) and $param["ComputeResourceId"] !== null) {
            $this->ComputeResourceId = $param["ComputeResourceId"];
        }

        if (array_key_exists("BillType",$param) and $param["BillType"] !== null) {
            $this->BillType = $param["BillType"];
        }
    }
}
