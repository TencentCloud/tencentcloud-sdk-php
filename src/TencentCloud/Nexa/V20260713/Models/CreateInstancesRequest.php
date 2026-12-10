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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateInstances请求参数结构体
 *
 * @method string getVpcId() 获取<p>实例所属私有网络ID，如 vpc-qiw9x3c7。必填，须为 Region 下已存在的私有网络，且与 SubnetId 同属一个 VPC。</p>
 * @method void setVpcId(string $VpcId) 设置<p>实例所属私有网络ID，如 vpc-qiw9x3c7。必填，须为 Region 下已存在的私有网络，且与 SubnetId 同属一个 VPC。</p>
 * @method string getSubnetId() 获取<p>实例所属子网ID，如 subnet-fqjveegs。必填，须属于 VpcId 指定的私有网络，且其可用区覆盖 Zone 或 Zones 中的可用区。</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>实例所属子网ID，如 subnet-fqjveegs。必填，须属于 VpcId 指定的私有网络，且其可用区覆盖 Zone 或 Zones 中的可用区。</p>
 * @method integer getCpu() 获取<p>实例数据库引擎（Nexa runtime 组件）的 CPU 核数，单位：核。必填，须为大于 0 的整数；与 Memory 的组合必须是 DescribeSpecs（Engine=Nexa）返回的售卖档位之一，否则返回 InvalidParameterValue.Spec。</p>
 * @method void setCpu(integer $Cpu) 设置<p>实例数据库引擎（Nexa runtime 组件）的 CPU 核数，单位：核。必填，须为大于 0 的整数；与 Memory 的组合必须是 DescribeSpecs（Engine=Nexa）返回的售卖档位之一，否则返回 InvalidParameterValue.Spec。</p>
 * @method integer getMemory() 获取<p>实例数据库引擎的内存大小，单位：GB。必填，须为大于 0 的整数；与 Cpu 的组合必须是 DescribeSpecs（Engine=Nexa）返回的售卖档位之一，否则返回 InvalidParameterValue.Spec。</p>
 * @method void setMemory(integer $Memory) 设置<p>实例数据库引擎的内存大小，单位：GB。必填，须为大于 0 的整数；与 Cpu 的组合必须是 DescribeSpecs（Engine=Nexa）返回的售卖档位之一，否则返回 InvalidParameterValue.Spec。</p>
 * @method integer getDiskSize() 获取<p>实例数据库引擎的磁盘容量，单位：GB。必填，须为大于 0 的整数，并落在该档位的磁盘上下限（DescribeSpecs 返回的 DiskMin～DiskMax）之间。</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>实例数据库引擎的磁盘容量，单位：GB。必填，须为大于 0 的整数，并落在该档位的磁盘上下限（DescribeSpecs 返回的 DiskMin～DiskMax）之间。</p>
 * @method string getDiskType() 获取<p>实例数据库引擎的磁盘类型。必填，取值：CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘、LOCAL_SSD-本地SSD盘，传入其他值返回 InvalidParameterValue。注意：DescribeSaleInfo 返回的 DiskTypes 可能包含 CLOUD_PREMIUM，本接口当前不接受该盘型</p>
 * @method void setDiskType(string $DiskType) 设置<p>实例数据库引擎的磁盘类型。必填，取值：CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘、LOCAL_SSD-本地SSD盘，传入其他值返回 InvalidParameterValue。注意：DescribeSaleInfo 返回的 DiskTypes 可能包含 CLOUD_PREMIUM，本接口当前不接受该盘型</p>
 * @method string getInstanceName() 获取<p>实例名称，长度 0-64 个字符。不传或传空字符串时，默认取本次生成的实例ID（tdsqlnexa- 开头）。</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称，长度 0-64 个字符。不传或传空字符串时，默认取本次生成的实例ID（tdsqlnexa- 开头）。</p>
 * @method string getZone() 获取<p>主可用区，如 ap-guangzhou-7。与 Zones 至少传一个，两者同时传入时以 Zones 为准；须为 Region 下已开放售卖的可用区（见 DescribeSaleInfo），否则返回 InvalidParameterValue.Zone。</p>
 * @method void setZone(string $Zone) 设置<p>主可用区，如 ap-guangzhou-7。与 Zones 至少传一个，两者同时传入时以 Zones 为准；须为 Region 下已开放售卖的可用区（见 DescribeSaleInfo），否则返回 InvalidParameterValue.Zone。</p>
 * @method array getZones() 获取<p>可用区列表，1-3 个元素，元素不可重复，须与 Region 同地域。首元素为主可用区，各组件的多副本按顺序轮询均分到这些可用区。与 Zone 至少传一个，同时传入时以本字段为准；超过 3 个或含重复值返回 InvalidParameterValue.Zone。高可用版（DeployMode=HighAvailability）建议传入多个可用区以获得跨可用区容灾。</p>
 * @method void setZones(array $Zones) 设置<p>可用区列表，1-3 个元素，元素不可重复，须与 Region 同地域。首元素为主可用区，各组件的多副本按顺序轮询均分到这些可用区。与 Zone 至少传一个，同时传入时以本字段为准；超过 3 个或含重复值返回 InvalidParameterValue.Zone。高可用版（DeployMode=HighAvailability）建议传入多个可用区以获得跨可用区容灾。</p>
 * @method integer getNodeCount() 获取<p>Nexa 数据面（runtime）节点数，单位：个，默认 1，最小 1。管控组件 catalog 的副本数由 DeployMode 决定（高可用版 3、单节点版 1），不取本字段。</p>
 * @method void setNodeCount(integer $NodeCount) 设置<p>Nexa 数据面（runtime）节点数，单位：个，默认 1，最小 1。管控组件 catalog 的副本数由 DeployMode 决定（高可用版 3、单节点版 1），不取本字段。</p>
 * @method string getAdminPassword() 获取<p>实例 root 账号密码，长度 8-64 位，须同时包含大写字母、小写字母、数字和特殊字符（如 !@#&*_+-）；不能包含空白字符，也不能包含 % $ = 三个字符（连接串与格式串场景会被转义或截断）。不传时由系统随机生成并加密保存。不符合规则返回 InvalidParameterValue.AdminPassword。</p>
 * @method void setAdminPassword(string $AdminPassword) 设置<p>实例 root 账号密码，长度 8-64 位，须同时包含大写字母、小写字母、数字和特殊字符（如 !@#&*_+-）；不能包含空白字符，也不能包含 % $ = 三个字符（连接串与格式串场景会被转义或截断）。不传时由系统随机生成并加密保存。不符合规则返回 InvalidParameterValue.AdminPassword。</p>
 * @method integer getGoodsNum() 获取<p>创建数量，默认 1，取值 1-100（超出范围按参数校验失败返回 InvalidParameterValue）。注意：当前实现只按第一个实例创建记录并启动创建流程，返回值中其余实例ID不会被真正创建，请固定传 1。</p>
 * @method void setGoodsNum(integer $GoodsNum) 设置<p>创建数量，默认 1，取值 1-100（超出范围按参数校验失败返回 InvalidParameterValue）。注意：当前实现只按第一个实例创建记录并启动创建流程，返回值中其余实例ID不会被真正创建，请固定传 1。</p>
 * @method integer getPort() 获取<p>服务端口，当前版本不生效：端口由创建流程固定分配（MySQL 协议业务端口为 3306），本字段不参与创建。</p>
 * @method void setPort(integer $Port) 设置<p>服务端口，当前版本不生效：端口由创建流程固定分配（MySQL 协议业务端口为 3306），本字段不参与创建。</p>
 * @method string getKernelVersion() 获取<p>内核版本号，如 1.2507.1.0，可通过 DescribeVersions 查询可选版本。不传时自动选取该产品最新启用的版本；传入的版本不存在或未启用时返回 InvalidParameterValue.KernelVersion。</p>
 * @method void setKernelVersion(string $KernelVersion) 设置<p>内核版本号，如 1.2507.1.0，可通过 DescribeVersions 查询可选版本。不传时自动选取该产品最新启用的版本；传入的版本不存在或未启用时返回 InvalidParameterValue.KernelVersion。</p>
 * @method string getDeployMode() 获取<p>可用性配置，取值：HighAvailability-高可用版（管控组件 3 副本）、SingleNode-单节点版（管控组件 1 副本）。不传默认 SingleNode，传入其他值返回 InvalidParameterValue。</p>
 * @method void setDeployMode(string $DeployMode) 设置<p>可用性配置，取值：HighAvailability-高可用版（管控组件 3 副本）、SingleNode-单节点版（管控组件 1 副本）。不传默认 SingleNode，传入其他值返回 InvalidParameterValue。</p>
 * @method boolean getEnableNexa() 获取<p>是否启用 Nexa 数据面引擎（AS 组件），不传默认 true。为 false 时不创建 Nexa 引擎及其管控组件，此时 Cpu、Memory 也不再用于匹配 Nexa 售卖规格。</p>
 * @method void setEnableNexa(boolean $EnableNexa) 设置<p>是否启用 Nexa 数据面引擎（AS 组件），不传默认 true。为 false 时不创建 Nexa 引擎及其管控组件，此时 Cpu、Memory 也不再用于匹配 Nexa 售卖规格。</p>
 * @method SearchSpec getSearch() 获取<p>搜索引擎规格，不传则不启用。传入后按 SearchSpec 创建 searchmaster、search 组件，可选 SearchDashboard；Cpu 与 Memory 须命中 DescribeSpecs（Engine=Search）返回的档位。</p>
 * @method void setSearch(SearchSpec $Search) 设置<p>搜索引擎规格，不传则不启用。传入后按 SearchSpec 创建 searchmaster、search 组件，可选 SearchDashboard；Cpu 与 Memory 须命中 DescribeSpecs（Engine=Search）返回的档位。</p>
 * @method AnalysisSpec getAnalysis() 获取<p>分析引擎规格，不传则不启用。传入后创建 analysiscatalog 与 sqle 组件；TDE 透明数据加密开关在本结构的 EnableEncryption 中。</p>
 * @method void setAnalysis(AnalysisSpec $Analysis) 设置<p>分析引擎规格，不传则不启用。传入后创建 analysiscatalog 与 sqle 组件；TDE 透明数据加密开关在本结构的 EnableEncryption 中。</p>
 * @method WideTableSpec getWideTable() 获取<p>宽表引擎规格，不传则不启用。启用时由 Nexa 代持创建外部 TDSQL-B 集群（用户不感知该集群），规格与盘型按上游档位目录校验，NodeCount 须与 DeployMode 匹配，不合法返回 InvalidParameterValue.Spec。</p>
 * @method void setWideTable(WideTableSpec $WideTable) 设置<p>宽表引擎规格，不传则不启用。启用时由 Nexa 代持创建外部 TDSQL-B 集群（用户不感知该集群），规格与盘型按上游档位目录校验，NodeCount 须与 DeployMode 匹配，不合法返回 InvalidParameterValue.Spec。</p>
 * @method NTSSpec getNTS() 获取<p>NTS 传输服务规格，不传则不启用。ntsmaster 固定 2 节点，NodeCount 作为 nts 组件的节点数，Cpu 与 Memory 由两个组件共用。</p>
 * @method void setNTS(NTSSpec $NTS) 设置<p>NTS 传输服务规格，不传则不启用。ntsmaster 固定 2 节点，NodeCount 作为 nts 组件的节点数，Cpu 与 Memory 由两个组件共用。</p>
 * @method boolean getEnableGooseFS() 获取<p>是否启用 GooseFS 缓存加速，默认 false。创建时据此从 COS 资源池分配桶：启用时只匹配已配置 GooseFS 的桶，未启用时只匹配未配置 GooseFS 的桶。</p>
 * @method void setEnableGooseFS(boolean $EnableGooseFS) 设置<p>是否启用 GooseFS 缓存加速，默认 false。创建时据此从 COS 资源池分配桶：启用时只匹配已配置 GooseFS 的桶，未启用时只匹配未配置 GooseFS 的桶。</p>
 * @method AiEngineSpec getAiEngine() 获取<p>AI 计算引擎（MCE Ray 算力底座）购买选项，不传则不开通。开通作为创建流程的阻塞子步骤，实例需等 AI 引擎就绪后才置为 running，开通失败实例进入 blocked。</p>
 * @method void setAiEngine(AiEngineSpec $AiEngine) 设置<p>AI 计算引擎（MCE Ray 算力底座）购买选项，不传则不开通。开通作为创建流程的阻塞子步骤，实例需等 AI 引擎就绪后才置为 running，开通失败实例进入 blocked。</p>
 */
