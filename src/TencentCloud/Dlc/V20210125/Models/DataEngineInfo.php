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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DataEngine详细信息
 *
 * @method string getDataEngineName() 获取<p>DataEngine名称</p>
 * @method void setDataEngineName(string $DataEngineName) 设置<p>DataEngine名称</p>
 * @method string getEngineType() 获取<p>引擎类型 spark/presto</p>
 * @method void setEngineType(string $EngineType) 设置<p>引擎类型 spark/presto</p>
 * @method string getClusterType() 获取<p>集群资源类型 spark_private/presto_private/presto_cu/spark_cu</p>
 * @method void setClusterType(string $ClusterType) 设置<p>集群资源类型 spark_private/presto_private/presto_cu/spark_cu</p>
 * @method string getQuotaId() 获取<p>引用ID</p>
 * @method void setQuotaId(string $QuotaId) 设置<p>引用ID</p>
 * @method integer getState() 获取<p>数据引擎状态  -2已删除 -1失败 0初始化中 1挂起 2运行中 3准备删除 4删除中</p>
 * @method void setState(integer $State) 设置<p>数据引擎状态  -2已删除 -1失败 0初始化中 1挂起 2运行中 3准备删除 4删除中</p>
 * @method integer getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(integer $CreateTime) 设置<p>创建时间</p>
 * @method integer getUpdateTime() 获取<p>更新时间</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>更新时间</p>
 * @method integer getSize() 获取<p>集群规格</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSize(integer $Size) 设置<p>集群规格</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMode() 获取<p>计费模式 0共享模式 1按量计费 2包年包月</p>
 * @method void setMode(integer $Mode) 设置<p>计费模式 0共享模式 1按量计费 2包年包月</p>
 * @method integer getMinClusters() 获取<p>最小集群数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMinClusters(integer $MinClusters) 设置<p>最小集群数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMaxClusters() 获取<p>最大集群数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMaxClusters(integer $MaxClusters) 设置<p>最大集群数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getAutoResume() 获取<p>是否自动恢复</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAutoResume(boolean $AutoResume) 设置<p>是否自动恢复</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSpendAfter() 获取<p>自动恢复时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSpendAfter(integer $SpendAfter) 设置<p>自动恢复时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCidrBlock() 获取<p>集群网段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCidrBlock(string $CidrBlock) 设置<p>集群网段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getDefaultDataEngine() 获取<p>是否为默认引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultDataEngine(boolean $DefaultDataEngine) 设置<p>是否为默认引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMessage() 获取<p>返回信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMessage(string $Message) 设置<p>返回信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataEngineId() 获取<p>引擎id</p>
 * @method void setDataEngineId(string $DataEngineId) 设置<p>引擎id</p>
 * @method string getSubAccountUin() 获取<p>操作者</p>
 * @method void setSubAccountUin(string $SubAccountUin) 设置<p>操作者</p>
 * @method string getExpireTime() 获取<p>到期时间</p>
 * @method void setExpireTime(string $ExpireTime) 设置<p>到期时间</p>
 * @method string getIsolatedTime() 获取<p>隔离时间</p>
 * @method void setIsolatedTime(string $IsolatedTime) 设置<p>隔离时间</p>
 * @method string getReversalTime() 获取<p>冲正时间</p>
 * @method void setReversalTime(string $ReversalTime) 设置<p>冲正时间</p>
 * @method string getUserAlias() 获取<p>用户名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserAlias(string $UserAlias) 设置<p>用户名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTagList() 获取<p>标签对集合</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagList(array $TagList) 设置<p>标签对集合</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getPermissions() 获取<p>引擎拥有的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPermissions(array $Permissions) 设置<p>引擎拥有的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getAutoSuspend() 获取<p>是否自定挂起集群：false（默认）：不自动挂起、true：自动挂起</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAutoSuspend(boolean $AutoSuspend) 设置<p>是否自定挂起集群：false（默认）：不自动挂起、true：自动挂起</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCrontabResumeSuspend() 获取<p>定时启停集群策略：0（默认）：关闭定时策略、1：开启定时策略（注：定时启停策略与自动挂起策略互斥）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCrontabResumeSuspend(integer $CrontabResumeSuspend) 设置<p>定时启停集群策略：0（默认）：关闭定时策略、1：开启定时策略（注：定时启停策略与自动挂起策略互斥）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method CrontabResumeSuspendStrategy getCrontabResumeSuspendStrategy() 获取<p>定时启停策略，复杂类型：包含启停时间、挂起集群策略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCrontabResumeSuspendStrategy(CrontabResumeSuspendStrategy $CrontabResumeSuspendStrategy) 设置<p>定时启停策略，复杂类型：包含启停时间、挂起集群策略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEngineExecType() 获取<p>引擎执行任务类型，有效值：SQL/BATCH</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineExecType(string $EngineExecType) 设置<p>引擎执行任务类型，有效值：SQL/BATCH</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getRenewFlag() 获取<p>自动续费标志，0，初始状态，默认不自动续费，若用户有预付费不停服特权，自动续费。1：自动续费。2：明确不自动续费</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRenewFlag(integer $RenewFlag) 设置<p>自动续费标志，0，初始状态，默认不自动续费，若用户有预付费不停服特权，自动续费。1：自动续费。2：明确不自动续费</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getAutoSuspendTime() 获取<p>集群自动挂起时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAutoSuspendTime(integer $AutoSuspendTime) 设置<p>集群自动挂起时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getNetworkConnectionSet() 获取<p>网络连接配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNetworkConnectionSet(array $NetworkConnectionSet) 设置<p>网络连接配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUiURL() 获取<p>ui的跳转地址</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUiURL(string $UiURL) 设置<p>ui的跳转地址</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getResourceType() 获取<p>引擎的资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setResourceType(string $ResourceType) 设置<p>引擎的资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getImageVersionId() 获取<p>集群镜像版本ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setImageVersionId(string $ImageVersionId) 设置<p>集群镜像版本ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getChildImageVersionId() 获取<p>集群镜像小版本ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setChildImageVersionId(string $ChildImageVersionId) 设置<p>集群镜像小版本ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getImageVersionName() 获取<p>集群镜像版本名字</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setImageVersionName(string $ImageVersionName) 设置<p>集群镜像版本名字</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getStartStandbyCluster() 获取<p>是否开启备集群</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStartStandbyCluster(boolean $StartStandbyCluster) 设置<p>是否开启备集群</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getElasticSwitch() 获取<p>spark jar 包年包月集群是否开启弹性</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setElasticSwitch(boolean $ElasticSwitch) 设置<p>spark jar 包年包月集群是否开启弹性</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getElasticLimit() 获取<p>spark jar 包年包月集群弹性上限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setElasticLimit(integer $ElasticLimit) 设置<p>spark jar 包年包月集群弹性上限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getDefaultHouse() 获取<p>是否为默认引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDefaultHouse(boolean $DefaultHouse) 设置<p>是否为默认引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMaxConcurrency() 获取<p>单个集群任务最大并发数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMaxConcurrency(integer $MaxConcurrency) 设置<p>单个集群任务最大并发数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTolerableQueueTime() 获取<p>任务排队上限时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTolerableQueueTime(integer $TolerableQueueTime) 设置<p>任务排队上限时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getUserAppId() 获取<p>用户appid</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserAppId(integer $UserAppId) 设置<p>用户appid</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUserUin() 获取<p>用户uin</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserUin(string $UserUin) 设置<p>用户uin</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method SessionResourceTemplate getSessionResourceTemplate() 获取<p>SessionResourceTemplate</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSessionResourceTemplate(SessionResourceTemplate $SessionResourceTemplate) 设置<p>SessionResourceTemplate</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getAutoAuthorization() 获取<p>自动授权开关</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAutoAuthorization(boolean $AutoAuthorization) 设置<p>自动授权开关</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEngineGeneration() 获取<p>引擎版本，支持Native/SuperSQL</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineGeneration(string $EngineGeneration) 设置<p>引擎版本，支持Native/SuperSQL</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEngineTypeDetail() 获取<p>引擎详细类型，支持：SparkSQL/SparkBatch/PrestoSQL/Kyuubi</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineTypeDetail(string $EngineTypeDetail) 设置<p>引擎详细类型，支持：SparkSQL/SparkBatch/PrestoSQL/Kyuubi</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEngineNetworkId() 获取<p>引擎网络ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineNetworkId(string $EngineNetworkId) 设置<p>引擎网络ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getEngineResourceGroupCount() 获取<p>标准引擎关联的资源组个数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineResourceGroupCount(integer $EngineResourceGroupCount) 设置<p>标准引擎关联的资源组个数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getEngineResourceUsedCU() 获取<p>引擎当前使用量（Cu）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineResourceUsedCU(integer $EngineResourceUsedCU) 设置<p>引擎当前使用量（Cu）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getAccessInfos() 获取<p>引擎的访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAccessInfos(array $AccessInfos) 设置<p>引擎的访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEngineNetworkName() 获取<p>引擎所在网络名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineNetworkName(string $EngineNetworkName) 设置<p>引擎所在网络名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIsPoolMode() 获取<p>是否使用预留池</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsPoolMode(string $IsPoolMode) 设置<p>是否使用预留池</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsSupportAI() 获取<p>是否支持AI，false: 不支持；true：支持</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsSupportAI(boolean $IsSupportAI) 设置<p>是否支持AI，false: 不支持；true：支持</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getGatewayId() 获取<p>网关id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGatewayId(string $GatewayId) 设置<p>网关id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getGatewayState() 获取<p>网关状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGatewayState(integer $GatewayState) 设置<p>网关状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsAIGateway() 获取<p>是否能执行AI任务</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsAIGateway(boolean $IsAIGateway) 设置<p>是否能执行AI任务</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getIsAIEngine() 获取<p>1:AI引擎，0:非AI引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsAIEngine(integer $IsAIEngine) 设置<p>1:AI引擎，0:非AI引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ScheduleElasticityConf getScheduleElasticityConf() 获取<p>引擎资源弹性伸缩策略</p>
 * @method void setScheduleElasticityConf(ScheduleElasticityConf $ScheduleElasticityConf) 设置<p>引擎资源弹性伸缩策略</p>
 * @method GPUInfo getGPUInfo() 获取<p>GPU 信息</p>
 * @method void setGPUInfo(GPUInfo $GPUInfo) 设置<p>GPU 信息</p>
 * @method integer getEngineResourceUsedGPU() 获取<p>GPU 使用量</p>
 * @method void setEngineResourceUsedGPU(integer $EngineResourceUsedGPU) 设置<p>GPU 使用量</p>
 * @method integer getGPUTotalSize() 获取<p>GPU 总规格</p>
 * @method void setGPUTotalSize(integer $GPUTotalSize) 设置<p>GPU 总规格</p>
 * @method string getInstanceModel() 获取<p>GPU 机型</p>
 * @method void setInstanceModel(string $InstanceModel) 设置<p>GPU 机型</p>
 * @method integer getNodeNum() 获取<p>节点数量</p>
 * @method void setNodeNum(integer $NodeNum) 设置<p>节点数量</p>
 * @method integer getSizeWithElastic() 获取<p>引擎规格，包含负载弹性或分时弹性</p>
 * @method void setSizeWithElastic(integer $SizeWithElastic) 设置<p>引擎规格，包含负载弹性或分时弹性</p>
 * @method integer getMaxElasticSize() 获取<p>最大弹性值，包含负载弹性或分时弹性</p>
 * @method void setMaxElasticSize(integer $MaxElasticSize) 设置<p>最大弹性值，包含负载弹性或分时弹性</p>
 * @method integer getEngineTenantType() 获取<p>当前查询身份及地域的租户类型</p><p>枚举值：</p><ul><li>0： Hybris</li><li>1： TCC单租</li><li>2： TCC多租</li></ul>
 * @method void setEngineTenantType(integer $EngineTenantType) 设置<p>当前查询身份及地域的租户类型</p><p>枚举值：</p><ul><li>0： Hybris</li><li>1： TCC单租</li><li>2： TCC多租</li></ul>
 * @method boolean getSupportTccMultiTenant() 获取<p>是否支持多租</p>
 * @method void setSupportTccMultiTenant(boolean $SupportTccMultiTenant) 设置<p>是否支持多租</p>
 */
