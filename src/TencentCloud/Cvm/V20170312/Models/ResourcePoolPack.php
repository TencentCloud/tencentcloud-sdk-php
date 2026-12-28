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
namespace TencentCloud\Cvm\V20170312\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 实例资源池
 *
 * @method string getDedicatedResourcePackId() 获取<p>实例资源池ID。形如：rpp-rn99mzt2。</p>
 * @method void setDedicatedResourcePackId(string $DedicatedResourcePackId) 设置<p>实例资源池ID。形如：rpp-rn99mzt2。</p>
 * @method string getDedicatedResourcePackName() 获取<p>实例资源池的名称。</p>
 * @method void setDedicatedResourcePackName(string $DedicatedResourcePackName) 设置<p>实例资源池的名称。</p>
 * @method string getZone() 获取<p>实例资源池预扣包所在可用区。形如：ap-guangzhou-6。<br>返回项：<a href="https://cloud.tencent.com/document/product/213/6091">可用区列表</a></p>
 * @method void setZone(string $Zone) 设置<p>实例资源池预扣包所在可用区。形如：ap-guangzhou-6。<br>返回项：<a href="https://cloud.tencent.com/document/product/213/6091">可用区列表</a></p>
 * @method string getInstanceType() 获取<p>实例资源池预扣包的规格，仅支持半整机/整机规格。形如：SA9.96XLARGE1152（SA9半整机）。</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>实例资源池预扣包的规格，仅支持半整机/整机规格。形如：SA9.96XLARGE1152（SA9半整机）。</p>
 * @method string getInstanceFamily() 获取<p>实例资源池预扣包的实例类型。形如：SA9。</p>
 * @method void setInstanceFamily(string $InstanceFamily) 设置<p>实例资源池预扣包的实例类型。形如：SA9。</p>
 * @method string getResourcePoolPackType() 获取<p>实例资源池类型。<br>返回项：EXCLUSIVE (独享) | SHARED (共享)。</p>
 * @method void setResourcePoolPackType(string $ResourcePoolPackType) 设置<p>实例资源池类型。<br>返回项：EXCLUSIVE (独享) | SHARED (共享)。</p>
 * @method string getStatus() 获取<p>实例资源池状态。<br>返回项：CREATING (创建中) | ACTIVE (运行中) | FAILED (创建失败) | RETIRED (已过期)。</p>
 * @method void setStatus(string $Status) 设置<p>实例资源池状态。<br>返回项：CREATING (创建中) | ACTIVE (运行中) | FAILED (创建失败) | RETIRED (已过期)。</p>
 * @method ResourceCount getTotalCapacity() 获取<p>实例资源池总容量。</p>
 * @method void setTotalCapacity(ResourceCount $TotalCapacity) 设置<p>实例资源池总容量。</p>
 * @method ResourceCount getAvailableCapacity() 获取<p>实例资源池剩余容量。</p>
 * @method void setAvailableCapacity(ResourceCount $AvailableCapacity) 设置<p>实例资源池剩余容量。</p>
 * @method string getHostIp() 获取<p>底层物理机IP（已加密）。</p>
 * @method void setHostIp(string $HostIp) 设置<p>底层物理机IP（已加密）。</p>
 * @method string getRackId() 获取<p>机架ID（已加密）。</p>
 * @method void setRackId(string $RackId) 设置<p>机架ID（已加密）。</p>
 * @method string getSwitchId() 获取<p>交换机ID（已加密）。</p>
 * @method void setSwitchId(string $SwitchId) 设置<p>交换机ID（已加密）。</p>
 * @method boolean getAutoPlacement() 获取<p>自动放置开关状态。开启则在不指定实例资源池创建实例时，系统会在开启了该能力的实例资源池里寻找合适的池子创建实例。关闭则在不指定实例资源池创建实例时，系统不会在该池子里创建实例，只有在指定实例资源池创建实例时，指定了该池子的ID，才允许在池子内创建实例。</p>
 * @method void setAutoPlacement(boolean $AutoPlacement) 设置<p>自动放置开关状态。开启则在不指定实例资源池创建实例时，系统会在开启了该能力的实例资源池里寻找合适的池子创建实例。关闭则在不指定实例资源池创建实例时，系统不会在该池子里创建实例，只有在指定实例资源池创建实例时，指定了该池子的ID，才允许在池子内创建实例。</p>
 * @method string getRenewFlag() 获取<p>自动续费标识。<br>返回项：NOTIFY_AND_AUTO_RENEW (通知且自动续费) | NOTIFY_AND_MANUAL_RENEW (通知不自动续费) | DISABLE_NOTIFY_AND_MANUAL_RENEW (不通知不自动续费)。</p>
 * @method void setRenewFlag(string $RenewFlag) 设置<p>自动续费标识。<br>返回项：NOTIFY_AND_AUTO_RENEW (通知且自动续费) | NOTIFY_AND_MANUAL_RENEW (通知不自动续费) | DISABLE_NOTIFY_AND_MANUAL_RENEW (不通知不自动续费)。</p>
 * @method string getStartTime() 获取<p>实例资源池预扣包创建时间。按照<code>ISO8601</code>标准表示，并且使用<code>UTC</code>时间。格式为：<code>YYYY-MM-DDThh:mm:ssZ</code>。</p>
 * @method void setStartTime(string $StartTime) 设置<p>实例资源池预扣包创建时间。按照<code>ISO8601</code>标准表示，并且使用<code>UTC</code>时间。格式为：<code>YYYY-MM-DDThh:mm:ssZ</code>。</p>
 * @method string getEndTime() 获取<p>实例资源池到期时间。按照<code>ISO8601</code>标准表示，并且使用<code>UTC</code>时间。格式为：<code>YYYY-MM-DDThh:mm:ssZ</code>。</p>
 * @method void setEndTime(string $EndTime) 设置<p>实例资源池到期时间。按照<code>ISO8601</code>标准表示，并且使用<code>UTC</code>时间。格式为：<code>YYYY-MM-DDThh:mm:ssZ</code>。</p>
 * @method string getPhysicalMachineId() 获取<p>专有预扣资源实例的物理机ID。</p><p>参数格式：pm-6prezzv7。</p>
 * @method void setPhysicalMachineId(string $PhysicalMachineId) 设置<p>专有预扣资源实例的物理机ID。</p><p>参数格式：pm-6prezzv7。</p>
 */