class CreateInstancesRequest extends AbstractModel
{
    /**
     * @var string <p>实例所属私有网络ID，如 vpc-qiw9x3c7。必填，须为 Region 下已存在的私有网络，且与 SubnetId 同属一个 VPC。</p>
     */
    public $VpcId;

    /**
     * @var string <p>实例所属子网ID，如 subnet-fqjveegs。必填，须属于 VpcId 指定的私有网络，且其可用区覆盖 Zone 或 Zones 中的可用区。</p>
     */
    public $SubnetId;

    /**
     * @var integer <p>实例数据库引擎（Nexa runtime 组件）的 CPU 核数，单位：核。必填，须为大于 0 的整数；与 Memory 的组合必须是 DescribeSpecs（Engine=Nexa）返回的售卖档位之一，否则返回 InvalidParameterValue.Spec。</p>
     */
    public $Cpu;

    /**
     * @var integer <p>实例数据库引擎的内存大小，单位：GB。必填，须为大于 0 的整数；与 Cpu 的组合必须是 DescribeSpecs（Engine=Nexa）返回的售卖档位之一，否则返回 InvalidParameterValue.Spec。</p>
     */
    public $Memory;

    /**
     * @var integer <p>实例数据库引擎的磁盘容量，单位：GB。必填，须为大于 0 的整数，并落在该档位的磁盘上下限（DescribeSpecs 返回的 DiskMin～DiskMax）之间。</p>
     */
    public $DiskSize;

