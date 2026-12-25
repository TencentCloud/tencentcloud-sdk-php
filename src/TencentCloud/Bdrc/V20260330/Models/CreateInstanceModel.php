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
namespace TencentCloud\Bdrc\V20260330\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 创建cvm参数
 *
 * @method string getSourceInstanceId() 获取<p>源CVM ID</p>
 * @method void setSourceInstanceId(string $SourceInstanceId) 设置<p>源CVM ID</p>
 * @method string getInstanceChargeType() 获取<p>实例计费模式</p>
 * @method void setInstanceChargeType(string $InstanceChargeType) 设置<p>实例计费模式</p>
 * @method Placement getPlacement() 获取<p>实例所在的位置。通过该参数可以指定实例所属可用区，所属项目等属性。</p>
 * @method void setPlacement(Placement $Placement) 设置<p>实例所在的位置。通过该参数可以指定实例所属可用区，所属项目等属性。</p>
 * @method string getImageId() 获取<p>镜像ID</p>
 * @method void setImageId(string $ImageId) 设置<p>镜像ID</p>
 * @method DiskModel getSystemDisk() 获取<p>指定系统盘规格</p>
 * @method void setSystemDisk(DiskModel $SystemDisk) 设置<p>指定系统盘规格</p>
 * @method InstanceChargePrepaid getInstanceChargePrepaid() 获取<p>预付费模式，即包年包月相关参数设置。通过该参数可以指定包年包月实例的购买时长、是否设置自动续费等属性。若指定实例的付费模式为预付费则该参数必传。</p>
 * @method void setInstanceChargePrepaid(InstanceChargePrepaid $InstanceChargePrepaid) 设置<p>预付费模式，即包年包月相关参数设置。通过该参数可以指定包年包月实例的购买时长、是否设置自动续费等属性。若指定实例的付费模式为预付费则该参数必传。</p>
 * @method string getInstanceType() 获取<p>实例类型</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>实例类型</p>
 * @method array getDataDisks() 获取<p>指定数据盘规格列表</p>
 * @method void setDataDisks(array $DataDisks) 设置<p>指定数据盘规格列表</p>
 * @method VirtualPrivateCloud getVirtualPrivateCloud() 获取<p>私有网络相关信息配置</p>
 * @method void setVirtualPrivateCloud(VirtualPrivateCloud $VirtualPrivateCloud) 设置<p>私有网络相关信息配置</p>
 * @method InternetAccessible getInternetAccessible() 获取<p>公网带宽相关信息设置</p>
 * @method void setInternetAccessible(InternetAccessible $InternetAccessible) 设置<p>公网带宽相关信息设置</p>
 * @method string getInstanceName() 获取<p>实例显示名称。不传则新实例名为&quot;未命名&quot;。最大长度不能超60个字节。</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例显示名称。不传则新实例名为&quot;未命名&quot;。最大长度不能超60个字节。</p>
 * @method LoginSettings getLoginSettings() 获取<p>实例登录设置</p>
 * @method void setLoginSettings(LoginSettings $LoginSettings) 设置<p>实例登录设置</p>
 * @method EnhancedService getEnhancedService() 获取<p>增强服务配置</p>
 * @method void setEnhancedService(EnhancedService $EnhancedService) 设置<p>增强服务配置</p>
 * @method string getSpotPrice() 获取<p>竞价实例最高出价</p>
 * @method void setSpotPrice(string $SpotPrice) 设置<p>竞价实例最高出价</p>
 * @method string getHostName() 获取<p>实例主机名</p>
 * @method void setHostName(string $HostName) 设置<p>实例主机名</p>
 * @method string getUserData() 获取<p>提供给实例使用的用户数据</p>
 * @method void setUserData(string $UserData) 设置<p>提供给实例使用的用户数据</p>
 * @method array getDisasterRecoverGroupIds() 获取<p>放置群组ID</p>
 * @method void setDisasterRecoverGroupIds(array $DisasterRecoverGroupIds) 设置<p>放置群组ID</p>
 * @method string getStoppedMode() 获取<p>关机计费模式，默认关机收费（KEEP_CHARGING / STOP_CHARGING），仅 CreateInstanceCopyPair 场景生效</p>
 * @method void setStoppedMode(string $StoppedMode) 设置<p>关机计费模式，默认关机收费（KEEP_CHARGING / STOP_CHARGING），仅 CreateInstanceCopyPair 场景生效</p>
 * @method string getCopyPairId() 获取<p>容灾演练使用的复制对ID，仅 CreateInstanceDrillPairs 场景生效</p>
 * @method void setCopyPairId(string $CopyPairId) 设置<p>容灾演练使用的复制对ID，仅 CreateInstanceDrillPairs 场景生效</p>
 * @method string getRecoveryTime() 获取<p>容灾演练的恢复时间点，仅 CreateInstanceDrillPairs 场景生效</p>
 * @method void setRecoveryTime(string $RecoveryTime) 设置<p>容灾演练的恢复时间点，仅 CreateInstanceDrillPairs 场景生效</p>
 * @method array getDiskKmsInfos() 获取<p>创建复制对场景使用，目标端加密盘使用的 KMS ID 信息，只有生产端 CVM 包含加密盘时需要传。</p>
 * @method void setDiskKmsInfos(array $DiskKmsInfos) 设置<p>创建复制对场景使用，目标端加密盘使用的 KMS ID 信息，只有生产端 CVM 包含加密盘时需要传。</p>
 * @method array getSecurityGroupIds() 获取<p>实例所属安全组。若不指定该参数，则绑定指定项目下的默认安全组，如默认安全组不存在则将自动创建。</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) 设置<p>实例所属安全组。若不指定该参数，则绑定指定项目下的默认安全组，如默认安全组不存在则将自动创建。</p>
 */
