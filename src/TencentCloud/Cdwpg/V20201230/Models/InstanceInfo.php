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
namespace TencentCloud\Cdwpg\V20201230\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云原生实例详情
 *
 * @method integer getID() 获取<p>ID值</p>
 * @method void setID(integer $ID) 设置<p>ID值</p>
 * @method integer getId() 获取<p>Id</p>
 * @method void setId(integer $Id) 设置<p>Id</p>
 * @method string getInstanceType() 获取<p>内核版本类型</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>内核版本类型</p>
 * @method string getInstanceName() 获取<p>集群名字</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>集群名字</p>
 * @method string getStatus() 获取<p>集群状态</p>
 * @method void setStatus(string $Status) 设置<p>集群状态</p>
 * @method string getStatusDesc() 获取<p>集群状态详情</p>
 * @method void setStatusDesc(string $StatusDesc) 设置<p>集群状态详情</p>
 * @method InstanceStateInfo getInstanceStateInfo() 获取<p>集群状态信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceStateInfo(InstanceStateInfo $InstanceStateInfo) 设置<p>集群状态信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceID() 获取<p>集群id</p>
 * @method void setInstanceID(string $InstanceID) 设置<p>集群id</p>
 * @method string getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method string getZone() 获取<p>地区</p>
 * @method void setZone(string $Zone) 设置<p>地区</p>
 * @method string getRegionDesc() 获取<p>地域详情</p>
 * @method void setRegionDesc(string $RegionDesc) 设置<p>地域详情</p>
 * @method string getZoneDesc() 获取<p>地区详情</p>
 * @method void setZoneDesc(string $ZoneDesc) 设置<p>地区详情</p>
 * @method array getTags() 获取<p>标签</p>
 * @method void setTags(array $Tags) 设置<p>标签</p>
 * @method string getVersion() 获取<p>内核版本</p>
 * @method void setVersion(string $Version) 设置<p>内核版本</p>
 * @method string getCharset() 获取<p>字符集</p>
 * @method void setCharset(string $Charset) 设置<p>字符集</p>
 * @method array getCNNodes() 获取<p>CN节点列表</p>
 * @method void setCNNodes(array $CNNodes) 设置<p>CN节点列表</p>
 * @method array getDNNodes() 获取<p>DN节点列表</p>
 * @method void setDNNodes(array $DNNodes) 设置<p>DN节点列表</p>
 * @method integer getRegionId() 获取<p>地域id</p>
 * @method void setRegionId(integer $RegionId) 设置<p>地域id</p>
 * @method integer getZoneId() 获取<p>地区id</p>
 * @method void setZoneId(integer $ZoneId) 设置<p>地区id</p>
 * @method string getVpcId() 获取<p>私有网络</p>
 * @method void setVpcId(string $VpcId) 设置<p>私有网络</p>
 * @method string getSubnetId() 获取<p>子网</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网</p>
 * @method string getExpireTime() 获取<p>过期时间</p>
 * @method void setExpireTime(string $ExpireTime) 设置<p>过期时间</p>
 * @method string getPayMode() 获取<p>计费方式</p>
 * @method void setPayMode(string $PayMode) 设置<p>计费方式</p>
 * @method boolean getRenewFlag() 获取<p>自动续费</p>
 * @method void setRenewFlag(boolean $RenewFlag) 设置<p>自动续费</p>
 * @method string getInstanceId() 获取<p>集群id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>集群id</p>
 * @method array getAccessDetails() 获取<p>访问信息</p>
 * @method void setAccessDetails(array $AccessDetails) 设置<p>访问信息</p>
 * @method integer getIsAz() 获取<p>集群是否跨az，为0不跨az；为1跨az</p>
 * @method void setIsAz(integer $IsAz) 设置<p>集群是否跨az，为0不跨az；为1跨az</p>
 * @method string getSecondaryZone() 获取<p>备可用区</p>
 * @method void setSecondaryZone(string $SecondaryZone) 设置<p>备可用区</p>
 * @method string getSecondarySubnet() 获取<p>备子网</p>
 * @method void setSecondarySubnet(string $SecondarySubnet) 设置<p>备子网</p>
 * @method string getAccessInfo() 获取<p>访问信息</p>
 * @method void setAccessInfo(string $AccessInfo) 设置<p>访问信息</p>
 * @method array getGTMNodes() 获取<p>GTM节点信息</p>
 * @method void setGTMNodes(array $GTMNodes) 设置<p>GTM节点信息</p>
 */