    /**
     * @var string <p>实例数据库引擎的磁盘类型。必填，取值：CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘、LOCAL_SSD-本地SSD盘，传入其他值返回 InvalidParameterValue。注意：DescribeSaleInfo 返回的 DiskTypes 可能包含 CLOUD_PREMIUM，本接口当前不接受该盘型</p>
     */
    public $DiskType;

    /**
     * @var string <p>实例名称，长度 0-64 个字符。不传或传空字符串时，默认取本次生成的实例ID（tdsqlnexa- 开头）。</p>
     */
    public $InstanceName;

    /**
     * @var string <p>主可用区，如 ap-guangzhou-7。与 Zones 至少传一个，两者同时传入时以 Zones 为准；须为 Region 下已开放售卖的可用区（见 DescribeSaleInfo），否则返回 InvalidParameterValue.Zone。</p>
     */
    public $Zone;

    /**
     * @var array <p>可用区列表，1-3 个元素，元素不可重复，须与 Region 同地域。首元素为主可用区，各组件的多副本按顺序轮询均分到这些可用区。与 Zone 至少传一个，同时传入时以本字段为准；超过 3 个或含重复值返回 InvalidParameterValue.Zone。高可用版（DeployMode=HighAvailability）建议传入多个可用区以获得跨可用区容灾。</p>
     */
    public $Zones;