class CreateInstanceModel extends AbstractModel
{
    /**
     * @var string <p>源CVM ID</p>
     */
    public $SourceInstanceId;

    /**
     * @var string <p>实例计费模式</p>
     */
    public $InstanceChargeType;

    /**
     * @var Placement <p>实例所在的位置。通过该参数可以指定实例所属可用区，所属项目等属性。</p>
     */
    public $Placement;

    /**
     * @var string <p>镜像ID</p>
     */
    public $ImageId;

    /**
     * @var DiskModel <p>指定系统盘规格</p>
     */
    public $SystemDisk;

    /**
     * @var InstanceChargePrepaid <p>预付费模式，即包年包月相关参数设置。通过该参数可以指定包年包月实例的购买时长、是否设置自动续费等属性。若指定实例的付费模式为预付费则该参数必传。</p>
     */
    public $InstanceChargePrepaid;

    /**
     * @var string <p>实例类型</p>
     */
    public $InstanceType;

    /**
     * @var array <p>指定数据盘规格列表</p>
     */
    public $DataDisks;

    /**
     * @var VirtualPrivateCloud <p>私有网络相关信息配置</p>
     */
    public $VirtualPrivateCloud;

    /**
     * @var InternetAccessible <p>公网带宽相关信息设置</p>
     */
    public $InternetAccessible;

    /**
     * @var string <p>实例显示名称。不传则新实例名为&quot;未命名&quot;。最大长度不能超60个字节。</p>
     */
    public $InstanceName;

    /**
     * @var LoginSettings <p>实例登录设置</p>
     */
    public $LoginSettings;

    /**
     * @var EnhancedService <p>增强服务配置</p>
     */
    public $EnhancedService;

    /**
     * @var string <p>竞价实例最高出价</p>
     */
    public $SpotPrice;

    /**
     * @var string <p>实例主机名</p>
     */
    public $HostName;

    /**
     * @var string <p>提供给实例使用的用户数据</p>
     */
    public $UserData;

    /**
     * @var array <p>放置群组ID</p>
     */
    public $DisasterRecoverGroupIds;

    /**
     * @var string <p>关机计费模式，默认关机收费（KEEP_CHARGING / STOP_CHARGING），仅 CreateInstanceCopyPair 场景生效</p>
     */
    public $StoppedMode;

    /**
     * @var string <p>容灾演练使用的复制对ID，仅 CreateInstanceDrillPairs 场景生效</p>
     */
    public $CopyPairId;

    /**
     * @var string <p>容灾演练的恢复时间点，仅 CreateInstanceDrillPairs 场景生效</p>
     */
    public $RecoveryTime;

    /**
     * @var array <p>创建复制对场景使用，目标端加密盘使用的 KMS ID 信息，只有生产端 CVM 包含加密盘时需要传。</p>
     */
    public $DiskKmsInfos;

    /**
     * @var array <p>实例所属安全组。若不指定该参数，则绑定指定项目下的默认安全组，如默认安全组不存在则将自动创建。</p>
     */
    public $SecurityGroupIds;

