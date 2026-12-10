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
namespace TencentCloud\Cetcd\V20220325\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateEtcdInstance请求参数结构体
 *
 * @method string getName() 获取<p>etcd实例名称</p>
 * @method void setName(string $Name) 设置<p>etcd实例名称</p>
 * @method string getVpcId() 获取<p>etcd所属vpc</p>
 * @method void setVpcId(string $VpcId) 设置<p>etcd所属vpc</p>
 * @method string getServiceSubnetId() 获取<p>etcd对外提供访问ip地址所在子网</p>
 * @method void setServiceSubnetId(string $ServiceSubnetId) 设置<p>etcd对外提供访问ip地址所在子网</p>
 * @method array getSubnetIds() 获取<p>etcd部署子网</p>
 * @method void setSubnetIds(array $SubnetIds) 设置<p>etcd部署子网</p>
 * @method string getEtcdVersion() 获取<p>etcd版本</p>
 * @method void setEtcdVersion(string $EtcdVersion) 设置<p>etcd版本</p>
 * @method integer getSize() 获取<p>etcd节点个数，可选范围: 1, 3, 5</p>
 * @method void setSize(integer $Size) 设置<p>etcd节点个数，可选范围: 1, 3, 5</p>
 * @method string getDescription() 获取<p>etcd集群描述信息</p>
 * @method void setDescription(string $Description) 设置<p>etcd集群描述信息</p>
 * @method integer getCpu() 获取<p>节点cpu</p>
 * @method void setCpu(integer $Cpu) 设置<p>节点cpu</p>
 * @method integer getMem() 获取<p>节点内存</p>
 * @method void setMem(integer $Mem) 设置<p>节点内存</p>
 * @method string getStorageType() 获取<p>节点存储类型</p>
 * @method void setStorageType(string $StorageType) 设置<p>节点存储类型</p>
 * @method EtcdAdvancedSettings getAdvancedSettings() 获取<p>高级设置</p>
 * @method void setAdvancedSettings(EtcdAdvancedSettings $AdvancedSettings) 设置<p>高级设置</p>
 * @method array getSecurityGroupIds() 获取<p>实例绑定安全组列表</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) 设置<p>实例绑定安全组列表</p>
 * @method array getTags() 获取<p>腾讯云标签</p>
 * @method void setTags(array $Tags) 设置<p>腾讯云标签</p>
 * @method string getChargeType() 获取<p>付费类型：<br>PREPAID 预付费<br>POSTPAID_BY_HOUR 后付费按小时付费</p>
 * @method void setChargeType(string $ChargeType) 设置<p>付费类型：<br>PREPAID 预付费<br>POSTPAID_BY_HOUR 后付费按小时付费</p>
 * @method ChargePrepaidConfig getChargePrepaid() 获取<p>预付费相关配置</p>
 * @method void setChargePrepaid(ChargePrepaidConfig $ChargePrepaid) 设置<p>预付费相关配置</p>
 * @method integer getDiskSize() 获取<p>存储大小GB</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>存储大小GB</p>
 * @method boolean getDeletionProtection() 获取<p>删除保护，true 删除保护开启；false删除保护关闭</p>
 * @method void setDeletionProtection(boolean $DeletionProtection) 设置<p>删除保护，true 删除保护开启；false删除保护关闭</p>
 */
class CreateEtcdInstanceRequest extends AbstractModel
{
    /**
     * @var string <p>etcd实例名称</p>
     */
    public $Name;

    /**
     * @var string <p>etcd所属vpc</p>
     */
    public $VpcId;

    /**
     * @var string <p>etcd对外提供访问ip地址所在子网</p>
     */
    public $ServiceSubnetId;

    /**
     * @var array <p>etcd部署子网</p>
     */
    public $SubnetIds;

    /**
     * @var string <p>etcd版本</p>
     */
    public $EtcdVersion;

    /**
     * @var integer <p>etcd节点个数，可选范围: 1, 3, 5</p>
     */
    public $Size;

