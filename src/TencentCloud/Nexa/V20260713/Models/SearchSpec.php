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
 * <p>SearchSpec 搜索引擎规格（searchmaster + search + searchDashboard 三类组件）。传入本结构即视为启用搜索引擎；Cpu 与 Memory 须命中 DescribeSpecs（Engine=Search）返回的售卖档位，searchmaster 的副本数由实例的 DeployMode 决定。</p>
 *
 * @method boolean getEnable() 获取<p>是否启用搜索引擎。注意：创建流程按 Search 结构是否存在判断，传入本结构即启用，本字段当前不参与判断。</p>
 * @method void setEnable(boolean $Enable) 设置<p>是否启用搜索引擎。注意：创建流程按 Search 结构是否存在判断，传入本结构即启用，本字段当前不参与判断。</p>
 * @method integer getCpu() 获取<p>search 数据面组件的 CPU 核数，单位：核。必填，须为大于 0 的整数，且与 Memory 组合命中 DescribeSpecs（Engine=Search）返回的档位，否则返回 InvalidParameterValue.Spec。</p>
 * @method void setCpu(integer $Cpu) 设置<p>search 数据面组件的 CPU 核数，单位：核。必填，须为大于 0 的整数，且与 Memory 组合命中 DescribeSpecs（Engine=Search）返回的档位，否则返回 InvalidParameterValue.Spec。</p>
 * @method integer getMemory() 获取<p>search 数据面组件的内存大小，单位：GB。必填，须为大于 0 的整数，且与 Cpu 组合命中售卖档位。</p>
 * @method void setMemory(integer $Memory) 设置<p>search 数据面组件的内存大小，单位：GB。必填，须为大于 0 的整数，且与 Cpu 组合命中售卖档位。</p>
 * @method integer getNodeCount() 获取<p>search 数据面组件的节点数，单位：个，最小 1。searchmaster 为管控组件，其副本数由实例的 DeployMode 决定（高可用版 3、单节点版 1），不取本字段。</p>
 * @method void setNodeCount(integer $NodeCount) 设置<p>search 数据面组件的节点数，单位：个，最小 1。searchmaster 为管控组件，其副本数由实例的 DeployMode 决定（高可用版 3、单节点版 1），不取本字段。</p>
 * @method integer getDiskSize() 获取<p>search 数据面组件的磁盘容量，单位：GB；不传时使用默认值 20GB。仅作用于 search 组件，searchmaster 始终使用管控侧默认磁盘。</p>
 * @method void setDiskSize(integer $DiskSize) 设置<p>search 数据面组件的磁盘容量，单位：GB；不传时使用默认值 20GB。仅作用于 search 组件，searchmaster 始终使用管控侧默认磁盘。</p>
 * @method string getStorageType() 获取<p>Search 数据面组件的存储类型，取值须在该引擎 DescribeSpecs（Engine=Search）返回的 DiskTypes 内，常见 CLOUD_PREMIUM、CLOUD_SSD、CLOUD_HSSD、LOCAL_SSD。不传默认 CLOUD_SSD，不会沿用实例顶层 DiskType</p>
 * @method void setStorageType(string $StorageType) 设置<p>Search 数据面组件的存储类型，取值须在该引擎 DescribeSpecs（Engine=Search）返回的 DiskTypes 内，常见 CLOUD_PREMIUM、CLOUD_SSD、CLOUD_HSSD、LOCAL_SSD。不传默认 CLOUD_SSD，不会沿用实例顶层 DiskType</p>
 * @method boolean getEnableDashboard() 获取<p>是否额外部署 SearchDashboard（Kibana 类）组件，默认 false。该组件规格固定为 1C1G 单节点，不接受调用方指定。</p>
 * @method void setEnableDashboard(boolean $EnableDashboard) 设置<p>是否额外部署 SearchDashboard（Kibana 类）组件，默认 false。该组件规格固定为 1C1G 单节点，不接受调用方指定。</p>
 */
