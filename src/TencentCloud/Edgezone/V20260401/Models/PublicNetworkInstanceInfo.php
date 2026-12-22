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
namespace TencentCloud\Edgezone\V20260401\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 公网实例信息，包含实例ID、可用区ID、实例名称、线路、路由模式等信息
 *
 * @method string getNetworkInstanceId() 获取<p>公网实例ID</p>
 * @method void setNetworkInstanceId(string $NetworkInstanceId) 设置<p>公网实例ID</p>
 * @method string getZoneId() 获取<p>可用区ID</p>
 * @method void setZoneId(string $ZoneId) 设置<p>可用区ID</p>
 * @method string getNetworkInstanceName() 获取<p>公网实例名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNetworkInstanceName(string $NetworkInstanceName) 设置<p>公网实例名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getBandwidth() 获取<p>带宽，单位Mbps</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBandwidth(integer $Bandwidth) 设置<p>带宽，单位Mbps</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLine() 获取<p>线路信息</p>
 * @method void setLine(string $Line) 设置<p>线路信息</p>
 * @method string getRouteMode() 获取<p>路由模式，枚举值：STATIC、BGP、OSPF</p>
 * @method void setRouteMode(string $RouteMode) 设置<p>路由模式，枚举值：STATIC、BGP、OSPF</p>
 * @method integer getBgpAsNumber() 获取<p>BGP AS号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBgpAsNumber(integer $BgpAsNumber) 设置<p>BGP AS号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBgpPassword() 获取<p>BGP密码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBgpPassword(string $BgpPassword) 设置<p>BGP密码</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getServerCount() 获取<p>关联的物理服务器数量</p>
 * @method void setServerCount(integer $ServerCount) 设置<p>关联的物理服务器数量</p>
 * @method integer getIpv4Count() 获取<p>已申请的Ipv4数量</p>
 * @method void setIpv4Count(integer $Ipv4Count) 设置<p>已申请的Ipv4数量</p>
 * @method integer getIpv6Count() 获取<p>已申请的Ipv6数量</p>
 * @method void setIpv6Count(integer $Ipv6Count) 设置<p>已申请的Ipv6数量</p>
 * @method array getIpv4CidrSet() 获取<p>关联的Ipv4网段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIpv4CidrSet(array $Ipv4CidrSet) 设置<p>关联的Ipv4网段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getIpv6CidrSet() 获取<p>关联的Ipv6网段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIpv6CidrSet(array $Ipv6CidrSet) 设置<p>关联的Ipv6网段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreatedAt() 获取<p>公网实例创建时间</p>
 * @method void setCreatedAt(string $CreatedAt) 设置<p>公网实例创建时间</p>
 * @method string getUpdatedAt() 获取<p>公网实例修改时间</p>
 * @method void setUpdatedAt(string $UpdatedAt) 设置<p>公网实例修改时间</p>
 * @method string getInstanceType() 获取<p>公网实例类型</p><p>枚举值：</p><ul><li>STANDARD： 标准型公网实例</li><li>CUSTOM： 自定义型公网实例</li></ul>
 * @method void setInstanceType(string $InstanceType) 设置<p>公网实例类型</p><p>枚举值：</p><ul><li>STANDARD： 标准型公网实例</li><li>CUSTOM： 自定义型公网实例</li></ul>
 * @method integer getTencentSideAs() 获取<p>腾讯侧AS号，仅BGP模式有值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTencentSideAs(integer $TencentSideAs) 设置<p>腾讯侧AS号，仅BGP模式有值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTenantSideAs() 获取<p>租户侧AS号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTenantSideAs(integer $TenantSideAs) 设置<p>租户侧AS号</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getNeighborRemoteAs() 获取<p>BGP邻居remote-as，仅BGP模式有值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNeighborRemoteAs(integer $NeighborRemoteAs) 设置<p>BGP邻居remote-as，仅BGP模式有值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method BgpNeighborAddress getBgpNeighborAddress() 获取<p>BGP模式邻居地址</p>
 * @method void setBgpNeighborAddress(BgpNeighborAddress $BgpNeighborAddress) 设置<p>BGP模式邻居地址</p>
 * @method string getAppId() 获取<p>用户 ID</p>
 * @method void setAppId(string $AppId) 设置<p>用户 ID</p>
 * @method integer getOspfAreaId() 获取<p>OSPF Area ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOspfAreaId(integer $OspfAreaId) 设置<p>OSPF Area ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getOspfHelloInterval() 获取<p>OSPF hello 间隔（秒）</p><p>默认值：1</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOspfHelloInterval(integer $OspfHelloInterval) 设置<p>OSPF hello 间隔（秒）</p><p>默认值：1</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getOspfDeadInterval() 获取<p>OSPF dead 间隔（秒）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOspfDeadInterval(integer $OspfDeadInterval) 设置<p>OSPF dead 间隔（秒）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOspfMd5Password() 获取<p>OSPF MD5 认证密码，创建时一次确定，不支持修改和删除</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOspfMd5Password(string $OspfMd5Password) 设置<p>OSPF MD5 认证密码，创建时一次确定，不支持修改和删除</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOspfRouterId() 获取<p>腾讯侧 OSPF router-id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOspfRouterId(string $OspfRouterId) 设置<p>腾讯侧 OSPF router-id</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class PublicNetworkInstanceInfo extends AbstractModel
{
    /**
     * @var string <p>公网实例ID</p>
     */
    public $NetworkInstanceId;

    /**
     * @var string <p>可用区ID</p>
     */
    public $ZoneId;

    /**
     * @var string <p>公网实例名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NetworkInstanceName;

    /**
     * @var integer <p>带宽，单位Mbps</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Bandwidth;

    /**
     * @var string <p>线路信息</p>
     */
    public $Line;

    /**
     * @var string <p>路由模式，枚举值：STATIC、BGP、OSPF</p>
     */
    public $RouteMode;

    /**
     * @var integer <p>BGP AS号</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BgpAsNumber;

    /**
     * @var string <p>BGP密码</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BgpPassword;

    /**
     * @var integer <p>关联的物理服务器数量</p>
     */
    public $ServerCount;

    /**
     * @var integer <p>已申请的Ipv4数量</p>
     */
    public $Ipv4Count;

    /**
     * @var integer <p>已申请的Ipv6数量</p>
     */
    public $Ipv6Count;

    /**
     * @var array <p>关联的Ipv4网段</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ipv4CidrSet;

    /**
     * @var array <p>关联的Ipv6网段</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Ipv6CidrSet;

    /**
     * @var string <p>公网实例创建时间</p>
     */
    public $CreatedAt;

    /**
     * @var string <p>公网实例修改时间</p>
     */
    public $UpdatedAt;

    /**
     * @var string <p>公网实例类型</p><p>枚举值：</p><ul><li>STANDARD： 标准型公网实例</li><li>CUSTOM： 自定义型公网实例</li></ul>
     */
    public $InstanceType;

    /**
     * @var integer <p>腾讯侧AS号，仅BGP模式有值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TencentSideAs;

    /**
     * @var integer <p>租户侧AS号</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TenantSideAs;

    /**
     * @var integer <p>BGP邻居remote-as，仅BGP模式有值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NeighborRemoteAs;

    /**
     * @var BgpNeighborAddress <p>BGP模式邻居地址</p>
     */
    public $BgpNeighborAddress;

    /**
     * @var string <p>用户 ID</p>
     */
    public $AppId;

    /**
     * @var integer <p>OSPF Area ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OspfAreaId;

    /**
     * @var integer <p>OSPF hello 间隔（秒）</p><p>默认值：1</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OspfHelloInterval;

    /**
     * @var integer <p>OSPF dead 间隔（秒）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OspfDeadInterval;

    /**
     * @var string <p>OSPF MD5 认证密码，创建时一次确定，不支持修改和删除</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OspfMd5Password;

    /**
     * @var string <p>腾讯侧 OSPF router-id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OspfRouterId;

    /**
     * @param string $NetworkInstanceId <p>公网实例ID</p>
     * @param string $ZoneId <p>可用区ID</p>
     * @param string $NetworkInstanceName <p>公网实例名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Bandwidth <p>带宽，单位Mbps</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Line <p>线路信息</p>
     * @param string $RouteMode <p>路由模式，枚举值：STATIC、BGP、OSPF</p>
     * @param integer $BgpAsNumber <p>BGP AS号</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $BgpPassword <p>BGP密码</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ServerCount <p>关联的物理服务器数量</p>
     * @param integer $Ipv4Count <p>已申请的Ipv4数量</p>
     * @param integer $Ipv6Count <p>已申请的Ipv6数量</p>
     * @param array $Ipv4CidrSet <p>关联的Ipv4网段</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Ipv6CidrSet <p>关联的Ipv6网段</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreatedAt <p>公网实例创建时间</p>
     * @param string $UpdatedAt <p>公网实例修改时间</p>
     * @param string $InstanceType <p>公网实例类型</p><p>枚举值：</p><ul><li>STANDARD： 标准型公网实例</li><li>CUSTOM： 自定义型公网实例</li></ul>
     * @param integer $TencentSideAs <p>腾讯侧AS号，仅BGP模式有值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TenantSideAs <p>租户侧AS号</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $NeighborRemoteAs <p>BGP邻居remote-as，仅BGP模式有值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param BgpNeighborAddress $BgpNeighborAddress <p>BGP模式邻居地址</p>
     * @param string $AppId <p>用户 ID</p>
     * @param integer $OspfAreaId <p>OSPF Area ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $OspfHelloInterval <p>OSPF hello 间隔（秒）</p><p>默认值：1</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $OspfDeadInterval <p>OSPF dead 间隔（秒）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OspfMd5Password <p>OSPF MD5 认证密码，创建时一次确定，不支持修改和删除</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OspfRouterId <p>腾讯侧 OSPF router-id</p>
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
        if (array_key_exists("NetworkInstanceId",$param) and $param["NetworkInstanceId"] !== null) {
            $this->NetworkInstanceId = $param["NetworkInstanceId"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("NetworkInstanceName",$param) and $param["NetworkInstanceName"] !== null) {
            $this->NetworkInstanceName = $param["NetworkInstanceName"];
        }

        if (array_key_exists("Bandwidth",$param) and $param["Bandwidth"] !== null) {
            $this->Bandwidth = $param["Bandwidth"];
        }

        if (array_key_exists("Line",$param) and $param["Line"] !== null) {
            $this->Line = $param["Line"];
        }

        if (array_key_exists("RouteMode",$param) and $param["RouteMode"] !== null) {
            $this->RouteMode = $param["RouteMode"];
        }

        if (array_key_exists("BgpAsNumber",$param) and $param["BgpAsNumber"] !== null) {
            $this->BgpAsNumber = $param["BgpAsNumber"];
        }

        if (array_key_exists("BgpPassword",$param) and $param["BgpPassword"] !== null) {
            $this->BgpPassword = $param["BgpPassword"];
        }

        if (array_key_exists("ServerCount",$param) and $param["ServerCount"] !== null) {
            $this->ServerCount = $param["ServerCount"];
        }

        if (array_key_exists("Ipv4Count",$param) and $param["Ipv4Count"] !== null) {
            $this->Ipv4Count = $param["Ipv4Count"];
        }

        if (array_key_exists("Ipv6Count",$param) and $param["Ipv6Count"] !== null) {
            $this->Ipv6Count = $param["Ipv6Count"];
        }

        if (array_key_exists("Ipv4CidrSet",$param) and $param["Ipv4CidrSet"] !== null) {
            $this->Ipv4CidrSet = [];
            foreach ($param["Ipv4CidrSet"] as $key => $value){
                $obj = new PublicNetworkSegment();
                $obj->deserialize($value);
                array_push($this->Ipv4CidrSet, $obj);
            }
        }

        if (array_key_exists("Ipv6CidrSet",$param) and $param["Ipv6CidrSet"] !== null) {
            $this->Ipv6CidrSet = [];
            foreach ($param["Ipv6CidrSet"] as $key => $value){
                $obj = new PublicNetworkSegment();
                $obj->deserialize($value);
                array_push($this->Ipv6CidrSet, $obj);
            }
        }

        if (array_key_exists("CreatedAt",$param) and $param["CreatedAt"] !== null) {
            $this->CreatedAt = $param["CreatedAt"];
        }

        if (array_key_exists("UpdatedAt",$param) and $param["UpdatedAt"] !== null) {
            $this->UpdatedAt = $param["UpdatedAt"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("TencentSideAs",$param) and $param["TencentSideAs"] !== null) {
            $this->TencentSideAs = $param["TencentSideAs"];
        }

        if (array_key_exists("TenantSideAs",$param) and $param["TenantSideAs"] !== null) {
            $this->TenantSideAs = $param["TenantSideAs"];
        }

        if (array_key_exists("NeighborRemoteAs",$param) and $param["NeighborRemoteAs"] !== null) {
            $this->NeighborRemoteAs = $param["NeighborRemoteAs"];
        }

        if (array_key_exists("BgpNeighborAddress",$param) and $param["BgpNeighborAddress"] !== null) {
            $this->BgpNeighborAddress = new BgpNeighborAddress();
            $this->BgpNeighborAddress->deserialize($param["BgpNeighborAddress"]);
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("OspfAreaId",$param) and $param["OspfAreaId"] !== null) {
            $this->OspfAreaId = $param["OspfAreaId"];
        }

        if (array_key_exists("OspfHelloInterval",$param) and $param["OspfHelloInterval"] !== null) {
            $this->OspfHelloInterval = $param["OspfHelloInterval"];
        }

        if (array_key_exists("OspfDeadInterval",$param) and $param["OspfDeadInterval"] !== null) {
            $this->OspfDeadInterval = $param["OspfDeadInterval"];
        }

        if (array_key_exists("OspfMd5Password",$param) and $param["OspfMd5Password"] !== null) {
            $this->OspfMd5Password = $param["OspfMd5Password"];
        }

        if (array_key_exists("OspfRouterId",$param) and $param["OspfRouterId"] !== null) {
            $this->OspfRouterId = $param["OspfRouterId"];
        }
    }
}