class ResourcePoolPack extends AbstractModel
{
    /**
     * @var string <p>实例资源池ID。形如：rpp-rn99mzt2。</p>
     */
    public $DedicatedResourcePackId;

    /**
     * @var string <p>实例资源池的名称。</p>
     */
    public $DedicatedResourcePackName;

    /**
     * @var string <p>实例资源池预扣包所在可用区。形如：ap-guangzhou-6。<br>返回项：<a href="https://cloud.tencent.com/document/product/213/6091">可用区列表</a></p>
     */
    public $Zone;

    /**
     * @var string <p>实例资源池预扣包的规格，仅支持半整机/整机规格。形如：SA9.96XLARGE1152（SA9半整机）。</p>
     */
    public $InstanceType;

    /**
     * @var string <p>实例资源池预扣包的实例类型。形如：SA9。</p>
     */
    public $InstanceFamily;

    /**
     * @var string <p>实例资源池类型。<br>返回项：EXCLUSIVE (独享) | SHARED (共享)。</p>
     */
    public $ResourcePoolPackType;

    /**
     * @var string <p>实例资源池状态。<br>返回项：CREATING (创建中) | ACTIVE (运行中) | FAILED (创建失败) | RETIRED (已过期)。</p>
     */
    public $Status;

    /**
     * @var ResourceCount <p>实例资源池总容量。</p>
     */
    public $TotalCapacity;

    /**
     * @var ResourceCount <p>实例资源池剩余容量。</p>
     */
    public $AvailableCapacity;

    /**
     * @var string <p>底层物理机IP（已加密）。</p>
     */
    public $HostIp;

    /**
     * @var string <p>机架ID（已加密）。</p>
     */
    public $RackId;

    /**
     * @var string <p>交换机ID（已加密）。</p>
     */
    public $SwitchId;

    /**
     * @var boolean <p>自动放置开关状态。开启则在不指定实例资源池创建实例时，系统会在开启了该能力的实例资源池里寻找合适的池子创建实例。关闭则在不指定实例资源池创建实例时，系统不会在该池子里创建实例，只有在指定实例资源池创建实例时，指定了该池子的ID，才允许在池子内创建实例。</p>
     */
    public $AutoPlacement;

    /**
     * @var string <p>自动续费标识。<br>返回项：NOTIFY_AND_AUTO_RENEW (通知且自动续费) | NOTIFY_AND_MANUAL_RENEW (通知不自动续费) | DISABLE_NOTIFY_AND_MANUAL_RENEW (不通知不自动续费)。</p>
     */
    public $RenewFlag;

    /**
     * @var string <p>实例资源池预扣包创建时间。按照<code>ISO8601</code>标准表示，并且使用<code>UTC</code>时间。格式为：<code>YYYY-MM-DDThh:mm:ssZ</code>。</p>
     */
    public $StartTime;

    /**
     * @var string <p>实例资源池到期时间。按照<code>ISO8601</code>标准表示，并且使用<code>UTC</code>时间。格式为：<code>YYYY-MM-DDThh:mm:ssZ</code>。</p>
     */
    public $EndTime;

    /**
     * @var string <p>专有预扣资源实例的物理机ID。</p><p>参数格式：pm-6prezzv7。</p>
     */
    public $PhysicalMachineId;