class SearchSpec extends AbstractModel
{
    /**
     * @var boolean <p>是否启用搜索引擎。注意：创建流程按 Search 结构是否存在判断，传入本结构即启用，本字段当前不参与判断。</p>
     */
    public $Enable;

    /**
     * @var integer <p>search 数据面组件的 CPU 核数，单位：核。必填，须为大于 0 的整数，且与 Memory 组合命中 DescribeSpecs（Engine=Search）返回的档位，否则返回 InvalidParameterValue.Spec。</p>
     */
    public $Cpu;

    /**
     * @var integer <p>search 数据面组件的内存大小，单位：GB。必填，须为大于 0 的整数，且与 Cpu 组合命中售卖档位。</p>
     */
    public $Memory;

    /**
     * @var integer <p>search 数据面组件的节点数，单位：个，最小 1。searchmaster 为管控组件，其副本数由实例的 DeployMode 决定（高可用版 3、单节点版 1），不取本字段。</p>
     */
    public $NodeCount;

    /**
     * @var integer <p>search 数据面组件的磁盘容量，单位：GB；不传时使用默认值 20GB。仅作用于 search 组件，searchmaster 始终使用管控侧默认磁盘。</p>
     */
    public $DiskSize;

    /**
     * @var string <p>Search 数据面组件的存储类型，取值须在该引擎 DescribeSpecs（Engine=Search）返回的 DiskTypes 内，常见 CLOUD_PREMIUM、CLOUD_SSD、CLOUD_HSSD、LOCAL_SSD。不传默认 CLOUD_SSD，不会沿用实例顶层 DiskType</p>
     */
    public $StorageType;

    /**
     * @var boolean <p>是否额外部署 SearchDashboard（Kibana 类）组件，默认 false。该组件规格固定为 1C1G 单节点，不接受调用方指定。</p>
     */
    public $EnableDashboard;

    /**
     * @param boolean $Enable <p>是否启用搜索引擎。注意：创建流程按 Search 结构是否存在判断，传入本结构即启用，本字段当前不参与判断。</p>
     * @param integer $Cpu <p>search 数据面组件的 CPU 核数，单位：核。必填，须为大于 0 的整数，且与 Memory 组合命中 DescribeSpecs（Engine=Search）返回的档位，否则返回 InvalidParameterValue.Spec。</p>
     * @param integer $Memory <p>search 数据面组件的内存大小，单位：GB。必填，须为大于 0 的整数，且与 Cpu 组合命中售卖档位。</p>
     * @param integer $NodeCount <p>search 数据面组件的节点数，单位：个，最小 1。searchmaster 为管控组件，其副本数由实例的 DeployMode 决定（高可用版 3、单节点版 1），不取本字段。</p>
     * @param integer $DiskSize <p>search 数据面组件的磁盘容量，单位：GB；不传时使用默认值 20GB。仅作用于 search 组件，searchmaster 始终使用管控侧默认磁盘。</p>
     * @param string $StorageType <p>Search 数据面组件的存储类型，取值须在该引擎 DescribeSpecs（Engine=Search）返回的 DiskTypes 内，常见 CLOUD_PREMIUM、CLOUD_SSD、CLOUD_HSSD、LOCAL_SSD。不传默认 CLOUD_SSD，不会沿用实例顶层 DiskType</p>
     * @param boolean $EnableDashboard <p>是否额外部署 SearchDashboard（Kibana 类）组件，默认 false。该组件规格固定为 1C1G 单节点，不接受调用方指定。</p>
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
        if (array_key_exists("Enable",$param) and $param["Enable"] !== null) {
            $this->Enable = $param["Enable"];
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

        if (array_key_exists("DiskSize",$param) and $param["DiskSize"] !== null) {
            $this->DiskSize = $param["DiskSize"];
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("EnableDashboard",$param) and $param["EnableDashboard"] !== null) {
            $this->EnableDashboard = $param["EnableDashboard"];
        }
    }
}
