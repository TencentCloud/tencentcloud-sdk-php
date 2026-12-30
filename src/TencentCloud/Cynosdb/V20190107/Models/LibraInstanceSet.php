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
namespace TencentCloud\Cynosdb\V20190107\Models;
use TencentCloud\Common\AbstractModel;

/**
 * libra实例信息
 *
 * @method string getDbMode() 获取<p>数据库模式</p>
 * @method void setDbMode(string $DbMode) 设置<p>数据库模式</p>
 * @method integer getInstanceCpu() 获取<p>cpu核数</p>
 * @method void setInstanceCpu(integer $InstanceCpu) 设置<p>cpu核数</p>
 * @method string getInstanceDeviceType() 获取<p>实例类型</p>
 * @method void setInstanceDeviceType(string $InstanceDeviceType) 设置<p>实例类型</p>
 * @method string getInstanceGroupId() 获取<p>组id</p>
 * @method void setInstanceGroupId(string $InstanceGroupId) 设置<p>组id</p>
 * @method string getInstanceId() 获取<p>实例id</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例id</p>
 * @method integer getInstanceMemory() 获取<p>内存</p>
 * @method void setInstanceMemory(integer $InstanceMemory) 设置<p>内存</p>
 * @method string getInstanceName() 获取<p>实例名称</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称</p>
 * @method integer getInstancePayMode() 获取<p>付费模式</p>
 * @method void setInstancePayMode(integer $InstancePayMode) 设置<p>付费模式</p>
 * @method string getInstancePeriodEndTime() 获取<p>付费结束时间</p>
 * @method void setInstancePeriodEndTime(string $InstancePeriodEndTime) 设置<p>付费结束时间</p>
 * @method string getInstanceRole() 获取<p>实例角色</p>
 * @method void setInstanceRole(string $InstanceRole) 设置<p>实例角色</p>
 * @method string getInstanceStatus() 获取<p>实例状态</p>
 * @method void setInstanceStatus(string $InstanceStatus) 设置<p>实例状态</p>
 * @method string getInstanceStatusDesc() 获取<p>实例状态描述</p>
 * @method void setInstanceStatusDesc(string $InstanceStatusDesc) 设置<p>实例状态描述</p>
 * @method string getNetType() 获取<p>网络类型</p>
 * @method void setNetType(string $NetType) 设置<p>网络类型</p>
 * @method string getUniqSubnetId() 获取<p>子网id</p>
 * @method void setUniqSubnetId(string $UniqSubnetId) 设置<p>子网id</p>
 * @method string getUniqVpcId() 获取<p>vpcid</p>
 * @method void setUniqVpcId(string $UniqVpcId) 设置<p>vpcid</p>
 * @method string getVip() 获取<p>虚拟ip</p>
 * @method void setVip(string $Vip) 设置<p>虚拟ip</p>
 * @method integer getVport() 获取<p>虚拟端口</p>
 * @method void setVport(integer $Vport) 设置<p>虚拟端口</p>
 * @method string getWanDomain() 获取<p>外网区域</p>
 * @method void setWanDomain(string $WanDomain) 设置<p>外网区域</p>
 * @method string getWanIP() 获取<p>外网ip</p>
 * @method void setWanIP(string $WanIP) 设置<p>外网ip</p>
 * @method integer getWanPort() 获取<p>外网port</p>
 * @method void setWanPort(integer $WanPort) 设置<p>外网port</p>
 * @method string getWanStatus() 获取<p>外网状态</p>
 * @method void setWanStatus(string $WanStatus) 设置<p>外网状态</p>
 * @method integer getInstanceStorage() 获取<p>硬盘</p>
 * @method void setInstanceStorage(integer $InstanceStorage) 设置<p>硬盘</p>
 * @method string getInstanceStorageType() 获取<p>硬盘类型</p>
 * @method void setInstanceStorageType(string $InstanceStorageType) 设置<p>硬盘类型</p>
 */
class LibraInstanceSet extends AbstractModel
{
    /**
     * @var string <p>数据库模式</p>
     */
    public $DbMode;

    /**
     * @var integer <p>cpu核数</p>
     */
    public $InstanceCpu;

    /**
     * @var string <p>实例类型</p>
     */
    public $InstanceDeviceType;

    /**
     * @var string <p>组id</p>
     */
    public $InstanceGroupId;

    /**
     * @var string <p>实例id</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>内存</p>
     */
    public $InstanceMemory;

    /**
     * @var string <p>实例名称</p>
     */
    public $InstanceName;

    /**
     * @var integer <p>付费模式</p>
     */
    public $InstancePayMode;

    /**
     * @var string <p>付费结束时间</p>
     */
    public $InstancePeriodEndTime;

    /**
     * @var string <p>实例角色</p>
     */
    public $InstanceRole;

    /**
     * @var string <p>实例状态</p>
     */
    public $InstanceStatus;

    /**
     * @var string <p>实例状态描述</p>
     */
    public $InstanceStatusDesc;

    /**
     * @var string <p>网络类型</p>
     */
    public $NetType;

    /**
     * @var string <p>子网id</p>
     */
    public $UniqSubnetId;

    /**
     * @var string <p>vpcid</p>
     */
    public $UniqVpcId;

    /**
     * @var string <p>虚拟ip</p>
     */
    public $Vip;