class DataEngineInfo extends AbstractModel
{
    /**
     * @var string <p>DataEngine名称</p>
     */
    public $DataEngineName;

    /**
     * @var string <p>引擎类型 spark/presto</p>
     */
    public $EngineType;

    /**
     * @var string <p>集群资源类型 spark_private/presto_private/presto_cu/spark_cu</p>
     */
    public $ClusterType;

    /**
     * @var string <p>引用ID</p>
     */
    public $QuotaId;

    /**
     * @var integer <p>数据引擎状态  -2已删除 -1失败 0初始化中 1挂起 2运行中 3准备删除 4删除中</p>
     */
    public $State;

    /**
     * @var integer <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>更新时间</p>
     */
    public $UpdateTime;

    /**
     * @var integer <p>集群规格</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Size;

    /**
     * @var integer <p>计费模式 0共享模式 1按量计费 2包年包月</p>
     */
    public $Mode;

    /**
     * @var integer <p>最小集群数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MinClusters;

    /**
     * @var integer <p>最大集群数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MaxClusters;

    /**
     * @var boolean <p>是否自动恢复</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AutoResume;

    /**
     * @var integer <p>自动恢复时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SpendAfter;

    /**
     * @var string <p>集群网段</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CidrBlock;

    /**
     * @var boolean <p>是否为默认引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultDataEngine;

    /**
     * @var string <p>返回信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Message;

    /**
     * @var string <p>引擎id</p>
     */
    public $DataEngineId;