    /**
     * @var string <p>etcd集群描述信息</p>
     */
    public $Description;

    /**
     * @var integer <p>节点cpu</p>
     */
    public $Cpu;

    /**
     * @var integer <p>节点内存</p>
     */
    public $Mem;

    /**
     * @var string <p>节点存储类型</p>
     */
    public $StorageType;

    /**
     * @var EtcdAdvancedSettings <p>高级设置</p>
     */
    public $AdvancedSettings;

    /**
     * @var array <p>实例绑定安全组列表</p>
     */
    public $SecurityGroupIds;

    /**
     * @var array <p>腾讯云标签</p>
     */
    public $Tags;

    /**
     * @var string <p>付费类型：<br>PREPAID 预付费<br>POSTPAID_BY_HOUR 后付费按小时付费</p>
     */
    public $ChargeType;

    /**
     * @var ChargePrepaidConfig <p>预付费相关配置</p>
     */
    public $ChargePrepaid;

    /**
     * @var integer <p>存储大小GB</p>
     */
    public $DiskSize;

    /**
     * @var boolean <p>删除保护，true 删除保护开启；false删除保护关闭</p>
     */
    public $DeletionProtection;

    /**
     * @param string $Name <p>etcd实例名称</p>
     * @param string $VpcId <p>etcd所属vpc</p>
     * @param string $ServiceSubnetId <p>etcd对外提供访问ip地址所在子网</p>
     * @param array $SubnetIds <p>etcd部署子网</p>
     * @param string $EtcdVersion <p>etcd版本</p>
     * @param integer $Size <p>etcd节点个数，可选范围: 1, 3, 5</p>
     * @param string $Description <p>etcd集群描述信息</p>
     * @param integer $Cpu <p>节点cpu</p>
     * @param integer $Mem <p>节点内存</p>
     * @param string $StorageType <p>节点存储类型</p>
     * @param EtcdAdvancedSettings $AdvancedSettings <p>高级设置</p>
     * @param array $SecurityGroupIds <p>实例绑定安全组列表</p>
     * @param array $Tags <p>腾讯云标签</p>
     * @param string $ChargeType <p>付费类型：<br>PREPAID 预付费<br>POSTPAID_BY_HOUR 后付费按小时付费</p>
     * @param ChargePrepaidConfig $ChargePrepaid <p>预付费相关配置</p>
     * @param integer $DiskSize <p>存储大小GB</p>
     * @param boolean $DeletionProtection <p>删除保护，true 删除保护开启；false删除保护关闭</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("ServiceSubnetId",$param) and $param["ServiceSubnetId"] !== null) {
            $this->ServiceSubnetId = $param["ServiceSubnetId"];
        }

        if (array_key_exists("SubnetIds",$param) and $param["SubnetIds"] !== null) {
            $this->SubnetIds = $param["SubnetIds"];
        }

        if (array_key_exists("EtcdVersion",$param) and $param["EtcdVersion"] !== null) {
            $this->EtcdVersion = $param["EtcdVersion"];
        }

        if (array_key_exists("Size",$param) and $param["Size"] !== null) {
            $this->Size = $param["Size"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Mem",$param) and $param["Mem"] !== null) {
            $this->Mem = $param["Mem"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("AdvancedSettings",$param) and $param["AdvancedSettings"] !== null) {
            $this->AdvancedSettings = new EtcdAdvancedSettings();
            $this->AdvancedSettings->deserialize($param["AdvancedSettings"]);
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("ChargeType",$param) and $param["ChargeType"] !== null) {
            $this->ChargeType = $param["ChargeType"];
        }

        if (array_key_exists("ChargePrepaid",$param) and $param["ChargePrepaid"] !== null) {
            $this->ChargePrepaid = new ChargePrepaidConfig();
            $this->ChargePrepaid->deserialize($param["ChargePrepaid"]);
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("DeletionProtection",$param) and $param["DeletionProtection"] !== null) {
            $this->DeletionProtection = $param["DeletionProtection"];
        }
    }
}