    /**
     * @var integer <p>Nexa 数据面（runtime）节点数，单位：个，默认 1，最小 1。管控组件 catalog 的副本数由 DeployMode 决定（高可用版 3、单节点版 1），不取本字段。</p>
     */
    public $NodeCount;

    /**
     * @var string <p>实例 root 账号密码，长度 8-64 位，须同时包含大写字母、小写字母、数字和特殊字符（如 !@#&*_+-）；不能包含空白字符，也不能包含 % $ = 三个字符（连接串与格式串场景会被转义或截断）。不传时由系统随机生成并加密保存。不符合规则返回 InvalidParameterValue.AdminPassword。</p>
     */
    public $AdminPassword;

    /**
     * @var integer <p>创建数量，默认 1，取值 1-100（超出范围按参数校验失败返回 InvalidParameterValue）。注意：当前实现只按第一个实例创建记录并启动创建流程，返回值中其余实例ID不会被真正创建，请固定传 1。</p>
     */
    public $GoodsNum;

    /**
     * @var integer <p>服务端口，当前版本不生效：端口由创建流程固定分配（MySQL 协议业务端口为 3306），本字段不参与创建。</p>
     */
    public $Port;

    /**
     * @var string <p>内核版本号，如 1.2507.1.0，可通过 DescribeVersions 查询可选版本。不传时自动选取该产品最新启用的版本；传入的版本不存在或未启用时返回 InvalidParameterValue.KernelVersion。</p>
     */
    public $KernelVersion;