    /**
     * @var integer <p>虚拟端口</p>
     */
    public $Vport;

    /**
     * @var string <p>外网区域</p>
     */
    public $WanDomain;

    /**
     * @var string <p>外网ip</p>
     */
    public $WanIP;

    /**
     * @var integer <p>外网port</p>
     */
    public $WanPort;

    /**
     * @var string <p>外网状态</p>
     */
    public $WanStatus;

    /**
     * @var integer <p>硬盘</p>
     */
    public $InstanceStorage;

    /**
     * @var string <p>硬盘类型</p>
     */
    public $InstanceStorageType;

    /**
     * @param string $DbMode <p>数据库模式</p>
     * @param integer $InstanceCpu <p>cpu核数</p>
     * @param string $InstanceDeviceType <p>实例类型</p>
     * @param string $InstanceGroupId <p>组id</p>
     * @param string $InstanceId <p>实例id</p>
     * @param integer $InstanceMemory <p>内存</p>
     * @param string $InstanceName <p>实例名称</p>
     * @param integer $InstancePayMode <p>付费模式</p>
     * @param string $InstancePeriodEndTime <p>付费结束时间</p>
     * @param string $InstanceRole <p>实例角色</p>
     * @param string $InstanceStatus <p>实例状态</p>
     * @param string $InstanceStatusDesc <p>实例状态描述</p>
     * @param string $NetType <p>网络类型</p>
     * @param string $UniqSubnetId <p>子网id</p>
     * @param string $UniqVpcId <p>vpcid</p>
     * @param string $Vip <p>虚拟ip</p>
     * @param integer $Vport <p>虚拟端口</p>
     * @param string $WanDomain <p>外网区域</p>
     * @param string $WanIP <p>外网ip</p>
     * @param integer $WanPort <p>外网port</p>
     * @param string $WanStatus <p>外网状态</p>
     * @param integer $InstanceStorage <p>硬盘</p>
     * @param string $InstanceStorageType <p>硬盘类型</p>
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
        if (array_key_exists("DbMode",$param) and $param["DbMode"] !== null) {
            $this->DbMode = $param["DbMode"];
        }

        if (array_key_exists("InstanceCpu",$param) and $param["InstanceCpu"] !== null) {
            $this->InstanceCpu = $param["InstanceCpu"];
        }

        if (array_key_exists("InstanceDeviceType",$param) and $param["InstanceDeviceType"] !== null) {
            $this->InstanceDeviceType = $param["InstanceDeviceType"];
        }

        if (array_key_exists("InstanceGroupId",$param) and $param["InstanceGroupId"] !== null) {
            $this->InstanceGroupId = $param["InstanceGroupId"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("InstanceMemory",$param) and $param["InstanceMemory"] !== null) {
            $this->InstanceMemory = $param["InstanceMemory"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("InstancePayMode",$param) and $param["InstancePayMode"] !== null) {
            $this->InstancePayMode = $param["InstancePayMode"];
        }

        if (array_key_exists("InstancePeriodEndTime",$param) and $param["InstancePeriodEndTime"] !== null) {
            $this->InstancePeriodEndTime = $param["InstancePeriodEndTime"];
        }

        if (array_key_exists("InstanceRole",$param) and $param["InstanceRole"] !== null) {
            $this->InstanceRole = $param["InstanceRole"];
        }

        if (array_key_exists("InstanceStatus",$param) and $param["InstanceStatus"] !== null) {
            $this->InstanceStatus = $param["InstanceStatus"];
        }

        if (array_key_exists("InstanceStatusDesc",$param) and $param["InstanceStatusDesc"] !== null) {
            $this->InstanceStatusDesc = $param["InstanceStatusDesc"];
        }

        if (array_key_exists("NetType",$param) and $param["NetType"] !== null) {
            $this->NetType = $param["NetType"];
        }

        if (array_key_exists("UniqSubnetId",$param) and $param["UniqSubnetId"] !== null) {
            $this->UniqSubnetId = $param["UniqSubnetId"];
        }

        if (array_key_exists("UniqVpcId",$param) and $param["UniqVpcId"] !== null) {
            $this->UniqVpcId = $param["UniqVpcId"];
        }

        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("Vport",$param) and $param["Vport"] !== null) {
            $this->Vport = $param["Vport"];
        }

        if (array_key_exists("WanDomain",$param) and $param["WanDomain"] !== null) {
            $this->WanDomain = $param["WanDomain"];
        }

        if (array_key_exists("WanIP",$param) and $param["WanIP"] !== null) {
            $this->WanIP = $param["WanIP"];
        }

        if (array_key_exists("WanPort",$param) and $param["WanPort"] !== null) {
            $this->WanPort = $param["WanPort"];
        }

        if (array_key_exists("WanStatus",$param) and $param["WanStatus"] !== null) {
            $this->WanStatus = $param["WanStatus"];
        }

        if (array_key_exists("InstanceStorage",$param) and $param["InstanceStorage"] !== null) {
            $this->InstanceStorage = $param["InstanceStorage"];
        }

        if (array_key_exists("InstanceStorageType",$param) and $param["InstanceStorageType"] !== null) {
            $this->InstanceStorageType = $param["InstanceStorageType"];
        }
    }
}
