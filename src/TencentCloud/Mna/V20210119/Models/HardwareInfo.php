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
namespace TencentCloud\Mna\V20210119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 硬件信息
 *
 * @method string getDeviceId() 获取<p>设备ID</p>
 * @method void setDeviceId(string $DeviceId) 设置<p>设备ID</p>
 * @method string getDeviceName() 获取<p>设备名称</p>
 * @method void setDeviceName(string $DeviceName) 设置<p>设备名称</p>
 * @method string getActiveTime() 获取<p>激活时间</p>
 * @method void setActiveTime(string $ActiveTime) 设置<p>激活时间</p>
 * @method string getLastOnlineTime() 获取<p>最后在线时间</p>
 * @method void setLastOnlineTime(string $LastOnlineTime) 设置<p>最后在线时间</p>
 * @method string getDescription() 获取<p>备注</p>
 * @method void setDescription(string $Description) 设置<p>备注</p>
 * @method string getVendorDescription() 获取<p>厂商备注</p>
 * @method void setVendorDescription(string $VendorDescription) 设置<p>厂商备注</p>
 * @method integer getLicenseChargingMode() 获取<p>license计费模式： 1，租户月付费 2，厂商月付费 3，license永久授权<br>注：后续将废弃此参数，新接入请使用LicensePayMode和Payer</p>
 * @method void setLicenseChargingMode(integer $LicenseChargingMode) 设置<p>license计费模式： 1，租户月付费 2，厂商月付费 3，license永久授权<br>注：后续将废弃此参数，新接入请使用LicensePayMode和Payer</p>
 * @method string getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
 * @method string getSN() 获取<p>硬件序列号</p>
 * @method void setSN(string $SN) 设置<p>硬件序列号</p>
 * @method integer getLicensePayMode() 获取<p>license授权有效期<br>0：月度授权<br>1：永久授权</p>
 * @method void setLicensePayMode(integer $LicensePayMode) 设置<p>license授权有效期<br>0：月度授权<br>1：永久授权</p>
 * @method integer getPayer() 获取<p>付费方<br>0：客户付费<br>1：厂商付费</p>
 * @method void setPayer(integer $Payer) 设置<p>付费方<br>0：客户付费<br>1：厂商付费</p>
 * @method string getGroupId() 获取<p>设备分组ID</p>
 * @method void setGroupId(string $GroupId) 设置<p>设备分组ID</p>
 * @method string getGroupName() 获取<p>设备分组名称</p>
 * @method void setGroupName(string $GroupName) 设置<p>设备分组名称</p>
 * @method integer getFlowTrunc() 获取<p>设备无流量包处理方式，0: 按量付费，1: 截断加速</p>
 * @method void setFlowTrunc(integer $FlowTrunc) 设置<p>设备无流量包处理方式，0: 按量付费，1: 截断加速</p>
 * @method string getHardwareId() 获取<p>厂商设备ID</p>
 * @method void setHardwareId(string $HardwareId) 设置<p>厂商设备ID</p>
 * @method integer getAccessScope() 获取<p>接入环境</p><p>枚举值：</p><ul><li>0： 公有云网关</li><li>1： 自有网关</li></ul>
 * @method void setAccessScope(integer $AccessScope) 设置<p>接入环境</p><p>枚举值：</p><ul><li>0： 公有云网关</li><li>1： 自有网关</li></ul>
 * @method array getAllowedClusterIds() 获取<p>生效的可接入自有网关集群 ID 列表</p>
 * @method void setAllowedClusterIds(array $AllowedClusterIds) 设置<p>生效的可接入自有网关集群 ID 列表</p>
 * @method string getAccessClustersSource() 获取<p>可接入集群配置来源</p>
 * @method void setAccessClustersSource(string $AccessClustersSource) 设置<p>可接入集群配置来源</p>
 * @method array getAllowedRegions() 获取<p>可接入网关地域</p>
 * @method void setAllowedRegions(array $AllowedRegions) 设置<p>可接入网关地域</p>
 */
class HardwareInfo extends AbstractModel
{
    /**
     * @var string <p>设备ID</p>
     */
    public $DeviceId;

    /**
     * @var string <p>设备名称</p>
     */
    public $DeviceName;

    /**
     * @var string <p>激活时间</p>
     */
    public $ActiveTime;

    /**
     * @var string <p>最后在线时间</p>
     */
    public $LastOnlineTime;

    /**
     * @var string <p>备注</p>
     */
    public $Description;

    /**
     * @var string <p>厂商备注</p>
     */
    public $VendorDescription;

    /**
     * @var integer <p>license计费模式： 1，租户月付费 2，厂商月付费 3，license永久授权<br>注：后续将废弃此参数，新接入请使用LicensePayMode和Payer</p>
     */
    public $LicenseChargingMode;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>硬件序列号</p>
     */
    public $SN;

    /**
     * @var integer <p>license授权有效期<br>0：月度授权<br>1：永久授权</p>
     */
    public $LicensePayMode;