    /**
     * @param string $SourceInstanceId <p>源CVM ID</p>
     * @param string $InstanceChargeType <p>实例计费模式</p>
     * @param Placement $Placement <p>实例所在的位置。通过该参数可以指定实例所属可用区，所属项目等属性。</p>
     * @param string $ImageId <p>镜像ID</p>
     * @param DiskModel $SystemDisk <p>指定系统盘规格</p>
     * @param InstanceChargePrepaid $InstanceChargePrepaid <p>预付费模式，即包年包月相关参数设置。通过该参数可以指定包年包月实例的购买时长、是否设置自动续费等属性。若指定实例的付费模式为预付费则该参数必传。</p>
     * @param string $InstanceType <p>实例类型</p>
     * @param array $DataDisks <p>指定数据盘规格列表</p>
     * @param VirtualPrivateCloud $VirtualPrivateCloud <p>私有网络相关信息配置</p>
     * @param InternetAccessible $InternetAccessible <p>公网带宽相关信息设置</p>
     * @param string $InstanceName <p>实例显示名称。不传则新实例名为&quot;未命名&quot;。最大长度不能超60个字节。</p>
     * @param LoginSettings $LoginSettings <p>实例登录设置</p>
     * @param EnhancedService $EnhancedService <p>增强服务配置</p>
     * @param string $SpotPrice <p>竞价实例最高出价</p>
     * @param string $HostName <p>实例主机名</p>
     * @param string $UserData <p>提供给实例使用的用户数据</p>
     * @param array $DisasterRecoverGroupIds <p>放置群组ID</p>
     * @param string $StoppedMode <p>关机计费模式，默认关机收费（KEEP_CHARGING / STOP_CHARGING），仅 CreateInstanceCopyPair 场景生效</p>
     * @param string $CopyPairId <p>容灾演练使用的复制对ID，仅 CreateInstanceDrillPairs 场景生效</p>
     * @param string $RecoveryTime <p>容灾演练的恢复时间点，仅 CreateInstanceDrillPairs 场景生效</p>
     * @param array $DiskKmsInfos <p>创建复制对场景使用，目标端加密盘使用的 KMS ID 信息，只有生产端 CVM 包含加密盘时需要传。</p>
     * @param array $SecurityGroupIds <p>实例所属安全组。若不指定该参数，则绑定指定项目下的默认安全组，如默认安全组不存在则将自动创建。</p>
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
        if (array_key_exists("SourceInstanceId",$param) and $param["SourceInstanceId"] !== null) {
            $this->SourceInstanceId = $param["SourceInstanceId"];
        }

        if (array_key_exists("InstanceChargeType",$param) and $param["InstanceChargeType"] !== null) {
            $this->InstanceChargeType = $param["InstanceChargeType"];
        }

        if (array_key_exists("Placement",$param) and $param["Placement"] !== null) {
            $this->Placement = new Placement();
            $this->Placement->deserialize($param["Placement"]);
        }

        if (array_key_exists("ImageId",$param) and $param["ImageId"] !== null) {
            $this->ImageId = $param["ImageId"];
        }

        if (array_key_exists("SystemDisk",$param) and $param["SystemDisk"] !== null) {
            $this->SystemDisk = new DiskModel();
            $this->SystemDisk->deserialize($param["SystemDisk"]);
        }

        if (array_key_exists("InstanceChargePrepaid",$param) and $param["InstanceChargePrepaid"] !== null) {
            $this->InstanceChargePrepaid = new InstanceChargePrepaid();
            $this->InstanceChargePrepaid->deserialize($param["InstanceChargePrepaid"]);
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("DataDisks",$param) and $param["DataDisks"] !== null) {
            $this->DataDisks = [];
            foreach ($param["DataDisks"] as $key => $value){
                $obj = new DiskModel();
                $obj->deserialize($value);
                array_push($this->DataDisks, $obj);
            }
        }

        if (array_key_exists("VirtualPrivateCloud",$param) and $param["VirtualPrivateCloud"] !== null) {
            $this->VirtualPrivateCloud = new VirtualPrivateCloud();
            $this->VirtualPrivateCloud->deserialize($param["VirtualPrivateCloud"]);
        }

        if (array_key_exists("InternetAccessible",$param) and $param["InternetAccessible"] !== null) {
            $this->InternetAccessible = new InternetAccessible();
            $this->InternetAccessible->deserialize($param["InternetAccessible"]);
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("LoginSettings",$param) and $param["LoginSettings"] !== null) {
            $this->LoginSettings = new LoginSettings();
            $this->LoginSettings->deserialize($param["LoginSettings"]);
        }

        if (array_key_exists("EnhancedService",$param) and $param["EnhancedService"] !== null) {
            $this->EnhancedService = new EnhancedService();
            $this->EnhancedService->deserialize($param["EnhancedService"]);
        }

        if (array_key_exists("SpotPrice",$param) and $param["SpotPrice"] !== null) {
            $this->SpotPrice = $param["SpotPrice"];
        }

        if (array_key_exists("HostName",$param) and $param["HostName"] !== null) {
            $this->HostName = $param["HostName"];
        }

        if (array_key_exists("UserData",$param) and $param["UserData"] !== null) {
            $this->UserData = $param["UserData"];
        }

        if (array_key_exists("DisasterRecoverGroupIds",$param) and $param["DisasterRecoverGroupIds"] !== null) {
            $this->DisasterRecoverGroupIds = $param["DisasterRecoverGroupIds"];
        }

        if (array_key_exists("StoppedMode",$param) and $param["StoppedMode"] !== null) {
            $this->StoppedMode = $param["StoppedMode"];
        }

        if (array_key_exists("CopyPairId",$param) and $param["CopyPairId"] !== null) {
            $this->CopyPairId = $param["CopyPairId"];
        }

        if (array_key_exists("RecoveryTime",$param) and $param["RecoveryTime"] !== null) {
            $this->RecoveryTime = $param["RecoveryTime"];
        }

        if (array_key_exists("DiskKmsInfos",$param) and $param["DiskKmsInfos"] !== null) {
            $this->DiskKmsInfos = [];
            foreach ($param["DiskKmsInfos"] as $key => $value){
                $obj = new DiskKmsInfo();
                $obj->deserialize($value);
                array_push($this->DiskKmsInfos, $obj);
            }
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }
    }
}