    /**
     * @var string <p>操作者</p>
     */
    public $SubAccountUin;

    /**
     * @var string <p>到期时间</p>
     */
    public $ExpireTime;

    /**
     * @var string <p>隔离时间</p>
     */
    public $IsolatedTime;

    /**
     * @var string <p>冲正时间</p>
     */
    public $ReversalTime;

    /**
     * @var string <p>用户名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserAlias;

    /**
     * @var array <p>标签对集合</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagList;

    /**
     * @var array <p>引擎拥有的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Permissions;

    /**
     * @var boolean <p>是否自定挂起集群：false（默认）：不自动挂起、true：自动挂起</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AutoSuspend;

    /**
     * @var integer <p>定时启停集群策略：0（默认）：关闭定时策略、1：开启定时策略（注：定时启停策略与自动挂起策略互斥）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CrontabResumeSuspend;

    /**
     * @var CrontabResumeSuspendStrategy <p>定时启停策略，复杂类型：包含启停时间、挂起集群策略</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CrontabResumeSuspendStrategy;

    /**
     * @var string <p>引擎执行任务类型，有效值：SQL/BATCH</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineExecType;

    /**
     * @var integer <p>自动续费标志，0，初始状态，默认不自动续费，若用户有预付费不停服特权，自动续费。1：自动续费。2：明确不自动续费</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RenewFlag;

    /**
     * @var integer <p>集群自动挂起时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AutoSuspendTime;

    /**
     * @var array <p>网络连接配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NetworkConnectionSet;

    /**
     * @var string <p>ui的跳转地址</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UiURL;

    /**
     * @var string <p>引擎的资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ResourceType;

    /**
     * @var string <p>集群镜像版本ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ImageVersionId;

    /**
     * @var string <p>集群镜像小版本ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ChildImageVersionId;

    /**
     * @var string <p>集群镜像版本名字</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ImageVersionName;

    /**
     * @var boolean <p>是否开启备集群</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StartStandbyCluster;

    /**
     * @var boolean <p>spark jar 包年包月集群是否开启弹性</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ElasticSwitch;

    /**
     * @var integer <p>spark jar 包年包月集群弹性上限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ElasticLimit;

    /**
     * @var boolean <p>是否为默认引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DefaultHouse;

    /**
     * @var integer <p>单个集群任务最大并发数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MaxConcurrency;

    /**
     * @var integer <p>任务排队上限时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TolerableQueueTime;

    /**
     * @var integer <p>用户appid</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserAppId;

    /**
     * @var string <p>用户uin</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserUin;

    /**
     * @var SessionResourceTemplate <p>SessionResourceTemplate</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SessionResourceTemplate;

    /**
     * @var boolean <p>自动授权开关</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AutoAuthorization;

    /**
     * @var string <p>引擎版本，支持Native/SuperSQL</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineGeneration;

    /**
     * @var string <p>引擎详细类型，支持：SparkSQL/SparkBatch/PrestoSQL/Kyuubi</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineTypeDetail;

    /**
     * @var string <p>引擎网络ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineNetworkId;

    /**
     * @var integer <p>标准引擎关联的资源组个数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineResourceGroupCount;

    /**
     * @var integer <p>引擎当前使用量（Cu）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineResourceUsedCU;

    /**
     * @var array <p>引擎的访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AccessInfos;

    /**
     * @var string <p>引擎所在网络名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineNetworkName;

    /**
     * @var string <p>是否使用预留池</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsPoolMode;

    /**
     * @var boolean <p>是否支持AI，false: 不支持；true：支持</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsSupportAI;

    /**
     * @var string <p>网关id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GatewayId;

    /**
     * @var integer <p>网关状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GatewayState;

    /**
     * @var boolean <p>是否能执行AI任务</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsAIGateway;

    /**
     * @var integer <p>1:AI引擎，0:非AI引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsAIEngine;

    /**
     * @var ScheduleElasticityConf <p>引擎资源弹性伸缩策略</p>
     */
    public $ScheduleElasticityConf;

