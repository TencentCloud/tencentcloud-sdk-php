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
 * 获取部署组
 *
 * @method string getGroupId() 获取<p>部署组id</p>
 * @method void setGroupId(string $GroupId) 设置<p>部署组id</p>
 * @method string getGroupName() 获取<p>分组名称</p>
 * @method void setGroupName(string $GroupName) 设置<p>分组名称</p>
 * @method integer getInstanceNum() 获取<p>实例总数</p>
 * @method void setInstanceNum(integer $InstanceNum) 设置<p>实例总数</p>
 * @method integer getCurrentNum() 获取<p>已启动实例总数</p>
 * @method void setCurrentNum(integer $CurrentNum) 设置<p>已启动实例总数</p>
 * @method string getServer() 获取<p>镜像server</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setServer(string $Server) 设置<p>镜像server</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getReponame() 获取<p>无</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReponame(string $Reponame) 设置<p>无</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTagName() 获取<p>镜像版本名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagName(string $TagName) 设置<p>镜像版本名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCpuRequest() 获取<p>业务容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCpuRequest(string $CpuRequest) 设置<p>业务容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCpuLimit() 获取<p>业务容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCpuLimit(string $CpuLimit) 设置<p>业务容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMemRequest() 获取<p>业务容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMemRequest(string $MemRequest) 设置<p>业务容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMemLimit() 获取<p>业务容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMemLimit(string $MemLimit) 设置<p>业务容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getAccessType() 获取<p>0:公网 1:集群内访问 2：NodePort</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAccessType(integer $AccessType) 设置<p>0:公网 1:集群内访问 2：NodePort</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getProtocolPorts() 获取<p>端口映射</p>
 * @method void setProtocolPorts(array $ProtocolPorts) 设置<p>端口映射</p>
 * @method integer getUpdateType() 获取<p>更新方式：0:快速更新 1:滚动更新</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateType(integer $UpdateType) 设置<p>更新方式：0:快速更新 1:滚动更新</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getUpdateIvl() 获取<p>更新间隔,单位秒</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdateIvl(integer $UpdateIvl) 设置<p>更新间隔,单位秒</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getJvmOpts() 获取<p>jvm参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setJvmOpts(string $JvmOpts) 设置<p>jvm参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSubnetId() 获取<p>子网id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSubnetId(string $SubnetId) 设置<p>子网id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentCpuRequest() 获取<p>agent容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentCpuRequest(string $AgentCpuRequest) 设置<p>agent容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentCpuLimit() 获取<p>agent容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentCpuLimit(string $AgentCpuLimit) 设置<p>agent容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentMemRequest() 获取<p>agent容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentMemRequest(string $AgentMemRequest) 设置<p>agent容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAgentMemLimit() 获取<p>agent容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAgentMemLimit(string $AgentMemLimit) 设置<p>agent容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIstioCpuRequest() 获取<p>istioproxy容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIstioCpuRequest(string $IstioCpuRequest) 设置<p>istioproxy容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIstioCpuLimit() 获取<p>istioproxy容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIstioCpuLimit(string $IstioCpuLimit) 设置<p>istioproxy容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIstioMemRequest() 获取<p>istioproxy容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIstioMemRequest(string $IstioMemRequest) 设置<p>istioproxy容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIstioMemLimit() 获取<p>istioproxy容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIstioMemLimit(string $IstioMemLimit) 设置<p>istioproxy容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getEnvs() 获取<p>部署组的环境变量数组，这里没有展示 tsf 使用的环境变量，只展示了用户设置的环境变量。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnvs(array $Envs) 设置<p>部署组的环境变量数组，这里没有展示 tsf 使用的环境变量，只展示了用户设置的环境变量。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method HealthCheckSettings getHealthCheckSettings() 获取<p>健康检查配置信息，若不指定该参数，则默认不设置健康检查。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHealthCheckSettings(HealthCheckSettings $HealthCheckSettings) 设置<p>健康检查配置信息，若不指定该参数，则默认不设置健康检查。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getDeployAgent() 获取<p>是否部署Agent容器</p>
 * @method void setDeployAgent(boolean $DeployAgent) 设置<p>是否部署Agent容器</p>
 * @method string getAlias() 获取<p>部署组备注</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAlias(string $Alias) 设置<p>部署组备注</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getDisableService() 获取<p>是否创建 k8s service</p>
 * @method void setDisableService(boolean $DisableService) 设置<p>是否创建 k8s service</p>
 * @method boolean getHeadlessService() 获取<p>service 是否为 headless 类型</p>
 * @method void setHeadlessService(boolean $HeadlessService) 设置<p>service 是否为 headless 类型</p>
 * @method TcrRepoInfo getTcrRepoInfo() 获取<p>TcrRepoInfo值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTcrRepoInfo(TcrRepoInfo $TcrRepoInfo) 设置<p>TcrRepoInfo值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getVolumeInfos() 获取<p>数据卷信息，数组结构</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVolumeInfos(array $VolumeInfos) 设置<p>数据卷信息，数组结构</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getVolumeMountInfos() 获取<p>数据卷挂载信息，list</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVolumeMountInfos(array $VolumeMountInfos) 设置<p>数据卷挂载信息，list</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getKubeInjectEnable() 获取<p>KubeInjectEnable值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setKubeInjectEnable(boolean $KubeInjectEnable) 设置<p>KubeInjectEnable值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRepoType() 获取<p>仓库类型 (person, tcr)</p>
 * @method void setRepoType(string $RepoType) 设置<p>仓库类型 (person, tcr)</p>
 * @method WarmupSetting getWarmupSetting() 获取<p>预热配置设置</p>
 * @method void setWarmupSetting(WarmupSetting $WarmupSetting) 设置<p>预热配置设置</p>
 * @method GatewayConfig getGatewayConfig() 获取<p>Envoy网关服务配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGatewayConfig(GatewayConfig $GatewayConfig) 设置<p>Envoy网关服务配置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getContainerName() 获取<p>容器名称</p>
 * @method void setContainerName(string $ContainerName) 设置<p>容器名称</p>
 * @method array getAdditionalContainerList() 获取<p>附加容器列表</p>
 * @method void setAdditionalContainerList(array $AdditionalContainerList) 设置<p>附加容器列表</p>
 * @method array getInternalContainerList() 获取<p>内部容器列表</p>
 * @method void setInternalContainerList(array $InternalContainerList) 设置<p>内部容器列表</p>
 * @method array getServiceSettingList() 获取<p>service列表</p>
 * @method void setServiceSettingList(array $ServiceSettingList) 设置<p>service列表</p>
 * @method string getMeshSidecarVersion() 获取<p>mesh版本选择</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMeshSidecarVersion(string $MeshSidecarVersion) 设置<p>mesh版本选择</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getContainerKind() 获取<p>工作负载类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setContainerKind(string $ContainerKind) 设置<p>工作负载类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCpClusterId() 获取<p>容器平台集群 ID；空则回落为 ClusterId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCpClusterId(string $CpClusterId) 设置<p>容器平台集群 ID；空则回落为 ClusterId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDeployDesc() 获取<p>部署描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDeployDesc(string $DeployDesc) 设置<p>部署描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getImagePullSecretList() 获取<p>镜像拉取 Secret 名称列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setImagePullSecretList(array $ImagePullSecretList) 设置<p>镜像拉取 Secret 名称列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getK8sNamespaceName() 获取<p>实际使用的 K8s 命名空间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setK8sNamespaceName(string $K8sNamespaceName) 设置<p>实际使用的 K8s 命名空间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ObservabilityConfig getObservabilityConfig() 获取<p>可观测配置（agent 资源、业务日志配置等）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setObservabilityConfig(ObservabilityConfig $ObservabilityConfig) 设置<p>可观测配置（agent 资源、业务日志配置等）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPartition() 获取<p>StatefulSet 滚动更新 partition</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPartition(integer $Partition) 设置<p>StatefulSet 滚动更新 partition</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPodManagementPolicyType() 获取<p>StatefulSet Pod 管理策略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPodManagementPolicyType(string $PodManagementPolicyType) 设置<p>StatefulSet Pod 管理策略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRepoNameFromDB() 获取<p>DB 中镜像仓库名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRepoNameFromDB(string $RepoNameFromDB) 设置<p>DB 中镜像仓库名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRestartPolicy() 获取<p>Pod 重启策略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRestartPolicy(string $RestartPolicy) 设置<p>Pod 重启策略</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRunArg() 获取<p>容器启动参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRunArg(string $RunArg) 设置<p>容器启动参数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRunCommand() 获取<p>容器启动命令</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRunCommand(string $RunCommand) 设置<p>容器启动命令</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ServiceGovernanceConfig getServiceGovernanceConfig() 获取<p>服务治理配置（开关、类型、Mesh/Istio 等）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setServiceGovernanceConfig(ServiceGovernanceConfig $ServiceGovernanceConfig) 设置<p>服务治理配置（开关、类型、Mesh/Istio 等）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getStaticIpEnabled() 获取<p>是否开启静态 IP</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStaticIpEnabled(boolean $StaticIpEnabled) 设置<p>是否开启静态 IP</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTagNameFromDB() 获取<p>DB 中镜像 tag</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagNameFromDB(string $TagNameFromDB) 设置<p>DB 中镜像 tag</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTsfDefaultEnvs() 获取<p>TSF 内置环境变量名列表（展示用）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTsfDefaultEnvs(array $TsfDefaultEnvs) 设置<p>TSF 内置环境变量名列表（展示用）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getUpdatedNum() 获取<p>已更新实例数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUpdatedNum(integer $UpdatedNum) 设置<p>已更新实例数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getVolumeInfoList() 获取<p>数据卷定义列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVolumeInfoList(array $VolumeInfoList) 设置<p>数据卷定义列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getVolumeMountInfoList() 获取<p>数据卷挂载列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVolumeMountInfoList(array $VolumeMountInfoList) 设置<p>数据卷挂载列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getLifeCycleHookList() 获取<p>生命周期钩子</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLifeCycleHookList(array $LifeCycleHookList) 设置<p>生命周期钩子</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getPrivilegeContainerEnable() 获取<p>是否特权容器</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPrivilegeContainerEnable(boolean $PrivilegeContainerEnable) 设置<p>是否特权容器</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class ContainerGroupDeploy extends AbstractModel
{
    /**
     * @var string <p>部署组id</p>
     */
    public $GroupId;

    /**
     * @var string <p>分组名称</p>
     */
    public $GroupName;

    /**
     * @var integer <p>实例总数</p>
     */
    public $InstanceNum;

    /**
     * @var integer <p>已启动实例总数</p>
     */
    public $CurrentNum;

    /**
     * @var string <p>镜像server</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Server;

    /**
     * @var string <p>无</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @deprecated
     */
    public $Reponame;

    /**
     * @var string <p>镜像版本名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagName;

    /**
     * @var string <p>业务容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CpuRequest;

    /**
     * @var string <p>业务容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CpuLimit;

    /**
     * @var string <p>业务容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MemRequest;

    /**
     * @var string <p>业务容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MemLimit;

    /**
     * @var integer <p>0:公网 1:集群内访问 2：NodePort</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AccessType;

    /**
     * @var array <p>端口映射</p>
     */
    public $ProtocolPorts;

    /**
     * @var integer <p>更新方式：0:快速更新 1:滚动更新</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateType;

    /**
     * @var integer <p>更新间隔,单位秒</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdateIvl;

    /**
     * @var string <p>jvm参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $JvmOpts;

    /**
     * @var string <p>子网id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SubnetId;

    /**
     * @var string <p>agent容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentCpuRequest;

    /**
     * @var string <p>agent容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentCpuLimit;

    /**
     * @var string <p>agent容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentMemRequest;

    /**
     * @var string <p>agent容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AgentMemLimit;

    /**
     * @var string <p>istioproxy容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IstioCpuRequest;

    /**
     * @var string <p>istioproxy容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IstioCpuLimit;

    /**
     * @var string <p>istioproxy容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IstioMemRequest;

    /**
     * @var string <p>istioproxy容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IstioMemLimit;

    /**
     * @var array <p>部署组的环境变量数组，这里没有展示 tsf 使用的环境变量，只展示了用户设置的环境变量。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Envs;

    /**
     * @var HealthCheckSettings <p>健康检查配置信息，若不指定该参数，则默认不设置健康检查。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HealthCheckSettings;

    /**
     * @var boolean <p>是否部署Agent容器</p>
     */
    public $DeployAgent;

    /**
     * @var string <p>部署组备注</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Alias;

    /**
     * @var boolean <p>是否创建 k8s service</p>
     */
    public $DisableService;

    /**
     * @var boolean <p>service 是否为 headless 类型</p>
     */
    public $HeadlessService;

    /**
     * @var TcrRepoInfo <p>TcrRepoInfo值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TcrRepoInfo;

    /**
     * @var array <p>数据卷信息，数组结构</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VolumeInfos;

    /**
     * @var array <p>数据卷挂载信息，list</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VolumeMountInfos;

    /**
     * @var boolean <p>KubeInjectEnable值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $KubeInjectEnable;

    /**
     * @var string <p>仓库类型 (person, tcr)</p>
     */
    public $RepoType;

    /**
     * @var WarmupSetting <p>预热配置设置</p>
     */
    public $WarmupSetting;

    /**
     * @var GatewayConfig <p>Envoy网关服务配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GatewayConfig;

    /**
     * @var string <p>容器名称</p>
     */
    public $ContainerName;

    /**
     * @var array <p>附加容器列表</p>
     */
    public $AdditionalContainerList;

    /**
     * @var array <p>内部容器列表</p>
     */
    public $InternalContainerList;

    /**
     * @var array <p>service列表</p>
     */
    public $ServiceSettingList;

    /**
     * @var string <p>mesh版本选择</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MeshSidecarVersion;

    /**
     * @var string <p>工作负载类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ContainerKind;

    /**
     * @var string <p>容器平台集群 ID；空则回落为 ClusterId</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CpClusterId;

    /**
     * @var string <p>部署描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DeployDesc;

    /**
     * @var array <p>镜像拉取 Secret 名称列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ImagePullSecretList;

    /**
     * @var string <p>实际使用的 K8s 命名空间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $K8sNamespaceName;

    /**
     * @var ObservabilityConfig <p>可观测配置（agent 资源、业务日志配置等）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ObservabilityConfig;

    /**
     * @var integer <p>StatefulSet 滚动更新 partition</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Partition;

    /**
     * @var string <p>StatefulSet Pod 管理策略</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PodManagementPolicyType;

    /**
     * @var string <p>DB 中镜像仓库名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RepoNameFromDB;

    /**
     * @var string <p>Pod 重启策略</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RestartPolicy;

    /**
     * @var string <p>容器启动参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RunArg;

    /**
     * @var string <p>容器启动命令</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RunCommand;

    /**
     * @var ServiceGovernanceConfig <p>服务治理配置（开关、类型、Mesh/Istio 等）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ServiceGovernanceConfig;

    /**
     * @var boolean <p>是否开启静态 IP</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StaticIpEnabled;

    /**
     * @var string <p>DB 中镜像 tag</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagNameFromDB;

    /**
     * @var array <p>TSF 内置环境变量名列表（展示用）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TsfDefaultEnvs;

    /**
     * @var integer <p>已更新实例数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UpdatedNum;

    /**
     * @var array <p>数据卷定义列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VolumeInfoList;

    /**
     * @var array <p>数据卷挂载列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $VolumeMountInfoList;

    /**
     * @var array <p>生命周期钩子</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LifeCycleHookList;

    /**
     * @var boolean <p>是否特权容器</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PrivilegeContainerEnable;

    /**
     * @param string $GroupId <p>部署组id</p>
     * @param string $GroupName <p>分组名称</p>
     * @param integer $InstanceNum <p>实例总数</p>
     * @param integer $CurrentNum <p>已启动实例总数</p>
     * @param string $Server <p>镜像server</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Reponame <p>无</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TagName <p>镜像版本名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CpuRequest <p>业务容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CpuLimit <p>业务容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MemRequest <p>业务容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MemLimit <p>业务容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $AccessType <p>0:公网 1:集群内访问 2：NodePort</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ProtocolPorts <p>端口映射</p>
     * @param integer $UpdateType <p>更新方式：0:快速更新 1:滚动更新</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $UpdateIvl <p>更新间隔,单位秒</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $JvmOpts <p>jvm参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SubnetId <p>子网id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentCpuRequest <p>agent容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentCpuLimit <p>agent容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentMemRequest <p>agent容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AgentMemLimit <p>agent容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $IstioCpuRequest <p>istioproxy容器初始分配的 CPU 核数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $IstioCpuLimit <p>istioproxy容器最大分配的 CPU 核数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $IstioMemRequest <p>istioproxy容器初始分配的内存 MiB 数，对应 K8S request</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $IstioMemLimit <p>istioproxy容器最大分配的内存 MiB 数，对应 K8S limit</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Envs <p>部署组的环境变量数组，这里没有展示 tsf 使用的环境变量，只展示了用户设置的环境变量。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param HealthCheckSettings $HealthCheckSettings <p>健康检查配置信息，若不指定该参数，则默认不设置健康检查。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $DeployAgent <p>是否部署Agent容器</p>
     * @param string $Alias <p>部署组备注</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $DisableService <p>是否创建 k8s service</p>
     * @param boolean $HeadlessService <p>service 是否为 headless 类型</p>
     * @param TcrRepoInfo $TcrRepoInfo <p>TcrRepoInfo值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $VolumeInfos <p>数据卷信息，数组结构</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $VolumeMountInfos <p>数据卷挂载信息，list</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $KubeInjectEnable <p>KubeInjectEnable值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RepoType <p>仓库类型 (person, tcr)</p>
     * @param WarmupSetting $WarmupSetting <p>预热配置设置</p>
     * @param GatewayConfig $GatewayConfig <p>Envoy网关服务配置</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ContainerName <p>容器名称</p>
     * @param array $AdditionalContainerList <p>附加容器列表</p>
     * @param array $InternalContainerList <p>内部容器列表</p>
     * @param array $ServiceSettingList <p>service列表</p>
     * @param string $MeshSidecarVersion <p>mesh版本选择</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ContainerKind <p>工作负载类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CpClusterId <p>容器平台集群 ID；空则回落为 ClusterId</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DeployDesc <p>部署描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ImagePullSecretList <p>镜像拉取 Secret 名称列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $K8sNamespaceName <p>实际使用的 K8s 命名空间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param ObservabilityConfig $ObservabilityConfig <p>可观测配置（agent 资源、业务日志配置等）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Partition <p>StatefulSet 滚动更新 partition</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PodManagementPolicyType <p>StatefulSet Pod 管理策略</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RepoNameFromDB <p>DB 中镜像仓库名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RestartPolicy <p>Pod 重启策略</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RunArg <p>容器启动参数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RunCommand <p>容器启动命令</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param ServiceGovernanceConfig $ServiceGovernanceConfig <p>服务治理配置（开关、类型、Mesh/Istio 等）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $StaticIpEnabled <p>是否开启静态 IP</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TagNameFromDB <p>DB 中镜像 tag</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TsfDefaultEnvs <p>TSF 内置环境变量名列表（展示用）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $UpdatedNum <p>已更新实例数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $VolumeInfoList <p>数据卷定义列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $VolumeMountInfoList <p>数据卷挂载列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $LifeCycleHookList <p>生命周期钩子</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $PrivilegeContainerEnable <p>是否特权容器</p>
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
        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("InstanceNum",$param) and $param["InstanceNum"] !== null) {
            $this->InstanceNum = $param["InstanceNum"];
        }

        if (array_key_exists("CurrentNum",$param) and $param["CurrentNum"] !== null) {
            $this->CurrentNum = $param["CurrentNum"];
        }

        if (array_key_exists("Server",$param) and $param["Server"] !== null) {
            $this->Server = $param["Server"];
        }

        if (array_key_exists("Reponame",$param) and $param["Reponame"] !== null) {
            $this->Reponame = $param["Reponame"];
        }

        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("CpuRequest",$param) and $param["CpuRequest"] !== null) {
            $this->CpuRequest = $param["CpuRequest"];
        }

        if (array_key_exists("CpuLimit",$param) and $param["CpuLimit"] !== null) {
            $this->CpuLimit = $param["CpuLimit"];
        }

        if (array_key_exists("MemRequest",$param) and $param["MemRequest"] !== null) {
            $this->MemRequest = $param["MemRequest"];
        }

        if (array_key_exists("MemLimit",$param) and $param["MemLimit"] !== null) {
            $this->MemLimit = $param["MemLimit"];
        }

        if (array_key_exists("AccessType",$param) and $param["AccessType"] !== null) {
            $this->AccessType = $param["AccessType"];
        }

        if (array_key_exists("ProtocolPorts",$param) and $param["ProtocolPorts"] !== null) {
            $this->ProtocolPorts = [];
            foreach ($param["ProtocolPorts"] as $key => $value){
                $obj = new ProtocolPort();
                $obj->deserialize($value);
                array_push($this->ProtocolPorts, $obj);
            }
        }

        if (array_key_exists("UpdateType",$param) and $param["UpdateType"] !== null) {
            $this->UpdateType = $param["UpdateType"];
        }

        if (array_key_exists("UpdateIvl",$param) and $param["UpdateIvl"] !== null) {
            $this->UpdateIvl = $param["UpdateIvl"];
        }

        if (array_key_exists("JvmOpts",$param) and $param["JvmOpts"] !== null) {
            $this->JvmOpts = $param["JvmOpts"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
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

        if (array_key_exists("IstioCpuRequest",$param) and $param["IstioCpuRequest"] !== null) {
            $this->IstioCpuRequest = $param["IstioCpuRequest"];
        }

        if (array_key_exists("IstioCpuLimit",$param) and $param["IstioCpuLimit"] !== null) {
            $this->IstioCpuLimit = $param["IstioCpuLimit"];
        }

        if (array_key_exists("IstioMemRequest",$param) and $param["IstioMemRequest"] !== null) {
            $this->IstioMemRequest = $param["IstioMemRequest"];
        }

        if (array_key_exists("IstioMemLimit",$param) and $param["IstioMemLimit"] !== null) {
            $this->IstioMemLimit = $param["IstioMemLimit"];
        }

        if (array_key_exists("Envs",$param) and $param["Envs"] !== null) {
            $this->Envs = [];
            foreach ($param["Envs"] as $key => $value){
                $obj = new Env();
                $obj->deserialize($value);
                array_push($this->Envs, $obj);
            }
        }

        if (array_key_exists("HealthCheckSettings",$param) and $param["HealthCheckSettings"] !== null) {
            $this->HealthCheckSettings = new HealthCheckSettings();
            $this->HealthCheckSettings->deserialize($param["HealthCheckSettings"]);
        }

        if (array_key_exists("DeployAgent",$param) and $param["DeployAgent"] !== null) {
            $this->DeployAgent = $param["DeployAgent"];
        }

        if (array_key_exists("Alias",$param) and $param["Alias"] !== null) {
            $this->Alias = $param["Alias"];
        }

        if (array_key_exists("DisableService",$param) and $param["DisableService"] !== null) {
            $this->DisableService = $param["DisableService"];
        }

        if (array_key_exists("HeadlessService",$param) and $param["HeadlessService"] !== null) {
            $this->HeadlessService = $param["HeadlessService"];
        }

        if (array_key_exists("TcrRepoInfo",$param) and $param["TcrRepoInfo"] !== null) {
            $this->TcrRepoInfo = new TcrRepoInfo();
            $this->TcrRepoInfo->deserialize($param["TcrRepoInfo"]);
        }

        if (array_key_exists("VolumeInfos",$param) and $param["VolumeInfos"] !== null) {
            $this->VolumeInfos = [];
            foreach ($param["VolumeInfos"] as $key => $value){
                $obj = new VolumeInfo();
                $obj->deserialize($value);
                array_push($this->VolumeInfos, $obj);
            }
        }

        if (array_key_exists("VolumeMountInfos",$param) and $param["VolumeMountInfos"] !== null) {
            $this->VolumeMountInfos = [];
            foreach ($param["VolumeMountInfos"] as $key => $value){
                $obj = new VolumeMountInfo();
                $obj->deserialize($value);
                array_push($this->VolumeMountInfos, $obj);
            }
        }

        if (array_key_exists("KubeInjectEnable",$param) and $param["KubeInjectEnable"] !== null) {
            $this->KubeInjectEnable = $param["KubeInjectEnable"];
        }

        if (array_key_exists("RepoType",$param) and $param["RepoType"] !== null) {
            $this->RepoType = $param["RepoType"];
        }

        if (array_key_exists("WarmupSetting",$param) and $param["WarmupSetting"] !== null) {
            $this->WarmupSetting = new WarmupSetting();
            $this->WarmupSetting->deserialize($param["WarmupSetting"]);
        }

        if (array_key_exists("GatewayConfig",$param) and $param["GatewayConfig"] !== null) {
            $this->GatewayConfig = new GatewayConfig();
            $this->GatewayConfig->deserialize($param["GatewayConfig"]);
        }

        if (array_key_exists("ContainerName",$param) and $param["ContainerName"] !== null) {
            $this->ContainerName = $param["ContainerName"];
        }

        if (array_key_exists("AdditionalContainerList",$param) and $param["AdditionalContainerList"] !== null) {
            $this->AdditionalContainerList = [];
            foreach ($param["AdditionalContainerList"] as $key => $value){
                $obj = new GroupContainerInfo();
                $obj->deserialize($value);
                array_push($this->AdditionalContainerList, $obj);
            }
        }

        if (array_key_exists("InternalContainerList",$param) and $param["InternalContainerList"] !== null) {
            $this->InternalContainerList = [];
            foreach ($param["InternalContainerList"] as $key => $value){
                $obj = new GroupContainerInfo();
                $obj->deserialize($value);
                array_push($this->InternalContainerList, $obj);
            }
        }

        if (array_key_exists("ServiceSettingList",$param) and $param["ServiceSettingList"] !== null) {
            $this->ServiceSettingList = [];
            foreach ($param["ServiceSettingList"] as $key => $value){
                $obj = new ServiceSetting();
                $obj->deserialize($value);
                array_push($this->ServiceSettingList, $obj);
            }
        }

        if (array_key_exists("MeshSidecarVersion",$param) and $param["MeshSidecarVersion"] !== null) {
            $this->MeshSidecarVersion = $param["MeshSidecarVersion"];
        }

        if (array_key_exists("ContainerKind",$param) and $param["ContainerKind"] !== null) {
            $this->ContainerKind = $param["ContainerKind"];
        }

        if (array_key_exists("CpClusterId",$param) and $param["CpClusterId"] !== null) {
            $this->CpClusterId = $param["CpClusterId"];
        }

        if (array_key_exists("DeployDesc",$param) and $param["DeployDesc"] !== null) {
            $this->DeployDesc = $param["DeployDesc"];
        }

        if (array_key_exists("ImagePullSecretList",$param) and $param["ImagePullSecretList"] !== null) {
            $this->ImagePullSecretList = $param["ImagePullSecretList"];
        }

        if (array_key_exists("K8sNamespaceName",$param) and $param["K8sNamespaceName"] !== null) {
            $this->K8sNamespaceName = $param["K8sNamespaceName"];
        }

        if (array_key_exists("ObservabilityConfig",$param) and $param["ObservabilityConfig"] !== null) {
            $this->ObservabilityConfig = new ObservabilityConfig();
            $this->ObservabilityConfig->deserialize($param["ObservabilityConfig"]);
        }

        if (array_key_exists("Partition",$param) and $param["Partition"] !== null) {
            $this->Partition = $param["Partition"];
        }

        if (array_key_exists("PodManagementPolicyType",$param) and $param["PodManagementPolicyType"] !== null) {
            $this->PodManagementPolicyType = $param["PodManagementPolicyType"];
        }

        if (array_key_exists("RepoNameFromDB",$param) and $param["RepoNameFromDB"] !== null) {
            $this->RepoNameFromDB = $param["RepoNameFromDB"];
        }

        if (array_key_exists("RestartPolicy",$param) and $param["RestartPolicy"] !== null) {
            $this->RestartPolicy = $param["RestartPolicy"];
        }

        if (array_key_exists("RunArg",$param) and $param["RunArg"] !== null) {
            $this->RunArg = $param["RunArg"];
        }

        if (array_key_exists("RunCommand",$param) and $param["RunCommand"] !== null) {
            $this->RunCommand = $param["RunCommand"];
        }

        if (array_key_exists("ServiceGovernanceConfig",$param) and $param["ServiceGovernanceConfig"] !== null) {
            $this->ServiceGovernanceConfig = new ServiceGovernanceConfig();
            $this->ServiceGovernanceConfig->deserialize($param["ServiceGovernanceConfig"]);
        }

        if (array_key_exists("StaticIpEnabled",$param) and $param["StaticIpEnabled"] !== null) {
            $this->StaticIpEnabled = $param["StaticIpEnabled"];
        }

        if (array_key_exists("TagNameFromDB",$param) and $param["TagNameFromDB"] !== null) {
            $this->TagNameFromDB = $param["TagNameFromDB"];
        }

        if (array_key_exists("TsfDefaultEnvs",$param) and $param["TsfDefaultEnvs"] !== null) {
            $this->TsfDefaultEnvs = $param["TsfDefaultEnvs"];
        }

        if (array_key_exists("UpdatedNum",$param) and $param["UpdatedNum"] !== null) {
            $this->UpdatedNum = $param["UpdatedNum"];
        }

        if (array_key_exists("VolumeInfoList",$param) and $param["VolumeInfoList"] !== null) {
            $this->VolumeInfoList = [];
            foreach ($param["VolumeInfoList"] as $key => $value){
                $obj = new VolumeInfo();
                $obj->deserialize($value);
                array_push($this->VolumeInfoList, $obj);
            }
        }

        if (array_key_exists("VolumeMountInfoList",$param) and $param["VolumeMountInfoList"] !== null) {
            $this->VolumeMountInfoList = [];
            foreach ($param["VolumeMountInfoList"] as $key => $value){
                $obj = new VolumeMountInfo();
                $obj->deserialize($value);
                array_push($this->VolumeMountInfoList, $obj);
            }
        }

        if (array_key_exists("LifeCycleHookList",$param) and $param["LifeCycleHookList"] !== null) {
            $this->LifeCycleHookList = [];
            foreach ($param["LifeCycleHookList"] as $key => $value){
                $obj = new LifeCycleHook();
                $obj->deserialize($value);
                array_push($this->LifeCycleHookList, $obj);
            }
        }

        if (array_key_exists("PrivilegeContainerEnable",$param) and $param["PrivilegeContainerEnable"] !== null) {
            $this->PrivilegeContainerEnable = $param["PrivilegeContainerEnable"];
        }
    }
}