    /**
     * @param string $DedicatedResourcePackId <p>实例资源池ID。形如：rpp-rn99mzt2。</p>
     * @param string $DedicatedResourcePackName <p>实例资源池的名称。</p>
     * @param string $Zone <p>实例资源池预扣包所在可用区。形如：ap-guangzhou-6。<br>返回项：<a href="https://cloud.tencent.com/document/product/213/6091">可用区列表</a></p>
     * @param string $InstanceType <p>实例资源池预扣包的规格，仅支持半整机/整机规格。形如：SA9.96XLARGE1152（SA9半整机）。</p>
     * @param string $InstanceFamily <p>实例资源池预扣包的实例类型。形如：SA9。</p>
     * @param string $ResourcePoolPackType <p>实例资源池类型。<br>返回项：EXCLUSIVE (独享) | SHARED (共享)。</p>
     * @param string $Status <p>实例资源池状态。<br>返回项：CREATING (创建中) | ACTIVE (运行中) | FAILED (创建失败) | RETIRED (已过期)。</p>
     * @param ResourceCount $TotalCapacity <p>实例资源池总容量。</p>
     * @param ResourceCount $AvailableCapacity <p>实例资源池剩余容量。</p>
     * @param string $HostIp <p>底层物理机IP（已加密）。</p>
     * @param string $RackId <p>机架ID（已加密）。</p>
     * @param string $SwitchId <p>交换机ID（已加密）。</p>
     * @param boolean $AutoPlacement <p>自动放置开关状态。开启则在不指定实例资源池创建实例时，系统会在开启了该能力的实例资源池里寻找合适的池子创建实例。关闭则在不指定实例资源池创建实例时，系统不会在该池子里创建实例，只有在指定实例资源池创建实例时，指定了该池子的ID，才允许在池子内创建实例。</p>
     * @param string $RenewFlag <p>自动续费标识。<br>返回项：NOTIFY_AND_AUTO_RENEW (通知且自动续费) | NOTIFY_AND_MANUAL_RENEW (通知不自动续费) | DISABLE_NOTIFY_AND_MANUAL_RENEW (不通知不自动续费)。</p>
     * @param string $StartTime <p>实例资源池预扣包创建时间。按照<code>ISO8601</code>标准表示，并且使用<code>UTC</code>时间。格式为：<code>YYYY-MM-DDThh:mm:ssZ</code>。</p>
     * @param string $EndTime <p>实例资源池到期时间。按照<code>ISO8601</code>标准表示，并且使用<code>UTC</code>时间。格式为：<code>YYYY-MM-DDThh:mm:ssZ</code>。</p>
     * @param string $PhysicalMachineId <p>专有预扣资源实例的物理机ID。</p><p>参数格式：pm-6prezzv7。</p>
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
        if (array_key_exists("DedicatedResourcePackId",$param) and $param["DedicatedResourcePackId"] !== null) {
            $this->DedicatedResourcePackId = $param["DedicatedResourcePackId"];
        }

        if (array_key_exists("DedicatedResourcePackName",$param) and $param["DedicatedResourcePackName"] !== null) {
            $this->DedicatedResourcePackName = $param["DedicatedResourcePackName"];
        }

        if (array_key_exists("Zone",$param) and $param["Zone"] !== null) {
            $this->Zone = $param["Zone"];
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("InstanceFamily",$param) and $param["InstanceFamily"] !== null) {
            $this->InstanceFamily = $param["InstanceFamily"];
        }

        if (array_key_exists("ResourcePoolPackType",$param) and $param["ResourcePoolPackType"] !== null) {
            $this->ResourcePoolPackType = $param["ResourcePoolPackType"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("TotalCapacity",$param) and $param["TotalCapacity"] !== null) {
            $this->TotalCapacity = new ResourceCount();
            $this->TotalCapacity->deserialize($param["TotalCapacity"]);
        }

        if (array_key_exists("AvailableCapacity",$param) and $param["AvailableCapacity"] !== null) {
            $this->AvailableCapacity = new ResourceCount();
            $this->AvailableCapacity->deserialize($param["AvailableCapacity"]);
        }

        if (array_key_exists("HostIp",$param) and $param["HostIp"] !== null) {
            $this->HostIp = $param["HostIp"];
        }

        if (array_key_exists("RackId",$param) and $param["RackId"] !== null) {
            $this->RackId = $param["RackId"];
        }

        if (array_key_exists("SwitchId",$param) and $param["SwitchId"] !== null) {
            $this->SwitchId = $param["SwitchId"];
        }

        if (array_key_exists("AutoPlacement",$param) and $param["AutoPlacement"] !== null) {
            $this->AutoPlacement = $param["AutoPlacement"];
        }

        if (array_key_exists("RenewFlag",$param) and $param["RenewFlag"] !== null) {
            $this->RenewFlag = $param["RenewFlag"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("EndTime",$param) and $param["EndTime"] !== null) {
            $this->EndTime = $param["EndTime"];
        }

        if (array_key_exists("PhysicalMachineId",$param) and $param["PhysicalMachineId"] !== null) {
            $this->PhysicalMachineId = $param["PhysicalMachineId"];
        }
    }
}
