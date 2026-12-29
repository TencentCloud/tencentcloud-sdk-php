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
 * 集群信息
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
 * @method string getZone() 获取<p>地区</p>
 * @method void setZone(string $Zone) 设置<p>地区</p>
 * @method string getUserVPCID() 获取<p>私有网络</p>
 * @method void setUserVPCID(string $UserVPCID) 设置<p>私有网络</p>
 * @method string getUserVPCId() 获取<p>私有网络</p>
 * @method void setUserVPCId(string $UserVPCId) 设置<p>私有网络</p>
 * @method string getUserSubnetID() 获取<p>子网</p>
 * @method void setUserSubnetID(string $UserSubnetID) 设置<p>子网</p>
 * @method string getUserSubnetId() 获取<p>子网</p>
 * @method void setUserSubnetId(string $UserSubnetId) 设置<p>子网</p>
 * @method string getCreateTime() 获取<p>开始时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>开始时间</p>
 * @method string getExpireTime() 获取<p>到期时间</p>
 * @method void setExpireTime(string $ExpireTime) 设置<p>到期时间</p>
 * @method string getAccessInfo() 获取<p>访问地址</p>
 * @method void setAccessInfo(string $AccessInfo) 设置<p>访问地址</p>
 * @method integer getRenewFlag() 获取<p>自动续费开关，0为不自动续费，1为自动续费</p>
 * @method void setRenewFlag(integer $RenewFlag) 设置<p>自动续费开关，0为不自动续费，1为自动续费</p>
 * @method ChargeProperties getChargeProperties() 获取<p>计费方式</p>
 * @method void setChargeProperties(ChargeProperties $ChargeProperties) 设置<p>计费方式</p>
 * @method array getResources() 获取<p>资源集合</p>
 * @method void setResources(array $Resources) 设置<p>资源集合</p>
 * @method array getTags() 获取<p>标签列表</p>
 * @method void setTags(array $Tags) 设置<p>标签列表</p>
 * @method integer getStatus() 获取<p>集群状态</p>
 * @method void setStatus(integer $Status) 设置<p>集群状态</p>
 */
class SimpleInstanceInfo extends AbstractModel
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
     * @var string <p>地区</p>
     */
    public $Zone;

    /**
     * @var string <p>私有网络</p>
     * @deprecated
     */
    public $UserVPCID;

    /**
     * @var string <p>私有网络</p>
     */
    public $UserVPCId;

    /**
     * @var string <p>子网</p>
     * @deprecated
     */
    public $UserSubnetID;

    /**
     * @var string <p>子网</p>
     */
    public $UserSubnetId;

    /**
     * @var string <p>开始时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>到期时间</p>
     */
    public $ExpireTime;

    /**
     * @var string <p>访问地址</p>
     */
    public $AccessInfo;

    /**
     * @var integer <p>自动续费开关，0为不自动续费，1为自动续费</p>
     */
    public $RenewFlag;

    /**
     * @var ChargeProperties <p>计费方式</p>
     */
    public $ChargeProperties;

    /**
     * @var array <p>资源集合</p>
     */
    public $Resources;

    /**
     * @var array <p>标签列表</p>
     */
    public $Tags;

    /**
     * @var integer <p>集群状态</p>
     */
    public $Status;

    /**
     * @param integer $ID <p>ID</p>
     * @param integer $Id <p>Id</p>
     * @param string $InstanceId <p>集群Id</p>
     * @param string $InstanceName <p>集群名字</p>
     * @param string $Version <p>内核版本</p>
     * @param string $Region <p>地域</p>
     * @param string $Zone <p>地区</p>
     * @param string $UserVPCID <p>私有网络</p>
     * @param string $UserVPCId <p>私有网络</p>
     * @param string $UserSubnetID <p>子网</p>
     * @param string $UserSubnetId <p>子网</p>
     * @param string $CreateTime <p>开始时间</p>
     * @param string $ExpireTime <p>到期时间</p>
     * @param string $AccessInfo <p>访问地址</p>
     * @param integer $RenewFlag <p>自动续费开关，0为不自动续费，1为自动续费</p>
     * @param ChargeProperties $ChargeProperties <p>计费方式</p>
     * @param array $Resources <p>资源集合</p>
     * @param array $Tags <p>标签列表</p>
     * @param integer $Status <p>集群状态</p>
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

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("UserVPCID",$param) and $param["UserVPCID"] !== null) {
            $this->UserVPCID = $param["UserVPCID"];
        }

        if (array_key_exists("UserVPCId",$param) and $param["UserVPCId"] !== null) {
            $this->UserVPCId = $param["UserVPCId"];
        }

        if (array_key_exists("UserSubnetID",$param) and $param["UserSubnetID"] !== null) {
            $this->UserSubnetID = $param["UserSubnetID"];
        }

        if (array_key_exists("UserSubnetId",$param) and $param["UserSubnetId"] !== null) {
            $this->UserSubnetId = $param["UserSubnetId"];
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

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }

        if (array_key_exists("ChargeProperties",$param) and $param["ChargeProperties"] !== null) {
            $this->ChargeProperties = new ChargeProperties();
            $this->ChargeProperties->deserialize($param["ChargeProperties"]);
        }

        if (array_key_exists("Resources",$param) and $param["Resources"] !== null) {
            $this->Resources = [];
            foreach ($param["Resources"] as $key => $value){
                $obj = new ResourceInfo();
                $obj->deserialize($value);
                array_push($this->Resources, $obj);
            }
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