    /**
     * @var string <p>可用性配置，取值：HighAvailability-高可用版（管控组件 3 副本）、SingleNode-单节点版（管控组件 1 副本）。不传默认 SingleNode，传入其他值返回 InvalidParameterValue。</p>
     */
    public $DeployMode;

    /**
     * @var boolean <p>是否启用 Nexa 数据面引擎（AS 组件），不传默认 true。为 false 时不创建 Nexa 引擎及其管控组件，此时 Cpu、Memory 也不再用于匹配 Nexa 售卖规格。</p>
     */
    public $EnableNexa;

    /**
     * @var SearchSpec <p>搜索引擎规格，不传则不启用。传入后按 SearchSpec 创建 searchmaster、search 组件，可选 SearchDashboard；Cpu 与 Memory 须命中 DescribeSpecs（Engine=Search）返回的档位。</p>
     */
    public $Search;

    /**
     * @var AnalysisSpec <p>分析引擎规格，不传则不启用。传入后创建 analysiscatalog 与 sqle 组件；TDE 透明数据加密开关在本结构的 EnableEncryption 中。</p>
     */
    public $Analysis;

    /**
     * @var WideTableSpec <p>宽表引擎规格，不传则不启用。启用时由 Nexa 代持创建外部 TDSQL-B 集群（用户不感知该集群），规格与盘型按上游档位目录校验，NodeCount 须与 DeployMode 匹配，不合法返回 InvalidParameterValue.Spec。</p>
     */
    public $WideTable;

    /**
     * @var NTSSpec <p>NTS 传输服务规格，不传则不启用。ntsmaster 固定 2 节点，NodeCount 作为 nts 组件的节点数，Cpu 与 Memory 由两个组件共用。</p>
     */
    public $NTS;

    /**
     * @var boolean <p>是否启用 GooseFS 缓存加速，默认 false。创建时据此从 COS 资源池分配桶：启用时只匹配已配置 GooseFS 的桶，未启用时只匹配未配置 GooseFS 的桶。</p>
     */
    public $EnableGooseFS;

    /**
     * @var AiEngineSpec <p>AI 计算引擎（MCE Ray 算力底座）购买选项，不传则不开通。开通作为创建流程的阻塞子步骤，实例需等 AI 引擎就绪后才置为 running，开通失败实例进入 blocked。</p>
     */
    public $AiEngine;