class InstanceInfo extends AbstractModel
{
    /**
     * @var integer <p>ID值</p>
     * @deprecated
     */
    public $ID;

    /**
     * @var integer <p>Id</p>
     */
    public $Id;

    /**
     * @var string <p>内核版本类型</p>
     */
    public $InstanceType;

    /**
     * @var string <p>集群名字</p>
     */
    public $InstanceName;

    /**
     * @var string <p>集群状态</p>
     */
    public $Status;

    /**
     * @var string <p>集群状态详情</p>
     */
    public $StatusDesc;

    /**
     * @var InstanceStateInfo <p>集群状态信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceStateInfo;

    /**
     * @var string <p>集群id</p>
     * @deprecated
     */
    public $InstanceID;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var string <p>地区</p>
     */
    public $Zone;

    /**
     * @var string <p>地域详情</p>
     */
    public $RegionDesc;

    /**
     * @var string <p>地区详情</p>
     */
    public $ZoneDesc;

    /**
     * @var array <p>标签</p>
     */
    public $Tags;

    /**
     * @var string <p>内核版本</p>
     */
    public $Version;

    /**
     * @var string <p>字符集</p>
     */
    public $Charset;

    /**
     * @var array <p>CN节点列表</p>
     */
    public $CNNodes;

    /**
     * @var array <p>DN节点列表</p>
     */
    public $DNNodes;

    /**
     * @var integer <p>地域id</p>
     */
    public $RegionId;

    /**
     * @var integer <p>地区id</p>
     */
    public $ZoneId;

    /**
     * @var string <p>私有网络</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网</p>
     */
    public $SubnetId;

    /**
     * @var string <p>过期时间</p>
     */
    public $ExpireTime;

    /**
     * @var string <p>计费方式</p>
     */
    public $PayMode;

    /**
     * @var boolean <p>自动续费</p>
     */
    public $RenewFlag;

    /**
     * @var string <p>集群id</p>
     */
    public $InstanceId;

    /**
     * @var array <p>访问信息</p>
     */
    public $AccessDetails;

    /**
     * @var integer <p>集群是否跨az，为0不跨az；为1跨az</p>
     */
    public $IsAz;

    /**
     * @var string <p>备可用区</p>
     */
    public $SecondaryZone;

    /**
     * @var string <p>备子网</p>
     */
    public $SecondarySubnet;

    /**
     * @var string <p>访问信息</p>
     */
    public $AccessInfo;

    /**
     * @var array <p>GTM节点信息</p>
     */
    public $GTMNodes;

