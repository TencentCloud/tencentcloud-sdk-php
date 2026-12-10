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
 * DescribeInstanceDetail返回参数结构体
 *
 * @method string getInstanceId() 获取<p>实例ID，全局唯一，格式为 tdsqlnexa- 加 10 位 base36 字符，如 tdsqlnexa-3wu8sxzosu</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID，全局唯一，格式为 tdsqlnexa- 加 10 位 base36 字符，如 tdsqlnexa-3wu8sxzosu</p>
 * @method string getInstanceName() 获取<p>实例名称，长度 0-64 个字符；创建时未指定则由系统自动生成</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称，长度 0-64 个字符；创建时未指定则由系统自动生成</p>
 * @method string getRegion() 获取<p>实例所在地域，如 ap-guangzhou</p>
 * @method void setRegion(string $Region) 设置<p>实例所在地域，如 ap-guangzhou</p>
 * @method string getZone() 获取<p>实例主可用区，如 ap-guangzhou-7</p>
 * @method void setZone(string $Zone) 设置<p>实例主可用区，如 ap-guangzhou-7</p>
 * @method array getZones() 获取<p>实例的可用区列表，单可用区实例为单元素，多可用区实例返回多个可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setZones(array $Zones) 设置<p>实例的可用区列表，单可用区实例为单元素，多可用区实例返回多个可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStatus() 获取<p>实例状态。取值：creating-创建中、running-运行中、modifying-变配中、adding_engines-添加引擎中、removing_engines-移除引擎中、modifying_dashboard-变更Dashboard中、isolating-隔离中、isolated-已隔离、destroying-销毁中、destroyed-已销毁</p>
 * @method void setStatus(string $Status) 设置<p>实例状态。取值：creating-创建中、running-运行中、modifying-变配中、adding_engines-添加引擎中、removing_engines-移除引擎中、modifying_dashboard-变更Dashboard中、isolating-隔离中、isolated-已隔离、destroying-销毁中、destroyed-已销毁</p>
 * @method string getStatusDesc() 获取<p>实例状态的中文描述，与 Status 一一对应，如 创建中、运行中</p>
 * @method void setStatusDesc(string $StatusDesc) 设置<p>实例状态的中文描述，与 Status 一一对应，如 创建中、运行中</p>
 * @method integer getNodeCount() 获取<p>实例的节点总数，单位：个，按实例下所有组件的 node_count 求和，含管控组件副本（高可用版 catalog、analysiscatalog 各 3 个），因此可能大于 Engines 中节点数之和；组件记录缺失或查询失败时返回 0</p>
 * @method void setNodeCount(integer $NodeCount) 设置<p>实例的节点总数，单位：个，按实例下所有组件的 node_count 求和，含管控组件副本（高可用版 catalog、analysiscatalog 各 3 个），因此可能大于 Engines 中节点数之和；组件记录缺失或查询失败时返回 0</p>
 * @method integer getCpu() 获取<p>实例CPU核数，单位：核，取数据库引擎（runtime 组件）的规格</p>
 * @method void setCpu(integer $Cpu) 设置<p>实例CPU核数，单位：核，取数据库引擎（runtime 组件）的规格</p>
 * @method integer getMemory() 获取<p>实例内存大小，单位：GB，取数据库引擎（runtime 组件）的规格</p>
 * @method void setMemory(integer $Memory) 设置<p>实例内存大小，单位：GB，取数据库引擎（runtime 组件）的规格</p>
 * @method integer getDiskSize() 获取<p>实例磁盘大小，单位：GB，取数据库引擎（runtime 组件）的规格</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>实例磁盘大小，单位：GB，取数据库引擎（runtime 组件）的规格</p>
 * @method string getDiskType() 获取<p>实例磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘</p>
 * @method void setDiskType(string $DiskType) 设置<p>实例磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘</p>
 * @method string getKernelVersion() 获取<p>实例内核版本，如 1.2507.1.0，取实例创建时选定的引擎版本</p>
 * @method void setKernelVersion(string $KernelVersion) 设置<p>实例内核版本，如 1.2507.1.0，取实例创建时选定的引擎版本</p>
 * @method string getVpcId() 获取<p>实例所属私有网络ID，如 vpc-777724wx，取数据库引擎（runtime 组件）业务端口 3306 的网络记录</p>
 * @method void setVpcId(string $VpcId) 设置<p>实例所属私有网络ID，如 vpc-777724wx，取数据库引擎（runtime 组件）业务端口 3306 的网络记录</p>
 * @method string getSubnetId() 获取<p>实例所属子网ID，如 subnet-f2mnqyt4，取数据库引擎（runtime 组件）业务端口 3306 的网络记录</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>实例所属子网ID，如 subnet-f2mnqyt4，取数据库引擎（runtime 组件）业务端口 3306 的网络记录</p>
 * @method string getVip() 获取<p>实例的内网访问地址（VIP），控制台与业务连接使用该地址</p>
 * @method void setVip(string $Vip) 设置<p>实例的内网访问地址（VIP），控制台与业务连接使用该地址</p>
 * @method integer getVPort() 获取<p>实例的内网服务端口，固定为 3306（MySQL 协议业务端口）；查询不到 runtime 网络记录时为 0</p>
 * @method void setVPort(integer $VPort) 设置<p>实例的内网服务端口，固定为 3306（MySQL 协议业务端口）；查询不到 runtime 网络记录时为 0</p>
 * @method string getDeployMode() 获取<p>可用性配置。取值：HighAvailability-高可用版、SingleNode-单节点版</p>
 * @method void setDeployMode(string $DeployMode) 设置<p>可用性配置。取值：HighAvailability-高可用版、SingleNode-单节点版</p>
 * @method array getEngines() 获取<p>该实例已启用的引擎配置列表，未启用的引擎不返回；无引擎信息时为空数组</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngines(array $Engines) 设置<p>该实例已启用的引擎配置列表，未启用的引擎不返回；无引擎信息时为空数组</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getEnableGooseFS() 获取<p>是否开启 GooseFS 加速。取值：true-已开启、false-未开启</p>
 * @method void setEnableGooseFS(boolean $EnableGooseFS) 设置<p>是否开启 GooseFS 加速。取值：true-已开启、false-未开启</p>
 * @method boolean getEnableEncryption() 获取<p>是否开启 TDE 透明数据加密。取值：true-已开启、false-未开启；开启后实例生命周期内不可关闭</p>
 * @method void setEnableEncryption(boolean $EnableEncryption) 设置<p>是否开启 TDE 透明数据加密。取值：true-已开启、false-未开启；开启后实例生命周期内不可关闭</p>
 * @method array getAllowedActions() 获取<p>当前状态下允许对该实例执行的操作名称列表，用于控制台按钮展示，与 DescribeInstances 返回同一份；含增删引擎、变配等，当前状态不满足前置条件的操作不会出现在列表中</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAllowedActions(array $AllowedActions) 设置<p>当前状态下允许对该实例执行的操作名称列表，用于控制台按钮展示，与 DescribeInstances 返回同一份；含增删引擎、变配等，当前状态不满足前置条件的操作不会出现在列表中</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateTime() 获取<p>实例创建时间，格式为 YYYY-MM-DD HH:mm:ss</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>实例创建时间，格式为 YYYY-MM-DD HH:mm:ss</p>
 * @method string getUpdateTime() 获取<p>实例最后更新时间，格式为 YYYY-MM-DD HH:mm:ss</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>实例最后更新时间，格式为 YYYY-MM-DD HH:mm:ss</p>
 * @method string getExpireTime() 获取<p>实例到期时间，格式为 YYYY-MM-DD HH:mm:ss；未设置到期时间时不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setExpireTime(string $ExpireTime) 设置<p>实例到期时间，格式为 YYYY-MM-DD HH:mm:ss；未设置到期时间时不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getIsolatedTime() 获取<p>实例隔离时间，格式为 YYYY-MM-DD HH:mm:ss；未隔离时不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsolatedTime(string $IsolatedTime) 设置<p>实例隔离时间，格式为 YYYY-MM-DD HH:mm:ss；未隔离时不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeInstanceDetailResponse extends AbstractModel
{
    /**
     * @var string <p>实例ID，全局唯一，格式为 tdsqlnexa- 加 10 位 base36 字符，如 tdsqlnexa-3wu8sxzosu</p>
     */
    public $InstanceId;

    /**
     * @var string <p>实例名称，长度 0-64 个字符；创建时未指定则由系统自动生成</p>
     */
    public $InstanceName;

    /**
     * @var string <p>实例所在地域，如 ap-guangzhou</p>
     */
    public $Region;

    /**
     * @var string <p>实例主可用区，如 ap-guangzhou-7</p>
     */
    public $Zone;

    /**
     * @var array <p>实例的可用区列表，单可用区实例为单元素，多可用区实例返回多个可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Zones;

    /**
     * @var string <p>实例状态。取值：creating-创建中、running-运行中、modifying-变配中、adding_engines-添加引擎中、removing_engines-移除引擎中、modifying_dashboard-变更Dashboard中、isolating-隔离中、isolated-已隔离、destroying-销毁中、destroyed-已销毁</p>
     */
    public $Status;

    /**
     * @var string <p>实例状态的中文描述，与 Status 一一对应，如 创建中、运行中</p>
     */
    public $StatusDesc;

    /**
     * @var integer <p>实例的节点总数，单位：个，按实例下所有组件的 node_count 求和，含管控组件副本（高可用版 catalog、analysiscatalog 各 3 个），因此可能大于 Engines 中节点数之和；组件记录缺失或查询失败时返回 0</p>
     */
    public $NodeCount;

    /**
     * @var integer <p>实例CPU核数，单位：核，取数据库引擎（runtime 组件）的规格</p>
     */
    public $Cpu;

    /**
     * @var integer <p>实例内存大小，单位：GB，取数据库引擎（runtime 组件）的规格</p>
     */
    public $Memory;

    /**
     * @var integer <p>实例磁盘大小，单位：GB，取数据库引擎（runtime 组件）的规格</p>
     */
    public $DiskSize;

    /**
     * @var string <p>实例磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘</p>
     */
    public $DiskType;

    /**
     * @var string <p>实例内核版本，如 1.2507.1.0，取实例创建时选定的引擎版本</p>
     */
    public $KernelVersion;

    /**
     * @var string <p>实例所属私有网络ID，如 vpc-777724wx，取数据库引擎（runtime 组件）业务端口 3306 的网络记录</p>
     */
    public $VpcId;

    /**
     * @var string <p>实例所属子网ID，如 subnet-f2mnqyt4，取数据库引擎（runtime 组件）业务端口 3306 的网络记录</p>
     */
    public $SubnetId;

    /**
     * @var string <p>实例的内网访问地址（VIP），控制台与业务连接使用该地址</p>
     */
    public $Vip;

    /**
     * @var integer <p>实例的内网服务端口，固定为 3306（MySQL 协议业务端口）；查询不到 runtime 网络记录时为 0</p>
     */
    public $VPort;

    /**
     * @var string <p>可用性配置。取值：HighAvailability-高可用版、SingleNode-单节点版</p>
     */
    public $DeployMode;

    /**
     * @var array <p>该实例已启用的引擎配置列表，未启用的引擎不返回；无引擎信息时为空数组</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Engines;

    /**
     * @var boolean <p>是否开启 GooseFS 加速。取值：true-已开启、false-未开启</p>
     */
    public $EnableGooseFS;

    /**
     * @var boolean <p>是否开启 TDE 透明数据加密。取值：true-已开启、false-未开启；开启后实例生命周期内不可关闭</p>
     */
    public $EnableEncryption;

    /**
     * @var array <p>当前状态下允许对该实例执行的操作名称列表，用于控制台按钮展示，与 DescribeInstances 返回同一份；含增删引擎、变配等，当前状态不满足前置条件的操作不会出现在列表中</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AllowedActions;

    /**
     * @var string <p>实例创建时间，格式为 YYYY-MM-DD HH:mm:ss</p>
     */
    public $CreateTime;

    /**
     * @var string <p>实例最后更新时间，格式为 YYYY-MM-DD HH:mm:ss</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>实例到期时间，格式为 YYYY-MM-DD HH:mm:ss；未设置到期时间时不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ExpireTime;

    /**
     * @var string <p>实例隔离时间，格式为 YYYY-MM-DD HH:mm:ss；未隔离时不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsolatedTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $InstanceId <p>实例ID，全局唯一，格式为 tdsqlnexa- 加 10 位 base36 字符，如 tdsqlnexa-3wu8sxzosu</p>
     * @param string $InstanceName <p>实例名称，长度 0-64 个字符；创建时未指定则由系统自动生成</p>
     * @param string $Region <p>实例所在地域，如 ap-guangzhou</p>
     * @param string $Zone <p>实例主可用区，如 ap-guangzhou-7</p>
     * @param array $Zones <p>实例的可用区列表，单可用区实例为单元素，多可用区实例返回多个可用区</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Status <p>实例状态。取值：creating-创建中、running-运行中、modifying-变配中、adding_engines-添加引擎中、removing_engines-移除引擎中、modifying_dashboard-变更Dashboard中、isolating-隔离中、isolated-已隔离、destroying-销毁中、destroyed-已销毁</p>
     * @param string $StatusDesc <p>实例状态的中文描述，与 Status 一一对应，如 创建中、运行中</p>
     * @param integer $NodeCount <p>实例的节点总数，单位：个，按实例下所有组件的 node_count 求和，含管控组件副本（高可用版 catalog、analysiscatalog 各 3 个），因此可能大于 Engines 中节点数之和；组件记录缺失或查询失败时返回 0</p>
     * @param integer $Cpu <p>实例CPU核数，单位：核，取数据库引擎（runtime 组件）的规格</p>
     * @param integer $Memory <p>实例内存大小，单位：GB，取数据库引擎（runtime 组件）的规格</p>
     * @param integer $DiskSize <p>实例磁盘大小，单位：GB，取数据库引擎（runtime 组件）的规格</p>
     * @param string $DiskType <p>实例磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘</p>
     * @param string $KernelVersion <p>实例内核版本，如 1.2507.1.0，取实例创建时选定的引擎版本</p>
     * @param string $VpcId <p>实例所属私有网络ID，如 vpc-777724wx，取数据库引擎（runtime 组件）业务端口 3306 的网络记录</p>
     * @param string $SubnetId <p>实例所属子网ID，如 subnet-f2mnqyt4，取数据库引擎（runtime 组件）业务端口 3306 的网络记录</p>
     * @param string $Vip <p>实例的内网访问地址（VIP），控制台与业务连接使用该地址</p>
     * @param integer $VPort <p>实例的内网服务端口，固定为 3306（MySQL 协议业务端口）；查询不到 runtime 网络记录时为 0</p>
     * @param string $DeployMode <p>可用性配置。取值：HighAvailability-高可用版、SingleNode-单节点版</p>
     * @param array $Engines <p>该实例已启用的引擎配置列表，未启用的引擎不返回；无引擎信息时为空数组</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $EnableGooseFS <p>是否开启 GooseFS 加速。取值：true-已开启、false-未开启</p>
     * @param boolean $EnableEncryption <p>是否开启 TDE 透明数据加密。取值：true-已开启、false-未开启；开启后实例生命周期内不可关闭</p>
     * @param array $AllowedActions <p>当前状态下允许对该实例执行的操作名称列表，用于控制台按钮展示，与 DescribeInstances 返回同一份；含增删引擎、变配等，当前状态不满足前置条件的操作不会出现在列表中</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateTime <p>实例创建时间，格式为 YYYY-MM-DD HH:mm:ss</p>
     * @param string $UpdateTime <p>实例最后更新时间，格式为 YYYY-MM-DD HH:mm:ss</p>
     * @param string $ExpireTime <p>实例到期时间，格式为 YYYY-MM-DD HH:mm:ss；未设置到期时间时不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $IsolatedTime <p>实例隔离时间，格式为 YYYY-MM-DD HH:mm:ss；未隔离时不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("Zones",$param) and $param["Zones"] !== null) {
            $this->Zones = $param["Zones"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StatusDesc",$param) and $param["StatusDesc"] !== null) {
            $this->StatusDesc = $param["StatusDesc"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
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

        if (array_key_exists("KernelVersion",$param) and $param["KernelVersion"] !== null) {
            $this->KernelVersion = $param["KernelVersion"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("VPort",$param) and $param["VPort"] !== null) {
            $this->VPort = $param["VPort"];
        }

        if (array_key_exists("DeployMode",$param) and $param["DeployMode"] !== null) {
            $this->DeployMode = $param["DeployMode"];
        }

        if (array_key_exists("Engines",$param) and $param["Engines"] !== null) {
            $this->Engines = [];
            foreach ($param["Engines"] as $key => $value){
                $obj = new EngineConfig();
                $obj->deserialize($value);
                array_push($this->Engines, $obj);
            }
        }

        if (array_key_exists("EnableGooseFS",$param) and $param["EnableGooseFS"] !== null) {
            $this->EnableGooseFS = $param["EnableGooseFS"];
        }

        if (array_key_exists("EnableEncryption",$param) and $param["EnableEncryption"] !== null) {
            $this->EnableEncryption = $param["EnableEncryption"];
        }

        if (array_key_exists("AllowedActions",$param) and $param["AllowedActions"] !== null) {
            $this->AllowedActions = $param["AllowedActions"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("IsolatedTime",$param) and $param["IsolatedTime"] !== null) {
            $this->IsolatedTime = $param["IsolatedTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