    /**
     * @var GPUInfo <p>GPU 信息</p>
     */
    public $GPUInfo;

    /**
     * @var integer <p>GPU 使用量</p>
     */
    public $EngineResourceUsedGPU;

    /**
     * @var integer <p>GPU 总规格</p>
     */
    public $GPUTotalSize;

    /**
     * @var string <p>GPU 机型</p>
     */
    public $InstanceModel;

    /**
     * @var integer <p>节点数量</p>
     */
    public $NodeNum;

    /**
     * @var integer <p>引擎规格，包含负载弹性或分时弹性</p>
     */
    public $SizeWithElastic;

    /**
     * @var integer <p>最大弹性值，包含负载弹性或分时弹性</p>
     */
    public $MaxElasticSize;

    /**
     * @var integer <p>当前查询身份及地域的租户类型</p><p>枚举值：</p><ul><li>0： Hybris</li><li>1： TCC单租</li><li>2： TCC多租</li></ul>
     */
    public $EngineTenantType;

    /**
     * @var boolean <p>是否支持多租</p>
     */
    public $SupportTccMultiTenant;

    /**
     * @param string $DataEngineName <p>DataEngine名称</p>
     * @param string $EngineType <p>引擎类型 spark/presto</p>
     * @param string $ClusterType <p>集群资源类型 spark_private/presto_private/presto_cu/spark_cu</p>
     * @param string $QuotaId <p>引用ID</p>
     * @param integer $State <p>数据引擎状态  -2已删除 -1失败 0初始化中 1挂起 2运行中 3准备删除 4删除中</p>
     * @param integer $CreateTime <p>创建时间</p>
     * @param integer $UpdateTime <p>更新时间</p>
     * @param integer $Size <p>集群规格</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Mode <p>计费模式 0共享模式 1按量计费 2包年包月</p>
     * @param integer $MinClusters <p>最小集群数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MaxClusters <p>最大集群数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $AutoResume <p>是否自动恢复</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SpendAfter <p>自动恢复时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CidrBlock <p>集群网段</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $DefaultDataEngine <p>是否为默认引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Message <p>返回信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataEngineId <p>引擎id</p>
     * @param string $SubAccountUin <p>操作者</p>
     * @param string $ExpireTime <p>到期时间</p>
     * @param string $IsolatedTime <p>隔离时间</p>
     * @param string $ReversalTime <p>冲正时间</p>
     * @param string $UserAlias <p>用户名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TagList <p>标签对集合</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Permissions <p>引擎拥有的权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $AutoSuspend <p>是否自定挂起集群：false（默认）：不自动挂起、true：自动挂起</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $CrontabResumeSuspend <p>定时启停集群策略：0（默认）：关闭定时策略、1：开启定时策略（注：定时启停策略与自动挂起策略互斥）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param CrontabResumeSuspendStrategy $CrontabResumeSuspendStrategy <p>定时启停策略，复杂类型：包含启停时间、挂起集群策略</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EngineExecType <p>引擎执行任务类型，有效值：SQL/BATCH</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $RenewFlag <p>自动续费标志，0，初始状态，默认不自动续费，若用户有预付费不停服特权，自动续费。1：自动续费。2：明确不自动续费</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $AutoSuspendTime <p>集群自动挂起时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $NetworkConnectionSet <p>网络连接配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UiURL <p>ui的跳转地址</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ResourceType <p>引擎的资源类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ImageVersionId <p>集群镜像版本ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ChildImageVersionId <p>集群镜像小版本ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ImageVersionName <p>集群镜像版本名字</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $StartStandbyCluster <p>是否开启备集群</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $ElasticSwitch <p>spark jar 包年包月集群是否开启弹性</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ElasticLimit <p>spark jar 包年包月集群弹性上限</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $DefaultHouse <p>是否为默认引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MaxConcurrency <p>单个集群任务最大并发数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TolerableQueueTime <p>任务排队上限时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $UserAppId <p>用户appid</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UserUin <p>用户uin</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param SessionResourceTemplate $SessionResourceTemplate <p>SessionResourceTemplate</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $AutoAuthorization <p>自动授权开关</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EngineGeneration <p>引擎版本，支持Native/SuperSQL</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EngineTypeDetail <p>引擎详细类型，支持：SparkSQL/SparkBatch/PrestoSQL/Kyuubi</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EngineNetworkId <p>引擎网络ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $EngineResourceGroupCount <p>标准引擎关联的资源组个数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $EngineResourceUsedCU <p>引擎当前使用量（Cu）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $AccessInfos <p>引擎的访问信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EngineNetworkName <p>引擎所在网络名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $IsPoolMode <p>是否使用预留池</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsSupportAI <p>是否支持AI，false: 不支持；true：支持</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $GatewayId <p>网关id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $GatewayState <p>网关状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsAIGateway <p>是否能执行AI任务</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $IsAIEngine <p>1:AI引擎，0:非AI引擎</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param ScheduleElasticityConf $ScheduleElasticityConf <p>引擎资源弹性伸缩策略</p>
     * @param GPUInfo $GPUInfo <p>GPU 信息</p>
     * @param integer $EngineResourceUsedGPU <p>GPU 使用量</p>
     * @param integer $GPUTotalSize <p>GPU 总规格</p>
     * @param string $InstanceModel <p>GPU 机型</p>
     * @param integer $NodeNum <p>节点数量</p>
     * @param integer $SizeWithElastic <p>引擎规格，包含负载弹性或分时弹性</p>
     * @param integer $MaxElasticSize <p>最大弹性值，包含负载弹性或分时弹性</p>
     * @param integer $EngineTenantType <p>当前查询身份及地域的租户类型</p><p>枚举值：</p><ul><li>0： Hybris</li><li>1： TCC单租</li><li>2： TCC多租</li></ul>
     * @param boolean $SupportTccMultiTenant <p>是否支持多租</p>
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
        if (array_key_exists("DataEngineName",$param) and $param["DataEngineName"] !== null) {
            $this->DataEngineName = $param["DataEngineName"];
        }

        if (array_key_exists("EngineType",$param) and $param["EngineType"] !== null) {
            $this->EngineType = $param["EngineType"];
        }

        if (array_key_exists("ClusterType",$param) and $param["ClusterType"] !== null) {
            $this->ClusterType = $param["ClusterType"];
        }

        if (array_key_exists("QuotaId",$param) and $param["QuotaId"] !== null) {
            $this->QuotaId = $param["QuotaId"];
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Size",$param) and $param["Size"] !== null) {
            $this->Size = $param["Size"];
        }

        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("MinClusters",$param) and $param["MinClusters"] !== null) {
            $this->MinClusters = $param["MinClusters"];
        }

        if (array_key_exists("MaxClusters",$param) and $param["MaxClusters"] !== null) {
            $this->MaxClusters = $param["MaxClusters"];
        }

        if (array_key_exists("AutoResume",$param) and $param["AutoResume"] !== null) {
            $this->AutoResume = $param["AutoResume"];
        }

        if (array_key_exists("SpendAfter",$param) and $param["SpendAfter"] !== null) {
            $this->SpendAfter = $param["SpendAfter"];
        }

        if (array_key_exists("CidrBlock",$param) and $param["CidrBlock"] !== null) {
            $this->CidrBlock = $param["CidrBlock"];
        }

        if (array_key_exists("DefaultDataEngine",$param) and $param["DefaultDataEngine"] !== null) {
            $this->DefaultDataEngine = $param["DefaultDataEngine"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("DataEngineId",$param) and $param["DataEngineId"] !== null) {
            $this->DataEngineId = $param["DataEngineId"];
        }

        if (array_key_exists("SubAccountUin",$param) and $param["SubAccountUin"] !== null) {
            $this->SubAccountUin = $param["SubAccountUin"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("IsolatedTime",$param) and $param["IsolatedTime"] !== null) {
            $this->IsolatedTime = $param["IsolatedTime"];
        }

        if (array_key_exists("ReversalTime",$param) and $param["ReversalTime"] !== null) {
            $this->ReversalTime = $param["ReversalTime"];
        }

        if (array_key_exists("UserAlias",$param) and $param["UserAlias"] !== null) {
            $this->UserAlias = $param["UserAlias"];
        }

        if (array_key_exists("TagList",$param) and $param["TagList"] !== null) {
            $this->TagList = [];
            foreach ($param["TagList"] as $key => $value){
                $obj = new TagInfo();
                $obj->deserialize($value);
                array_push($this->TagList, $obj);
            }
        }

        if (array_key_exists("Permissions",$param) and $param["Permissions"] !== null) {
            $this->Permissions = $param["Permissions"];
        }

        if (array_key_exists("AutoSuspend",$param) and $param["AutoSuspend"] !== null) {
            $this->AutoSuspend = $param["AutoSuspend"];
        }

        if (array_key_exists("CrontabResumeSuspend",$param) and $param["CrontabResumeSuspend"] !== null) {
            $this->CrontabResumeSuspend = $param["CrontabResumeSuspend"];
        }

        if (array_key_exists("CrontabResumeSuspendStrategy",$param) and $param["CrontabResumeSuspendStrategy"] !== null) {
            $this->CrontabResumeSuspendStrategy = new CrontabResumeSuspendStrategy();
            $this->CrontabResumeSuspendStrategy->deserialize($param["CrontabResumeSuspendStrategy"]);
        }

        if (array_key_exists("EngineExecType",$param) and $param["EngineExecType"] !== null) {
            $this->EngineExecType = $param["EngineExecType"];
        }

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }

        if (array_key_exists("AutoSuspendTime",$param) and $param["AutoSuspendTime"] !== null) {
            $this->AutoSuspendTime = $param["AutoSuspendTime"];
        }

        if (array_key_exists("NetworkConnectionSet",$param) and $param["NetworkConnectionSet"] !== null) {
            $this->NetworkConnectionSet = [];
            foreach ($param["NetworkConnectionSet"] as $key => $value){
                $obj = new NetworkConnection();
                $obj->deserialize($value);
                array_push($this->NetworkConnectionSet, $obj);
            }
        }

        if (array_key_exists("UiURL",$param) and $param["UiURL"] !== null) {
            $this->UiURL = $param["UiURL"];
        }

        if (array_key_exists("ResourceType",$param) and $param["ResourceType"] !== null) {
            $this->ResourceType = $param["ResourceType"];
        }

        if (array_key_exists("ImageVersionId",$param) and $param["ImageVersionId"] !== null) {
            $this->ImageVersionId = $param["ImageVersionId"];
        }

        if (array_key_exists("ChildImageVersionId",$param) and $param["ChildImageVersionId"] !== null) {
            $this->ChildImageVersionId = $param["ChildImageVersionId"];
        }

        if (array_key_exists("ImageVersionName",$param) and $param["ImageVersionName"] !== null) {
            $this->ImageVersionName = $param["ImageVersionName"];
        }

        if (array_key_exists("StartStandbyCluster",$param) and $param["StartStandbyCluster"] !== null) {
            $this->StartStandbyCluster = $param["StartStandbyCluster"];
        }

        if (array_key_exists("ElasticSwitch",$param) and $param["ElasticSwitch"] !== null) {
            $this->ElasticSwitch = $param["ElasticSwitch"];
        }

        if (array_key_exists("ElasticLimit",$param) and $param["ElasticLimit"] !== null) {
            $this->ElasticLimit = $param["ElasticLimit"];
        }

        if (array_key_exists("DefaultHouse",$param) and $param["DefaultHouse"] !== null) {
            $this->DefaultHouse = $param["DefaultHouse"];
        }

        if (array_key_exists("MaxConcurrency",$param) and $param["MaxConcurrency"] !== null) {
            $this->MaxConcurrency = $param["MaxConcurrency"];
        }

        if (array_key_exists("TolerableQueueTime",$param) and $param["TolerableQueueTime"] !== null) {
            $this->TolerableQueueTime = $param["TolerableQueueTime"];
        }

        if (array_key_exists("UserAppId",$param) and $param["UserAppId"] !== null) {
            $this->UserAppId = $param["UserAppId"];
        }

        if (array_key_exists("UserUin",$param) and $param["UserUin"] !== null) {
            $this->UserUin = $param["UserUin"];
        }

        if (array_key_exists("SessionResourceTemplate",$param) and $param["SessionResourceTemplate"] !== null) {
            $this->SessionResourceTemplate = new SessionResourceTemplate();
            $this->SessionResourceTemplate->deserialize($param["SessionResourceTemplate"]);
        }

        if (array_key_exists("AutoAuthorization",$param) and $param["AutoAuthorization"] !== null) {
            $this->AutoAuthorization = $param["AutoAuthorization"];
        }

        if (array_key_exists("EngineGeneration",$param) and $param["EngineGeneration"] !== null) {
            $this->EngineGeneration = $param["EngineGeneration"];
        }

        if (array_key_exists("EngineTypeDetail",$param) and $param["EngineTypeDetail"] !== null) {
            $this->EngineTypeDetail = $param["EngineTypeDetail"];
        }

        if (array_key_exists("EngineNetworkId",$param) and $param["EngineNetworkId"] !== null) {
            $this->EngineNetworkId = $param["EngineNetworkId"];
        }

        if (array_key_exists("EngineResourceGroupCount",$param) and $param["EngineResourceGroupCount"] !== null) {
            $this->EngineResourceGroupCount = $param["EngineResourceGroupCount"];
        }

        if (array_key_exists("EngineResourceUsedCU",$param) and $param["EngineResourceUsedCU"] !== null) {
            $this->EngineResourceUsedCU = $param["EngineResourceUsedCU"];
        }

        if (array_key_exists("AccessInfos",$param) and $param["AccessInfos"] !== null) {
            $this->AccessInfos = [];
            foreach ($param["AccessInfos"] as $key => $value){
                $obj = new AccessInfo();
                $obj->deserialize($value);
                array_push($this->AccessInfos, $obj);
            }
        }

        if (array_key_exists("EngineNetworkName",$param) and $param["EngineNetworkName"] !== null) {
            $this->EngineNetworkName = $param["EngineNetworkName"];
        }

        if (array_key_exists("IsPoolMode",$param) and $param["IsPoolMode"] !== null) {
            $this->IsPoolMode = $param["IsPoolMode"];
        }

        if (array_key_exists("IsSupportAI",$param) and $param["IsSupportAI"] !== null) {
            $this->IsSupportAI = $param["IsSupportAI"];
        }

        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("GatewayState",$param) and $param["GatewayState"] !== null) {
            $this->GatewayState = $param["GatewayState"];
        }

        if (array_key_exists("IsAIGateway",$param) and $param["IsAIGateway"] !== null) {
            $this->IsAIGateway = $param["IsAIGateway"];
        }

        if (array_key_exists("IsAIEngine",$param) and $param["IsAIEngine"] !== null) {
            $this->IsAIEngine = $param["IsAIEngine"];
        }

        if (array_key_exists("ScheduleElasticityConf",$param) and $param["ScheduleElasticityConf"] !== null) {
            $this->ScheduleElasticityConf = new ScheduleElasticityConf();
            $this->ScheduleElasticityConf->deserialize($param["ScheduleElasticityConf"]);
        }

        if (array_key_exists("GPUInfo",$param) and $param["GPUInfo"] !== null) {
            $this->GPUInfo = new GPUInfo();
            $this->GPUInfo->deserialize($param["GPUInfo"]);
        }

        if (array_key_exists("EngineResourceUsedGPU",$param) and $param["EngineResourceUsedGPU"] !== null) {
            $this->EngineResourceUsedGPU = $param["EngineResourceUsedGPU"];
        }

        if (array_key_exists("GPUTotalSize",$param) and $param["GPUTotalSize"] !== null) {
            $this->GPUTotalSize = $param["GPUTotalSize"];
        }

        if (array_key_exists("InstanceModel",$param) and $param["InstanceModel"] !== null) {
            $this->InstanceModel = $param["InstanceModel"];
        }

        if (array_key_exists("NodeNum",$param) and $param["NodeNum"] !== null) {
            $this->NodeNum = $param["NodeNum"];
        }

        if (array_key_exists("SizeWithElastic",$param) and $param["SizeWithElastic"] !== null) {
            $this->SizeWithElastic = $param["SizeWithElastic"];
        }

        if (array_key_exists("MaxElasticSize",$param) and $param["MaxElasticSize"] !== null) {
            $this->MaxElasticSize = $param["MaxElasticSize"];
        }

        if (array_key_exists("EngineTenantType",$param) and $param["EngineTenantType"] !== null) {
            $this->EngineTenantType = $param["EngineTenantType"];
        }

        if (array_key_exists("SupportTccMultiTenant",$param) and $param["SupportTccMultiTenant"] !== null) {
            $this->SupportTccMultiTenant = $param["SupportTccMultiTenant"];
        }
    }
}