    /**
     * @param integer $ID <p>ID值</p>
     * @param integer $Id <p>Id</p>
     * @param string $InstanceType <p>内核版本类型</p>
     * @param string $InstanceName <p>集群名字</p>
     * @param string $Status <p>集群状态</p>
     * @param string $StatusDesc <p>集群状态详情</p>
     * @param InstanceStateInfo $InstanceStateInfo <p>集群状态信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceID <p>集群id</p>
     * @param string $CreateTime <p>创建时间</p>
     * @param string $Region <p>地域</p>
     * @param string $Zone <p>地区</p>
     * @param string $RegionDesc <p>地域详情</p>
     * @param string $ZoneDesc <p>地区详情</p>
     * @param array $Tags <p>标签</p>
     * @param string $Version <p>内核版本</p>
     * @param string $Charset <p>字符集</p>
     * @param array $CNNodes <p>CN节点列表</p>
     * @param array $DNNodes <p>DN节点列表</p>
     * @param integer $RegionId <p>地域id</p>
     * @param integer $ZoneId <p>地区id</p>
     * @param string $VpcId <p>私有网络</p>
     * @param string $SubnetId <p>子网</p>
     * @param string $ExpireTime <p>过期时间</p>
     * @param string $PayMode <p>计费方式</p>
     * @param boolean $RenewFlag <p>自动续费</p>
     * @param string $InstanceId <p>集群id</p>
     * @param array $AccessDetails <p>访问信息</p>
     * @param integer $IsAz <p>集群是否跨az，为0不跨az；为1跨az</p>
     * @param string $SecondaryZone <p>备可用区</p>
     * @param string $SecondarySubnet <p>备子网</p>
     * @param string $AccessInfo <p>访问信息</p>
     * @param array $GTMNodes <p>GTM节点信息</p>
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
        if (array_key_exists("ID",$param) and $param["ID"] !== null) {
            $this->ID = $param["ID"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("StatusDesc",$param) and $param["StatusDesc"] !== null) {
            $this->StatusDesc = $param["StatusDesc"];
        }

        if (array_key_exists("InstanceStateInfo",$param) and $param["InstanceStateInfo"] !== null) {
            $this->InstanceStateInfo = new InstanceStateInfo();
            $this->InstanceStateInfo->deserialize($param["InstanceStateInfo"]);
        }

        if (array_key_exists("InstanceID",$param) and $param["InstanceID"] !== null) {
            $this->InstanceID = $param["InstanceID"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("RegionDesc",$param) and $param["RegionDesc"] !== null) {
            $this->RegionDesc = $param["RegionDesc"];
        }

        if (array_key_exists("ZoneDesc",$param) and $param["ZoneDesc"] !== null) {
            $this->ZoneDesc = $param["ZoneDesc"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("Charset",$param) and $param["Charset"] !== null) {
            $this->Charset = $param["Charset"];
        }

        if (array_key_exists("CNNodes",$param) and $param["CNNodes"] !== null) {
            $this->CNNodes = [];
            foreach ($param["CNNodes"] as $key => $value){
                $obj = new InstanceNodeGroup();
                $obj->deserialize($value);
                array_push($this->CNNodes, $obj);
            }
        }

        if (array_key_exists("DNNodes",$param) and $param["DNNodes"] !== null) {
            $this->DNNodes = [];
            foreach ($param["DNNodes"] as $key => $value){
                $obj = new InstanceNodeGroup();
                $obj->deserialize($value);
                array_push($this->DNNodes, $obj);
            }
        }

        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("AccessDetails",$param) and $param["AccessDetails"] !== null) {
            $this->AccessDetails = [];
            foreach ($param["AccessDetails"] as $key => $value){
                $obj = new AccessInfo();
                $obj->deserialize($value);
                array_push($this->AccessDetails, $obj);
            }
        }

        if (array_key_exists("IsAz",$param) and $param["IsAz"] !== null) {
            $this->IsAz = $param["IsAz"];
        }

        if (array_key_exists("SecondaryZone",$param) and $param["SecondaryZone"] !== null) {
            $this->SecondaryZone = $param["SecondaryZone"];
        }

        if (array_key_exists("SecondarySubnet",$param) and $param["SecondarySubnet"] !== null) {
            $this->SecondarySubnet = $param["SecondarySubnet"];
        }

        if (array_key_exists("AccessInfo",$param) and $param["AccessInfo"] !== null) {
            $this->AccessInfo = $param["AccessInfo"];
        }

        if (array_key_exists("GTMNodes",$param) and $param["GTMNodes"] !== null) {
            $this->GTMNodes = [];
            foreach ($param["GTMNodes"] as $key => $value){
                $obj = new InstanceNodeGroup();
                $obj->deserialize($value);
                array_push($this->GTMNodes, $obj);
            }
        }
    }
}
