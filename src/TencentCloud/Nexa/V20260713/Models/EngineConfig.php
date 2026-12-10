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
namespace TencentCloud\Nexa\V20260713\Models;
use TencentCloud\Common\AbstractModel;

/**
 * <p>EngineConfig 引擎配置，列表页、详情页与引擎管理共用。仅包含已启用的引擎（未启用的不返回），故无 Enable 标记；宽表引擎未建成时不返回</p>
 *
 * @method string getEngineType() 获取<p>引擎类型。取值：Nexa-数据库引擎、Analysis-分析引擎、Search-搜索引擎、WideTable-宽表引擎</p>
 * @method void setEngineType(string $EngineType) 设置<p>引擎类型。取值：Nexa-数据库引擎、Analysis-分析引擎、Search-搜索引擎、WideTable-宽表引擎</p>
 * @method integer getCpu() 获取<p>该引擎的CPU核数，单位：核，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
 * @method void setCpu(integer $Cpu) 设置<p>该引擎的CPU核数，单位：核，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
 * @method integer getMemory() 获取<p>该引擎的内存大小，单位：GB，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
 * @method void setMemory(integer $Memory) 设置<p>该引擎的内存大小，单位：GB，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
 * @method integer getNodeCount() 获取<p>该引擎的节点数量，单位：个，仅统计数据面节点，不含管控组件副本</p>
 * @method void setNodeCount(integer $NodeCount) 设置<p>该引擎的节点数量，单位：个，仅统计数据面节点，不含管控组件副本</p>
 * @method string getKernelVersion() 获取<p>该引擎的内核版本，如 1.2507.1.0，取自实例创建时选定的引擎版本；宽表引擎返回上游确认的集群版本</p>
 * @method void setKernelVersion(string $KernelVersion) 设置<p>该引擎的内核版本，如 1.2507.1.0，取自实例创建时选定的引擎版本；宽表引擎返回上游确认的集群版本</p>
 * @method integer getDiskSize() 获取<p>该引擎的磁盘大小，单位：GB，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>该引擎的磁盘大小，单位：GB，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
 * @method string getDiskType() 获取<p>该引擎的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘</p>
 * @method void setDiskType(string $DiskType) 设置<p>该引擎的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘</p>
 * @method string getVip() 获取<p>该引擎的内网访问地址（VIP），取该引擎数据面组件的网络记录；无网络记录时为空字符串</p>
 * @method void setVip(string $Vip) 设置<p>该引擎的内网访问地址（VIP），取该引擎数据面组件的网络记录；无网络记录时为空字符串</p>
 * @method integer getVPort() 获取<p>该引擎的服务端口，各引擎监听端口不同：Nexa 为 3306、Analysis 为 6008、Search 为 9200；无网络记录时为 0</p>
 * @method void setVPort(integer $VPort) 设置<p>该引擎的服务端口，各引擎监听端口不同：Nexa 为 3306、Analysis 为 6008、Search 为 9200；无网络记录时为 0</p>
 * @method string getCreateTime() 获取<p>该引擎的创建时间，取该引擎下最早创建的组件时间，格式为 YYYY-MM-DD HH:mm:ss</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>该引擎的创建时间，取该引擎下最早创建的组件时间，格式为 YYYY-MM-DD HH:mm:ss</p>
 * @method boolean getEnableEncryption() 获取<p>该引擎是否开启 TDE 透明数据加密。取值：true-已开启、false-未开启。TDE 归属分析引擎，故仅 Analysis 引擎会返回 true，其余引擎不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnableEncryption(boolean $EnableEncryption) 设置<p>该引擎是否开启 TDE 透明数据加密。取值：true-已开启、false-未开启。TDE 归属分析引擎，故仅 Analysis 引擎会返回 true，其余引擎不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class EngineConfig extends AbstractModel
{
    /**
     * @var string <p>引擎类型。取值：Nexa-数据库引擎、Analysis-分析引擎、Search-搜索引擎、WideTable-宽表引擎</p>
     */
    public $EngineType;

    /**
     * @var integer <p>该引擎的CPU核数，单位：核，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
     */
    public $Cpu;

    /**
     * @var integer <p>该引擎的内存大小，单位：GB，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
     */
    public $Memory;

    /**
     * @var integer <p>该引擎的节点数量，单位：个，仅统计数据面节点，不含管控组件副本</p>
     */
    public $NodeCount;

    /**
     * @var string <p>该引擎的内核版本，如 1.2507.1.0，取自实例创建时选定的引擎版本；宽表引擎返回上游确认的集群版本</p>
     */
    public $KernelVersion;

    /**
     * @var integer <p>该引擎的磁盘大小，单位：GB，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
     */
    public $DiskSize;

    /**
     * @var string <p>该引擎的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘</p>
     */
    public $DiskType;

    /**
     * @var string <p>该引擎的内网访问地址（VIP），取该引擎数据面组件的网络记录；无网络记录时为空字符串</p>
     */
    public $Vip;

    /**
     * @var integer <p>该引擎的服务端口，各引擎监听端口不同：Nexa 为 3306、Analysis 为 6008、Search 为 9200；无网络记录时为 0</p>
     */
    public $VPort;

    /**
     * @var string <p>该引擎的创建时间，取该引擎下最早创建的组件时间，格式为 YYYY-MM-DD HH:mm:ss</p>
     */
    public $CreateTime;

    /**
     * @var boolean <p>该引擎是否开启 TDE 透明数据加密。取值：true-已开启、false-未开启。TDE 归属分析引擎，故仅 Analysis 引擎会返回 true，其余引擎不返回该字段</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EnableEncryption;

    /**
     * @param string $EngineType <p>引擎类型。取值：Nexa-数据库引擎、Analysis-分析引擎、Search-搜索引擎、WideTable-宽表引擎</p>
     * @param integer $Cpu <p>该引擎的CPU核数，单位：核，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
     * @param integer $Memory <p>该引擎的内存大小，单位：GB，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
     * @param integer $NodeCount <p>该引擎的节点数量，单位：个，仅统计数据面节点，不含管控组件副本</p>
     * @param string $KernelVersion <p>该引擎的内核版本，如 1.2507.1.0，取自实例创建时选定的引擎版本；宽表引擎返回上游确认的集群版本</p>
     * @param integer $DiskSize <p>该引擎的磁盘大小，单位：GB，取该引擎数据面组件的规格；无数据面组件时取管控组件的规格</p>
     * @param string $DiskType <p>该引擎的磁盘类型。取值：CLOUD_PREMIUM-高性能云盘、CLOUD_SSD-云盘、CLOUD_HSSD-增强型云盘</p>
     * @param string $Vip <p>该引擎的内网访问地址（VIP），取该引擎数据面组件的网络记录；无网络记录时为空字符串</p>
     * @param integer $VPort <p>该引擎的服务端口，各引擎监听端口不同：Nexa 为 3306、Analysis 为 6008、Search 为 9200；无网络记录时为 0</p>
     * @param string $CreateTime <p>该引擎的创建时间，取该引擎下最早创建的组件时间，格式为 YYYY-MM-DD HH:mm:ss</p>
     * @param boolean $EnableEncryption <p>该引擎是否开启 TDE 透明数据加密。取值：true-已开启、false-未开启。TDE 归属分析引擎，故仅 Analysis 引擎会返回 true，其余引擎不返回该字段</p>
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
        if (array_key_exists("EngineType",$param) and $param["EngineType"] !== null) {
            $this->EngineType = $param["EngineType"];
        }

        if (array_key_exists("Cpu",$param) and $param["Cpu"] !== null) {
            $this->Cpu = $param["Cpu"];
        }

        if (array_key_exists("Memory",$param) and $param["Memory"] !== null) {
            $this->Memory = $param["Memory"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
        }

        if (array_key_exists("KernelVersion",$param) and $param["KernelVersion"] !== null) {
            $this->KernelVersion = $param["KernelVersion"];
        }

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("DiskType",$param) and $param["DiskType"] !== null) {
            $this->DiskType = $param["DiskType"];
        }

        if (array_key_exists("Vip",$param) and $param["Vip"] !== null) {
            $this->Vip = $param["Vip"];
        }

        if (array_key_exists("VPort",$param) and $param["VPort"] !== null) {
            $this->VPort = $param["VPort"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("EnableEncryption",$param) and $param["EnableEncryption"] !== null) {
            $this->EnableEncryption = $param["EnableEncryption"];
        }
    }
}