    /**
     * @var integer <p>付费方<br>0：客户付费<br>1：厂商付费</p>
     */
    public $Payer;

    /**
     * @var string <p>设备分组ID</p>
     */
    public $GroupId;

    /**
     * @var string <p>设备分组名称</p>
     */
    public $GroupName;

    /**
     * @var integer <p>设备无流量包处理方式，0: 按量付费，1: 截断加速</p>
     */
    public $FlowTrunc;

    /**
     * @var string <p>厂商设备ID</p>
     */
    public $HardwareId;

    /**
     * @var integer <p>接入环境</p><p>枚举值：</p><ul><li>0： 公有云网关</li><li>1： 自有网关</li></ul>
     */
    public $AccessScope;

    /**
     * @var array <p>生效的可接入自有网关集群 ID 列表</p>
     */
    public $AllowedClusterIds;

    /**
     * @var string <p>可接入集群配置来源</p>
     */
    public $AccessClustersSource;

    /**
     * @var array <p>可接入网关地域</p>
     */
    public $AllowedRegions;

    /**
     * @param string $DeviceId <p>设备ID</p>
     * @param string $DeviceName <p>设备名称</p>
     * @param string $ActiveTime <p>激活时间</p>
     * @param string $LastOnlineTime <p>最后在线时间</p>
     * @param string $Description <p>备注</p>
     * @param string $VendorDescription <p>厂商备注</p>
     * @param integer $LicenseChargingMode <p>license计费模式： 1，租户月付费 2，厂商月付费 3，license永久授权<br>注：后续将废弃此参数，新接入请使用LicensePayMode和Payer</p>
     * @param string $CreateTime <p>创建时间</p>
     * @param string $SN <p>硬件序列号</p>
     * @param integer $LicensePayMode <p>license授权有效期<br>0：月度授权<br>1：永久授权</p>
     * @param integer $Payer <p>付费方<br>0：客户付费<br>1：厂商付费</p>
     * @param string $GroupId <p>设备分组ID</p>
     * @param string $GroupName <p>设备分组名称</p>
     * @param integer $FlowTrunc <p>设备无流量包处理方式，0: 按量付费，1: 截断加速</p>
     * @param string $HardwareId <p>厂商设备ID</p>
     * @param integer $AccessScope <p>接入环境</p><p>枚举值：</p><ul><li>0： 公有云网关</li><li>1： 自有网关</li></ul>
     * @param array $AllowedClusterIds <p>生效的可接入自有网关集群 ID 列表</p>
     * @param string $AccessClustersSource <p>可接入集群配置来源</p>
     * @param array $AllowedRegions <p>可接入网关地域</p>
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
        if (array_key_exists("DeviceId",$param) and $param["DeviceId"] !== null) {
            $this->DeviceId = $param["DeviceId"];
        }

        if (array_key_exists("DeviceName",$param) and $param["DeviceName"] !== null) {
            $this->DeviceName = $param["DeviceName"];
        }

        if (array_key_exists("ActiveTime",$param) and $param["ActiveTime"] !== null) {
            $this->ActiveTime = $param["ActiveTime"];
        }

        if (array_key_exists("LastOnlineTime",$param) and $param["LastOnlineTime"] !== null) {
            $this->LastOnlineTime = $param["LastOnlineTime"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("VendorDescription",$param) and $param["VendorDescription"] !== null) {
            $this->VendorDescription = $param["VendorDescription"];
        }

        if (array_key_exists("LicenseChargingMode",$param) and $param["LicenseChargingMode"] !== null) {
            $this->LicenseChargingMode = $param["LicenseChargingMode"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("SN",$param) and $param["SN"] !== null) {
            $this->SN = $param["SN"];
        }

        if (array_key_exists("LicensePayMode",$param) and $param["LicensePayMode"] !== null) {
            $this->LicensePayMode = $param["LicensePayMode"];
        }

        if (array_key_exists("Payer",$param) and $param["Payer"] !== null) {
            $this->Payer = $param["Payer"];
        }

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("FlowTrunc",$param) and $param["FlowTrunc"] !== null) {
            $this->FlowTrunc = $param["FlowTrunc"];
        }

        if (array_key_exists("HardwareId",$param) and $param["HardwareId"] !== null) {
            $this->HardwareId = $param["HardwareId"];
        }

        if (array_key_exists("AccessScope",$param) and $param["AccessScope"] !== null) {
            $this->AccessScope = $param["AccessScope"];
        }

        if (array_key_exists("AllowedClusterIds",$param) and $param["AllowedClusterIds"] !== null) {
            $this->AllowedClusterIds = $param["AllowedClusterIds"];
        }

        if (array_key_exists("AccessClustersSource",$param) and $param["AccessClustersSource"] !== null) {
            $this->AccessClustersSource = $param["AccessClustersSource"];
        }

        if (array_key_exists("AllowedRegions",$param) and $param["AllowedRegions"] !== null) {
            $this->AllowedRegions = $param["AllowedRegions"];
        }
    }
}
