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
 * 精简集群信息
 *
 * @method integer getID() 获取<p>ID</p>
 * @method void setID(integer $ID) 设置<p>ID</p>
 * @method integer getId() 获取<p>Id</p>
 * @method void setId(integer $Id) 设置<p>Id</p>
 * @method string getInstanceId() 获取<p>集群Id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>集群Id</p>
 * @method string getInstanceName() 获取<p>集群名字</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>集群名字</p>
 * @method string getVersion() 获取<p>内核版本</p>
 * @method void setVersion(string $Version) 设置<p>内核版本</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method integer getRegionId() 获取<p>地域Id</p>
 * @method void setRegionId(integer $RegionId) 设置<p>地域Id</p>
 * @method string getRegionDesc() 获取<p>地域详情</p>
 * @method void setRegionDesc(string $RegionDesc) 设置<p>地域详情</p>
 * @method string getZone() 获取<p>地区</p>
 * @method void setZone(string $Zone) 设置<p>地区</p>
 * @method integer getZoneId() 获取<p>地区id</p>
 * @method void setZoneId(integer $ZoneId) 设置<p>地区id</p>
 * @method string getZoneDesc() 获取<p>地区详情</p>
 * @method void setZoneDesc(string $ZoneDesc) 设置<p>地区详情</p>
 * @method string getVpcId() 获取<p>私有网络</p>
 * @method void setVpcId(string $VpcId) 设置<p>私有网络</p>
 * @method string getSubnetId() 获取<p>子网</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网</p>
 * @method string getCreateTime() 获取<p>开始时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>开始时间</p>
 * @method string getExpireTime() 获取<p>过期时间</p>
 * @method void setExpireTime(string $ExpireTime) 设置<p>过期时间</p>
 * @method string getAccessInfo() 获取<p>访问地址</p>
 * @method void setAccessInfo(string $AccessInfo) 设置<p>访问地址</p>
 * @method string getPayMode() 获取<p>计费方式</p>
 * @method void setPayMode(string $PayMode) 设置<p>计费方式</p>
 * @method boolean getRenewFlag() 获取<p>自动续费</p>
 * @method void setRenewFlag(boolean $RenewFlag) 设置<p>自动续费</p>
 */
class InstanceSimpleInfoNew extends AbstractModel
{
    /**
     * @var integer <p>ID</p>
     * @deprecated
     */
    public $ID;

    /**
     * @var integer <p>Id</p>
     */
    public $Id;

    /**
     * @var string <p>集群Id</p>
     */
    public $InstanceId;

    /**
     * @var string <p>集群名字</p>
     */
    public $InstanceName;

    /**
     * @var string <p>内核版本</p>
     */
    public $Version;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var integer <p>地域Id</p>
     */
    public $RegionId;

    /**
     * @var string <p>地域详情</p>
     */
    public $RegionDesc;

    /**
     * @var string <p>地区</p>
     */
    public $Zone;

    /**
     * @var integer <p>地区id</p>
     */
    public $ZoneId;

    /**
     * @var string <p>地区详情</p>
     */
    public $ZoneDesc;

    /**
     * @var string <p>私有网络</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网</p>
     */
    public $SubnetId;

    /**
     * @var string <p>开始时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>过期时间</p>
     */
    public $ExpireTime;

    /**
     * @var string <p>访问地址</p>
     */
    public $AccessInfo;

    /**
     * @var string <p>计费方式</p>
     */
    public $PayMode;

    /**
     * @var boolean <p>自动续费</p>
     */
    public $RenewFlag;

    /**
     * @param integer $ID <p>ID</p>
     * @param integer $Id <p>Id</p>
     * @param string $InstanceId <p>集群Id</p>
     * @param string $InstanceName <p>集群名字</p>
     * @param string $Version <p>内核版本</p>
     * @param string $Region <p>地域</p>
     * @param integer $RegionId <p>地域Id</p>
     * @param string $RegionDesc <p>地域详情</p>
     * @param string $Zone <p>地区</p>
     * @param integer $ZoneId <p>地区id</p>
     * @param string $ZoneDesc <p>地区详情</p>
     * @param string $VpcId <p>私有网络</p>
     * @param string $SubnetId <p>子网</p>
     * @param string $CreateTime <p>开始时间</p>
     * @param string $ExpireTime <p>过期时间</p>
     * @param string $AccessInfo <p>访问地址</p>
     * @param string $PayMode <p>计费方式</p>
     * @param boolean $RenewFlag <p>自动续费</p>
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

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }

        if (array_key_exists("RegionDesc",$param) and $param["RegionDesc"] !== null) {
            $this->RegionDesc = $param["RegionDesc"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("ZoneDesc",$param) and $param["ZoneDesc"] !== null) {
            $this->ZoneDesc = $param["ZoneDesc"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("AccessInfo",$param) and $param["AccessInfo"] !== null) {
            $this->AccessInfo = $param["AccessInfo"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }
    }
}
