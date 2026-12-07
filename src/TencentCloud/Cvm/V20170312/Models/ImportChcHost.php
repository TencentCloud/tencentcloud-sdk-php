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
 * 导入 CHC 物理服务器信息
 *
 * @method string getSerialNumber() 获取<p>服务器设备序列号</p>
 * @method void setSerialNumber(string $SerialNumber) 设置<p>服务器设备序列号</p>
 * @method integer getCpu() 获取<p>服务器核心数</p>
 * @method void setCpu(integer $Cpu) 设置<p>服务器核心数</p>
 * @method integer getMemory() 获取<p>服务器内存大小</p><p>单位：GB</p>
 * @method void setMemory(integer $Memory) 设置<p>服务器内存大小</p><p>单位：GB</p>
 * @method string getDisk() 获取<p>服务器硬盘描述</p>
 * @method void setDisk(string $Disk) 设置<p>服务器硬盘描述</p>
 * @method string getNetworkCardBandwidth() 获取<p>服务器网卡带宽</p><p>枚举值：</p><ul><li>1G： 1Gbps</li><li>10G： 10Gbps</li><li>25G： 25Gbps</li><li>50G： 50Gbps</li><li>100G： 100Gbps</li><li>200G： 200Gbps</li></ul>
 * @method void setNetworkCardBandwidth(string $NetworkCardBandwidth) 设置<p>服务器网卡带宽</p><p>枚举值：</p><ul><li>1G： 1Gbps</li><li>10G： 10Gbps</li><li>25G： 25Gbps</li><li>50G： 50Gbps</li><li>100G： 100Gbps</li><li>200G： 200Gbps</li></ul>
 * @method string getArchitecture() 获取<p>服务器硬件架构</p><p>枚举值：</p><ul><li>X86： x86 架构</li><li>ARM： ARM 架构</li></ul>
 * @method void setArchitecture(string $Architecture) 设置<p>服务器硬件架构</p><p>枚举值：</p><ul><li>X86： x86 架构</li><li>ARM： ARM 架构</li></ul>
 * @method string getBootMode() 获取<p>服务器启动模式</p><p>枚举值：</p><ul><li>LEGACY： Legacy BIOS 启动方式</li><li>UEFI： UEFI 启动方式</li></ul><p>如 BIOS 中修改了启动模式，请调用 ModifyChcAttribute 接口进行修改</p>
 * @method void setBootMode(string $BootMode) 设置<p>服务器启动模式</p><p>枚举值：</p><ul><li>LEGACY： Legacy BIOS 启动方式</li><li>UEFI： UEFI 启动方式</li></ul><p>如 BIOS 中修改了启动模式，请调用 ModifyChcAttribute 接口进行修改</p>
 * @method string getDeviceType() 获取<p>服务器设备型号</p>
 * @method void setDeviceType(string $DeviceType) 设置<p>服务器设备型号</p>
 * @method string getBmcUser() 获取<p>服务器带外账号</p><p>无带外时传空字符串</p>
 * @method void setBmcUser(string $BmcUser) 设置<p>服务器带外账号</p><p>无带外时传空字符串</p>
 * @method string getPassword() 获取<p>服务器带外密码</p><p>无带外时传空字符串</p>
 * @method void setPassword(string $Password) 设置<p>服务器带外密码</p><p>无带外时传空字符串</p>
 */
class ImportChcHost extends AbstractModel
{
    /**
     * @var string <p>服务器设备序列号</p>
     */
    public $SerialNumber;

    /**
     * @var integer <p>服务器核心数</p>
     */
    public $Cpu;

    /**
     * @var integer <p>服务器内存大小</p><p>单位：GB</p>
     */
    public $Memory;

    /**
     * @var string <p>服务器硬盘描述</p>
     */
    public $Disk;

    /**
     * @var string <p>服务器网卡带宽</p><p>枚举值：</p><ul><li>1G： 1Gbps</li><li>10G： 10Gbps</li><li>25G： 25Gbps</li><li>50G： 50Gbps</li><li>100G： 100Gbps</li><li>200G： 200Gbps</li></ul>
     */
    public $NetworkCardBandwidth;

    /**
     * @var string <p>服务器硬件架构</p><p>枚举值：</p><ul><li>X86： x86 架构</li><li>ARM： ARM 架构</li></ul>
     */
    public $Architecture;

    /**
     * @var string <p>服务器启动模式</p><p>枚举值：</p><ul><li>LEGACY： Legacy BIOS 启动方式</li><li>UEFI： UEFI 启动方式</li></ul><p>如 BIOS 中修改了启动模式，请调用 ModifyChcAttribute 接口进行修改</p>
     */
    public $BootMode;

    /**
     * @var string <p>服务器设备型号</p>
     */
    public $DeviceType;

    /**
     * @var string <p>服务器带外账号</p><p>无带外时传空字符串</p>
     */
    public $BmcUser;

    /**
     * @var string <p>服务器带外密码</p><p>无带外时传空字符串</p>
     */
    public $Password;

    /**
     * @param string $SerialNumber <p>服务器设备序列号</p>
     * @param integer $Cpu <p>服务器核心数</p>
     * @param integer $Memory <p>服务器内存大小</p><p>单位：GB</p>
     * @param string $Disk <p>服务器硬盘描述</p>
     * @param string $NetworkCardBandwidth <p>服务器网卡带宽</p><p>枚举值：</p><ul><li>1G： 1Gbps</li><li>10G： 10Gbps</li><li>25G： 25Gbps</li><li>50G： 50Gbps</li><li>100G： 100Gbps</li><li>200G： 200Gbps</li></ul>
     * @param string $Architecture <p>服务器硬件架构</p><p>枚举值：</p><ul><li>X86： x86 架构</li><li>ARM： ARM 架构</li></ul>
     * @param string $BootMode <p>服务器启动模式</p><p>枚举值：</p><ul><li>LEGACY： Legacy BIOS 启动方式</li><li>UEFI： UEFI 启动方式</li></ul><p>如 BIOS 中修改了启动模式，请调用 ModifyChcAttribute 接口进行修改</p>
     * @param string $DeviceType <p>服务器设备型号</p>
     * @param string $BmcUser <p>服务器带外账号</p><p>无带外时传空字符串</p>
     * @param string $Password <p>服务器带外密码</p><p>无带外时传空字符串</p>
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
        if (array_key_exists("SerialNumber",$param) and $param["SerialNumber"] !== null) {
            $this->SerialNumber = $param["SerialNumber"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("Disk",$param) and $param["Disk"] !== null) {
            $this->Disk = $param["Disk"];
        }

        if (array_key_exists("NetworkCardBandwidth",$param) and $param["NetworkCardBandwidth"] !== null) {
            $this->NetworkCardBandwidth = $param["NetworkCardBandwidth"];
        }

        if (array_key_exists("Architecture",$param) and $param["Architecture"] !== null) {
            $this->Architecture = $param["Architecture"];
        }

        if (array_key_exists("BootMode",$param) and $param["BootMode"] !== null) {
            $this->BootMode = $param["BootMode"];
        }

        if (array_key_exists("DeviceType",$param) and $param["DeviceType"] !== null) {
            $this->DeviceType = $param["DeviceType"];
        }

        if (array_key_exists("BmcUser",$param) and $param["BmcUser"] !== null) {
            $this->BmcUser = $param["BmcUser"];
        }

        if (array_key_exists("Password",$param) and $param["Password"] !== null) {
            $this->Password = $param["Password"];
        }
    }
}