    /**
     * @param string $VpcId <p>实例所属私有网络ID，如 vpc-qiw9x3c7。必填，须为 Region 下已存在的私有网络，且与 SubnetId 同属一个 VPC。</p>
     * @param string $SubnetId <p>实例所属子网ID，如 subnet-fqjveegs。必填，须属于 VpcId 指定的私有网络，且其可用区覆盖 Zone 或 Zones 中的可用区。</p>
     * @param integer $Cpu <p>实例数据库引擎（Nexa runtime 组件）的 CPU 核数，单位：核。必填，须为大于 0 的整数；与 Memory 的组合必须是 DescribeSpecs（Engine=Nexa）返回的售卖档位之一，否则返回 InvalidParameterValue.Spec。</p>
     * @param integer $Memory <p>实例数据库引擎的内存大小，单位：GB。必填，须为大于 0 的整数；与 Cpu 的组合必须是 DescribeSpecs（Engine=Nexa）返回的售卖档位之一，否则返回 InvalidParameterValue.Spec。</p>
     * @param integer $DiskSize <p>实例数据库引擎的磁盘容量，单位：GB。必填，须为大于 0 的整数，并落在该档位的磁盘上下限（DescribeSpecs 返回的 DiskMin～DiskMax）之间。</p>
     * @param string $DiskType <p>实例数据库引擎的磁盘类型。必填，取值：CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘、LOCAL_SSD-本地SSD盘，传入其他值返回 InvalidParameterValue。注意：DescribeSaleInfo 返回的 DiskTypes 可能包含 CLOUD_PREMIUM，本接口当前不接受该盘型</p>
     * @param string $InstanceName <p>实例名称，长度 0-64 个字符。不传或传空字符串时，默认取本次生成的实例ID（tdsqlnexa- 开头）。</p>
     * @param string $Zone <p>主可用区，如 ap-guangzhou-7。与 Zones 至少传一个，两者同时传入时以 Zones 为准；须为 Region 下已开放售卖的可用区（见 DescribeSaleInfo），否则返回 InvalidParameterValue.Zone。</p>
     * @param array $Zones <p>可用区列表，1-3 个元素，元素不可重复，须与 Region 同地域。首元素为主可用区，各组件的多副本按顺序轮询均分到这些可用区。与 Zone 至少传一个，同时传入时以本字段为准；超过 3 个或含重复值返回 InvalidParameterValue.Zone。高可用版（DeployMode=HighAvailability）建议传入多个可用区以获得跨可用区容灾。</p>
     * @param integer $NodeCount <p>Nexa 数据面（runtime）节点数，单位：个，默认 1，最小 1。管控组件 catalog 的副本数由 DeployMode 决定（高可用版 3、单节点版 1），不取本字段。</p>
     * @param string $AdminPassword <p>实例 root 账号密码，长度 8-64 位，须同时包含大写字母、小写字母、数字和特殊字符（如 !@#&*_+-）；不能包含空白字符，也不能包含 % $ = 三个字符（连接串与格式串场景会被转义或截断）。不传时由系统随机生成并加密保存。不符合规则返回 InvalidParameterValue.AdminPassword。</p>
     * @param integer $GoodsNum <p>创建数量，默认 1，取值 1-100（超出范围按参数校验失败返回 InvalidParameterValue）。注意：当前实现只按第一个实例创建记录并启动创建流程，返回值中其余实例ID不会被真正创建，请固定传 1。</p>
     * @param integer $Port <p>服务端口，当前版本不生效：端口由创建流程固定分配（MySQL 协议业务端口为 3306），本字段不参与创建。</p>
     * @param string $KernelVersion <p>内核版本号，如 1.2507.1.0，可通过 DescribeVersions 查询可选版本。不传时自动选取该产品最新启用的版本；传入的版本不存在或未启用时返回 InvalidParameterValue.KernelVersion。</p>
     * @param string $DeployMode <p>可用性配置，取值：HighAvailability-高可用版（管控组件 3 副本）、SingleNode-单节点版（管控组件 1 副本）。不传默认 SingleNode，传入其他值返回 InvalidParameterValue。</p>
     * @param boolean $EnableNexa <p>是否启用 Nexa 数据面引擎（AS 组件），不传默认 true。为 false 时不创建 Nexa 引擎及其管控组件，此时 Cpu、Memory 也不再用于匹配 Nexa 售卖规格。</p>
     * @param SearchSpec $Search <p>搜索引擎规格，不传则不启用。传入后按 SearchSpec 创建 searchmaster、search 组件，可选 SearchDashboard；Cpu 与 Memory 须命中 DescribeSpecs（Engine=Search）返回的档位。</p>
     * @param AnalysisSpec $Analysis <p>分析引擎规格，不传则不启用。传入后创建 analysiscatalog 与 sqle 组件；TDE 透明数据加密开关在本结构的 EnableEncryption 中。</p>
     * @param WideTableSpec $WideTable <p>宽表引擎规格，不传则不启用。启用时由 Nexa 代持创建外部 TDSQL-B 集群（用户不感知该集群），规格与盘型按上游档位目录校验，NodeCount 须与 DeployMode 匹配，不合法返回 InvalidParameterValue.Spec。</p>
     * @param NTSSpec $NTS <p>NTS 传输服务规格，不传则不启用。ntsmaster 固定 2 节点，NodeCount 作为 nts 组件的节点数，Cpu 与 Memory 由两个组件共用。</p>
     * @param boolean $EnableGooseFS <p>是否启用 GooseFS 缓存加速，默认 false。创建时据此从 COS 资源池分配桶：启用时只匹配已配置 GooseFS 的桶，未启用时只匹配未配置 GooseFS 的桶。</p>
     * @param AiEngineSpec $AiEngine <p>AI 计算引擎（MCE Ray 算力底座）购买选项，不传则不开通。开通作为创建流程的阻塞子步骤，实例需等 AI 引擎就绪后才置为 running，开通失败实例进入 blocked。</p>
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
        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("DiskType",$param) and $param["DiskType"] !== null) {
            $this->DiskType = $param["DiskType"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("Zones",$param) and $param["Zones"] !== null) {
            $this->Zones = $param["Zones"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
        }

        if (array_key_exists("AdminPassword",$param) and $param["AdminPassword"] !== null) {
            $this->AdminPassword = $param["AdminPassword"];
        }

        if (array_key_exists("GoodsNum",$param) and $param["GoodsNum"] !== null) {
            $this->GoodsNum = $param["GoodsNum"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("KernelVersion",$param) and $param["KernelVersion"] !== null) {
            $this->KernelVersion = $param["KernelVersion"];
        }

        if (array_key_exists("DeployMode",$param) and $param["DeployMode"] !== null) {
            $this->DeployMode = $param["DeployMode"];
        }

        if (array_key_exists("EnableNexa",$param) and $param["EnableNexa"] !== null) {
            $this->EnableNexa = $param["EnableNexa"];
        }

        if (array_key_exists("Search",$param) and $param["Search"] !== null) {
            $this->Search = new SearchSpec();
            $this->Search->deserialize($param["Search"]);
        }

        if (array_key_exists("Analysis",$param) and $param["Analysis"] !== null) {
            $this->Analysis = new AnalysisSpec();
            $this->Analysis->deserialize($param["Analysis"]);
        }

        if (array_key_exists("WideTable",$param) and $param["WideTable"] !== null) {
            $this->WideTable = new WideTableSpec();
            $this->WideTable->deserialize($param["WideTable"]);
        }

        if (array_key_exists("NTS",$param) and $param["NTS"] !== null) {
            $this->NTS = new NTSSpec();
            $this->NTS->deserialize($param["NTS"]);
        }

        if (array_key_exists("EnableGooseFS",$param) and $param["EnableGooseFS"] !== null) {
            $this->EnableGooseFS = $param["EnableGooseFS"];
        }

        if (array_key_exists("AiEngine",$param) and $param["AiEngine"] !== null) {
            $this->AiEngine = new AiEngineSpec();
            $this->AiEngine->deserialize($param["AiEngine"]);
        }
    }
}
